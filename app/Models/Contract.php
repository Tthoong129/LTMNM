<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Contract extends Model
{
    protected $fillable = [
        'employee_id',
        'contract_number',
        'contract_type',
        'start_date',
        'end_date',
        'salary',
        'file_path',
        'status',
        'signed_date',
        'note',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'signed_date' => 'date',
        'salary' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public static function syncExpiredContracts(): int
    {
        $expiredCount = static::where('status', 'active')
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', Carbon::today())
            ->update([
                'status' => 'expired',
                'updated_at' => now(),
            ]);

        // Đồng bộ các hợp đồng cũ còn 'active' của nhân sự đã thôi việc trước đó
        $resignedTerminated = static::where('status', 'active')
            ->whereHas('employee', fn ($q) => $q->where('status', 'resigned'))
            ->update([
                'status' => 'terminated',
                'updated_at' => now(),
            ]);

        return $expiredCount + $resignedTerminated;
    }

    public function isExpiringSoon(): bool
    {
        if ($this->status !== 'active' || !$this->end_date) {
            return false;
        }
        $days = (int) Carbon::today()->diffInDays($this->end_date, false);
        return $days >= 0 && $days <= 30;
    }

    public function isExpired(): bool
    {
        if ($this->status === 'expired') {
            return true;
        }
        if ($this->status !== 'active' || !$this->end_date) {
            return false;
        }
        return $this->end_date->lt(Carbon::today());
    }

    public function isTerminated(): bool
    {
        return $this->status === 'terminated' || ($this->relationLoaded('employee') && $this->employee?->isResigned());
    }

    public function getStatusBadgeAttribute(): string
    {
        if ($this->isTerminated()) {
            return '<span class="hrm-status hrm-status-muted"><span class="hrm-dot"></span>Đã hủy / Chấm dứt</span>';
        }
        if ($this->isExpired()) {
            return '<span class="hrm-status hrm-status-danger"><span class="hrm-dot"></span>Hết hạn</span>';
        }
        if ($this->isExpiringSoon()) {
            $days = (int) Carbon::today()->diffInDays($this->end_date, false);
            return '<span class="hrm-status hrm-status-warning"><span class="hrm-dot"></span>Sắp hết hạn (' . $days . ' ngày)</span>';
        }
        return '<span class="hrm-status hrm-status-success"><span class="hrm-dot"></span>Còn hiệu lực</span>';
    }
}
