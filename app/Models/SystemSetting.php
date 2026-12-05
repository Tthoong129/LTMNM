<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SystemSetting extends Model
{
    protected $table = 'system_settings';

    protected $fillable = [
        'key',
        'value',
        'label',
        'group',
        'type',
    ];

    public static function shiftConfig(): array
    {
        $settings = DB::table('system_settings')
            ->where('group', 'shift')
            ->pluck('value', 'key');

        $start = self::normalizeHourMinute((string) ($settings['shift_start_time'] ?? '08:00'), '08:00');
        $end = self::normalizeHourMinute((string) ($settings['shift_end_time'] ?? '17:30'), '17:30');
        $graceMinutes = max(0, (int) ($settings['grace_period_minutes'] ?? 5));

        $startCarbon = Carbon::createFromFormat('H:i', $start);
        $lateThreshold = $startCarbon->copy()->addMinutes($graceMinutes)->format('H:i:s');

        return [
            'start' => $start,
            'end' => $end,
            'start_time' => $start . ':00',
            'end_time' => $end . ':00',
            'grace_minutes' => $graceMinutes,
            'late_threshold_time' => $lateThreshold,
        ];
    }

    public static function payrollConfig(): array
    {
        $settings = DB::table('system_settings')->pluck('value', 'key');

        return [
            'lunch_allowance' => (float) ($settings['lunch_allowance'] ?? 730000),
            'late_penalty_rate' => (float) ($settings['late_penalty_rate'] ?? 100000),
            'social_insurance_rate' => (float) ($settings['social_insurance_rate'] ?? 0.105),
            'social_insurance_ceiling' => (float) ($settings['social_insurance_ceiling'] ?? 46800000),
            'personal_tax_deduction' => (float) ($settings['personal_tax_deduction'] ?? 11000000),
            'dependent_tax_deduction' => (float) ($settings['dependent_tax_deduction'] ?? 4400000),
            'overtime_rate_multiplier' => (float) ($settings['overtime_rate_multiplier'] ?? 1.5),
        ];
    }

    public static function updateShiftConfig(string $start, string $end, int $graceMinutes): void
    {
        $items = [
            'shift_start_time' => [
                'value' => $start,
                'label' => 'Giờ bắt đầu ca làm việc buổi sáng',
                'type' => 'time',
            ],
            'shift_end_time' => [
                'value' => $end,
                'label' => 'Giờ kết thúc ca làm việc buổi chiều',
                'type' => 'time',
            ],
            'grace_period_minutes' => [
                'value' => (string) $graceMinutes,
                'label' => 'Thời gian du di đi muộn không tính phạt (Phút)',
                'type' => 'number',
            ],
        ];

        $now = now();
        foreach ($items as $key => $meta) {
            DB::table('system_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $meta['value'],
                    'label' => $meta['label'],
                    'group' => 'shift',
                    'type' => $meta['type'],
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }

    private static function normalizeHourMinute(string $time, string $fallback): string
    {
        $trimmed = trim($time);
        if (preg_match('/^\d{2}:\d{2}/', $trimmed)) {
            return substr($trimmed, 0, 5);
        }

        return $fallback;
    }
}
