<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use App\Support\ExcelExporter;

class ReportController extends Controller
{
    public function attendance(Request $request)
    {
        $now = Carbon::now();
        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);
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

    public function exportAttendanceCsv(Request $request)
    {
        $now = Carbon::now();
        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);
        $deptId = $request->input('department_id');

        $reportData = $this->generateAttendanceData($year, $month, $deptId);
        $rawRows = $reportData['rows'];

        $columns = [
            ['label' => 'STT', 'align' => 'center', 'width' => 45],
            ['label' => 'Mã NV', 'align' => 'center', 'width' => 95, 'type' => 'text'],
            ['label' => 'Họ và Tên', 'align' => 'left', 'width' => 190],
            ['label' => 'Phòng Ban', 'align' => 'left', 'width' => 165],
            ['label' => 'Chức Vụ', 'align' => 'left', 'width' => 165],
            ['label' => 'Công Chuẩn', 'align' => 'center', 'width' => 95],
            ['label' => 'Công Thực Tế', 'align' => 'center', 'width' => 105],
            ['label' => 'Đi Muộn (Lần)', 'align' => 'center', 'width' => 105],
            ['label' => 'Tổng Phút Trễ', 'align' => 'center', 'width' => 105],
            ['label' => 'Về Sớm (Lần)', 'align' => 'center', 'width' => 105],
            ['label' => 'Nghỉ Phép', 'align' => 'center', 'width' => 90],
            ['label' => 'Vắng Không Lương', 'align' => 'center', 'width' => 120],
            ['label' => 'Giờ OT', 'align' => 'center', 'width' => 85],
            ['label' => 'Chuyên Cần (%)', 'align' => 'center', 'width' => 115],
        ];

        $rows = [];
        foreach ($rawRows as $idx => $r) {
            $rows[] = [
                $idx + 1,
                $r['employee']->employee_code,
                $r['employee']->full_name,
                $r['employee']->department?->name ?? '',
                $r['employee']->position?->title ?? '',
                $r['standard_days'],
                $r['present_days'],
                $r['late_count'],
                $r['late_minutes'],
                $r['early_count'],
                $r['leave_days'],
                $r['absent_days'],
                $r['overtime_hours'],
                $r['attendance_rate'] . '%',
            ];
        }

        $summaryRow = array_fill(0, count($columns), '');
        $summaryRow[2] = 'Tổng cộng: ' . count($rows) . ' nhân sự';
        $summaryRow[6] = $reportData['totalCompanyPresent'];
        $summaryRow[7] = $reportData['totalCompanyLate'];
        $summaryRow[12] = $reportData['totalCompanyOvertime'];

        return ExcelExporter::download(
            "bao_cao_cham_cong_T{$month}_{$year}",
            "BÁO CÁO TỔNG HỢP CHẤM CÔNG THÁNG {$month}/{$year}",
            'Công chuẩn: ' . $reportData['standardWorkDays'] . ' ngày • Ngày xuất: ' . date('d/m/Y H:i'),
            $columns,
            $rows,
            $summaryRow
        );
    }

    public function printAttendance(Request $request)
    {
        $now = Carbon::now();
        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);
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

    public function hrStats()
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'active')->count();
        $probationEmployees = Employee::where('status', 'probation')->count();
        $maleCount = Employee::where('gender', 'Nam')->count();
        $femaleCount = Employee::where('gender', 'Nữ')->count();

        $contractStats = Employee::select('contract_type', \DB::raw('count(*) as total'))
            ->groupBy('contract_type')
            ->get();

        $deptStats = Department::withCount('employees')->get();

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

    private function generateAttendanceData(int $year, int $month, $deptId = null): array
    {
        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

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

            $leaveDays = $attendances->where('status', 'leave')->count();

            if ($emp->is_attendance_exempt) {
                $presentDays = max(0, $standardWorkDays - $leaveDays);
                $lateCount = 0;
                $lateMinutes = 0;
                $earlyCount = 0;
                $absentDays = 0;
                $overtimeHours = 0;
                $attendanceRate = 100.0;
            } else {
                $presentDays = $attendances->whereIn('status', ['present', 'late', 'early_leave', 'late_and_early'])->count();
                $lateCount = $attendances->whereIn('status', ['late', 'late_and_early'])->count();
                $lateMinutes = $attendances->sum('late_minutes');
                $earlyCount = $attendances->whereIn('status', ['early_leave', 'late_and_early'])->count();
                $absentDays = $attendances->where('status', 'absent')->count();
                $overtimeHours = $attendances->sum('overtime_hours');

                $attendanceRate = ($standardWorkDays > 0)
                    ? round((($presentDays + $leaveDays) / $standardWorkDays) * 100, 1)
                    : 100;

                if ($attendanceRate > 100) {
                    $attendanceRate = 100;
                }
            }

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
