<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'leave_type',
        'start_date',
        'end_date',
        'total_days',
        'reason',
        'status',
        'approved_by',
        'approval_note',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_days' => 'decimal:1',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->leave_type) {
            'annual' => 'Nghỉ phép năm',
            'sick' => 'Nghỉ ốm đau',
            'unpaid' => 'Nghỉ không lương',
            'maternity' => 'Nghỉ thai sản',
            'business' => 'Đi công tác',
            default => 'Nghỉ việc riêng / Khác',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => '<span class="hrm-status hrm-status-warning"><span class="hrm-dot"></span>Chờ duyệt</span>',
            'approved' => '<span class="hrm-status hrm-status-success"><span class="hrm-dot"></span>Đã phê duyệt</span>',
            'rejected' => '<span class="hrm-status hrm-status-danger"><span class="hrm-dot"></span>Từ chối</span>',
            default => '<span class="hrm-status hrm-status-muted">' . e($this->status) . '</span>',
        };
    }
}
