<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('employees', 'dependents_count')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->unsignedTinyInteger('dependents_count')->default(0)->after('tax_code');
            });
        }

        DB::table('employees')
            ->where('employee_code', 'EMP-019')
            ->where('dependents_count', 0)
            ->update(['dependents_count' => 1]);

        if (Schema::hasTable('system_settings')) {
            $now = now();

            DB::table('system_settings')->updateOrInsert(
                ['key' => 'dependent_tax_deduction'],
                [
                    'value' => '4400000',
                    'label' => 'Mức giảm trừ gia cảnh mỗi người phụ thuộc (VNĐ/người/tháng)',
                    'group' => 'payroll',
                    'type' => 'number',
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            DB::table('system_settings')
                ->where('key', 'social_insurance_ceiling')
                ->where('value', '36000000')
                ->update([
                    'value' => '46800000',
                    'updated_at' => $now,
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('employees', 'dependents_count')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('dependents_count');
            });
        }

        if (Schema::hasTable('system_settings')) {
            DB::table('system_settings')->where('key', 'dependent_tax_deduction')->delete();
        }
    }
};
