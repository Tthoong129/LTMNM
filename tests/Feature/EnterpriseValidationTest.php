<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Position;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnterpriseValidationTest extends TestCase
{
    use RefreshDatabase;

    private function createHrUser(): User
    {
        $dept = Department::create([
            'code' => 'HR',
            'name' => 'Phòng Nhân sự',
            'status' => 'active',
        ]);
        $pos = Position::create([
            'department_id' => $dept->id,
            'code' => 'HR_MGR',
            'title' => 'Trưởng phòng Nhân sự',
            'level' => 'Trưởng phòng',
            'base_salary_min' => 20000000,
            'base_salary_max' => 40000000,
        ]);
        $user = User::create([
            'name' => 'Trần Thị Mai Phương',
            'email' => 'hr.test@company.com',
            'password' => bcrypt('password123'),
            'role' => 'hr',
            'is_active' => true,
        ]);
        Employee::create([
            'user_id' => $user->id,
            'employee_code' => 'EMP-900',
            'first_name' => 'Phương',
            'last_name' => 'Trần Thị Mai',
            'full_name' => 'Trần Thị Mai Phương',
            'gender' => 'Nữ',
            'birth_date' => '1990-05-10',
            'id_card' => '079190000001',
            'phone' => '0901234567',
            'email' => 'hr.test@company.com',
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'join_date' => '2020-01-02',
            'contract_type' => 'Hợp đồng không xác định thời hạn',
            'salary' => 30000000,
            'status' => 'active',
        ]);

        return $user;
    }

    public function test_employee_store_rejects_invalid_enterprise_fields(): void
    {
        $hr = $this->createHrUser();

        $response = $this->actingAs($hr)->post(route('employees.store'), [
            'employee_code' => 'bad code!',
            'first_name' => 'An123',
            'last_name' => 'Nguyễn@',
            'email' => 'not-an-email',
            'phone' => '12345',
            'gender' => 'Nam',
            'birth_date' => Carbon::today()->subYears(12)->toDateString(),
            'id_card' => '12345',
            'join_date' => Carbon::today()->subYears(20)->toDateString(),
            'contract_type' => 'Hợp đồng xác định thời hạn (1 năm)',
            'salary' => 500000,
            'status' => 'active',
            'bank_account_number' => 'ABC12',
            'tax_code' => '999',
        ]);

        $response->assertSessionHasErrors([
            'employee_code',
            'first_name',
            'last_name',
            'email',
            'phone',
            'birth_date',
            'id_card',
            'join_date',
            'salary',
            'bank_account_number',
            'tax_code',
        ]);
    }

    public function test_employee_store_accepts_valid_enterprise_payload_and_normalizes_code(): void
    {
        $hr = $this->createHrUser();

        $response = $this->actingAs($hr)->post(route('employees.store'), [
            'employee_code' => ' emp-901 ',
            'first_name' => 'Minh  Anh',
            'last_name' => 'Trần   Ngọc',
            'email' => 'minhanh.test@company.com',
            'phone' => '0912345678',
            'gender' => 'Nữ',
            'birth_date' => '1999-08-19',
            'id_card' => '079199018422',
            'join_date' => '2025-10-15',
            'contract_type' => 'Hợp đồng xác định thời hạn (1 năm)',
            'salary' => 18000000,
            'status' => 'active',
            'bank_account_number' => '19038847261015',
            'tax_code' => '8456123980',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('employees', [
            'employee_code' => 'EMP-901',
            'full_name' => 'Trần Ngọc Minh Anh',
        ]);
    }

    public function test_leave_request_rejects_weekend_only_and_overlapping_dates(): void
    {
        $hr = $this->createHrUser();
        $emp = $hr->employee;

        // Next Saturday -> Sunday
        $sat = Carbon::today()->next(Carbon::SATURDAY);
        $sun = $sat->copy()->addDay();

        $weekendRes = $this->actingAs($hr)->post(route('leaves.store'), [
            'leave_type' => 'annual',
            'start_date' => $sat->toDateString(),
            'end_date' => $sun->toDateString(),
            'reason' => 'Xin nghỉ phép cuối tuần thử nghiệm.',
        ]);
        $weekendRes->assertSessionHasErrors(['start_date']);

        $mon = $sat->copy()->addDays(2);
        LeaveRequest::create([
            'employee_id' => $emp->id,
            'leave_type' => 'annual',
            'start_date' => $mon->toDateString(),
            'end_date' => $mon->toDateString(),
            'total_days' => 1,
            'reason' => 'Đơn đã gửi trước.',
            'status' => 'pending',
        ]);

        $overlapRes = $this->actingAs($hr)->post(route('leaves.store'), [
            'leave_type' => 'annual',
            'start_date' => $mon->toDateString(),
            'end_date' => $mon->toDateString(),
            'reason' => 'Gửi trùng ngày để kiểm tra ràng buộc.',
        ]);
        $overlapRes->assertSessionHasErrors(['start_date']);
    }

    public function test_attendance_adjustment_rejects_future_date_and_invalid_time_order(): void
    {
        $hr = $this->createHrUser();

        $res = $this->actingAs($hr)->post(route('adjustments.store'), [
            'date' => Carbon::tomorrow()->toDateString(),
            'proposed_check_in' => '17:30',
            'proposed_check_out' => '08:00',
            'reason' => 'Giải trình thử nghiệm ngày tương lai.',
        ]);

        $res->assertSessionHasErrors(['date', 'proposed_check_out']);
    }

    public function test_salary_with_dots_is_normalized_and_resigned_or_future_join_is_restricted(): void
    {
        $hr = $this->createHrUser();

        // Create employee with formatted salary '18.500.000' and future join_date
        $futureJoin = Carbon::today()->addDays(10)->toDateString();
        $res = $this->actingAs($hr)->post(route('employees.store'), [
            'employee_code' => 'EMP-902',
            'first_name' => 'Bảo',
            'last_name' => 'Lê Gia',
            'email' => 'baole.test@company.com',
            'phone' => '0909888777',
            'gender' => 'Nam',
            'birth_date' => '1997-04-12',
            'id_card' => '079197001122',
            'join_date' => $futureJoin,
            'contract_type' => 'Hợp đồng thử việc (2 tháng)',
            'salary' => '18.500.000',
            'status' => 'probation',
        ]);
        $res->assertSessionHasNoErrors();

        $futureUser = User::where('email', 'baole.test@company.com')->firstOrFail();
        $this->assertEquals(18500000, (int) $futureUser->employee->salary);

        // Future join date employee cannot check in or submit leave
        $checkInRes = $this->actingAs($futureUser)->postJson(route('attendance.checkin'));
        $checkInRes->assertStatus(403);

        $leaveRes = $this->actingAs($futureUser)->post(route('leaves.store'), [
            'leave_type' => 'annual',
            'start_date' => Carbon::today()->next(Carbon::MONDAY)->toDateString(),
            'end_date' => Carbon::today()->next(Carbon::MONDAY)->toDateString(),
            'reason' => 'Thử gửi đơn trước ngày nhận việc.',
        ]);
        $leaveRes->assertSessionHas('error');

        // Mark employee as resigned -> user account becomes inactive and login is blocked
        $emp = $futureUser->employee;
        $this->actingAs($hr)->put(route('employees.update', $emp->id), [
            'employee_code' => 'EMP-902',
            'first_name' => 'Bảo',
            'last_name' => 'Lê Gia',
            'email' => 'baole.test@company.com',
            'gender' => 'Nam',
            'join_date' => $futureJoin,
            'contract_type' => 'Hợp đồng thử việc (2 tháng)',
            'salary' => '18.500.000',
            'status' => 'resigned',
        ])->assertSessionHasNoErrors();

        $this->assertFalse((bool) $futureUser->fresh()->is_active);

        $this->post('/logout');
        $loginRes = $this->post('/login', [
            'email' => 'baole.test@company.com',
            'password' => 'password123',
        ]);
        $loginRes->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_strict_employee_code_and_contract_lifecycle_rules(): void
    {
        $hr = $this->createHrUser();

        // Reject arbitrary non-EMP-XXX employee code
        $badCodeRes = $this->actingAs($hr)->post(route('employees.store'), [
            'employee_code' => 'ABC123',
            'first_name' => 'Hải',
            'last_name' => 'Phạm',
            'email' => 'hai.test@company.com',
            'gender' => 'Nam',
            'join_date' => '2026-10-01',
            'contract_type' => 'Hợp đồng thử việc (2 tháng)',
            'salary' => '12.000.000',
            'status' => 'probation',
        ]);
        $badCodeRes->assertSessionHasErrors(['employee_code']);

        // Create probation employee EMP-903
        $this->actingAs($hr)->post(route('employees.store'), [
            'employee_code' => 'EMP-903',
            'first_name' => 'Hải',
            'last_name' => 'Phạm',
            'email' => 'hai.test@company.com',
            'gender' => 'Nam',
            'join_date' => '2026-10-01',
            'contract_type' => 'Hợp đồng thử việc (2 tháng)',
            'salary' => '12.000.000',
            'status' => 'probation',
        ])->assertSessionHasNoErrors();

        $emp = Employee::where('employee_code', 'EMP-903')->firstOrFail();
        // Auto-created initial contract matches EMP-903
        $this->assertDatabaseHas('contracts', [
            'employee_id' => $emp->id,
            'status' => 'active',
        ]);

        // Reject fixed-term contract without end_date
        $this->actingAs($hr)->post(route('contracts.store'), [
            'employee_id' => $emp->id,
            'contract_number' => 'HĐLĐ-2026/903-BAD',
            'contract_type' => 'Hợp đồng xác định thời hạn (6 tháng)',
            'start_date' => Carbon::today()->toDateString(),
            'end_date' => '',
            'salary' => '16.000.000',
        ])->assertSessionHasErrors(['end_date']);

        // Create expired contract -> syncExpiredContracts marks it expired
        $expired = Contract::create([
            'employee_id' => $emp->id,
            'contract_number' => 'HĐTV-2026/903',
            'contract_type' => 'Hợp đồng thử việc (2 tháng)',
            'start_date' => '2026-10-01',
            'end_date' => Carbon::yesterday()->toDateString(),
            'salary' => 12000000,
            'status' => 'active',
        ]);
        Contract::syncExpiredContracts();
        $this->assertEquals('expired', $expired->fresh()->status);

        // Renew with official 1-year contract -> promotes probation -> active and updates salary
        $this->actingAs($hr)->post(route('contracts.store'), [
            'employee_id' => $emp->id,
            'contract_number' => 'HĐLĐ-2026/903-2',
            'contract_type' => 'Hợp đồng xác định thời hạn (1 năm)',
            'start_date' => Carbon::today()->toDateString(),
            'end_date' => Carbon::today()->addYear()->toDateString(),
            'salary' => '16.000.000',
        ])->assertSessionHasNoErrors();

        $emp->refresh();
        $this->assertEquals('active', $emp->status);
        $this->assertEquals(16000000, (int) $emp->salary);

        $official = Contract::where('contract_number', 'HĐLĐ-2026/903-2')->firstOrFail();

        // Terminate contract with compensation and mark employee resigned
        $this->actingAs($hr)->post(route('contracts.terminate', $official->id), [
            'terminated_date' => Carbon::today()->toDateString(),
            'termination_reason' => 'Nghỉ việc trước thời hạn theo thỏa thuận.',
            'compensation_amount' => '5.000.000',
            'mark_resigned' => '1',
        ])->assertSessionHasNoErrors();

        $official->refresh();
        $emp->refresh();
        $this->assertEquals('terminated', $official->status);
        $this->assertStringContainsString('5.000.000', $official->note);
        $this->assertEquals('resigned', $emp->status);
        $this->assertFalse((bool) $emp->user->is_active);

        // Rehire resigned employee by signing a new 3-month contract with reactivate_employee=1
        $this->actingAs($hr)->post(route('contracts.store'), [
            'employee_id' => $emp->id,
            'contract_number' => 'HĐLĐ-2026/903-R',
            'contract_type' => 'Hợp đồng xác định thời hạn (3 tháng)',
            'start_date' => Carbon::today()->toDateString(),
            'end_date' => Carbon::today()->addMonths(3)->toDateString(),
            'salary' => '17.000.000',
            'reactivate_employee' => '1',
        ])->assertSessionHasNoErrors();

        $emp->refresh();
        $this->assertEquals('active', $emp->status);
        $this->assertTrue((bool) $emp->user->fresh()->is_active);

        // Verify system settings accepts dot-formatted currency values
        $this->actingAs($hr)->post(route('settings.update'), [
            'shift_start_time' => '08:00',
            'shift_end_time' => '17:30',
            'grace_period_minutes' => 5,
            'lunch_allowance' => '730.000',
            'late_penalty_rate' => '100.000',
            'overtime_rate_multiplier' => 1.5,
            'social_insurance_percent' => 10.5,
            'social_insurance_ceiling' => '46.800.000',
            'personal_tax_deduction' => '11.000.000',
            'dependent_tax_deduction' => '4.400.000',
        ])->assertSessionHasNoErrors();
    }
}
