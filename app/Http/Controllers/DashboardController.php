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
use App\Models\SystemSetting;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $user->loadMissing('employee.position', 'employee.department');
        $today = Carbon::today()->format('Y-m-d');
        $latestDataDate = Attendance::max('date') ?? $today;
        $effectiveDate = ($latestDataDate >= $today) ? $today : $latestDataDate;

        $announcements = Announcement::with('author.employee.position')
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $workspaceMode = session('workspace_mode', 'management');
        $showManagementDashboard = $user->canManageTeam() && ($workspaceMode !== 'personal' || !$user->employee);

        if ($showManagementDashboard) {
            $isManagerScope = $user->isDepartmentManager();
            $scopedIds = $isManagerScope ? $user->subordinateEmployeeIds() : null;

            $empStatsQuery = Employee::where('status', '!=', 'resigned');
            if ($scopedIds !== null) {
                $empStatsQuery->whereIn('id', $scopedIds);
            }

            $empStats = $empStatsQuery->selectRaw("
                COUNT(*) as total_count,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_count,
                SUM(CASE WHEN status = 'probation' THEN 1 ELSE 0 END) as probation_count,
                SUM(CASE WHEN is_attendance_exempt = 1 THEN 1 ELSE 0 END) as exempt_count
            ")->first();

            $totalEmployees = (int) ($empStats->total_count ?? 0);
            $activeEmployees = (int) ($empStats->active_count ?? 0);
            $probationEmployees = (int) ($empStats->probation_count ?? 0);
            $exemptEmployeesCount = (int) ($empStats->exempt_count ?? 0);

            $attBaseQuery = Attendance::query();
            if ($scopedIds !== null) {
                $attBaseQuery->whereIn('employee_id', $scopedIds);
            }

            $targetAttendances = (clone $attBaseQuery)->where('date', $today)->get();
            if ($targetAttendances->isEmpty() && $effectiveDate !== $today) {
                $targetAttendances = (clone $attBaseQuery)->where('date', $effectiveDate)->get();
            }

            $presentToday = $targetAttendances->where('status', 'present')->count();
            $lateToday = $targetAttendances->where('status', 'late')->count();
            $earlyToday = $targetAttendances->where('status', 'early_leave')->count();
            $leaveToday = $targetAttendances->where('status', 'leave')->count();
            $checkedInCount = $targetAttendances->whereNotNull('check_in')->count();
            $photoCount = $targetAttendances->whereNotNull('photo_in')->count();

            $pendingLeavesQuery = LeaveRequest::with('employee.department', 'employee.position')
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc');
            if ($scopedIds !== null) {
                $pendingLeavesQuery->whereIn('employee_id', $scopedIds);
            }
            $pendingLeaves = $pendingLeavesQuery->get();

            $pendingAdjQuery = \App\Models\AttendanceAdjustment::with('employee.department')
                ->where('status', 'pending')
                ->latest();
            if ($scopedIds !== null) {
                $pendingAdjQuery->whereIn('employee_id', $scopedIds);
            }
            $pendingAdjustments = $pendingAdjQuery->get();
            $pendingAdjCount = $pendingAdjustments->count();

            $attendancePercent = $totalEmployees > 0 ? round(($checkedInCount / $totalEmployees) * 100) : 0;

            $deptQuery = Department::withCount(['employees' => function ($q) use ($scopedIds) {
                $q->where('status', '!=', 'resigned');
                if ($scopedIds !== null) {
                    $q->whereIn('id', $scopedIds);
                }
            }]);
            if ($isManagerScope && $user->employee?->department_id) {
                $deptQuery->where('id', $user->employee->department_id);
            }
            $departments = $deptQuery->get();
            $totalDepartments = $isManagerScope ? 1 : $departments->count();

            $deptLabels = $departments->pluck('name')->toArray();
            $deptCounts = $departments->pluck('employees_count')->toArray();

            $recentWorkdays = (clone $attBaseQuery)->select('date')
                ->where('date', '<=', $latestDataDate)
                ->distinct()
                ->orderBy('date', 'desc')
                ->take(7)
                ->pluck('date')
                ->map(fn ($d) => $d instanceof Carbon ? $d->format('Y-m-d') : substr((string) $d, 0, 10))
                ->reverse()
                ->values();

            $trendByDate = collect();
            if ($recentWorkdays->isNotEmpty()) {
                $trendByDate = (clone $attBaseQuery)
                    ->whereIn('date', $recentWorkdays->all())
                    ->selectRaw("
                        date,
                        SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_cnt,
                        SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_cnt
                    ")
                    ->groupBy('date')
                    ->get()
                    ->keyBy(fn ($row) => $row->date instanceof Carbon ? $row->date->format('Y-m-d') : substr((string) $row->date, 0, 10));
            }

            $trendLabels = [];
            $trendPresent = [];
            $trendLate = [];

            foreach ($recentWorkdays as $workDate) {
                $dt = Carbon::parse($workDate);
                $trendLabels[] = $dt->format('d/m');
                $row = $trendByDate->get($workDate);
                $trendPresent[] = (int) ($row->present_cnt ?? 0);
                $trendLate[] = (int) ($row->late_cnt ?? 0);
            }

            $recentCheckInsQuery = Attendance::with('employee.department', 'employee.position')
                ->whereNotNull('check_in')
                ->orderBy('date', 'desc')
                ->orderBy('check_in', 'desc')
                ->take(8);
            if ($scopedIds !== null) {
                $recentCheckInsQuery->whereIn('employee_id', $scopedIds);
            }
            $recentCheckIns = $recentCheckInsQuery->get();

            return view('dashboard.hr', compact(
                'isManagerScope',
                'totalEmployees',
                'activeEmployees',
                'probationEmployees',
                'exemptEmployeesCount',
                'totalDepartments',
                'checkedInCount',
                'presentToday',
                'lateToday',
                'earlyToday',
                'leaveToday',
                'photoCount',
                'pendingLeaves',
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
            $employee = $user->employee;

            if (!$employee) {
                return view('dashboard.empty', compact('user', 'announcements'));
            }

            $todayAttendance = Attendance::where('employee_id', $employee->id)
                ->where('date', $today)
                ->first();

            $lastRecord = $todayAttendance
                ?: Attendance::where('employee_id', $employee->id)->where('date', $latestDataDate)->first();

            $currentMonthStart = Carbon::now()->startOfMonth()->format('Y-m-d');
            $currentMonthEnd = Carbon::now()->endOfMonth()->format('Y-m-d');
            $monthAttendances = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$currentMonthStart, $currentMonthEnd])
                ->get();

            $workDaysCount = $monthAttendances->whereIn('status', ['present', 'late', 'early_leave'])->count();
            $lateDaysCount = $monthAttendances->where('status', 'late')->count();
            $totalLateMinutes = $monthAttendances->sum('late_minutes');
            $leaveDaysCount = $monthAttendances->where('status', 'leave')->count();

            $myLeaves = LeaveRequest::where('employee_id', $employee->id)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            $myAdjustments = \App\Models\AttendanceAdjustment::where('employee_id', $employee->id)
                ->latest()
                ->take(4)
                ->get();

            $teammates = Employee::with('position')
                ->where('department_id', $employee->department_id)
                ->where('id', '!=', $employee->id)
                ->where('status', '!=', 'resigned')
                ->take(6)
                ->get();

            $startOfWeek = Carbon::now()->startOfWeek();
            $endOfWorkWeek = $startOfWeek->copy()->addDays(4);
            $weekAttendances = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startOfWeek->format('Y-m-d'), $endOfWorkWeek->format('Y-m-d')])
                ->get()
                ->keyBy(fn ($a) => $a->date instanceof Carbon ? $a->date->format('Y-m-d') : substr((string) $a->date, 0, 10));

            $weeklyDays = [];
            for ($i = 0; $i < 5; $i++) {
                $dayDate = $startOfWeek->copy()->addDays($i);
                $dayStr = $dayDate->format('Y-m-d');
                $weeklyDays[] = [
                    'date' => $dayDate,
                    'is_today' => $dayDate->isToday(),
                    'is_past' => $dayDate->isPast() && !$dayDate->isToday(),
                    'attendance' => $weekAttendances->get($dayStr),
                ];
            }

            $recentAttendances = Attendance::where('employee_id', $employee->id)
                ->orderBy('date', 'desc')
                ->take(5)
                ->get();
            $shiftConfig = SystemSetting::shiftConfig();

            return view('dashboard.employee', compact(
                'employee',
                'todayAttendance',
                'lastRecord',
                'shiftConfig',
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
