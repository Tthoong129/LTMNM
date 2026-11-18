<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LeaveRequest;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use Carbon\Carbon;

class LeaveRequestController extends Controller
{
    /**
     * Dành cho HR: Danh sách đơn nghỉ phép toàn công ty
     */
    public function index(Request $request)
    {
        $status = $request->input('status');
        $deptId = $request->input('department_id');

        $query = LeaveRequest::with(['employee.department', 'employee.position', 'approver']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($deptId) {
            $query->whereHas('employee', function ($q) use ($deptId) {
                $q->where('department_id', $deptId);
            });
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        $departments = Department::orderBy('name')->get();
        $pendingCount = LeaveRequest::where('status', 'pending')->count();
        $approvedCount = LeaveRequest::where('status', 'approved')->count();
        $rejectedCount = LeaveRequest::where('status', 'rejected')->count();

        return view('leaves.index', compact(
            'leaveRequests',
            'departments',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    /**
     * Dành cho HR: Duyệt đơn xin nghỉ
     */
    public function approve(Request $request, $id)
    {
        $leave = LeaveRequest::findOrFail($id);

        $note = $request->input('approval_note', 'Đã duyệt bởi Bộ phận Quản Trị Nhân Sự.');

        $leave->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approval_note' => $note,
        ]);

        // Cập nhật trạng thái ngày nghỉ phép vào bảng chấm công
        $period = new \DatePeriod(
            $leave->start_date,
            new \DateInterval('P1D'),
            $leave->end_date->copy()->addDay()
        );

        foreach ($period as $dt) {
            $date = Carbon::instance($dt);
            if ($date->isWeekend()) continue;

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

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => "Đã phê duyệt đơn nghỉ phép của nhân viên {$leave->employee->full_name}.",
                'badge' => $leave->status_badge,
            ]);
        }

        return back()->with('success', "Đã phê duyệt đơn nghỉ phép của nhân viên {$leave->employee->full_name}.");
    }

    /**
     * Dành cho HR: Từ chối đơn xin nghỉ
     */
    public function reject(Request $request, $id)
    {
        $leave = LeaveRequest::findOrFail($id);

        $request->validate([
            'approval_note' => 'required|string|max:500',
        ], [
            'approval_note.required' => 'Vui lòng cung cấp lý do từ chối để nhân viên nắm được thông tin.',
        ]);

        $leave->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approval_note' => $request->input('approval_note'),
        ]);

        if ($request->ajax()) {
            return response()->json([
                'status' => 'warning',
                'message' => "Đã từ chối đơn nghỉ phép của {$leave->employee->full_name}.",
                'badge' => $leave->status_badge,
                'approval_note' => $leave->approval_note,
            ]);
        }

        return back()->with('warning', "Đã từ chối đơn nghỉ phép của {$leave->employee->full_name}.");
    }

    /**
     * Dành cho Employee: Xem danh sách đơn của chính mình
     */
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

    /**
     * Dành cho Employee: Nộp đơn xin nghỉ mới
     */
    public function store(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Tài khoản chưa liên kết hồ sơ nhân sự.');
        }

        $validated = $request->validate([
            'leave_type' => 'required|in:annual,sick,unpaid,maternity,business,other',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:5|max:1000',
        ], [
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc cùng ngày với ngày bắt đầu.',
            'reason.required' => 'Vui lòng ghi rõ lý do xin nghỉ phép.',
            'reason.min' => 'Lý do xin nghỉ quá ngắn, vui lòng nêu rõ chi tiết.',
        ]);

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);

        // Tính số ngày làm việc thực tế (bỏ qua thứ 7, chủ nhật)
        $totalDays = 0;
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            if (!$date->isWeekend()) {
                $totalDays += 1;
            }
        }

        if ($totalDays <= 0) {
            $totalDays = 1.0;
        }

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type' => $validated['leave_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_days' => $totalDays,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('leaves.my')->with('success', "Gửi đơn xin nghỉ phép ({$totalDays} ngày) thành công. Vui lòng chờ phản hồi từ phòng Quản Trị Nhân Sự.");
    }

    /**
     * Dành cho Employee: Hủy đơn nếu còn pending
     */
    public function destroy($id)
    {
        $employee = Auth::user()->employee;
        $leave = LeaveRequest::where('employee_id', $employee->id)->where('status', 'pending')->findOrFail($id);

        $leave->delete();
        return back()->with('success', 'Đã hủy đơn xin nghỉ phép thành công.');
    }
}

