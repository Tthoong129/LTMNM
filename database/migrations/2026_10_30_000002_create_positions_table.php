<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('code', 30)->nullable();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->string('level', 50)->default('Nhân viên'); // Thực tập sinh, Nhân viên, Chuyên viên, Trưởng nhóm, Trưởng phòng, Giám đốc
            $table->decimal('base_salary_min', 15, 2)->default(0);
            $table->decimal('base_salary_max', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};

