<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Employee;
use App\Models\User;
use App\Models\Contract;
use App\Models\AttendanceAdjustment;
use App\Models\AuditLog;

class EnterpriseExtensionSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::with('department')->get();
        if ($employees->isEmpty()) {
            return;
        }

        $hrUser = User::where('role', 'hr')->first() ?? User::first();

        $today = Carbon::today();

        $contractNotes = [
            'Hợp đồng lao động ký lần 1 theo quy định.',
            'Tái ký hợp đồng lao động không xác định thời hạn.',
            'Hợp đồng lao động xác định thời hạn 03 năm.',
            'Hợp đồng thử việc và đào tạo nghiệp vụ chuyên môn.',
            null,
            null,
        ];

        foreach ($employees as $idx => $emp) {
            $contractType = $emp->contract_type;
            $startDate = $emp->join_date ?? Carbon::create(2022, 1, 15);
            $contractNum = sprintf('HĐLĐ-2026/%03d', $idx + 1);

            $endDate = null;
            $status = 'active';

            if (str_contains($contractType, 'không xác định')) {
                $endDate = null;
                $status = 'active';
            } elseif ($idx == 13 || $idx == 17) {
                $endDate = $today->copy()->addDays(rand(10, 25));
                $status = 'expiring_soon';
            } elseif ($idx == 21) {
                $endDate = $today->copy()->addMonths(2);
                $status = 'active';
            } else {
                $endDate = $startDate->copy()->addYears(3);
                if ($endDate->lt($today)) {
                    $endDate = $today->copy()->addMonths(rand(6, 18));
                }
                $status = 'active';
            }

            Contract::firstOrCreate(
                ['contract_number' => $contractNum],
                [
                    'employee_id' => $emp->id,
                    'contract_type' => $contractType,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'salary' => $emp->salary,
                    'signed_date' => $startDate->copy()->subDays(3),
                    'status' => $status,
                    'note' => $contractNotes[$idx % count($contractNotes)],
                ]
            );
        }

        $thong = $employees->where('employee_code', 'EMP-003')->first();

        $kiet = $employees->where('employee_code', 'EMP-018')->first();
        if ($kiet && !AttendanceAdjustment::where('employee_id', $kiet->id)->exists()) {
            AttendanceAdjustment::create([
                'employee_id' => $kiet->id,
                'date' => Carbon::yesterday(),
                'original_check_in' => '08:00:00',
                'original_check_out' => null,
                'proposed_check_in' => '08:00:00',
                'proposed_check_out' => '17:30:00',
                'reason' => 'Quên bấm xác nhận ra về khi kết thúc ca làm việc lúc 17:30.',
                'status' => 'pending',
                'created_at' => Carbon::now()->subHours(4),
            ]);
        }

        if ($thong && !AttendanceAdjustment::where('employee_id', $thong->id)->exists()) {
            AttendanceAdjustment::create([
                'employee_id' => $thong->id,
                'date' => Carbon::create(2026, 10, 21),
                'original_check_in' => '08:25:00',
                'original_check_out' => '17:45:00',
                'proposed_check_in' => '08:00:00',
                'proposed_check_out' => '17:45:00',
                'reason' => 'Sự cố kẹt xe tuyến đường Cộng Hòa, đã gọi điện báo cho quản lý trực tiếp lúc 07:50.',
                'status' => 'approved',
                'reviewed_by' => $hrUser->id,
                'review_note' => 'Xác nhận lý do hợp lệ và đã duyệt bổ sung giờ vào ca.',
                'reviewed_at' => Carbon::create(2026, 10, 21, 14, 0),
                'created_at' => Carbon::create(2026, 10, 21, 9, 30),
            ]);
        }

        $auditLogsData = [
            [
                'user_id' => $hrUser->id,
                'action' => 'LOGIN',
                'module' => 'Auth',
                'description' => 'Quản lý ' . $hrUser->name . ' đăng nhập vào hệ thống HRPro thành công.',
                'ip_address' => '192.168.1.10',
                'created_at' => Carbon::now()->subHours(3),
            ],
            [
                'user_id' => $hrUser->id,
                'action' => 'APPROVE',
                'module' => 'LeaveRequest',
                'description' => 'HR Mai Phương đã phê duyệt đơn xin nghỉ phép của nhân viên Bùi Tấn Thông.',
                'ip_address' => '192.168.1.10',
                'created_at' => Carbon::now()->subHours(2)->subMinutes(30),
            ],
            [
                'user_id' => $hrUser->id,
                'action' => 'CREATE',
                'module' => 'Payroll',
                'description' => 'HR Mai Phương đã tính toán tự động và phát hành bảng lương Tháng 10/2026 cho 22 nhân viên.',
                'ip_address' => '192.168.1.10',
                'created_at' => Carbon::now()->subDays(1),
            ],
            [
                'user_id' => $hrUser->id,
                'action' => 'APPROVE',
                'module' => 'Adjustment',
                'description' => 'HR Mai Phương đã duyệt đơn giải trình công ngày 21/10 của nhân viên Bùi Tấn Thông.',
                'ip_address' => '192.168.1.10',
                'created_at' => Carbon::now()->subDays(5),
            ],
            [
                'user_id' => $hrUser->id,
                'action' => 'EXPORT',
                'module' => 'Employee',
                'description' => 'HR Mai Phương đã xuất danh sách hồ sơ nhân sự ra tập tin Excel (22 bản ghi).',
                'ip_address' => '192.168.1.10',
                'created_at' => Carbon::now()->subDays(6),
            ],
        ];

        foreach ($auditLogsData as $log) {
            AuditLog::create([
                'user_id' => $log['user_id'],
                'action' => $log['action'],
                'module' => $log['module'],
                'description' => $log['description'],
                'ip_address' => $log['ip_address'],
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/128.0.0.0 Safari/537.36',
                'created_at' => $log['created_at'],
            ]);
        }
    }
}
