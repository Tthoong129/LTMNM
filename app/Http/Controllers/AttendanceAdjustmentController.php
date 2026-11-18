<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AttendanceAdjustment;
use App\Models\Attendance;
use App\Models\AuditLog;
use Carbon\Carbon;

class AttendanceAdjustmentController extends Controller
{
    /**
     * Danh sách đơn giải trình / điều chỉnh chấm công (Dành cho HR)
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');

        $query = AttendanceAdjustment::with(['employee.department', 'employee.position', 'reviewer', 'attendance'])
            ->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $adjustments = $query->paginate(15)->withQueryString();
        $pendingCount = AttendanceAdjustment::where('status', 'pending')->count();

        return view('attendance_adjustments.index', compact('adjustments', 'status', 'pendingCount'));
    }

    /**
     * Danh sách giải trình của bản thân nhân viên
     */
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

        return view('attendance_adjustments.my', compact('adjustments', 'employee'));
    }

    /**
     * Nhân viên gửi đơn giải trình / điều chỉnh giờ công
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return back()->with('error', 'Tài khoản chưa được liên kết hồ sơ.');
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'proposed_check_in' => 'nullable|date_format:H:i',
            'proposed_check_out' => 'nullable|date_format:H:i',
            'reason' => 'required|string|max:500',
            'evidence_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        // Kiểm tra xem ngày đó đã có bản ghi chấm công chưa
        $existingAtt = Attendance::where('employee_id', $employee->id)
            ->where('date', $validated['date'])
            ->first();

        // Xử lý upload ảnh minh chứng nếu có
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

    /**
     * HR Phê duyệt đơn giải trình
     */
    public function approve(Request $request, $id)
    {
        $adj = AttendanceAdjustment::findOrFail($id);

        if (!$adj->isPending()) {
            return back()->with('error', 'Đơn giải trình này đã được xử lý trước đó.');
        }

        $employee = $adj->employee;
        $dateStr = $adj->date->format('Y-m-d');

        // Tìm hoặc tạo mới bản ghi attendance
        $attendance = Attendance::firstOrNew([
            'employee_id' => $employee->id,
            'date' => $dateStr,
        ]);

        $checkIn = $adj->proposed_check_in ?? $attendance->check_in ?? '08:00:00';
        $checkOut = $adj->proposed_check_out ?? $attendance->check_out ?? '17:30:00';

        // Tính toán lại giờ làm
        $inTime = Carbon::createFromFormat('Y-m-d H:i:s', $dateStr . ' ' . (strlen($checkIn) == 5 ? $checkIn . ':00' : $checkIn));
        $outTime = Carbon::createFromFormat('Y-m-d H:i:s', $dateStr . ' ' . (strlen($checkOut) == 5 ? $checkOut . ':00' : $checkOut));
        
        $workHours = max(0, round($outTime->diffInMinutes($inTime) / 60 - 1.0, 2)); // trừ 1h nghỉ trưa
        $overtimeHours = ($workHours > 8.0) ? round($workHours - 8.0, 2) : 0;

        $attendance->check_in = $checkIn;
        $attendance->check_out = $checkOut;
        $attendance->work_hours = $workHours;
        $attendance->overtime_hours = $overtimeHours;
        $attendance->late_minutes = 0; // Sau khi giải trình thành công, xóa phút muộn
        $attendance->status = 'present';
        $attendance->note = ($attendance->note ? $attendance->note . ' | ' : '') . 'Đã giải trình & duyệt bởi HR: ' . $adj->reason;
        if (!$attendance->location) {
            $attendance->location = 'Trụ sở chính (Theo đơn giải trình)';
        }
        $attendance->save();

        $adj->update([
            'attendance_id' => $attendance->id,
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'review_note' => $request->input('review_note', 'Đã phê duyệt điều chỉnh công.'),
            'reviewed_at' => Carbon::now(),
        ]);

        AuditLog::record(
            'APPROVE',
            'Adjustment',
            "Quản lý " . Auth::user()->name . " đã phê duyệt giải trình công ngày {$dateStr} cho nhân viên {$employee->full_name}.",
            $adj->id,
            ['old_in' => $adj->original_check_in, 'old_out' => $adj->original_check_out],
            ['new_in' => $checkIn, 'new_out' => $checkOut, 'work_hours' => $workHours]
        );

        return back()->with('success', "Đã duyệt giải trình và cập nhật công cho nhân viên {$employee->full_name}!");
    }

    /**
     * HR Từ chối giải trình
     */
    public function reject(Request $request, $id)
    {
        $adj = AttendanceAdjustment::findOrFail($id);

        if (!$adj->isPending()) {
            return back()->with('error', 'Đơn giải trình này đã được xử lý trước đó.');
        }

        $request->validate([
            'review_note' => 'required|string|max:500',
        ]);

        $adj->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'review_note' => $request->input('review_note'),
            'reviewed_at' => Carbon::now(),
        ]);

        AuditLog::record(
            'REJECT',
            'Adjustment',
            "Quản lý " . Auth::user()->name . " đã từ chối giải trình công của nhân viên {$adj->employee->full_name}. Lý do: " . $request->input('review_note'),
            $adj->id
        );

        return back()->with('success', 'Đã từ chối đơn giải trình chấm công.');
    }
}
