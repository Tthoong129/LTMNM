<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AttendanceAdjustment;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\SystemSetting;
use Carbon\Carbon;

class AttendanceAdjustmentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isManagerScope = $user->isDepartmentManager();
        $scopedIds = $isManagerScope ? $user->subordinateEmployeeIds() : null;

        $status = $request->query('status', 'pending');

        $query = AttendanceAdjustment::with(['employee.department', 'employee.position', 'reviewer', 'attendance'])
            ->latest();

        if ($scopedIds !== null) {
            $query->whereIn('employee_id', $scopedIds);
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $adjustments = $query->paginate(15)->withQueryString();

        $pendingQuery = AttendanceAdjustment::where('status', 'pending');
        if ($scopedIds !== null) {
            $pendingQuery->whereIn('employee_id', $scopedIds);
        }
        $pendingCount = $pendingQuery->count();

        return view('attendance_adjustments.index', compact('adjustments', 'status', 'pendingCount', 'isManagerScope'));
    }

    public function myAdjustments()
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Chưa liên kết hồ sơ nhân sự.');
        }

        $adjustments = AttendanceAdjustment::where('employee_id', $employee->id)
            ->latest()
            ->paginate(10);
        $shiftConfig = SystemSetting::shiftConfig();

        return view('attendance_adjustments.my', compact('adjustments', 'employee', 'shiftConfig'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return back()->with('error', 'Tài khoản chưa được liên kết hồ sơ.');
        }

        if ($blockReason = $employee->requestBlockReason()) {
            return back()->with('error', $blockReason);
        }

        $minDate = Carbon::today()->subDays(45)->toDateString();
        $todayStr = Carbon::today()->toDateString();

        $validated = $request->validate([
            'date' => "required|date|after_or_equal:{$minDate}|before_or_equal:{$todayStr}",
            'proposed_check_in' => 'nullable|required_without:proposed_check_out|date_format:H:i',
            'proposed_check_out' => 'nullable|required_without:proposed_check_in|date_format:H:i'
                . ($request->filled('proposed_check_in') ? '|after:proposed_check_in' : ''),
            'reason' => 'required|string|min:5|max:500',
            'evidence_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'date.required' => 'Vui lòng chọn ngày cần bổ sung/giải trình công.',
            'date.before_or_equal' => 'Chỉ có thể giải trình chấm công cho ngày hôm nay hoặc trước đó.',
            'date.after_or_equal' => 'Chỉ hỗ trợ giải trình chấm công trong vòng 45 ngày gần nhất.',
            'proposed_check_in.required_without' => 'Vui lòng nhập ít nhất giờ vào hoặc giờ ra đề xuất.',
            'proposed_check_out.required_without' => 'Vui lòng nhập ít nhất giờ vào hoặc giờ ra đề xuất.',
            'proposed_check_in.date_format' => 'Giờ vào đề xuất phải theo định dạng HH:MM.',
            'proposed_check_out.date_format' => 'Giờ ra đề xuất phải theo định dạng HH:MM.',
            'proposed_check_out.after' => 'Giờ ra đề xuất phải sau giờ vào đề xuất.',
            'reason.required' => 'Vui lòng nhập lý do giải trình.',
            'reason.min' => 'Lý do giải trình tối thiểu 5 ký tự.',
            'evidence_file.image' => 'Minh chứng phải là file ảnh hợp lệ.',
            'evidence_file.max' => 'Dung lượng ảnh minh chứng tối đa 3MB.',
        ]);

        $existingAtt = Attendance::where('employee_id', $employee->id)
            ->where('date', $validated['date'])
            ->first();

        $evidencePath = null;
        if ($request->hasFile('evidence_file')) {
            $file = $request->file('evidence_file');
            $filename = 'adj_' . $employee->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/attendances'), $filename);
            $evidencePath = 'uploads/attendances/' . $filename;
        }

        $adj = AttendanceAdjustment::create([
            'attendance_id' => $existingAtt?->id,
            'employee_id' => $employee->id,
            'date' => $validated['date'],
            'original_check_in' => $existingAtt?->check_in,
            'original_check_out' => $existingAtt?->check_out,
            'proposed_check_in' => $validated['proposed_check_in'] ? $validated['proposed_check_in'] . ':00' : null,
            'proposed_check_out' => $validated['proposed_check_out'] ? $validated['proposed_check_out'] . ':00' : null,
            'reason' => $validated['reason'],
            'evidence_image' => $evidencePath,
            'status' => 'pending',
        ]);

        AuditLog::record(
            'CREATE',
            'Adjustment',
            "Nhân viên {$employee->full_name} gửi giải trình chấm công ngày {$validated['date']}: {$validated['reason']}",
            $adj->id
        );

        return back()->with('success', 'Đã gửi đơn giải trình chấm công thành công! Vui lòng chờ phòng Nhân sự (HR) phê duyệt.');
    }

    public function approve(Request $request, $id)
    {
        $user = Auth::user();
        $adj = AttendanceAdjustment::with('employee')->findOrFail($id);

        if (!$adj->isPending()) {
            $msg = 'Đơn giải trình này đã được xử lý trước đó.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        if (!$user->canReviewEmployeeRequest((int) $adj->employee_id)) {
            $isSelf = $user->employee && (int) $user->employee->id === (int) $adj->employee_id;
            $msg = $isSelf
                ? 'Bạn không thể tự phê duyệt đơn giải trình chấm công của chính mình. Đơn cần cấp quản lý trực tiếp hoặc HR khác duyệt.'
                : 'Bạn chỉ có quyền phê duyệt đơn giải trình của nhân sự trực thuộc nhóm mình quản lý.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 403);
            }
            return back()->with('error', $msg);
        }

        $employee = $adj->employee;
        $dateStr = $adj->date->format('Y-m-d');

        $attendance = Attendance::firstOrNew([
            'employee_id' => $employee->id,
            'date' => $dateStr,
        ]);

        $shiftConfig = SystemSetting::shiftConfig();
        $checkIn = $adj->proposed_check_in ?? $attendance->check_in ?? $shiftConfig['start_time'];
        $checkOut = $adj->proposed_check_out ?? $attendance->check_out ?? $shiftConfig['end_time'];

        $inTime = Carbon::createFromFormat('Y-m-d H:i:s', $dateStr . ' ' . (strlen($checkIn) == 5 ? $checkIn . ':00' : $checkIn));
        $outTime = Carbon::createFromFormat('Y-m-d H:i:s', $dateStr . ' ' . (strlen($checkOut) == 5 ? $checkOut . ':00' : $checkOut));

        $rawMinutes = $outTime->greaterThan($inTime) ? (int) $inTime->diffInMinutes($outTime) : 0;
        $workHours = $rawMinutes > 300 ? round(($rawMinutes - 60) / 60, 2) : round($rawMinutes / 60, 2);
        $overtimeHours = ($workHours > 8.0) ? round($workHours - 8.0, 2) : 0;

        $attendance->check_in = $checkIn;
        $attendance->check_out = $checkOut;
        $attendance->work_hours = $workHours;
        $attendance->overtime_hours = $overtimeHours;
        $attendance->late_minutes = 0;
        $attendance->status = 'present';
        $attendance->note = ($attendance->note ? $attendance->note . ' | ' : '') . 'Đã giải trình & duyệt bởi ' . $user->name . ': ' . $adj->reason;
        if (!$attendance->location) {
            $attendance->location = 'Trụ sở chính (Theo đơn giải trình)';
        }
        $attendance->save();

        $adj->update([
            'attendance_id' => $attendance->id,
            'status' => 'approved',
            'reviewed_by' => $user->id,
            'review_note' => $request->input('review_note', 'Đã phê duyệt điều chỉnh công.'),
            'reviewed_at' => Carbon::now(),
        ]);

        AuditLog::record(
            'APPROVE',
            'Adjustment',
            "{$user->name} ({$user->role_display_name}) đã phê duyệt giải trình công ngày {$dateStr} cho nhân viên {$employee->full_name}.",
            $adj->id,
            ['old_in' => $adj->original_check_in, 'old_out' => $adj->original_check_out],
            ['new_in' => $checkIn, 'new_out' => $checkOut, 'work_hours' => $workHours]
        );

        $successMsg = "Đã duyệt giải trình và cập nhật công cho nhân viên {$employee->full_name}!";
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => $successMsg]);
        }

        return back()->with('success', $successMsg);
    }

    public function reject(Request $request, $id)
    {
        $user = Auth::user();
        $adj = AttendanceAdjustment::with('employee')->findOrFail($id);

        if (!$adj->isPending()) {
            $msg = 'Đơn giải trình này đã được xử lý trước đó.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        if (!$user->canReviewEmployeeRequest((int) $adj->employee_id)) {
            $isSelf = $user->employee && (int) $user->employee->id === (int) $adj->employee_id;
            $msg = $isSelf
                ? 'Bạn không thể tự từ chối đơn giải trình của chính mình.'
                : 'Bạn chỉ có quyền xử lý đơn giải trình của nhân sự trực thuộc nhóm mình quản lý.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 403);
            }
            return back()->with('error', $msg);
        }

        $request->validate([
            'review_note' => 'required|string|max:500',
        ]);

        $adj->update([
            'status' => 'rejected',
            'reviewed_by' => $user->id,
            'review_note' => $request->input('review_note'),
            'reviewed_at' => Carbon::now(),
        ]);

        AuditLog::record(
            'REJECT',
            'Adjustment',
            "{$user->name} ({$user->role_display_name}) đã từ chối giải trình công của nhân viên {$adj->employee->full_name}. Lý do: " . $request->input('review_note'),
            $adj->id
        );

        $rejectMsg = 'Đã từ chối đơn giải trình chấm công.';
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => $rejectMsg]);
        }

        return back()->with('success', $rejectMsg);
    }
}
