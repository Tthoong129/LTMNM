<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'employee_code',
        'first_name',
        'last_name',
        'full_name',
        'avatar',
        'gender',
        'birth_date',
        'id_card',
        'phone',
        'email',
        'address',
        'hometown',
        'department_id',
        'position_id',
        'manager_id',
        'join_date',
        'contract_type',
        'salary',
        'status',
        'is_attendance_exempt',
        'bank_name',
        'bank_account_number',
        'tax_code',
        'dependents_count',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relation',
        'education',
        'notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'join_date' => 'date',
        'salary' => 'decimal:2',
        'is_attendance_exempt' => 'boolean',
        'dependents_count' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'manager_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function attendanceAdjustments()
    {
        return $this->hasMany(AttendanceAdjustment::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function isResigned(): bool
    {
        return $this->status === 'resigned';
    }

    public function hasNotStartedYet(): bool
    {
        return $this->join_date !== null && $this->join_date->isFuture();
    }

    public function checkInBlockReason(): ?string
    {
        if ($this->isResigned()) {
            return 'Hồ sơ nhân sự của bạn đã chuyển sang trạng thái Nghỉ việc, không thể chấm công.';
        }
        if ($this->hasNotStartedYet()) {
            return 'Chưa đến ngày nhận việc (' . $this->join_date->format('d/m/Y') . '), bạn chưa thể thực hiện chấm công.';
        }
        if ($this->status === 'on_leave') {
            return 'Hồ sơ của bạn đang ở trạng thái Tạm nghỉ, vui lòng liên hệ HR để kích hoạt lại trước khi chấm công.';
        }

        return null;
    }

    public function requestBlockReason(): ?string
    {
        if ($this->isResigned()) {
            return 'Nhân sự đã thôi việc không thể gửi đơn mới.';
        }
        if ($this->hasNotStartedYet()) {
            return 'Chưa đến ngày nhận việc (' . $this->join_date->format('d/m/Y') . '), chưa thể gửi đơn nghỉ phép hoặc giải trình công.';
        }

        return null;
    }

    public function activeContract()
    {
        return $this->hasOne(Contract::class)->where('status', 'active')->latestOfMany();
    }

    public function isExecutive(): bool
    {
        return $this->position?->level === 'Giám đốc';
    }

    public function isTopExecutive(): bool
    {
        return $this->manager_id === null && $this->isExecutive();
    }

    public function getAnnualLeaveTotalAttribute(): int
    {
        return 12;
    }

    public function getUsedAnnualLeaveDaysAttribute(): float
    {
        return (float) $this->leaveRequests()
            ->where('leave_type', 'annual')
            ->where('status', 'approved')
            ->whereYear('start_date', date('Y'))
            ->sum('total_days');
    }

    public function getRemainingAnnualLeaveDaysAttribute(): float
    {
        return max(0, $this->annual_leave_total - $this->used_annual_leave_days);
    }

    public function getFormattedSalaryAttribute()
    {
        return number_format($this->salary, 0, ',', '.') . ' ₫';
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'active' => '<span class="hrm-status hrm-status-success"><span class="hrm-dot"></span>Chính thức</span>',
            'probation' => '<span class="hrm-status hrm-status-warning"><span class="hrm-dot"></span>Thử việc</span>',
            'on_leave' => '<span class="hrm-status hrm-status-info"><span class="hrm-dot"></span>Tạm hoãn</span>',
            'resigned' => '<span class="hrm-status hrm-status-muted"><span class="hrm-dot"></span>Đã nghỉ việc</span>',
            default => '<span class="hrm-status hrm-status-muted">' . e($this->status) . '</span>',
        };
    }

    public function getStatusTextAttribute()
    {
        return match ($this->status) {
            'active' => 'Chính thức',
            'probation' => 'Thử việc',
            'on_leave' => 'Tạm hoãn hợp đồng',
            'resigned' => 'Đã thôi việc',
            default => $this->status,
        };
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar && !str_contains($this->avatar, 'unsplash.com')) {
            if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
                return $this->avatar;
            }
            return asset($this->avatar);
        }

        if ($this->id && file_exists(public_path("uploads/avatars/avatar_{$this->id}.jpg"))) {
            return asset("uploads/avatars/avatar_{$this->id}.jpg");
        }

        if ($this->avatar) {
            return $this->avatar;
        }

        $hash = md5(strtolower(trim((string)($this->email ?? $this->employee_code ?? ''))));
        return "https://www.gravatar.com/avatar/{$hash}?d=mp&s=160";
    }
}
