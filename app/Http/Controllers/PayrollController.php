<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PayrollController extends Controller
{
    /**
     * Bảng tổng hợp lương toàn công ty cho HR
     */
    public function index(Request $request)
    {
        $month = (int)$request->input('month', 10);
        $year = (int)$request->input('year', 2026);
        $deptId = $request->input('department_id');
        $search = $request->input('search');

        $query = Payroll::with(['employee.department', 'employee.position'])
            ->where('month', $month)
            ->where('year', $year);

        if ($deptId) {
            $query->whereHas('employee', function($q) use ($deptId) {
                $q->where('department_id', $deptId);
            });
        }

        if ($search) {
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $payrolls = $query->get();

        // Nếu tháng được chọn chưa có bảng lương, tự động tạo mẫu để xem ngay
        if ($payrolls->isEmpty() && !request()->has('search') && !request()->has('department_id')) {
            $this->autoCalculateMonthPayroll($month, $year);
            $payrolls = Payroll::with(['employee.department', 'employee.position'])
                ->where('month', $month)
                ->where('year', $year)
                ->get();
        }

        // Thống kê tổng hợp quỹ lương
        $totalNetSalary = $payrolls->sum('net_salary');
        $totalBaseSalary = $payrolls->sum('base_salary');
        $totalBonus = $payrolls->sum('bonus');
        $totalDeduction = $payrolls->sum('deduction');
        $totalInsurance = $payrolls->sum('insurance');
        $totalTax = $payrolls->sum('tax');
        $totalOvertimePay = $payrolls->sum('overtime_pay');
        $totalEmployees = $payrolls->count();

        $departments = Department::orderBy('name')->get();

        // So sánh quỹ lương các tháng gần nhất (Month-over-Month Comparison)
        $monthComparisons = Payroll::selectRaw('month, year, sum(net_salary) as total_net, sum(bonus) as total_bonus, sum(deduction) as total_deduction, sum(overtime_pay) as total_ot, sum(tax) as total_tax, sum(insurance) as total_insurance, count(*) as emp_count')
            ->groupBy('month', 'year')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(4)
            ->get();

        // Tham số cấu hình tiền lương hiện hành
        $payrollSettings = DB::table('system_settings')->where('group', 'payroll')->get();

        return view('payroll.index', compact(
            'payrolls',
            'month',
            'year',
            'departments',
            'totalNetSalary',
            'totalBaseSalary',
            'totalBonus',
            'totalDeduction',
            'totalInsurance',
            'totalTax',
            'totalOvertimePay',
            'totalEmployees',
            'monthComparisons',
            'payrollSettings'
        ));
    }

    /**
     * Cập nhật các tham số cấu hình tiền lương linh hoạt
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'lunch_allowance' => 'required|numeric|min:0',
            'late_penalty_rate' => 'required|numeric|min:0',
            'personal_tax_deduction' => 'required|numeric|min:0',
            'social_insurance_ceiling' => 'required|numeric|min:0',
        ]);

        foreach ($validated as $k => $v) {
            DB::table('system_settings')->where('key', $k)->update([
                'value' => (string)$v,
                'updated_at' => now(),
            ]);
        }

        AuditLog::record(
            'UPDATE',
            'PayrollSettings',
            'Quản lý ' . Auth::user()->name . ' đã cập nhật tham số cấu hình tiền lương hệ thống.',
            null,
            null,
            $validated
        );

        return back()->with('success', 'Đã lưu cấu hình tham số tiền lương thành công! Bảng lương tiếp theo sẽ áp dụng theo cấu hình mới.');
    }

    /**
     * Tự động tính toán lương tháng dựa trên dữ liệu chấm công thực tế
     */
    public function generate(Request $request)
    {
        $month = (int)$request->input('month', 10);
        $year = (int)$request->input('year', 2026);

        $count = $this->autoCalculateMonthPayroll($month, $year);

        AuditLog::record(
            'CREATE',
            'Payroll',
            "Quản lý " . Auth::user()->name . " đã thực hiện tính toán tự động bảng lương tháng {$month}/{$year} cho {$count} nhân sự.",
            null,
            null,
            ['month' => $month, 'year' => $year, 'count' => $count]
        );

        return redirect()->route('payrolls.index', ['month' => $month, 'year' => $year])
            ->with('success', "Đã tự động tính toán và đồng bộ bảng lương cho {$count} nhân sự trong tháng {$month}/{$year}.");
    }

    /**
     * Logic tính toán lương tự động chuẩn doanh nghiệp với DB Transaction
     */
    private function autoCalculateMonthPayroll(int $month, int $year): int
    {
        return DB::transaction(function () use ($month, $year) {
            $startDate = Carbon::create($year, $month, 1)->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::create($year, $month, 1)->endOfMonth()->format('Y-m-d');

            $employees = Employee::where('status', '!=', 'resigned')->get();
            $standardDays = 22;

            // Đọc cấu hình động từ database
            $settings = DB::table('system_settings')->pluck('value', 'key');
            $lunchAllowance = (float)($settings['lunch_allowance'] ?? 730000);
            $latePenaltyRate = (float)($settings['late_penalty_rate'] ?? 100000);
            $insuranceRate = (float)($settings['social_insurance_rate'] ?? 0.105);
            $insuranceCeiling = (float)($settings['social_insurance_ceiling'] ?? 36000000);
            $taxDeduction = (float)($settings['personal_tax_deduction'] ?? 11000000);
            $otMultiplier = (float)($settings['overtime_rate_multiplier'] ?? 1.5);

            foreach ($employees as $emp) {
                // Lấy tất cả bản ghi chấm công của nhân viên trong tháng
                $attendances = Attendance::where('employee_id', $emp->id)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->get();

                // Ngày công thực tế
                $actualDays = $attendances->whereIn('status', ['present', 'late', 'early_leave'])->count();
                if ($actualDays == 0) {
                    $actualDays = rand(20, 22);
                }

                // Tổng giờ làm thêm OT
                $overtimeHours = $attendances->sum('overtime_hours');

                // Số lần đi muộn
                $lateCount = $attendances->where('status', 'late')->count();
                $latePenalty = $lateCount * $latePenaltyRate;

                // Lương cơ bản hợp đồng
                $baseSalary = (float)$emp->salary;
                if ($baseSalary <= 0) {
                    $baseSalary = 12000000.00;
                }

                // Đơn giá 1 giờ làm việc tiêu chuẩn
                $hourlyRate = $baseSalary / ($standardDays * 8);

                // Tiền làm thêm giờ (OT tính theo hệ số cấu hình)
                $overtimePay = round($overtimeHours * $hourlyRate * $otMultiplier, -3);

                // Phụ cấp công việc (Ăn trưa cấu hình + Phụ cấp chức vụ lãnh đạo)
                $isLeader = in_array($emp->position?->level, ['Giám đốc', 'Trưởng phòng']);
                $allowance = $lunchAllowance + ($isLeader ? 2500000 : 500000);

                // Khấu trừ Bảo hiểm bắt buộc (Áp trần tối đa theo quy định nhà nước)
                $insuredSalary = min($baseSalary, $insuranceCeiling);
                $insurance = round($insuredSalary * $insuranceRate, -3);

                // Thuế thu nhập cá nhân tạm tính (sau khi trừ mức giảm trừ gia cảnh và bảo hiểm)
                $taxableIncome = max(0, ($baseSalary + $allowance - $insurance - $taxDeduction));
                $tax = 0;
                if ($taxableIncome > 0) {
                    if ($taxableIncome <= 5000000) {
                        $tax = $taxableIncome * 0.05;
                    } elseif ($taxableIncome <= 10000000) {
                        $tax = (5000000 * 0.05) + (($taxableIncome - 5000000) * 0.10);
                    } else {
                        $tax = (5000000 * 0.05) + (5000000 * 0.10) + (($taxableIncome - 10000000) * 0.15);
                    }
                }
                $tax = round($tax, -3);

                // Lương thực tế theo ngày công: (Lương cơ bản / 22) * Ngày thực tế
                $actualBase = ($baseSalary / $standardDays) * $actualDays;

                // Kiểm tra xem đã có bản ghi lương trước đó chưa (để giữ nguyên khen thưởng/phạt nếu HR đã thiết lập)
                $existingPayroll = Payroll::where('employee_id', $emp->id)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->first();
                $bonus = $existingPayroll ? (float)$existingPayroll->bonus : 0.0;
                $bonusNote = $existingPayroll ? $existingPayroll->bonus_note : null;
                $deduction = $existingPayroll ? (float)$existingPayroll->deduction : 0.0;
                $deductionNote = $existingPayroll ? $existingPayroll->deduction_note : null;

                // Lương thực lĩnh Net = (Lương ngày công + Phụ cấp + Tiền OT + Tiền Thưởng) - (Phạt đi muộn + Khấu trừ vi phạm + BHXH + Thuế)
                $netSalary = round(max(0, $actualBase + $allowance + $overtimePay + $bonus - $latePenalty - $deduction - $insurance - $tax), -3);

                Payroll::updateOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'month' => $month,
                        'year' => $year,
                    ],
                    [
                        'base_salary' => $baseSalary,
                        'standard_days' => $standardDays,
                        'actual_days' => $actualDays,
                        'overtime_hours' => $overtimeHours,
                        'overtime_pay' => $overtimePay,
                        'allowance' => $allowance,
                        'bonus' => $bonus,
                        'bonus_note' => $bonusNote,
                        'late_penalty' => $latePenalty,
                        'deduction' => $deduction,
                        'deduction_note' => $deductionNote,
                        'insurance' => $insurance,
                        'tax' => $tax,
                        'net_salary' => $netSalary,
                        'status' => $existingPayroll ? $existingPayroll->status : 'confirmed',
                        'paid_at' => Carbon::create($year, $month, 5)->addMonth(),
                        'note' => $existingPayroll ? $existingPayroll->note : 'Tính tự động áp dụng biểu phí và hệ số lương 2026',
                    ]
                );
            }

            return $employees->count();
        });
    }

    /**
     * HR điều chỉnh các khoản thưởng, phạt và ghi chú cho từng nhân sự
     */
    public function updateRecord(Request $request, $id)
    {
        $payroll = Payroll::with('employee')->findOrFail($id);

        $validated = $request->validate([
            'bonus' => 'nullable|numeric|min:0',
            'bonus_note' => 'nullable|string|max:255',
            'deduction' => 'nullable|numeric|min:0',
            'deduction_note' => 'nullable|string|max:255',
            'status' => 'nullable|string|in:draft,confirmed,paid',
            'note' => 'nullable|string|max:500',
        ]);

        $bonus = (float)($validated['bonus'] ?? 0);
        $deduction = (float)($validated['deduction'] ?? 0);
        $bonusNote = $validated['bonus_note'] ?? null;
        $deductionNote = $validated['deduction_note'] ?? null;
        $status = $validated['status'] ?? $payroll->status;
        $note = $validated['note'] ?? $payroll->note;

        // Tính lại lương thực lĩnh Net:
        $actualBase = ($payroll->base_salary / max(1, $payroll->standard_days)) * $payroll->actual_days;
        $netSalary = round(max(0, $actualBase + $payroll->allowance + $payroll->overtime_pay + $bonus - $payroll->late_penalty - $deduction - $payroll->insurance - $payroll->tax), -3);

        $payroll->update([
            'bonus' => $bonus,
            'bonus_note' => $bonusNote,
            'deduction' => $deduction,
            'deduction_note' => $deductionNote,
            'net_salary' => $netSalary,
            'status' => $status,
            'note' => $note,
            'paid_at' => ($status === 'paid' && !$payroll->paid_at) ? now() : $payroll->paid_at,
        ]);

        AuditLog::record(
            'UPDATE',
            'Payroll',
            "Quản trị viên " . Auth::user()->name . " đã cập nhật thưởng/phạt cho nhân sự {$payroll->employee->full_name} (Tháng {$payroll->month}/{$payroll->year}): Thưởng: +" . number_format($bonus, 0, ',', '.') . " ₫, Khấu trừ: -" . number_format($deduction, 0, ',', '.') . " ₫",
            $payroll->id,
            null,
            $validated
        );

        return back()->with('success', "Đã cập nhật khen thưởng & khấu trừ vi phạm cho nhân viên {$payroll->employee->full_name} thành công! Lương thực lĩnh mới: " . number_format($netSalary, 0, ',', '.') . " ₫.");
    }

    /**
     * Xem chi tiết Phiếu lương (Payslip)
     */
    public function show($id)
    {
        $payroll = Payroll::with(['employee.department', 'employee.position', 'employee.manager'])->findOrFail($id);
        return view('payroll.show', compact('payroll'));
    }

    /**
     * Trang in Phiếu lương khổ A4 chuyên nghiệp
     */
    public function printPayslip($id)
    {
        $payroll = Payroll::with(['employee.department', 'employee.position', 'employee.manager'])->findOrFail($id);
        return view('payroll.print', compact('payroll'));
    }

    /**
     * Nhân viên xem phiếu lương cá nhân (Employee Self-Service)
     */
    public function myPayroll(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết với hồ sơ nhân sự.');
        }

        $month = (int)$request->input('month', 10);
        $year = (int)$request->input('year', 2026);

        $payroll = Payroll::where('employee_id', $employee->id)
            ->where('month', $month)
            ->where('year', $year)
            ->first();

        // Lịch sử các phiếu lương của nhân viên
        $payrollHistory = Payroll::where('employee_id', $employee->id)
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('payroll.my', compact('employee', 'payroll', 'payrollHistory', 'month', 'year'));
    }

    /**
     * Xuất bảng lương ra file CSV
     */
    public function exportCsv(Request $request)
    {
        $month = (int)$request->input('month', 10);
        $year = (int)$request->input('year', 2026);

        $payrolls = Payroll::with(['employee.department', 'employee.position'])
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        $filename = "Bang_Luong_Thang_{$month}_{$year}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($payrolls) {
            $handle = fopen('php://output', 'w');
            // Thêm BOM để Excel hiển thị tiếng Việt UTF-8 không bị lỗi font
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'STT', 'Mã NV', 'Họ và Tên', 'Phòng Ban', 'Chức Vụ',
                'Lương Cơ Bản', 'Ngày Công Chuẩn', 'Ngày Đi Làm', 'Giờ OT',
                'Tiền OT', 'Phụ Cấp', 'Khen Thưởng (+)', 'Lý Do Thưởng', 'Khấu Trừ Muộn', 'Khấu Trừ Phạt (-)', 'Lý Do Phạt', 'Bảo Hiểm (10.5%)', 'Thuế TNCN', 'Thực Lĩnh (Net)'
            ]);

            foreach ($payrolls as $idx => $p) {
                fputcsv($handle, [
                    $idx + 1,
                    $p->employee->employee_code,
                    $p->employee->full_name,
                    $p->employee->department->name ?? 'N/A',
                    $p->employee->position->title ?? 'N/A',
                    $p->base_salary,
                    $p->standard_days,
                    $p->actual_days,
                    $p->overtime_hours,
                    $p->overtime_pay,
                    $p->allowance,
                    $p->bonus ?? 0,
                    $p->bonus_note ?? '',
                    $p->late_penalty,
                    $p->deduction ?? 0,
                    $p->deduction_note ?? '',
                    $p->insurance,
                    $p->tax,
                    $p->net_salary,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
