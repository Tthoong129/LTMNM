<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'date',
        'check_in',
        'check_out',
        'status',
        'work_hours',
        'overtime_hours',
        'late_minutes',
        'early_minutes',
        'ip_address',
        'device',
        'photo_in',
        'photo_out',
        'location',
        'note',
    ];

    protected $casts = [
        'date' => 'date',
        'work_hours' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'late_minutes' => 'integer',
        'early_minutes' => 'integer',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'present' => 'Đúng giờ',
            'late' => 'Đi muộn',
            'early_leave' => 'Về sớm',
            'late_and_early' => 'Muộn & Về sớm',
            'absent' => 'Vắng mặt',
            'leave' => 'Nghỉ phép',
            'holiday' => 'Nghỉ lễ/cuối tuần',
            default => $this->status,
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'present' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i>Đúng giờ</span>',
            'late' => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1"><i class="bi bi-clock-history me-1"></i>Đi muộn</span>',
            'early_leave' => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1"><i class="bi bi-box-arrow-right me-1"></i>Về sớm</span>',
            'late_and_early' => '<span class="badge bg-warning-subtle text-danger border border-warning-subtle px-2 py-1"><i class="bi bi-exclamation-triangle me-1"></i>Muộn & Về sớm</span>',
            'absent' => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="bi bi-x-circle-fill me-1"></i>Vắng mặt</span>',
            'leave' => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1"><i class="bi bi-calendar2-check me-1"></i>Nghỉ phép</span>',
            'holiday' => '<span class="badge bg-secondary-subtle text-secondary border px-2 py-1">Nghỉ lễ/Tuần</span>',
            default => '<span class="badge bg-light text-dark px-2 py-1">' . $this->status . '</span>',
        };
    }

    public function getPhotoInUrlAttribute(): ?string
    {
        if (!$this->photo_in) {
            return null;
        }
        if (str_starts_with($this->photo_in, 'http://') || str_starts_with($this->photo_in, 'https://') || str_starts_with($this->photo_in, 'data:image')) {
            return $this->photo_in;
        }
        return asset(ltrim($this->photo_in, '/'));
    }

    public function getPhotoOutUrlAttribute(): ?string
    {
        if (!$this->photo_out) {
            return null;
        }
        if (str_starts_with($this->photo_out, 'http://') || str_starts_with($this->photo_out, 'https://') || str_starts_with($this->photo_out, 'data:image')) {
            return $this->photo_out;
        }
        return asset(ltrim($this->photo_out, '/'));
    }
}

