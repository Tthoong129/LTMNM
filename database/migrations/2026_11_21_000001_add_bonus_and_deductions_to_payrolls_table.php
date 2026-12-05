<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('bonus', 15, 2)->default(0)->after('allowance');
            $table->string('bonus_note', 255)->nullable()->after('bonus');
            $table->decimal('deduction', 15, 2)->default(0)->after('late_penalty');
            $table->string('deduction_note', 255)->nullable()->after('deduction');
        });
    }

    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn(['bonus', 'bonus_note', 'deduction', 'deduction_note']);
        });
    }
};
