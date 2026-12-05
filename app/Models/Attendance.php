<?php

namespace App\Models;

use Carbon\Carbon;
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
            'present' => '<span class="hrm-status hrm-status-success"><span class="hrm-dot"></span>Đúng giờ</span>',
            'late' => '<span class="hrm-status hrm-status-warning"><span class="hrm-dot"></span>Đi muộn</span>',
            'early_leave' => '<span class="hrm-status hrm-status-info"><span class="hrm-dot"></span>Về sớm</span>',
            'late_and_early' => '<span class="hrm-status hrm-status-danger"><span class="hrm-dot"></span>Muộn & Về sớm</span>',
            'absent' => '<span class="hrm-status hrm-status-danger"><span class="hrm-dot"></span>Vắng mặt</span>',
            'leave' => '<span class="hrm-status hrm-status-primary"><span class="hrm-dot"></span>Nghỉ phép</span>',
            'holiday' => '<span class="hrm-status hrm-status-muted"><span class="hrm-dot"></span>Nghỉ lễ</span>',
            default => '<span class="hrm-status hrm-status-muted">' . e($this->status) . '</span>',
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

    public static function formatDuration(float $hours, ?int $exactMinutes = null): string
    {
        $safeHours = max(0.0, $hours);

        if ($safeHours < 1.0) {
            $minutes = $exactMinutes !== null ? max(0, $exactMinutes) : (int) round($safeHours * 60);
            return "{$minutes} phút";
        }

        return rtrim(rtrim(number_format($safeHours, 2, '.', ''), '0'), '.') . 'h';
    }

    public function getWorkDurationLabelAttribute(): string
    {
        $hours = (float) $this->work_hours;

        if ($hours < 1.0 && $this->check_in && $this->check_out) {
            $in = Carbon::createFromTimeString($this->check_in);
            $out = Carbon::createFromTimeString($this->check_out);
            $exactMinutes = $out->greaterThan($in) ? (int) $in->diffInMinutes($out) : 0;
            return self::formatDuration($exactMinutes / 60, $exactMinutes);
        }

        return self::formatDuration($hours);
    }
}
