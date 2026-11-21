<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('bonus', 15, 2)->default(0)->after('allowance'); // Khen thưởng, KPI, thưởng dự án
            $table->string('bonus_note', 255)->nullable()->after('bonus'); // Lý do khen thưởng
            $table->decimal('deduction', 15, 2)->default(0)->after('late_penalty'); // Khấu trừ vi phạm nội quy, phạt kỷ luật
            $table->string('deduction_note', 255)->nullable()->after('deduction'); // Lý do khấu trừ
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn(['bonus', 'bonus_note', 'deduction', 'deduction_note']);
        });
    }
};
