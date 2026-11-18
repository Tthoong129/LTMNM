<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration 5 Phân Hệ Nâng Cao Doanh Nghiệp (Enterprise HRM Extensions):
 * 1. Profile Change Requests (Cổng thông tin nhân viên tự cập nhật)
 * 2. Attendance Adjustments (Giải trình và điều chỉnh chấm công)
 * 3. Contracts (Quản lý hợp đồng lao động & Cảnh báo sắp hết hạn)
 * 4. Audit Logs (Nhật ký hoạt động hệ thống toàn diện)
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. Yêu cầu cập nhật thông tin cá nhân (Employee Self-Service Requests)
        Schema::create('profile_change_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->json('requested_changes'); // Dữ liệu đề xuất thay đổi (phone, address, bank, emergency...)
            $table->text('reason')->nullable(); // Lý do đề xuất thay đổi
            $table->string('status', 20)->default('pending'); // pending, approved, rejected
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_note')->nullable(); // Ghi chú của HR khi duyệt / từ chối
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        // 2. Đơn giải trình & Điều chỉnh chấm công (Attendance Adjustments)
        Schema::create('attendance_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_id')->nullable()->constrained('attendances')->nullOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('date'); // Ngày cần giải trình / bổ sung công
            $table->time('original_check_in')->nullable();
            $table->time('original_check_out')->nullable();
            $table->time('proposed_check_in')->nullable();
            $table->time('proposed_check_out')->nullable();
            $table->text('reason'); // Lý do (quên bấm, hỏng máy, mất điện...)
            $table->string('evidence_image')->nullable(); // Ảnh minh chứng (phiếu xác nhận, vé xe...)
            $table->string('status', 20)->default('pending'); // pending, approved, rejected
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_note')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        // 3. Quản lý Hợp đồng lao động (Contracts Management)
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('contract_number', 50)->unique(); // Mã HĐ (VD: HĐLĐ-2026/001)
            $table->string('contract_type', 100); // Không thời hạn, 3 năm, 1 năm, Thử việc
            $table->date('start_date');
            $table->date('end_date')->nullable(); // Null đối với hợp đồng không xác định thời hạn
            $table->decimal('salary', 15, 2)->default(0);
            $table->string('file_path')->nullable(); // File PDF hợp đồng mẫu
            $table->string('status', 30)->default('active'); // active, expiring_soon, expired, terminated
            $table->date('signed_date')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // 4. Nhật ký hoạt động hệ thống (System Audit Log)
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 50); // CREATE, UPDATE, DELETE, APPROVE, REJECT, LOGIN, EXPORT
            $table->string('module', 50); // Employee, Attendance, Payroll, Leave, Profile, Contract, Adjustment
            $table->unsignedBigInteger('target_id')->nullable();
            $table->text('description'); // Mô tả hành động chi tiết
            $table->json('old_values')->nullable(); // Dữ liệu cũ trước khi sửa
            $table->json('new_values')->nullable(); // Dữ liệu mới sau khi sửa
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('contracts');
        Schema::dropIfExists('attendance_adjustments');
        Schema::dropIfExists('profile_change_requests');
    }
};
