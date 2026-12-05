<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    protected ?bool $isDeptManagerMemo = null;
    protected ?array $subordinateIdsMemo = null;

    public function isHr(): bool
    {
        return $this->role === 'hr';
    }

    public function isExecutiveAdmin(): bool
    {
        if (!$this->isHr()) {
            return false;
        }
        $this->loadMissing('employee.position');
        return (bool) $this->employee?->isExecutive();
    }

    public function canEditEmployee(Employee $target): bool
    {
        if (!$this->isHr()) {
            return false;
        }

        if ($this->employee && (int) $this->employee->id === (int) $target->id) {
            return false;
        }

        if ($target->isExecutive()) {
            return $this->isExecutiveAdmin();
        }

        return true;
    }

    public function canDeleteEmployee(Employee $target): bool
    {
        if (!$this->isHr()) {
            return false;
        }

        if ($this->employee && (int) $this->employee->id === (int) $target->id) {
            return false;
        }

        if ($target->isTopExecutive()) {
            return false;
        }

        if ($target->isExecutive()) {
            return $this->isExecutiveAdmin();
        }

        return true;
    }

    public function canAdjustPayroll(Employee $target): bool
    {
        return $this->canEditEmployee($target);
    }

    public function canCreateContractFor(Employee $target): bool
    {
        return $this->canEditEmployee($target);
    }

    public function isDepartmentManager(): bool
    {
        if ($this->isDeptManagerMemo !== null) {
            return $this->isDeptManagerMemo;
        }

        if ($this->isHr() || !$this->employee) {
            return $this->isDeptManagerMemo = false;
        }

        return $this->isDeptManagerMemo = $this->employee->subordinates()
            ->where('status', '!=', 'resigned')
            ->exists();
    }

    public function canManageTeam(): bool
    {
        return $this->isHr() || $this->isDepartmentManager();
    }

    public function subordinateEmployeeIds(): array
    {
        if ($this->subordinateIdsMemo !== null) {
            return $this->subordinateIdsMemo;
        }

        if (!$this->employee) {
            return $this->subordinateIdsMemo = [];
        }

        return $this->subordinateIdsMemo = $this->employee->subordinates()
            ->where('status', '!=', 'resigned')
            ->pluck('id')
            ->all();
    }

    public function canReviewEmployeeRequest(int $targetEmployeeId): bool
    {
        if ($this->employee && (int) $this->employee->id === $targetEmployeeId) {
            return false;
        }

        if ($this->isHr()) {
            return true;
        }

        if ($this->isDepartmentManager()) {
            return in_array($targetEmployeeId, $this->subordinateEmployeeIds(), true);
        }

        return false;
    }

    public function getRoleDisplayNameAttribute(): string
    {
        if ($this->isHr()) {
            $this->loadMissing('employee.position');
            if ($this->employee && $this->employee->isTopExecutive()) {
                return 'Ban Giám đốc';
            }
            return 'HR Manager';
        }

        if ($this->isDepartmentManager()) {
            return 'Quản lý phòng';
        }

        return 'Nhân viên';
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function employee()
    {
        return $this->hasOne(Employee::class, 'user_id');
    }

    public function getAvatarUrlAttribute()
    {
        $avatarPath = $this->avatar;
        if ($avatarPath && !str_contains($avatarPath, 'unsplash.com')) {
            if (str_starts_with($avatarPath, 'http://') || str_starts_with($avatarPath, 'https://')) {
                return $avatarPath;
            }
            return asset($avatarPath);
        }
        if ($this->employee) {
            return $this->employee->avatar_url;
        }
        return asset('uploads/avatars/avatar_1.jpg');
    }
}
