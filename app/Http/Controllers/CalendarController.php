<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;
use App\Models\Department;
use App\Models\LeaveRequest;
use Carbon\Carbon;

class CalendarController extends Controller
{
    /**
     * Màn hình Lịch làm việc & Lịch nghỉ phép (Working & Leave Calendar)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isHr = $user->isHr();

        // Tháng và năm được chọn (mặc định tháng hiện tại 10 hoặc 11/2026)
        $month = (int) $request->query('month', 10);
        $year = (int) $request->query('year', 2026);
        $departmentId = $request->query('department_id');

        $currentDate = Carbon::createFromDate($year, $month, 1);
        $daysInMonth = $currentDate->daysInMonth;
        $startDayOfWeek = $currentDate->copy()->startOfMonth()->dayOfWeekIso; // 1 (Mon) - 7 (Sun)

        // Danh sách ngày lễ tiêu chuẩn tại Việt Nam
        $holidays = [
            '01-01' => 'Tết Dương Lịch',
            '30-04' => 'Ngày Giải Phóng Miền Nam',
            '01-05' => 'Ngày Quốc Tế Lao Động',
            '02-09' => 'Ngày Quốc Khánh',
            '03-09' => 'Nghỉ Quốc Khánh (Bù)',
        ];

        // Lấy danh sách đơn nghỉ phép trong tháng
        $leaveQuery = LeaveRequest::with(['employee.department', 'employee.position'])
            ->where('status', 'approved')
            ->where(function ($q) use ($year, $month) {
                $q->whereYear('start_date', $year)->whereMonth('start_date', $month)
                  ->orWhere(function ($q2) use ($year, $month) {
                      $q2->whereYear('end_date', $year)->whereMonth('end_date', $month);
                  });
            });

        if ($departmentId) {
            $leaveQuery->whereHas('employee', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        $approvedLeaves = $leaveQuery->get();

        // Xây dựng bản đồ ngày -> danh sách nhân viên nghỉ
        $calendarLeaves = [];
        $conflicts = []; // Cảnh báo trùng lịch cùng phòng ban

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day);
            $calendarLeaves[$dateStr] = [];
            $deptLeaveCount = []; // Đếm số người nghỉ theo phòng ban trong ngày này

            foreach ($approvedLeaves as $lv) {
                $st = $lv->start_date->format('Y-m-d');
                $en = $lv->end_date->format('Y-m-d');

                if ($dateStr >= $st && $dateStr <= $en) {
                    $calendarLeaves[$dateStr][] = $lv;
                    $deptId = $lv->employee->department_id;
                    $deptLeaveCount[$deptId] = ($deptLeaveCount[$deptId] ?? 0) + 1;
                }
            }

            // Phát hiện xung đột: Nếu cùng 1 phòng ban có từ 2 nhân sự trở lên nghỉ trong ngày
            foreach ($deptLeaveCount as $dId => $count) {
                if ($count >= 2) {
                    $deptName = Department::find($dId)?->name ?? 'Phòng ban';
                    $conflicts[$dateStr][] = [
                        'department' => $deptName,
                        'count' => $count,
                        'date' => Carbon::parse($dateStr)->format('d/m/Y'),
                    ];
                }
            }
        }

        $departments = Department::orderBy('name')->get();

        // Tính quỹ phép năm của nhân viên đang đăng nhập
        $myEmployee = $user->employee;
        $leaveBalance = [
            'total' => $myEmployee ? $myEmployee->annual_leave_total : 12,
            'used' => $myEmployee ? $myEmployee->used_annual_leave_days : 0,
            'remaining' => $myEmployee ? $myEmployee->remaining_annual_leave_days : 12,
        ];

        return view('calendar.index', compact(
            'month',
            'year',
            'daysInMonth',
            'startDayOfWeek',
            'holidays',
            'calendarLeaves',
            'conflicts',
            'departments',
            'departmentId',
            'leaveBalance',
            'myEmployee',
            'isHr'
        ));
    }
}
