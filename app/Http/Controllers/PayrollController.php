<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\AuditLog;
use App\Models\SystemSetting;
use App\Support\ExcelExporter;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now();
        $month = (int) $request->input('month', $now->month);
        $year = (int) $request->input('year', $now->year);
        $deptId = $request->input('department_id');
        $statusFilter = $request->input('status');
        $search = $request->input('search');

        $query = Payroll::with(['employee.department', 'employee.position'])
            ->where('month', $month)
            ->where('year', $year);

        if ($deptId) {
            $query->whereHas('employee', function ($q) use ($deptId) {
                $q->where('department_id', $deptId);
            });
        }

        if ($statusFilter && in_array($statusFilter, ['draft', 'confirmed', 'paid'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $payrolls = $query->orderBy('employee_id')->get();

        $periodStats = Payroll::where('month', $month)->where('year', $year)->get(['status']);
        $periodTotalCount = $periodStats->count();
        $periodDraftCount = $periodStats->where('status', 'draft')->count();
        $periodConfirmedCount = $periodStats->where('status', 'confirmed')->count();
        $periodPaidCount = $periodStats->where('status', 'paid')->count();
        $isPeriodLocked = $periodTotalCount > 0 && $periodPaidCount === $periodTotalCount;

        $totalNetSalary = $payrolls->sum('net_salary');
        $totalBaseSalary = $payrolls->sum('base_salary');
        $totalBonus = $payrolls->sum('bonus');
        $totalDeduction = $payrolls->sum('deduction');
        $totalInsurance = $payrolls->sum('insurance');
        $totalTax = $payrolls->sum('tax');
        $totalOvertimePay = $payrolls->sum('overtime_pay');
        $totalEmployees = $payrolls->count();

        $departments = Department::orderBy('name')->get();

        $monthComparisons = Payroll::selectRaw("
                month,
                year,
                sum(net_salary) as total_net,
                sum(bonus) as total_bonus,
                sum(deduction) as total_deduction,
                sum(overtime_pay) as total_ot,
                sum(tax) as total_tax,
                sum(insurance) as total_insurance,
                count(*) as emp_count,
                sum(case when status = 'paid' then 1 else 0 end) as paid_count,
                sum(case when status = 'confirmed' then 1 else 0 end) as confirmed_count,
                sum(case when status = 'draft' then 1 else 0 end) as draft_count
            ")
            ->groupBy('month', 'year')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(6)
            ->get();

        $payrollSettings = DB::table('system_settings')->where('group', 'payroll')->get();
        $payrollConfig = SystemSetting::payrollConfig();
        $standardDaysPreview = Payroll::calculateStandardWorkDays($month, $year);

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
            'payrollSettings',
            'payrollConfig',
            'standardDaysPreview',
            'periodTotalCount',
            'periodDraftCount',
            'periodConfirmedCount',
            'periodPaidCount',
            'isPeriodLocked'
        ));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'lunch_allowance' => 'required|numeric|min:0',
            'late_penalty_rate' => 'required|numeric|min:0',
            'personal_tax_deduction' => 'required|numeric|min:0',
            'dependent_tax_deduction' => 'required|numeric|min:0',
            'social_insurance_ceiling' => 'required|numeric|min:0',
        ]);

        $labels = [
            'lunch_allowance' => 'Mức phụ cấp ăn trưa hàng tháng (VNĐ)',
            'late_penalty_rate' => 'Mức khấu trừ mỗi lần đi muộn (VNĐ/lần)',
            'personal_tax_deduction' => 'Mức giảm trừ gia cảnh bản thân khi tính thuế TNCN (VNĐ)',
            'dependent_tax_deduction' => 'Mức giảm trừ gia cảnh mỗi người phụ thuộc (VNĐ/người/tháng)',
            'social_insurance_ceiling' => 'Mức lương tối đa trích đóng bảo hiểm bắt buộc (VNĐ)',
        ];

        $now = now();
        foreach ($validated as $k => $v) {
            DB::table('system_settings')->updateOrInsert(
                ['key' => $k],
                [
                    'value' => (string) ((int) round((float) $v)),
                    'label' => $labels[$k] ?? $k,
                    'group' => 'payroll',
                    'type' => 'number',
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }

        AuditLog::record(
            'UPDATE',
            'PayrollSettings',
            'Quản lý ' . Auth::user()->name . ' đã cập nhật tham số cấu hình tiền lương hệ thống.',
            null,
            null,
            $validated
        );

        return back()->with('success', 'Đã lưu cấu hình tham số tiền lương thành công! Kỳ lương chưa khóa sổ khi tính lại sẽ áp dụng tham số mới.');
    }

    public function generate(Request $request)
    {
        $now = Carbon::now();
        $validatedPeriod = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2020|max:2035',
        ], [
            'month.min' => 'Tháng tính lương phải từ 1 đến 12.',
            'month.max' => 'Tháng tính lương phải từ 1 đến 12.',
            'year.min' => 'Năm tính lương không hợp lệ.',
            'year.max' => 'Năm tính lương không hợp lệ.',
        ]);

        $month = (int) ($validatedPeriod['month'] ?? $now->month);
        $year = (int) ($validatedPeriod['year'] ?? $now->year);

        $existing = Payroll::where('month', $month)->where('year', $year)->get(['status']);
        if ($existing->isNotEmpty() && $existing->every(fn ($p) => $p->status === 'paid')) {
            return redirect()->route('payrolls.index', ['month' => $month, 'year' => $year])
                ->with('warning', "Bảng lương Tháng {$month}/{$year} đã được chuyển khoản và khóa sổ, không thể tính lại.");
        }

        $result = $this->autoCalculateMonthPayroll($month, $year);

        AuditLog::record(
            'CREATE',
            'Payroll',
            'Quản lý ' . Auth::user()->name . " đã tính toán bảng lương Tháng {$month}/{$year} cho {$result['processed']} nhân sự (bỏ qua {$result['skipped_paid']} phiếu đã chi trả).",
            null,
            null,
            ['month' => $month, 'year' => $year, 'processed' => $result['processed'], 'skipped_paid' => $result['skipped_paid']]
        );

        $msg = "Đã tính toán và đồng bộ bảng lương nháp Tháng {$month}/{$year} cho {$result['processed']} nhân sự theo đúng dữ liệu chấm công thực tế.";
        if ($result['skipped_paid'] > 0) {
            $msg .= " ({$result['skipped_paid']} phiếu đã chuyển khoản được giữ nguyên.)";
        }

        return redirect()->route('payrolls.index', ['month' => $month, 'year' => $year])
            ->with('success', $msg);
    }

    public function confirmPeriod(Request $request)
    {
        $month = (int) $request->input('month');
        $year = (int) $request->input('year');

        $updated = Payroll::where('month', $month)
            ->where('year', $year)
            ->where('status', 'draft')
            ->update([
                'status' => 'confirmed',
                'updated_at' => now(),
            ]);

        if ($updated === 0) {
            return back()->with('warning', "Không có phiếu lương nháp nào trong Tháng {$month}/{$year} để chốt.");
        }

        AuditLog::record(
            'APPROVE',
            'Payroll',
            'Quản lý ' . Auth::user()->name . " đã chốt kỳ bảng lương Tháng {$month}/{$year} ({$updated} phiếu chuyển sang Đã chốt lương).",
            null,
            null,
            ['month' => $month, 'year' => $year, 'confirmed_count' => $updated]
        );

        return redirect()->route('payrolls.index', ['month' => $month, 'year' => $year])
            ->with('success', "Đã chốt bảng lương Tháng {$month}/{$year} cho {$updated} nhân sự. Nhân viên hiện đã có thể xem phiếu lương của mình.");
    }

    public function markPaidPeriod(Request $request)
    {
        $month = (int) $request->input('month');
        $year = (int) $request->input('year');

        $hasDraft = Payroll::where('month', $month)
            ->where('year', $year)
            ->where('status', 'draft')
            ->exists();

        if ($hasDraft) {
            return back()->with('error', "Vẫn còn phiếu lương ở trạng thái Bản nháp trong Tháng {$month}/{$year}. Vui lòng chốt toàn bộ bảng lương trước khi xác nhận chi trả.");
        }

        $updated = Payroll::where('month', $month)
            ->where('year', $year)
            ->where('status', 'confirmed')
            ->update([
                'status' => 'paid',
                'paid_at' => now(),
                'updated_at' => now(),
            ]);

        if ($updated === 0) {
            return back()->with('warning', "Không có phiếu lương nào ở trạng thái Đã chốt trong Tháng {$month}/{$year} để xác nhận chuyển khoản.");
        }

        AuditLog::record(
            'APPROVE',
            'Payroll',
            'Quản lý ' . Auth::user()->name . " đã xác nhận chi trả và khóa sổ bảng lương Tháng {$month}/{$year} ({$updated} nhân sự).",
            null,
            null,
            ['month' => $month, 'year' => $year, 'paid_count' => $updated]
        );

        return redirect()->route('payrolls.index', ['month' => $month, 'year' => $year])
            ->with('success', "Đã xác nhận chuyển khoản và khóa sổ kỳ lương Tháng {$month}/{$year} ({$updated} phiếu lương).");
    }

    private function autoCalculateMonthPayroll(int $month, int $year): array
    {
        return DB::transaction(function () use ($month, $year) {
            $startCarbon = Carbon::create($year, $month, 1)->startOfMonth();
            $endCarbon = $startCarbon->copy()->endOfMonth();
            $startDate = $startCarbon->format('Y-m-d');
            $endDate = $endCarbon->format('Y-m-d');

            $employees = Employee::with('position')
                ->where('status', '!=', 'resigned')
                ->whereDate('join_date', '<=', $endDate)
                ->get();
            $standardDays = Payroll::calculateStandardWorkDays($month, $year);

            $config = SystemSetting::payrollConfig();
            $lunchAllowance = $config['lunch_allowance'];
            $latePenaltyRate = $config['late_penalty_rate'];
            $insuranceRate = $config['social_insurance_rate'];
            $insuranceCeiling = $config['social_insurance_ceiling'];
            $otMultiplier = $config['overtime_rate_multiplier'];

            $approvedLeaves = LeaveRequest::where('status', 'approved')
                ->whereDate('start_date', '<=', $endDate)
                ->whereDate('end_date', '>=', $startDate)
                ->get()
                ->groupBy('employee_id');

            $processed = 0;
            $skippedPaid = 0;

            foreach ($employees as $emp) {
                $existingPayroll = Payroll::where('employee_id', $emp->id)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->first();

                if ($existingPayroll && $existingPayroll->isPaid()) {
                    $skippedPaid++;
                    continue;
                }

                $empLeaves = $approvedLeaves->get($emp->id, collect());
                $unpaidLeaveDates = [];
                $paidLeaveDates = [];

                foreach ($empLeaves as $lv) {
                    $from = $lv->start_date->greaterThan($startCarbon) ? $lv->start_date->copy() : $startCarbon->copy();
                    $to = $lv->end_date->lessThan($endCarbon) ? $lv->end_date->copy() : $endCarbon->copy();
                    for ($d = $from; $d->lte($to); $d->addDay()) {
                        if ($d->isWeekend()) {
                            continue;
                        }
                        $dKey = $d->format('Y-m-d');
                        if ($lv->leave_type === 'unpaid') {
                            $unpaidLeaveDates[$dKey] = true;
                        } else {
                            $paidLeaveDates[$dKey] = true;
                        }
                    }
                }

                $attendances = Attendance::where('employee_id', $emp->id)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->get();

                if ($emp->is_attendance_exempt) {
                    $actualDays = max(0, $standardDays - count($unpaidLeaveDates));
                    $overtimeHours = 0.0;
                    $latePenalty = 0.0;
                } else {
                    $paidDates = $paidLeaveDates;
                    foreach ($attendances as $att) {
                        $dKey = $att->date->format('Y-m-d');
                        if (in_array($att->status, ['present', 'late', 'early_leave', 'late_and_early', 'holiday'], true)) {
                            $paidDates[$dKey] = true;
                        } elseif ($att->status === 'leave' && !isset($unpaidLeaveDates[$dKey])) {
                            $paidDates[$dKey] = true;
                        }
                    }

                    $actualDays = min($standardDays, count($paidDates));
                    $overtimeHours = (float) $attendances->sum('overtime_hours');
                    $lateCount = $attendances->whereIn('status', ['late', 'late_and_early'])->count();
                    $latePenalty = $lateCount * $latePenaltyRate;
                }

                $unpaidAbsentDays = max(0, $standardDays - $actualDays);

                $baseSalary = (float) $emp->salary;
                if ($baseSalary <= 0) {
                    $baseSalary = 12000000.00;
                }

                $actualBase = ($baseSalary / $standardDays) * $actualDays;
                $hourlyRate = $baseSalary / ($standardDays * 8);
                $overtimePay = round($overtimeHours * $hourlyRate * $otMultiplier, -3);

                $isLeader = in_array($emp->position?->level, ['Giám đốc', 'Trưởng phòng'], true);
                $fullPositionAllowance = $isLeader ? 2500000.0 : 500000.0;

                if ($actualDays <= 0) {
                    $proratedLunch = 0.0;
                    $allowance = 0.0;
                } else {
                    $ratio = min(1.0, $actualDays / $standardDays);
                    $proratedLunch = round($lunchAllowance * $ratio, -3);
                    $proratedPosition = round($fullPositionAllowance * $ratio, -3);
                    $allowance = $proratedLunch + $proratedPosition;
                }

                if ($unpaidAbsentDays >= 14) {
                    $insurance = 0.0;
                } else {
                    $insuredSalary = min($baseSalary, $insuranceCeiling);
                    $insurance = round($insuredSalary * $insuranceRate, -3);
                }

                $bonus = $existingPayroll ? (float) $existingPayroll->bonus : 0.0;
                $bonusNote = $existingPayroll ? $existingPayroll->bonus_note : null;
                $deduction = $existingPayroll ? (float) $existingPayroll->deduction : 0.0;
                $deductionNote = $existingPayroll ? $existingPayroll->deduction_note : null;

                $tax = $this->calculateEmployeeTax(
                    $emp,
                    $actualBase,
                    $allowance,
                    $proratedLunch,
                    $overtimePay,
                    $bonus,
                    $insurance,
                    $config
                );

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
                        'status' => $existingPayroll ? $existingPayroll->status : 'draft',
                        'paid_at' => $existingPayroll ? $existingPayroll->paid_at : null,
                        'note' => $existingPayroll
                            ? $existingPayroll->note
                            : ($emp->is_attendance_exempt
                                ? 'Chế độ miễn chấm công cấp Lãnh đạo — tính đủ công chuẩn'
                                : 'Tính tự động theo công thực tế và biểu thuế lũy tiến 7 bậc'),
                    ]
                );

                $processed++;
            }

            return ['processed' => $processed, 'skipped_paid' => $skippedPaid];
        });
    }

    private function calculateEmployeeTax(
        Employee $employee,
        float $actualBase,
        float $allowance,
        float $lunchPortion,
        float $overtimePay,
        float $bonus,
        float $insurance,
        array $config
    ): float {
        $exemptLunch = min($lunchPortion, 730000.0);
        $otMultiplier = max(1.0, (float) ($config['overtime_rate_multiplier'] ?? 1.5));
        $taxableOvertimePay = $overtimePay > 0 ? round($overtimePay / $otMultiplier) : 0.0;

        $assessableGross = $actualBase + max(0.0, $allowance - $exemptLunch) + $taxableOvertimePay + $bonus;
        $personalDeduction = (float) ($config['personal_tax_deduction'] ?? 11000000);
        $dependentDeduction = (float) ($config['dependent_tax_deduction'] ?? 4400000);
        $dependentsCount = max(0, (int) ($employee->dependents_count ?? 0));

        $taxableIncome = max(0.0, $assessableGross - $insurance - $personalDeduction - ($dependentsCount * $dependentDeduction));

        return Payroll::calculatePersonalIncomeTax($taxableIncome);
    }

    public function updateRecord(Request $request, $id)
    {
        $payroll = Payroll::with('employee.position')->findOrFail($id);
        $user = Auth::user();

        if (!$user->canAdjustPayroll($payroll->employee)) {
            $isSelf = $user->employee && (int) $user->employee->id === (int) $payroll->employee_id;
            abort(403, $isSelf
                ? 'Bạn không thể tự điều chỉnh thưởng hoặc khấu trừ trên phiếu lương của chính mình.'
                : 'Không có quyền điều chỉnh thưởng/phạt đối với phiếu lương của Ban Giám đốc.');
        }

        if ($payroll->isPaid()) {
            abort(403, 'Phiếu lương này đã chuyển khoản và khóa sổ, không thể chỉnh sửa.');
        }

        $validated = $request->validate([
            'bonus' => 'nullable|numeric|min:0|max:500000000',
            'bonus_note' => 'nullable|string|max:255',
            'deduction' => 'nullable|numeric|min:0|max:500000000',
            'deduction_note' => 'nullable|string|max:255',
            'status' => 'nullable|string|in:draft,confirmed,paid',
            'note' => 'nullable|string|max:500',
        ], [
            'bonus.numeric' => 'Tiền thưởng phải là chữ số.',
            'bonus.min' => 'Tiền thưởng không được âm.',
            'bonus.max' => 'Tiền thưởng vượt quá giới hạn cho phép.',
            'deduction.numeric' => 'Khoản khấu trừ phải là chữ số.',
            'deduction.min' => 'Khoản khấu trừ không được âm.',
            'deduction.max' => 'Khoản khấu trừ vượt quá giới hạn cho phép.',
        ]);

        $bonus = (float) ($validated['bonus'] ?? 0);
        $deduction = (float) ($validated['deduction'] ?? 0);
        $bonusNote = $validated['bonus_note'] ?? null;
        $deductionNote = $validated['deduction_note'] ?? null;
        $status = $validated['status'] ?? $payroll->status;
        $note = $validated['note'] ?? $payroll->note;

        $config = SystemSetting::payrollConfig();
        $actualBase = ((float) $payroll->base_salary / max(1, (int) $payroll->standard_days)) * (float) $payroll->actual_days;
        $ratio = (float) $payroll->actual_days > 0
            ? min(1.0, (float) $payroll->actual_days / max(1, (int) $payroll->standard_days))
            : 0.0;
        $lunchPortion = min((float) $payroll->allowance, round($config['lunch_allowance'] * $ratio, -3));

        $tax = $this->calculateEmployeeTax(
            $payroll->employee,
            $actualBase,
            (float) $payroll->allowance,
            $lunchPortion,
            (float) $payroll->overtime_pay,
            $bonus,
            (float) $payroll->insurance,
            $config
        );

        $netSalary = round(max(0, $actualBase + (float) $payroll->allowance + (float) $payroll->overtime_pay + $bonus - (float) $payroll->late_penalty - $deduction - (float) $payroll->insurance - $tax), -3);

        $payroll->update([
            'bonus' => $bonus,
            'bonus_note' => $bonusNote,
            'deduction' => $deduction,
            'deduction_note' => $deductionNote,
            'tax' => $tax,
            'net_salary' => $netSalary,
            'status' => $status,
            'note' => $note,
            'paid_at' => ($status === 'paid' && !$payroll->paid_at) ? now() : $payroll->paid_at,
        ]);

        AuditLog::record(
            'UPDATE',
            'Payroll',
            'Quản trị viên ' . Auth::user()->name . " đã cập nhật thưởng/phạt cho nhân sự {$payroll->employee->full_name} (Tháng {$payroll->month}/{$payroll->year}): Thưởng: +" . number_format($bonus, 0, ',', '.') . ' ₫, Khấu trừ: -' . number_format($deduction, 0, ',', '.') . ' ₫, Thuế TNCN: ' . number_format($tax, 0, ',', '.') . ' ₫',
            $payroll->id,
            null,
            $validated
        );

        return back()->with('success', "Đã cập nhật khen thưởng, khấu trừ và tính lại thuế TNCN cho nhân viên {$payroll->employee->full_name}! Lương thực lĩnh mới: " . number_format($netSalary, 0, ',', '.') . ' ₫.');
    }

    public function show($id)
    {
        $payroll = Payroll::with(['employee.department', 'employee.position', 'employee.manager'])->findOrFail($id);
        $signers = $this->resolvePayslipSigners();
        return view('payroll.show', compact('payroll', 'signers'));
    }

    public function printPayslip($id)
    {
        $payroll = Payroll::with(['employee.department', 'employee.position', 'employee.manager'])->findOrFail($id);
        $user = Auth::user();

        if (!$user->isHr()) {
            if ((int) $payroll->employee_id !== (int) $user->employee?->id) {
                abort(403, 'Bạn không có quyền xem hoặc in phiếu lương của nhân sự khác.');
            }
            if ($payroll->status === 'draft') {
                abort(403, 'Phiếu lương đang ở trạng thái bản nháp chưa được phát hành.');
            }
        }

        $signers = $this->resolvePayslipSigners();
        return view('payroll.print', compact('payroll', 'signers'));
    }

    public function myPayroll(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết với hồ sơ nhân sự.');
        }

        $now = Carbon::now();
        $month = (int) $request->input('month', $now->month);
        $year = (int) $request->input('year', $now->year);

        $payroll = Payroll::where('employee_id', $employee->id)
            ->where('month', $month)
            ->where('year', $year)
            ->whereIn('status', ['confirmed', 'paid'])
            ->first();

        $payrollHistory = Payroll::where('employee_id', $employee->id)
            ->whereIn('status', ['confirmed', 'paid'])
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('payroll.my', compact('employee', 'payroll', 'payrollHistory', 'month', 'year'));
    }

    private function resolvePayslipSigners(): array
    {
        $hrLead = Employee::whereHas('department', fn ($q) => $q->where('code', 'HR'))
            ->whereHas('position', fn ($q) => $q->where('level', 'Trưởng phòng'))
            ->value('full_name');

        $chiefAccountant = Employee::whereHas('department', fn ($q) => $q->where('code', 'KT'))
            ->whereHas('position', fn ($q) => $q->where('level', 'Trưởng phòng'))
            ->value('full_name');

        return [
            'hr_lead' => $hrLead ?: 'Trưởng phòng Nhân sự',
            'chief_accountant' => $chiefAccountant ?: 'Kế toán trưởng',
        ];
    }

    public function exportCsv(Request $request)
    {
        $now = Carbon::now();
        $month = (int) $request->input('month', $now->month);
        $year = (int) $request->input('year', $now->year);

        $payrolls = Payroll::with(['employee.department', 'employee.position'])
            ->where('month', $month)
            ->where('year', $year)
            ->orderBy('employee_id')
            ->get();

        $columns = [
            ['label' => 'STT', 'align' => 'center', 'width' => 45],
            ['label' => 'Mã NV', 'align' => 'center', 'width' => 90, 'type' => 'text'],
            ['label' => 'Họ và Tên', 'align' => 'left', 'width' => 185],
            ['label' => 'Phòng Ban', 'align' => 'left', 'width' => 160],
            ['label' => 'Chức Vụ', 'align' => 'left', 'width' => 160],
            ['label' => 'Lương Cơ Bản', 'align' => 'right', 'width' => 130, 'type' => 'num'],
            ['label' => 'Công Chuẩn', 'align' => 'center', 'width' => 90],
            ['label' => 'Công Thực', 'align' => 'center', 'width' => 90],
            ['label' => 'Lương Theo Công', 'align' => 'right', 'width' => 135, 'type' => 'num'],
            ['label' => 'Giờ OT', 'align' => 'center', 'width' => 75],
            ['label' => 'Tiền OT', 'align' => 'right', 'width' => 115, 'type' => 'num'],
            ['label' => 'Phụ Cấp', 'align' => 'right', 'width' => 115, 'type' => 'num'],
            ['label' => 'Khen Thưởng (+)', 'align' => 'right', 'width' => 120, 'type' => 'num'],
            ['label' => 'Lý Do Thưởng', 'align' => 'left', 'width' => 170],
            ['label' => 'Phạt Đi Muộn', 'align' => 'right', 'width' => 115, 'type' => 'num'],
            ['label' => 'Khấu Trừ (-)', 'align' => 'right', 'width' => 115, 'type' => 'num'],
            ['label' => 'Lý Do Phạt', 'align' => 'left', 'width' => 160],
            ['label' => 'Bảo Hiểm (10.5%)', 'align' => 'right', 'width' => 125, 'type' => 'num'],
            ['label' => 'Thuế TNCN', 'align' => 'right', 'width' => 115, 'type' => 'num'],
            ['label' => 'Thực Lĩnh (Net)', 'align' => 'right', 'width' => 145, 'type' => 'num'],
            ['label' => 'Trạng Thái', 'align' => 'center', 'width' => 110],
        ];

        $statusLabels = [
            'draft' => 'Bản nháp',
            'confirmed' => 'Đã chốt',
            'paid' => 'Đã chi trả',
        ];

        $rows = [];
        $sumNet = 0;
        $sumOt = 0;
        $sumBonus = 0;
        $sumIns = 0;
        $sumTax = 0;

        foreach ($payrolls as $idx => $p) {
            $net = (int) round((float) $p->net_salary);
            $otPay = (int) round((float) $p->overtime_pay);
            $bonus = (int) round((float) ($p->bonus ?? 0));
            $ins = (int) round((float) $p->insurance);
            $tax = (int) round((float) $p->tax);

            $sumNet += $net;
            $sumOt += $otPay;
            $sumBonus += $bonus;
            $sumIns += $ins;
            $sumTax += $tax;

            $rows[] = [
                $idx + 1,
                $p->employee?->employee_code ?? '',
                $p->employee?->full_name ?? '',
                $p->employee?->department?->name ?? 'N/A',
                $p->employee?->position?->title ?? 'N/A',
                (int) round((float) $p->base_salary),
                $p->standard_days,
                $p->actual_days,
                (int) round((float) $p->actual_base_salary),
                $p->overtime_hours,
                $otPay,
                (int) round((float) $p->allowance),
                $bonus,
                $p->bonus_note ?? '',
                (int) round((float) $p->late_penalty),
                (int) round((float) ($p->deduction ?? 0)),
                $p->deduction_note ?? '',
                $ins,
                $tax,
                $net,
                $statusLabels[$p->status] ?? $p->status,
            ];
        }

        $summaryRow = array_fill(0, count($columns), '');
        $summaryRow[2] = 'Tổng cộng: ' . count($rows) . ' phiếu lương';
        $summaryRow[10] = $sumOt;
        $summaryRow[12] = $sumBonus;
        $summaryRow[17] = $sumIns;
        $summaryRow[18] = $sumTax;
        $summaryRow[19] = $sumNet;

        return ExcelExporter::download(
            "Bang_Luong_Thang_{$month}_{$year}",
            "BẢNG THANH TOÁN TIỀN LƯƠNG THÁNG {$month}/{$year}",
            'Đơn vị tính: VNĐ • Ngày xuất: ' . date('d/m/Y H:i'),
            $columns,
            $rows,
            $summaryRow
        );
    }
}
