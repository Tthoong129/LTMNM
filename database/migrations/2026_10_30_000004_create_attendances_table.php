<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('date');
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->string('status', 30)->default('present'); // present, late, early_leave, late_and_early, absent, leave, holiday
            $table->decimal('work_hours', 4, 2)->default(0);
            $table->decimal('overtime_hours', 4, 2)->default(0);
            $table->integer('late_minutes')->default(0);
            $table->integer('early_minutes')->default(0);
            $table->string('ip_address', 45)->nullable();
            $table->string('device', 150)->nullable();
            $table->string('photo_in', 255)->nullable();
            $table->string('photo_out', 255)->nullable();
            $table->string('location', 255)->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['employee_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};

