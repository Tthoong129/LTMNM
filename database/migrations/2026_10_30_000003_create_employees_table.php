<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('employee_code', 30)->unique(); // e.g. EMP-001
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('full_name', 100);
            $table->string('avatar', 500)->nullable();
            $table->enum('gender', ['Nam', 'Nữ', 'Khác'])->default('Nam');
            $table->date('birth_date')->nullable();
            $table->string('id_card', 30)->nullable(); // CCCD
            $table->string('phone', 30)->nullable();
            $table->string('email', 100)->unique();
            $table->string('address', 255)->nullable();
            $table->string('hometown', 150)->nullable();
            
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('position_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->unsignedBigInteger('manager_id')->nullable();
            
            $table->date('join_date')->nullable();
            $table->string('contract_type', 100)->default('Hợp đồng xác định thời hạn (1 năm)');
            $table->decimal('salary', 15, 2)->default(0);
            $table->string('status', 30)->default('active'); // active, probation, on_leave, resigned
            
            // Banking & Tax
            $table->string('bank_name', 100)->nullable();
            $table->string('bank_account_number', 50)->nullable();
            $table->string('tax_code', 50)->nullable();
            
            // Emergency Contact
            $table->string('emergency_contact_name', 100)->nullable();
            $table->string('emergency_contact_phone', 30)->nullable();
            $table->string('emergency_contact_relation', 50)->nullable();
            
            $table->string('education', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('manager_id')->references('id')->on('employees')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};

