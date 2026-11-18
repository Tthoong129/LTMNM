<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Migration Nâng Cấp Hệ Thống:
 * 1. Thêm Soft Deletes vào bảng employees (Bảo toàn lịch sử chấm công & bảng lương)
 * 2. Tạo bảng system_settings (Cấu hình ca làm việc, quy định chấm công và thông số tính lương)
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. Thêm Soft Deletes cho bảng employees
        if (Schema::hasTable('employees') && !Schema::hasColumn('employees', 'deleted_at')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->softDeletes()->after('updated_at');
            });
        }

        // 2. Bảng cấu hình hệ thống (System Settings)
        if (!Schema::hasTable('system_settings')) {
            Schema::create('system_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->text('value');
                $table->string('label', 150);
                $table->string('group', 50)->default('general'); // shift, payroll, general
                $table->string('type', 30)->default('text'); // text, number, time
                $table->timestamps();
            });

            // Seed các cấu hình mặc định chuẩn doanh nghiệp 2026
            DB::table('system_settings')->insert([
                // Ca làm việc & Chấm công
                [
                    'key' => 'shift_start_time',
                    'value' => '08:00',
                    'label' => 'Giờ bắt đầu ca làm việc buổi sáng',
                    'group' => 'shift',
                    'type' => 'time',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'key' => 'shift_end_time',
                    'value' => '17:30',
                    'label' => 'Giờ kết thúc ca làm việc buổi chiều',
                    'group' => 'shift',
                    'type' => 'time',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'key' => 'grace_period_minutes',
                    'value' => '5',
                    'label' => 'Thời gian du di đi muộn không tính phạt (Phút)',
                    'group' => 'shift',
                    'type' => 'number',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                // Tham số tính lương (Payroll Settings)
                [
                    'key' => 'lunch_allowance',
                    'value' => '730000',
                    'label' => 'Mức phụ cấp ăn trưa hàng tháng (VNĐ)',
                    'group' => 'payroll',
                    'type' => 'number',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'key' => 'late_penalty_rate',
                    'value' => '100000',
                    'label' => 'Mức khấu trừ mỗi lần đi muộn (VNĐ/lần)',
                    'group' => 'payroll',
                    'type' => 'number',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'key' => 'overtime_rate_multiplier',
                    'value' => '1.5',
                    'label' => 'Hệ số lương làm thêm giờ OT ngày thường (150%)',
                    'group' => 'payroll',
                    'type' => 'number',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'key' => 'social_insurance_rate',
                    'value' => '0.105',
                    'label' => 'Tỷ lệ trích đóng BHXH, BHYT, BHTN người lao động (10.5%)',
                    'group' => 'payroll',
                    'type' => 'number',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'key' => 'social_insurance_ceiling',
                    'value' => '36000000',
                    'label' => 'Mức lương tối đa trích đóng bảo hiểm bắt buộc (VNĐ)',
                    'group' => 'payroll',
                    'type' => 'number',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'key' => 'personal_tax_deduction',
                    'value' => '11000000',
                    'label' => 'Mức giảm trừ gia cảnh bản thân khi tính thuế TNCN (VNĐ)',
                    'group' => 'payroll',
                    'type' => 'number',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
        if (Schema::hasTable('employees') && Schema::hasColumn('employees', 'deleted_at')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
