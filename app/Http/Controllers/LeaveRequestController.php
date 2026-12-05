<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LeaveRequest;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\AuditLog;
use Carbon\Carbon;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isManagerScope = $user->isDepartmentManager();
        $scopedIds = $isManagerScope ? $user->subordinateEmployeeIds() : null;

        $status = $request->input('status');
        $deptId = $request->input('department_id');

        $query = LeaveRequest::with(['employee.department', 'employee.position', 'approver']);

        if ($scopedIds !== null) {
            $query->whereIn('employee_id', $scopedIds);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($deptId && !$isManagerScope) {
            $query->whereHas('employee', function ($q) use ($deptId) {
                $q->where('department_id', $deptId);
            });
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        $departments = $isManagerScope
            ? Department::where('id', $user->employee?->department_id)->get()
            : Department::orderBy('name')->get();

        $countBase = LeaveRequest::query();
        if ($scopedIds !== null) {
            $countBase->whereIn('employee_id', $scopedIds);
        }

        $pendingCount = (clone $countBase)->where('status', 'pending')->count();
        $approvedCount = (clone $countBase)->where('status', 'approved')->count();
        $rejectedCount = (clone $countBase)->where('status', 'rejected')->count();

        return view('leaves.index', compact(
            'leaveRequests',
            'departments',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'isManagerScope'
        ));
    }

    public function approve(Request $request, $id)
    {
        $user = Auth::user();
        $leave = LeaveRequest::with('employee')->findOrFail($id);

        if ($leave->status !== 'pending') {
            $msg = 'Đơn nghỉ phép này đã được xử lý trước đó.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        if (!$user->canReviewEmployeeRequest((int) $leave->employee_id)) {
            $isSelf = $user->employee && (int) $user->employee->id === (int) $leave->employee_id;
            $msg = $isSelf
                ? 'Bạn không thể tự phê duyệt đơn nghỉ phép của chính mình. Đơn này cần cấp quản lý trực tiếp hoặc HR khác duyệt.'
                : 'Bạn chỉ có quyền phê duyệt đơn nghỉ phép của nhân sự trực thuộc nhóm mình quản lý.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 403);
            }
            return back()->with('error', $msg);
        }

        $defaultNote = $user->isHr()
            ? 'Đã duyệt bởi Bộ phận Quản Trị Nhân Sự.'
            : 'Đã duyệt bởi Quản lý trực tiếp (' . $user->name . ').';
        $note = $request->input('approval_note', $defaultNote);

        $leave->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approval_note' => $note,
        ]);

        $this->syncLeaveToAttendances($leave);

        AuditLog::record(
            'APPROVE',
            'LeaveRequest',
            "{$user->name} ({$user->role_display_name}) đã phê duyệt đơn nghỉ phép của {$leave->employee->full_name} ({$leave->start_date->format('d/m/Y')} - {$leave->end_date->format('d/m/Y')}).",
            $leave->id
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => "Đã phê duyệt đơn nghỉ phép của nhân viên {$leave->employee->full_name}.",
                'badge' => $leave->status_badge,
            ]);
        }

        return back()->with('success', "Đã phê duyệt đơn nghỉ phép của nhân viên {$leave->employee->full_name}.");
    }

    public function reject(Request $request, $id)
    {
        $user = Auth::user();
        $leave = LeaveRequest::with('employee')->findOrFail($id);

        if ($leave->status !== 'pending') {
            $msg = 'Đơn nghỉ phép này đã được xử lý trước đó.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        if (!$user->canReviewEmployeeRequest((int) $leave->employee_id)) {
            $isSelf = $user->employee && (int) $user->employee->id === (int) $leave->employee_id;
            $msg = $isSelf
                ? 'Bạn không thể tự từ chối đơn nghỉ phép của chính mình. Nếu muốn rút đơn, hãy hủy tại mục Đơn xin nghỉ phép cá nhân.'
                : 'Bạn chỉ có quyền xử lý đơn nghỉ phép của nhân sự trực thuộc nhóm mình quản lý.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 403);
            }
            return back()->with('error', $msg);
        }

        $request->validate([
            'approval_note' => 'required|string|max:500',
        ], [
            'approval_note.required' => 'Vui lòng cung cấp lý do từ chối để nhân viên nắm được thông tin.',
        ]);

        $leave->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
            'approval_note' => $request->input('approval_note'),
        ]);

        AuditLog::record(
            'REJECT',
            'LeaveRequest',
            "{$user->name} ({$user->role_display_name}) đã từ chối đơn nghỉ phép của {$leave->employee->full_name}. Lý do: " . $request->input('approval_note'),
            $leave->id
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'warning',
                'message' => "Đã từ chối đơn nghỉ phép của {$leave->employee->full_name}.",
                'badge' => $leave->status_badge,
                'approval_note' => $leave->approval_note,
            ]);
        }

        return back()->with('warning', "Đã từ chối đơn nghỉ phép của {$leave->employee->full_name}.");
    }

    private function syncLeaveToAttendances(LeaveRequest $leave): void
    {
        $period = new \DatePeriod(
            $leave->start_date,
            new \DateInterval('P1D'),
            $leave->end_date->copy()->addDay()
        );

        foreach ($period as $dt) {
            $date = Carbon::instance($dt);
            if ($date->isWeekend()) {
                continue;
            }

            Attendance::updateOrCreate(
                [
                    'employee_id' => $leave->employee_id,
                    'date' => $date->format('Y-m-d'),
                ],
                [
                    'status' => 'leave',
                    'work_hours' => 0,
                    'note' => 'Nghỉ phép theo đơn: ' . $leave->type_label,
                ]
            );
        }
    }

    public function myLeaves()
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết hồ sơ nhân viên.');
        }

        $leaves = LeaveRequest::where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalDaysUsed = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where('leave_type', 'annual')
            ->sum('total_days');

        $annualQuota = 12.0;
        $remainingQuota = max(0, $annualQuota - $totalDaysUsed);

        return view('leaves.my', compact('leaves', 'employee', 'totalDaysUsed', 'annualQuota', 'remainingQuota'));
    }

    public function store(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Tài khoản chưa liên kết hồ sơ nhân sự.');
        }

        if ($blockReason = $employee->requestBlockReason()) {
            return back()->with('error', $blockReason);
        }

        $minStart = Carbon::today()->subDays(30)->toDateString();
        $maxEnd = Carbon::today()->addYear()->toDateString();

        $validated = $request->validate([
            'leave_type' => 'required|in:annual,sick,unpaid,maternity,business,other',
            'start_date' => "required|date|after_or_equal:{$minStart}",
            'end_date' => "required|date|after_or_equal:start_date|before_or_equal:{$maxEnd}",
            'reason' => 'required|string|min:5|max:1000',
        ], [
            'leave_type.required' => 'Vui lòng chọn loại nghỉ phép.',
            'start_date.required' => 'Vui lòng chọn ngày bắt đầu nghỉ.',
            'start_date.after_or_equal' => 'Không thể đăng ký đơn nghỉ phép quá 30 ngày về trước.',
            'end_date.required' => 'Vui lòng chọn ngày kết thúc nghỉ.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc cùng ngày với ngày bắt đầu.',
            'end_date.before_or_equal' => 'Ngày kết thúc không được vượt quá 1 năm kể từ hiện tại.',
            'reason.required' => 'Vui lòng ghi rõ lý do xin nghỉ phép.',
            'reason.min' => 'Lý do xin nghỉ quá ngắn, vui lòng nêu rõ chi tiết (tối thiểu 5 ký tự).',
        ]);

        $overlap = LeaveRequest::where('employee_id', $employee->id)
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('start_date', '<=', $validated['end_date'])
            ->whereDate('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($overlap) {
            return back()->withInput()->withErrors([
                'start_date' => 'Khoảng ngày bạn chọn đang trùng với một đơn nghỉ phép đã gửi hoặc đã duyệt.',
            ]);
        }

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);

        $totalDays = 0;
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            if (!$date->isWeekend()) {
                $totalDays += 1;
            }
        }

        if ($totalDays <= 0) {
            return back()->withInput()->withErrors([
                'start_date' => 'Khoảng thời gian bạn chọn chỉ gồm Thứ 7 và Chủ nhật, không cần tạo đơn nghỉ phép.',
            ]);
        }

        $isExecutiveAutoNotice = $employee->isTopExecutive();

        $leave = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type' => $validated['leave_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_days' => $totalDays,
            'reason' => $validated['reason'],
            'status' => $isExecutiveAutoNotice ? 'approved' : 'pending',
            'approved_by' => $isExecutiveAutoNotice ? Auth::id() : null,
            'approval_note' => $isExecutiveAutoNotice ? 'Tự động ghi nhận lịch vắng mặt cấp Lãnh đạo (Ban Giám đốc).' : null,
        ]);

        if ($isExecutiveAutoNotice) {
            $this->syncLeaveToAttendances($leave);

            AuditLog::record(
                'APPROVE',
                'LeaveRequest',
                "Lãnh đạo {$employee->full_name} đăng ký lịch vắng mặt ({$totalDays} ngày) và tự động đồng bộ lên lịch công ty.",
                $leave->id
            );

            return redirect()->route('leaves.my')
                ->with('success', "Đã ghi nhận lịch vắng mặt cấp Lãnh đạo ({$totalDays} ngày) và tự động cập nhật lên Lịch làm việc công ty.");
        }

        AuditLog::record(
            'CREATE',
            'LeaveRequest',
            "Nhân viên {$employee->full_name} gửi đơn xin nghỉ phép ({$totalDays} ngày).",
            $leave->id
        );

        return redirect()->route('leaves.my')->with('success', "Gửi đơn xin nghỉ phép ({$totalDays} ngày) thành công. Vui lòng chờ cấp quản lý hoặc phòng Nhân sự phê duyệt.");
    }

    public function destroy($id)
    {
        $employee = Auth::user()->employee;
        $leave = LeaveRequest::where('employee_id', $employee->id)->where('status', 'pending')->findOrFail($id);

        $leave->delete();
        return back()->with('success', 'Đã hủy đơn xin nghỉ phép thành công.');
    }
}
