<?php

namespace App\Models;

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
            'draft' => '<span class="badge bg-secondary-subtle text-secondary border px-2 py-1"><i class="bi bi-file-earmark me-1"></i>Bản nháp</span>',
            'confirmed' => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1"><i class="bi bi-check-circle me-1"></i>Đã chốt lương</span>',
            'paid' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-cash-stack me-1"></i>Đã chuyển khoản</span>',
            default => '<span class="badge bg-light text-dark px-2 py-1">' . $this->status . '</span>',
        };
    }
}
