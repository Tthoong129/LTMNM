<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Báo cáo chấm công tổng hợp theo tháng
     */
    public function attendance(Request $request)
    {
        $year = (int)$request->input('year', 2026);
        $month = (int)$request->input('month', 10);
        $deptId = $request->input('department_id');

        $reportData = $this->generateAttendanceData($year, $month, $deptId);

        $departments = Department::orderBy('name')->get();

        return view('reports.attendance', array_merge($reportData, [
            'departments' => $departments,
            'selectedYear' => $year,
            'selectedMonth' => $month,
            'selectedDeptId' => $deptId,
        ]));
    }

    /**
     * Xuất file CSV báo cáo chấm công
     */
    public function exportAttendanceCsv(Request $request)
    {
        $year = (int)$request->input('year', 2026);
        $month = (int)$request->input('month', 10);
        $deptId = $request->input('department_id');

        $reportData = $this->generateAttendanceData($year, $month, $deptId);
        $rows = $reportData['rows'];

        $fileName = "bao_cao_cham_cong_T{$month}_{$year}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($rows, $month, $year) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF"); // UTF-8 BOM

            fputcsv($handle, ["BÁO CÁO BẢNG TỔNG HỢP CÔNG THÁNG {$month}/{$year}"]);
            fputcsv($handle, []);

            fputcsv($handle, [
                'STT',
                'Mã Nhân Viên',
                'Họ và Tên',
                'Phòng Ban',
                'Chức Vụ',
                'Ngày Công Chuẩn',
                'Ngày Đi Làm Thực Tế',
                'Số Lần Đi Muộn',
                'Tổng Phút Muộn',
                'Số Lần Về Sớm',
                'Nghỉ Phép Có Lương',
                'Nghỉ Không Lương / Vắng',
                'Giờ Làm Thêm (OT)',
                'Tỷ Lệ Chuyên Cần (%)'
            ]);

            $stt = 1;
            foreach ($rows as $r) {
                fputcsv($handle, [
                    $stt++,
                    $r['employee']->employee_code,
                    $r['employee']->full_name,
                    $r['employee']->department ? $r['employee']->department->name : '',
                    $r['employee']->position ? $r['employee']->position->title : '',
                    $r['standard_days'],
                    $r['present_days'],
                    $r['late_count'],
                    $r['late_minutes'],
                    $r['early_count'],
                    $r['leave_days'],
                    $r['absent_days'],
                    $r['overtime_hours'],
                    $r['attendance_rate'] . '%'
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Mẫu in ấn Báo cáo chấm công chuẩn hành chính doanh nghiệp
     */
    public function printAttendance(Request $request)
    {
        $year = (int)$request->input('year', 2026);
        $month = (int)$request->input('month', 10);
        $deptId = $request->input('department_id');

        $reportData = $this->generateAttendanceData($year, $month, $deptId);

        $deptName = 'Toàn Công Ty';
        if ($deptId) {
            $dept = Department::find($deptId);
            if ($dept) $deptName = $dept->name;
        }

        return view('reports.print_attendance', array_merge($reportData, [
            'selectedYear' => $year,
            'selectedMonth' => $month,
            'deptName' => $deptName,
        ]));
    }

    /**
     * Báo cáo thống kê nhân sự tổng quan
     */
    public function hrStats()
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'active')->count();
        $probationEmployees = Employee::where('status', 'probation')->count();
        $maleCount = Employee::where('gender', 'Nam')->count();
        $femaleCount = Employee::where('gender', 'Nữ')->count();

        // Thống kê theo loại hợp đồng
        $contractStats = Employee::select('contract_type', \DB::raw('count(*) as total'))
            ->groupBy('contract_type')
            ->get();

        // Thống kê theo phòng ban
        $deptStats = Department::withCount('employees')->get();

        // Thống kê theo độ tuổi
        $employees = Employee::whereNotNull('birth_date')->get();
        $ageGroups = [
            '< 25 tuổi' => 0,
            '25 - 30 tuổi' => 0,
            '31 - 40 tuổi' => 0,
            '> 40 tuổi' => 0,
        ];

        foreach ($employees as $e) {
            $age = Carbon::parse($e->birth_date)->age;
            if ($age < 25) {
                $ageGroups['< 25 tuổi']++;
            } elseif ($age <= 30) {
                $ageGroups['25 - 30 tuổi']++;
            } elseif ($age <= 40) {
                $ageGroups['31 - 40 tuổi']++;
            } else {
                $ageGroups['> 40 tuổi']++;
            }
        }

        // Tổng quỹ lương hàng tháng ước tính
        $totalSalaryFund = Employee::where('status', '!=', 'resigned')->sum('salary');

        return view('reports.hr_stats', compact(
            'totalEmployees',
            'activeEmployees',
            'probationEmployees',
            'maleCount',
            'femaleCount',
            'contractStats',
            'deptStats',
            'ageGroups',
            'totalSalaryFund'
        ));
    }

    /**
     * Hàm sinh số liệu tổng hợp
     */
    private function generateAttendanceData(int $year, int $month, $deptId = null): array
    {
        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        // Đếm số ngày làm việc chuẩn (trừ T7 & CN)
        $standardWorkDays = 0;
        for ($d = $startOfMonth->copy(); $d->lte($endOfMonth); $d->addDay()) {
            if (!$d->isWeekend()) {
                $standardWorkDays++;
            }
        }

        $query = Employee::with(['department', 'position'])
            ->where('status', '!=', 'resigned');

        if ($deptId) {
            $query->where('department_id', $deptId);
        }

        $employees = $query->orderBy('department_id')->orderBy('employee_code')->get();

        $rows = [];
        $totalCompanyPresent = 0;
        $totalCompanyLate = 0;
        $totalCompanyOvertime = 0;

        foreach ($employees as $emp) {
            $attendances = Attendance::where('employee_id', $emp->id)
                ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
                ->get();

            $presentDays = $attendances->whereIn('status', ['present', 'late', 'early_leave', 'late_and_early'])->count();
            $lateCount = $attendances->whereIn('status', ['late', 'late_and_early'])->count();
            $lateMinutes = $attendances->sum('late_minutes');
            $earlyCount = $attendances->whereIn('status', ['early_leave', 'late_and_early'])->count();
            $leaveDays = $attendances->where('status', 'leave')->count();
            $absentDays = $attendances->where('status', 'absent')->count();
            $overtimeHours = $attendances->sum('overtime_hours');

            $attendanceRate = ($standardWorkDays > 0)
                ? round((($presentDays + $leaveDays) / $standardWorkDays) * 100, 1)
                : 100;

            if ($attendanceRate > 100) $attendanceRate = 100;

            $totalCompanyPresent += $presentDays;
            $totalCompanyLate += $lateCount;
            $totalCompanyOvertime += $overtimeHours;

            $rows[] = [
                'employee' => $emp,
                'standard_days' => $standardWorkDays,
                'present_days' => $presentDays,
                'late_count' => $lateCount,
                'late_minutes' => $lateMinutes,
                'early_count' => $earlyCount,
                'leave_days' => $leaveDays,
                'absent_days' => $absentDays,
                'overtime_hours' => $overtimeHours,
                'attendance_rate' => $attendanceRate,
            ];
        }

        return [
            'rows' => $rows,
            'standardWorkDays' => $standardWorkDays,
            'totalCompanyPresent' => $totalCompanyPresent,
            'totalCompanyLate' => $totalCompanyLate,
            'totalCompanyOvertime' => $totalCompanyOvertime,
            'totalEmployees' => count($employees),
        ];
    }
}

