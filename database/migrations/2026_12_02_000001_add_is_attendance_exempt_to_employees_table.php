<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('employees', 'is_attendance_exempt')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->boolean('is_attendance_exempt')->default(false)->after('status');
            });
        }

        $executivePositionIds = DB::table('positions')
            ->where('level', 'Giám đốc')
            ->pluck('id');

        if ($executivePositionIds->isNotEmpty()) {
            DB::table('employees')
                ->whereIn('position_id', $executivePositionIds)
                ->update(['is_attendance_exempt' => true]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('employees', 'is_attendance_exempt')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('is_attendance_exempt');
            });
        }
    }
};
