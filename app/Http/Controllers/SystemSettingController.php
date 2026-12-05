<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\SystemSetting;
use App\Support\HrmValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SystemSettingController extends Controller
{
    public function index()
    {
        $raw = DB::table('system_settings')->pluck('value', 'key');
        $shift = SystemSetting::shiftConfig();

        $insuranceRateDecimal = (float) ($raw['social_insurance_rate'] ?? 0.105);
        $insuranceRatePercent = round($insuranceRateDecimal * 100, 2);

        $settings = [
            'shift_start_time' => $shift['start'],
            'shift_end_time' => $shift['end'],
            'grace_period_minutes' => $shift['grace_minutes'],
            'late_threshold_preview' => substr($shift['late_threshold_time'], 0, 5),
            'lunch_allowance' => (int) ($raw['lunch_allowance'] ?? 730000),
            'late_penalty_rate' => (int) ($raw['late_penalty_rate'] ?? 100000),
            'overtime_rate_multiplier' => (float) ($raw['overtime_rate_multiplier'] ?? 1.5),
            'social_insurance_percent' => $insuranceRatePercent,
            'social_insurance_ceiling' => (int) ($raw['social_insurance_ceiling'] ?? 46800000),
            'personal_tax_deduction' => (int) ($raw['personal_tax_deduction'] ?? 11000000),
            'dependent_tax_deduction' => (int) ($raw['dependent_tax_deduction'] ?? 4400000),
        ];

        $lastUpdated = DB::table('system_settings')->max('updated_at');

        return view('settings.index', compact('settings', 'lastUpdated'));
    }

    public function update(Request $request)
    {
        $request->merge([
            'lunch_allowance' => HrmValidation::normalizeCurrency($request->input('lunch_allowance')),
            'late_penalty_rate' => HrmValidation::normalizeCurrency($request->input('late_penalty_rate')),
            'social_insurance_ceiling' => HrmValidation::normalizeCurrency($request->input('social_insurance_ceiling')),
            'personal_tax_deduction' => HrmValidation::normalizeCurrency($request->input('personal_tax_deduction')),
            'dependent_tax_deduction' => HrmValidation::normalizeCurrency($request->input('dependent_tax_deduction')),
        ]);

        $validated = $request->validate([
            'shift_start_time' => 'required|date_format:H:i',
            'shift_end_time' => 'required|date_format:H:i|after:shift_start_time',
            'grace_period_minutes' => 'required|integer|min:0|max:120',
            'lunch_allowance' => 'required|numeric|min:0',
            'late_penalty_rate' => 'required|numeric|min:0',
            'overtime_rate_multiplier' => 'required|numeric|min:1|max:5',
            'social_insurance_percent' => 'required|numeric|min:0|max:50',
            'social_insurance_ceiling' => 'required|numeric|min:0',
            'personal_tax_deduction' => 'required|numeric|min:0',
            'dependent_tax_deduction' => 'required|numeric|min:0',
        ], [
            'shift_start_time.required' => 'Vui lòng chọn giờ bắt đầu ca.',
            'shift_end_time.required' => 'Vui lòng chọn giờ kết thúc ca.',
            'shift_end_time.after' => 'Giờ kết thúc ca phải sau giờ bắt đầu ca.',
            'grace_period_minutes.max' => 'Thời gian du di tối đa 120 phút.',
            'overtime_rate_multiplier.min' => 'Hệ số lương OT tối thiểu là 1.0.',
            'social_insurance_percent.max' => 'Tỷ lệ trích đóng bảo hiểm không vượt quá 50%.',
        ]);

        $oldMap = DB::table('system_settings')->pluck('value', 'key')->toArray();

        $insuranceDecimal = rtrim(rtrim(number_format(((float) $validated['social_insurance_percent']) / 100, 4, '.', ''), '0'), '.');
        if ($insuranceDecimal === '') {
            $insuranceDecimal = '0';
        }

        $definitions = [
            'shift_start_time' => [
                'value' => $validated['shift_start_time'],
                'label' => 'Giờ bắt đầu ca làm việc buổi sáng',
                'group' => 'shift',
                'type' => 'time',
            ],
            'shift_end_time' => [
                'value' => $validated['shift_end_time'],
                'label' => 'Giờ kết thúc ca làm việc buổi chiều',
                'group' => 'shift',
                'type' => 'time',
            ],
            'grace_period_minutes' => [
                'value' => (string) ((int) $validated['grace_period_minutes']),
                'label' => 'Thời gian du di đi muộn không tính phạt (Phút)',
                'group' => 'shift',
                'type' => 'number',
            ],
            'lunch_allowance' => [
                'value' => (string) ((int) round((float) $validated['lunch_allowance'])),
                'label' => 'Mức phụ cấp ăn trưa hàng tháng (VNĐ)',
                'group' => 'payroll',
                'type' => 'number',
            ],
            'late_penalty_rate' => [
                'value' => (string) ((int) round((float) $validated['late_penalty_rate'])),
                'label' => 'Mức khấu trừ mỗi lần đi muộn (VNĐ/lần)',
                'group' => 'payroll',
                'type' => 'number',
            ],
            'overtime_rate_multiplier' => [
                'value' => (string) ((float) $validated['overtime_rate_multiplier']),
                'label' => 'Hệ số lương làm thêm giờ OT ngày thường',
                'group' => 'payroll',
                'type' => 'number',
            ],
            'social_insurance_rate' => [
                'value' => $insuranceDecimal,
                'label' => 'Tỷ lệ trích đóng BHXH, BHYT, BHTN người lao động',
                'group' => 'payroll',
                'type' => 'number',
            ],
            'social_insurance_ceiling' => [
                'value' => (string) ((int) round((float) $validated['social_insurance_ceiling'])),
                'label' => 'Mức lương tối đa trích đóng bảo hiểm bắt buộc (VNĐ)',
                'group' => 'payroll',
                'type' => 'number',
            ],
            'personal_tax_deduction' => [
                'value' => (string) ((int) round((float) $validated['personal_tax_deduction'])),
                'label' => 'Mức giảm trừ gia cảnh bản thân khi tính thuế TNCN (VNĐ)',
                'group' => 'payroll',
                'type' => 'number',
            ],
            'dependent_tax_deduction' => [
                'value' => (string) ((int) round((float) $validated['dependent_tax_deduction'])),
                'label' => 'Mức giảm trừ gia cảnh mỗi người phụ thuộc (VNĐ/người/tháng)',
                'group' => 'payroll',
                'type' => 'number',
            ],
        ];

        $now = now();
        $changedOld = [];
        $changedNew = [];

        DB::transaction(function () use ($definitions, $oldMap, $now, &$changedOld, &$changedNew) {
            foreach ($definitions as $key => $meta) {
                $oldVal = $oldMap[$key] ?? null;
                if ((string) $oldVal !== (string) $meta['value']) {
                    $changedOld[$key] = $oldVal;
                    $changedNew[$key] = $meta['value'];
                }

                DB::table('system_settings')->updateOrInsert(
                    ['key' => $key],
                    [
                        'value' => $meta['value'],
                        'label' => $meta['label'],
                        'group' => $meta['group'],
                        'type' => $meta['type'],
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }
        });

        AuditLog::record(
            'UPDATE',
            'SystemSettings',
            'Quản lý ' . Auth::user()->name . ' đã cập nhật cấu hình tham số hệ thống (' . count($changedNew) . ' mục thay đổi).',
            null,
            $changedOld ?: null,
            $changedNew ?: ['note' => 'Lưu lại cấu hình hiện tại']
        );

        return redirect()->route('settings.index')
            ->with('success', 'Đã lưu toàn bộ cấu hình hệ thống thành công!');
    }
}
