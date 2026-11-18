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
        'bank_name',
        'bank_account_number',
        'tax_code',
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

    public function profileChangeRequests()
    {
        return $this->hasMany(ProfileChangeRequest::class);
    }

    public function attendanceAdjustments()
    {
        return $this->hasMany(AttendanceAdjustment::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function activeContract()
    {
        return $this->hasOne(Contract::class)->where('status', 'active')->latestOfMany();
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
            'active' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Chính thức</span>',
            'probation' => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">Thử việc</span>',
            'on_leave' => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">Tạm hoãn</span>',
            'resigned' => '<span class="badge bg-secondary-subtle text-secondary border px-2 py-1">Đã nghỉ việc</span>',
            default => '<span class="badge bg-light text-dark px-2 py-1">' . $this->status . '</span>',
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
        if ($this->avatar) {
            if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
                return $this->avatar;
            }
            return asset($this->avatar);
        }
        $hash = md5(strtolower(trim((string)($this->email ?? $this->employee_code ?? ''))));
        return "https://www.gravatar.com/avatar/{$hash}?d=mp&s=160";
    }
}

