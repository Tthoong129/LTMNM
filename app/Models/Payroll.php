<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'month',
        'year',
        'base_salary',
        'standard_days',
        'actual_days',
        'overtime_hours',
        'overtime_pay',
        'allowance',
        'bonus',
        'bonus_note',
        'late_penalty',
        'deduction',
        'deduction_note',
        'insurance',
        'tax',
        'net_salary',
        'status',
        'paid_at',
        'note',
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'actual_days' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'allowance' => 'decimal:2',
        'bonus' => 'decimal:2',
        'late_penalty' => 'decimal:2',
        'deduction' => 'decimal:2',
        'insurance' => 'decimal:2',
        'tax' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public static function calculateStandardWorkDays(int $month, int $year): int
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $days = 0;

        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            if (!$d->isWeekend()) {
                $days++;
            }
        }

        return max(1, $days);
    }

    public static function calculatePersonalIncomeTax(float $taxableIncome): float
    {
        if ($taxableIncome <= 0) {
            return 0.0;
        }

        $brackets = [
            [5000000, 0.05],
            [10000000, 0.10],
            [18000000, 0.15],
            [32000000, 0.20],
            [52000000, 0.25],
            [80000000, 0.30],
            [INF, 0.35],
        ];

        $tax = 0.0;
        $prevLimit = 0.0;

        foreach ($brackets as [$limit, $rate]) {
            if ($taxableIncome <= $prevLimit) {
                break;
            }
            $chunk = min($taxableIncome, $limit) - $prevLimit;
            $tax += $chunk * $rate;
            $prevLimit = $limit;
        }

        return round($tax, -3);
    }

    public function getActualBaseSalaryAttribute(): float
    {
        return round(((float) $this->base_salary / max(1, (int) $this->standard_days)) * (float) $this->actual_days);
    }

    public function getFormattedActualBaseSalaryAttribute(): string
    {
        return number_format($this->actual_base_salary, 0, ',', '.') . ' ₫';
    }

    public function getInsuranceBreakdownAttribute(): array
    {
        $total = (float) $this->insurance;
        if ($total <= 0) {
            return [
                'bhxh' => 0.0,
                'bhyt' => 0.0,
                'bhtn' => 0.0,
            ];
        }

        $bhxh = round($total * (8 / 10.5));
        $bhyt = round($total * (1.5 / 10.5));
        $bhtn = max(0.0, $total - $bhxh - $bhyt);

        return [
            'bhxh' => $bhxh,
            'bhyt' => $bhyt,
            'bhtn' => $bhtn,
        ];
    }

    public function getFormattedBaseSalaryAttribute(): string
    {
        return number_format($this->base_salary, 0, ',', '.') . ' ₫';
    }

    public function getFormattedNetSalaryAttribute(): string
    {
        return number_format($this->net_salary, 0, ',', '.') . ' ₫';
    }

    public function getFormattedAllowanceAttribute(): string
    {
        return number_format($this->allowance, 0, ',', '.') . ' ₫';
    }

    public function getFormattedBonusAttribute(): string
    {
        return number_format($this->bonus ?? 0, 0, ',', '.') . ' ₫';
    }

    public function getFormattedDeductionAttribute(): string
    {
        return number_format($this->deduction ?? 0, 0, ',', '.') . ' ₫';
    }

    public function getFormattedOvertimePayAttribute(): string
    {
        return number_format($this->overtime_pay, 0, ',', '.') . ' ₫';
    }

    public function getFormattedLatePenaltyAttribute(): string
    {
        return number_format($this->late_penalty, 0, ',', '.') . ' ₫';
    }

    public function getFormattedInsuranceAttribute(): string
    {
        return number_format($this->insurance, 0, ',', '.') . ' ₫';
    }

    public function getFormattedTaxAttribute(): string
    {
        return number_format($this->tax, 0, ',', '.') . ' ₫';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'draft' => '<span class="hrm-status hrm-status-muted"><span class="hrm-dot"></span>Bản nháp</span>',
            'confirmed' => '<span class="hrm-status hrm-status-primary"><span class="hrm-dot"></span>Đã chốt lương</span>',
            'paid' => '<span class="hrm-status hrm-status-success"><span class="hrm-dot"></span>Đã chuyển khoản</span>',
            default => '<span class="hrm-status hrm-status-muted">' . e($this->status) . '</span>',
        };
    }
}
