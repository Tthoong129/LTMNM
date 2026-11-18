<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->unsignedTinyInteger('month'); // Tháng lương (1 - 12)
            $table->unsignedSmallInteger('year'); // Năm lương (2026)
            $table->decimal('base_salary', 15, 2)->default(0); // Lương hợp đồng cơ bản
            $table->unsignedTinyInteger('standard_days')->default(22); // Ngày công tiêu chuẩn
            $table->decimal('actual_days', 4, 2)->default(0); // Ngày công thực tế đi làm
            $table->decimal('overtime_hours', 4, 2)->default(0); // Giờ làm thêm (OT)
            $table->decimal('overtime_pay', 15, 2)->default(0); // Tiền làm thêm giờ (150%)
            $table->decimal('allowance', 15, 2)->default(0); // Phụ cấp ăn trưa, xăng xe
            $table->decimal('late_penalty', 15, 2)->default(0); // Khấu trừ đi muộn
            $table->decimal('insurance', 15, 2)->default(0); // Khấu trừ BHXH, BHYT, BHTN (10.5%)
            $table->decimal('tax', 15, 2)->default(0); // Thuế thu nhập cá nhân
            $table->decimal('net_salary', 15, 2)->default(0); // Lương thực lĩnh (Net)
            $table->string('status', 20)->default('confirmed'); // draft, confirmed, paid
            $table->timestamp('paid_at')->nullable(); // Ngày chi trả lương
            $table->text('note')->nullable(); // Ghi chú phiếu lương
            $table->timestamps();

            $table->unique(['employee_id', 'month', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
