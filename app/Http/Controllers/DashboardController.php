<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Announcement;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today()->format('Y-m-d');
        $latestDataDate = Attendance::max('date') ?? $today;

        $announcements = Announcement::orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        if ($user->isHr()) {
            // === THỐNG KÊ DÀNH CHO HR & QUẢN TRỊ VIÊN ===
            $totalEmployees = Employee::where('status', '!=', 'resigned')->count();
            $activeEmployees = Employee::where('status', 'active')->count();
            $probationEmployees = Employee::where('status', 'probation')->count();
            $totalDepartments = Department::count();

            // Chấm công ngày hôm nay (hoặc ngày gần nhất có dữ liệu nếu hôm nay vừa bắt đầu)
            $todayAttendances = Attendance::where('date', $today)->get();
            $targetAttendances = ($todayAttendances->count() > 0) ? $todayAttendances : Attendance::where('date', $latestDataDate)->get();

            $presentToday = $targetAttendances->where('status', 'present')->count();
            $lateToday = $targetAttendances->where('status', 'late')->count();
            $earlyToday = $targetAttendances->where('status', 'early_leave')->count();
            $leaveToday = $targetAttendances->where('status', 'leave')->count();
            $checkedInCount = $targetAttendances->whereNotNull('check_in')->count();
            $photoCount = $targetAttendances->whereNotNull('photo_in')->count();

            // Đơn nghỉ phép chờ duyệt
            $pendingLeaves = LeaveRequest::with('employee.department', 'employee.position')
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc')
                ->get();

            // Yêu cầu sửa hồ sơ chờ duyệt
            $pendingProfileRequests = \App\Models\ProfileChangeRequest::with('employee.department')
                ->where('status', 'pending')
                ->latest()
                ->get();
            $pendingProfileReqCount = $pendingProfileRequests->count();

            // Đơn giải trình chấm công chờ duyệt
            $pendingAdjustments = \App\Models\AttendanceAdjustment::with('employee.department')
                ->where('status', 'pending')
                ->latest()
                ->get();
            $pendingAdjCount = $pendingAdjustments->count();

            $attendancePercent = $totalEmployees > 0 ? round(($checkedInCount / $totalEmployees) * 100) : 0;

            // Phân bổ nhân sự theo phòng ban (cho Chart.js)
            $departments = Department::withCount(['employees' => function($q) {
                $q->where('status', '!=', 'resigned');
            }])->get();

            $deptLabels = $departments->pluck('name')->toArray();
            $deptCounts = $departments->pluck('employees_count')->toArray();

            // Thống kê xu hướng chấm công 7 ngày làm việc gần nhất
            $recentWorkdays = Attendance::select('date')
                ->where('date', '<=', $latestDataDate)
                ->distinct()
                ->orderBy('date', 'desc')
                ->take(7)
                ->pluck('date')
                ->reverse()
                ->values();

            $trendLabels = [];
            $trendPresent = [];
            $trendLate = [];

            foreach ($recentWorkdays as $workDate) {
                $dt = Carbon::parse($workDate);
                $trendLabels[] = $dt->format('d/m');
                $daily = Attendance::where('date', $workDate)->get();
                $trendPresent[] = $daily->where('status', 'present')->count();
                $trendLate[] = $daily->where('status', 'late')->count();
            }

            // Danh sách điểm danh mới nhất có kèm ảnh chụp Camera
            $recentCheckIns = Attendance::with('employee.department', 'employee.position')
                ->whereNotNull('check_in')
                ->orderBy('date', 'desc')
                ->orderBy('check_in', 'desc')
                ->take(8)
                ->get();

            return view('dashboard.hr', compact(
                'totalEmployees',
                'activeEmployees',
                'probationEmployees',
                'totalDepartments',
                'checkedInCount',
                'presentToday',
                'lateToday',
                'earlyToday',
                'leaveToday',
                'photoCount',
                'pendingLeaves',
                'pendingProfileRequests',
                'pendingProfileReqCount',
                'pendingAdjustments',
                'pendingAdjCount',
                'attendancePercent',
                'deptLabels',
                'deptCounts',
                'trendLabels',
                'trendPresent',
                'trendLate',
                'recentCheckIns',
                'announcements',
                'today',
                'latestDataDate'
            ));
        } else {
            // === THỐNG KÊ DÀNH CHO EMPLOYEE (CỔNG NHÂN VIÊN) ===
            $employee = $user->employee;

            if (!$employee) {
                return view('dashboard.empty', compact('user', 'announcements'));
            }

            // Bản ghi chấm công ngày hôm nay của nhân viên
            $todayAttendance = Attendance::where('employee_id', $employee->id)
                ->where('date', $today)
                ->first();

            // Nếu hôm nay chưa có, kiểm tra xem ngày mới nhất là gì
            if (!$todayAttendance && Attendance::where('employee_id', $employee->id)->where('date', $latestDataDate)->exists()) {
                $lastRecord = Attendance::where('employee_id', $employee->id)->where('date', $latestDataDate)->first();
            } else {
                $lastRecord = $todayAttendance;
            }

            // Thống kê tháng công
            $currentMonthStart = Carbon::now()->startOfMonth()->format('Y-m-d');
            $currentMonthEnd = Carbon::now()->endOfMonth()->format('Y-m-d');
            $monthAttendances = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$currentMonthStart, $currentMonthEnd])
                ->get();

            // Nếu tháng này ít hơn 3 ngày dữ liệu, lấy thêm tháng 10/2026 mẫu để KPI hiển thị đầy đủ
            if ($monthAttendances->count() < 3) {
                $monthAttendances = Attendance::where('employee_id', $employee->id)
                    ->whereBetween('date', ['2026-10-01', '2026-10-31'])
                    ->get();
            }

            $workDaysCount = $monthAttendances->whereIn('status', ['present', 'late', 'early_leave'])->count();
            $lateDaysCount = $monthAttendances->where('status', 'late')->count();
            $totalLateMinutes = $monthAttendances->sum('late_minutes');
            $leaveDaysCount = $monthAttendances->where('status', 'leave')->count();

            // Đơn nghỉ phép của nhân viên
            $myLeaves = LeaveRequest::where('employee_id', $employee->id)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            // Đơn giải trình chấm công gần đây
            $myAdjustments = \App\Models\AttendanceAdjustment::where('employee_id', $employee->id)
                ->latest()
                ->take(4)
                ->get();

            // Đồng nghiệp trong cùng phòng ban
            $teammates = Employee::with('position')
                ->where('department_id', $employee->department_id)
                ->where('id', '!=', $employee->id)
                ->where('status', '!=', 'resigned')
                ->take(6)
                ->get();

            // Lịch làm việc tuần hiện tại (Thứ 2 đến Thứ 6)
            $startOfWeek = Carbon::now()->startOfWeek();
            $weeklyDays = [];
            for ($i = 0; $i < 5; $i++) {
                $dayDate = $startOfWeek->copy()->addDays($i);
                $dayStr = $dayDate->format('Y-m-d');
                $att = Attendance::where('employee_id', $employee->id)->where('date', $dayStr)->first();
                $weeklyDays[] = [
                    'date' => $dayDate,
                    'is_today' => $dayDate->isToday(),
                    'is_past' => $dayDate->isPast() && !$dayDate->isToday(),
                    'attendance' => $att,
                ];
            }

            // Lịch sử chấm công gần đây (5 ngày)
            $recentAttendances = Attendance::where('employee_id', $employee->id)
                ->orderBy('date', 'desc')
                ->take(5)
                ->get();

            return view('dashboard.employee', compact(
                'employee',
                'todayAttendance',
                'lastRecord',
                'workDaysCount',
                'lateDaysCount',
                'totalLateMinutes',
                'leaveDaysCount',
                'myLeaves',
                'myAdjustments',
                'teammates',
                'weeklyDays',
                'recentAttendances',
                'announcements',
                'today'
            ));
        }
    }
}
