<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RichDemoDataSeeder extends Seeder
{
    /**
     * Bổ sung dữ liệu demo đa dạng (nhân sự mới, chấm công T11-T12/2026, bảng lương 3 kỳ,
     * đơn nghỉ phép, bổ sung công, thông báo & nhật ký hệ thống).
     * Idempotent: chạy lại nhiều lần không trùng lặp hoặc lỗi ràng buộc.
     */
    public function run(): void
    {
        $password = Hash::make('password123');
        $today = Carbon::create(2026, 12, 3);

        // 1. Bổ sung 2 tài khoản & nhân sự mới khớp avatar_23.jpg, avatar_24.jpg
        DB::table('users')->insertOrIgnore([
            [
                'id' => 24,
                'name' => 'Trần Ngọc Minh Anh',
                'email' => 'minhanh.tran@company.com',
                'email_verified_at' => '2026-10-15 08:00:00',
                'password' => $password,
                'role' => 'employee',
                'avatar' => 'uploads/avatars/avatar_23.jpg',
                'is_active' => 1,
                'last_login_at' => '2026-12-03 08:12:00',
                'created_at' => '2026-10-15 08:00:00',
                'updated_at' => '2026-12-03 08:12:00',
            ],
            [
                'id' => 25,
                'name' => 'Nguyễn Bảo Trâm',
                'email' => 'baotram.nguyen@company.com',
                'email_verified_at' => '2026-09-01 08:00:00',
                'password' => $password,
                'role' => 'hr',
                'avatar' => 'uploads/avatars/avatar_24.jpg',
                'is_active' => 1,
                'last_login_at' => '2026-12-03 08:05:00',
                'created_at' => '2026-09-01 08:00:00',
                'updated_at' => '2026-12-03 08:05:00',
            ],
        ]);

        DB::table('employees')->insertOrIgnore([
            [
                'id' => 23,
                'user_id' => 24,
                'employee_code' => 'EMP-023',
                'first_name' => 'Anh',
                'last_name' => 'Trần Ngọc Minh',
                'full_name' => 'Trần Ngọc Minh Anh',
                'avatar' => 'uploads/avatars/avatar_23.jpg',
                'gender' => 'Nữ',
                'birth_date' => '1999-08-19',
                'id_card' => '079199018422',
                'phone' => '0938451290',
                'email' => 'minhanh.tran@company.com',
                'address' => '86 Phan Xích Long, P. 2, Q. Phú Nhuận, TP.HCM',
                'hometown' => 'TP. Hồ Chí Minh',
                'department_id' => 6,
                'position_id' => 18,
                'manager_id' => 15,
                'join_date' => '2026-10-15',
                'contract_type' => 'Hợp đồng thử việc',
                'salary' => 21500000,
                'status' => 'probation',
                'is_attendance_exempt' => 0,
                'bank_name' => 'Techcombank',
                'bank_account_number' => '19038847261015',
                'tax_code' => '8456123980',
                'dependents_count' => 0,
                'emergency_contact_name' => 'Trần Văn Hùng',
                'emergency_contact_phone' => '0908221345',
                'emergency_contact_relation' => 'Bố',
                'education' => 'Đại học Kiến trúc TP.HCM - Thiết kế Đồ họa',
                'notes' => 'UI/UX Designer phụ trách Design System HRPro & Mobile App.',
                'created_at' => '2026-10-15 08:00:00',
                'updated_at' => '2026-12-01 09:00:00',
            ],
            [
                'id' => 24,
                'user_id' => 25,
                'employee_code' => 'EMP-024',
                'first_name' => 'Trâm',
                'last_name' => 'Nguyễn Bảo',
                'full_name' => 'Nguyễn Bảo Trâm',
                'avatar' => 'uploads/avatars/avatar_24.jpg',
                'gender' => 'Nữ',
                'birth_date' => '1998-03-24',
                'id_card' => '079198029145',
                'phone' => '0917634821',
                'email' => 'baotram.nguyen@company.com',
                'address' => '215 Điện Biên Phủ, P. 15, Q. Bình Thạnh, TP.HCM',
                'hometown' => 'Đà Nẵng',
                'department_id' => 3,
                'position_id' => 10,
                'manager_id' => 7,
                'join_date' => '2026-09-01',
                'contract_type' => 'Hợp đồng xác định thời hạn 1 năm',
                'salary' => 16500000,
                'status' => 'active',
                'is_attendance_exempt' => 0,
                'bank_name' => 'Vietcombank',
                'bank_account_number' => '0071001284920',
                'tax_code' => '8492017364',
                'dependents_count' => 0,
                'emergency_contact_name' => 'Nguyễn Thị Thanh',
                'emergency_contact_phone' => '0913445782',
                'emergency_contact_relation' => 'Mẹ',
                'education' => 'Đại học Kinh tế TP.HCM - Quản trị Nhân lực',
                'notes' => 'Chuyên viên Tuyển dụng IT & Onboarding nhân sự mới.',
                'created_at' => '2026-09-01 08:00:00',
                'updated_at' => '2026-12-01 09:00:00',
            ],
        ]);

        // 2. Hợp đồng mới + đánh dấu hợp đồng sắp hết hạn tháng 12/2026
        DB::table('contracts')->insertOrIgnore([
            [
                'employee_id' => 23,
                'contract_number' => 'HĐTV-2026/023',
                'contract_type' => 'Hợp đồng thử việc',
                'start_date' => '2026-10-15',
                'end_date' => '2026-12-15',
                'salary' => 21500000,
                'status' => 'active',
                'signed_date' => '2026-10-14',
                'note' => 'Hợp đồng thử việc 02 tháng - Chờ đánh giá chuyển chính thức.',
                'created_at' => '2026-10-15 08:00:00',
                'updated_at' => '2026-12-01 08:00:00',
            ],
            [
                'employee_id' => 24,
                'contract_number' => 'HĐLĐ-2026/024',
                'contract_type' => 'Hợp đồng xác định thời hạn 1 năm',
                'start_date' => '2026-09-01',
                'end_date' => '2027-08-31',
                'salary' => 16500000,
                'status' => 'active',
                'signed_date' => '2026-08-29',
                'note' => 'Hợp đồng chính thức vị trí Chuyên viên Tuyển dụng.',
                'created_at' => '2026-09-01 08:00:00',
                'updated_at' => '2026-09-01 08:00:00',
            ],
        ]);

        DB::table('employees')->where('id', 22)->update([
            'status' => 'probation',
            'contract_type' => 'Hợp đồng thử việc',
        ]);
        DB::table('contracts')->where('employee_id', 18)->where('status', 'active')->update([
            'end_date' => '2026-12-20',
            'note' => 'Sắp hết hạn 1 năm - Cần rà soát tái ký trước 15/12/2026.',
        ]);
        DB::table('contracts')->where('employee_id', 22)->where('status', 'active')->update([
            'end_date' => '2026-12-28',
            'contract_type' => 'Hợp đồng thử việc',
            'note' => 'Hết thời gian thử việc cuối tháng 12/2026 - Chờ trưởng phòng đánh giá.',
        ]);

        // 3. Chấm công tháng 11/2026 + 01-03/12/2026
        $employees = DB::table('employees')->whereNull('deleted_at')->get(['id', 'salary']);
        $devices = [
            'Chrome 131 (Windows 11)',
            'Safari 18 (iPhone 16 Pro)',
            'Chrome Mobile (Android 15)',
            'Microsoft Edge (Windows 11)',
            'Safari 18 (macOS Sequoia)',
        ];
        $approvedLeave = [
            '5:2026-11-12', '5:2026-11-13',
            '11:2026-11-19', '11:2026-11-20',
            '14:2026-11-25',
            '17:2026-12-02', '17:2026-12-03', '17:2026-12-04',
            '19:2026-12-03',
        ];
        $todayLate = [6, 14, 18, 22];
        $todayLeave = [17, 19];
        $todayMissing = [21];

        $novDays = [];
        $decDays = [];
        $attBatch = [];

        $cursor = Carbon::create(2026, 11, 1);
        while ($cursor->lte($today)) {
            if ($cursor->isWeekday()) {
                $ds = $cursor->format('Y-m-d');
                $isToday = $cursor->isSameDay($today);
                foreach ($employees as $emp) {
                    $eid = (int) $emp->id;
                    $novDays[$eid] ??= ['days' => 0.0, 'ot' => 0.0, 'late' => 0];
                    $decDays[$eid] ??= ['days' => 0.0, 'ot' => 0.0, 'late' => 0];

                    if ($isToday && in_array($eid, $todayMissing, true)) {
                        continue;
                    }

                    $photo = 'uploads/attendances/att_in_' . min(24, max(1, $eid)) . '.jpg';
                    $dev = $devices[($eid + $cursor->day) % count($devices)];
                    $loc = in_array($eid, [13, 16], true)
                        ? 'Văn phòng Q.1: Tầng 12, Saigon Centre, 65 Lê Lợi, Q.1, TP.HCM'
                        : 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM';

                    if (in_array("$eid:$ds", $approvedLeave, true) || ($isToday && in_array($eid, $todayLeave, true))) {
                        $attBatch[] = [
                            'employee_id' => $eid,
                            'date' => $ds,
                            'check_in' => null,
                            'check_out' => null,
                            'status' => 'on_leave',
                            'work_hours' => 0,
                            'overtime_hours' => 0,
                            'late_minutes' => 0,
                            'early_minutes' => 0,
                            'ip_address' => null,
                            'device' => null,
                            'photo_in' => null,
                            'photo_out' => null,
                            'location' => null,
                            'note' => 'Nghỉ phép đã được duyệt',
                            'created_at' => "$ds 08:00:00",
                            'updated_at' => "$ds 08:00:00",
                        ];
                        if ($cursor->month === 11) {
                            $novDays[$eid]['days'] += 1.0;
                        } else {
                            $decDays[$eid]['days'] += 1.0;
                        }
                        continue;
                    }

                    $hash = ($eid * 37 + $cursor->day * 13) % 100;
                    $isLate = $isToday ? in_array($eid, $todayLate, true) : ($hash < 12 && $eid > 2);
                    $inMin = $isLate ? (488 + ($hash % 24)) : (460 + ($hash % 20));
                    $lateMin = $isLate ? ($inMin - 480) : 0;
                    $otH = (!$isToday && !$isLate && $hash > 76) ? round((($hash % 4) + 1) * 0.5, 2) : 0.0;
                    $outMin = $isToday ? null : (1050 + (int) round($otH * 60) + ($hash % 15));
                    $ci = sprintf('%02d:%02d:00', intdiv($inMin, 60), $inMin % 60);
                    $co = $outMin === null ? null : sprintf('%02d:%02d:00', intdiv($outMin, 60), $outMin % 60);

                    $attBatch[] = [
                        'employee_id' => $eid,
                        'date' => $ds,
                        'check_in' => $ci,
                        'check_out' => $co,
                        'status' => $isLate ? 'late' : 'present',
                        'work_hours' => $isToday ? 0 : 8.0,
                        'overtime_hours' => $otH,
                        'late_minutes' => $lateMin,
                        'early_minutes' => 0,
                        'ip_address' => '192.168.1.' . (100 + $eid),
                        'device' => $dev,
                        'photo_in' => $photo,
                        'photo_out' => null,
                        'location' => $loc,
                        'note' => $isLate ? 'Đi trễ giờ hành chính' : ($otH > 0 ? 'Tăng ca hoàn thiện công việc' : null),
                        'created_at' => "$ds $ci",
                        'updated_at' => $co ? "$ds $co" : "$ds $ci",
                    ];

                    if ($cursor->month === 11) {
                        $novDays[$eid]['days'] += 1.0;
                        $novDays[$eid]['ot'] += $otH;
                        if ($isLate) {
                            $novDays[$eid]['late']++;
                        }
                    } else {
                        $decDays[$eid]['days'] += 1.0;
                        $decDays[$eid]['ot'] += $otH;
                        if ($isLate) {
                            $decDays[$eid]['late']++;
                        }
                    }
                }
            }
            $cursor->addDay();
        }

        foreach (array_chunk($attBatch, 100) as $chunk) {
            DB::table('attendances')->insertOrIgnore($chunk);
        }

        // 4. Bảng lương tháng 11/2026 (confirmed) & tháng 12/2026 (draft)
        $payBatch = [];
        foreach ($employees as $emp) {
            $eid = (int) $emp->id;
            $base = (float) $emp->salary;
            foreach ([
                [11, 2026, 21, $novDays[$eid] ?? ['days' => 21, 'ot' => 0, 'late' => 0], 'confirmed', 'Bảng lương tháng 11/2026 - Đã duyệt, chờ giải ngân 05/12'],
                [12, 2026, 23, $decDays[$eid] ?? ['days' => 3, 'ot' => 0, 'late' => 0], 'draft', 'Bảng lương tạm tính đầu tháng 12/2026'],
            ] as [$m, $y, $std, $st, $status, $note]) {
                $act = max(1.0, min((float) $std, (float) $st['days']));
                $otH = (float) $st['ot'];
                $prorated = $base * ($act / $std);
                $otPay = round($otH * ($base / ($std * 8)) * 1.5);
                $allowance = $base >= 35000000 ? 2500000 : ($base >= 20000000 ? 1800000 : 1200000);
                $bonus = ($m === 11 && in_array($eid, [3, 4, 7, 13, 15, 16, 23], true)) ? 2000000 : 0;
                $latePen = $st['late'] * 100000;
                $ins = round(min($base, 46800000) * 0.105);
                $taxable = max(0, $prorated + $otPay + $allowance + $bonus - $ins - 11000000);
                $tax = round($taxable * ($taxable > 18000000 ? 0.15 : 0.08));
                $net = max(0, round($prorated + $otPay + $allowance + $bonus - $latePen - $ins - $tax));

                $payBatch[] = [
                    'employee_id' => $eid,
                    'month' => $m,
                    'year' => $y,
                    'base_salary' => $base,
                    'standard_days' => $std,
                    'actual_days' => $act,
                    'overtime_hours' => $otH,
                    'overtime_pay' => $otPay,
                    'allowance' => $allowance,
                    'bonus' => $bonus,
                    'bonus_note' => $bonus > 0 ? 'Thưởng thành tích xuất sắc tháng 11' : null,
                    'late_penalty' => $latePen,
                    'deduction' => 0,
                    'deduction_note' => null,
                    'insurance' => $ins,
                    'tax' => $tax,
                    'net_salary' => $net,
                    'status' => $status,
                    'paid_at' => null,
                    'note' => $note,
                    'created_at' => '2026-12-01 11:20:00',
                    'updated_at' => '2026-12-03 09:00:00',
                ];
            }
        }
        DB::table('payrolls')->insertOrIgnore($payBatch);

        // 5. Đơn nghỉ phép mới đa dạng trạng thái
        DB::table('leave_requests')->insertOrIgnore([
            ['id' => 11, 'employee_id' => 17, 'leave_type' => 'annual', 'start_date' => '2026-12-02', 'end_date' => '2026-12-04', 'total_days' => 3.0, 'reason' => 'Nghỉ phép năm kết hợp du lịch Đà Lạt cùng gia đình.', 'status' => 'approved', 'approved_by' => 10, 'approval_note' => 'Đã bàn giao chứng từ kế toán.', 'created_at' => '2026-11-26 11:00:00', 'updated_at' => '2026-11-27 15:30:00'],
            ['id' => 12, 'employee_id' => 19, 'leave_type' => 'sick', 'start_date' => '2026-12-03', 'end_date' => '2026-12-03', 'total_days' => 1.0, 'reason' => 'Đau dạ dày đột xuất, xin nghỉ khám bệnh trong ngày.', 'status' => 'approved', 'approved_by' => 13, 'approval_note' => 'Đồng ý, giữ gìn sức khỏe nhé.', 'created_at' => '2026-12-03 07:10:00', 'updated_at' => '2026-12-03 07:55:00'],
            ['id' => 13, 'employee_id' => 6, 'leave_type' => 'annual', 'start_date' => '2026-12-10', 'end_date' => '2026-12-11', 'total_days' => 2.0, 'reason' => 'Xin nghỉ phép năm tham dự lễ tốt nghiệp của em trai tại Cần Thơ.', 'status' => 'pending', 'approved_by' => null, 'approval_note' => null, 'created_at' => '2026-12-02 16:40:00', 'updated_at' => '2026-12-02 16:40:00'],
            ['id' => 14, 'employee_id' => 16, 'leave_type' => 'annual', 'start_date' => '2026-12-14', 'end_date' => '2026-12-15', 'total_days' => 2.0, 'reason' => 'Nghỉ phép cuối năm để hoàn thành số ngày phép còn dư.', 'status' => 'pending', 'approved_by' => null, 'approval_note' => null, 'created_at' => '2026-12-03 08:20:00', 'updated_at' => '2026-12-03 08:20:00'],
            ['id' => 15, 'employee_id' => 20, 'leave_type' => 'personal', 'start_date' => '2026-12-07', 'end_date' => '2026-12-07', 'total_days' => 1.0, 'reason' => 'Xin nghỉ 1 ngày dự đám cưới bạn thân ở Vũng Tàu.', 'status' => 'pending', 'approved_by' => null, 'approval_note' => null, 'created_at' => '2026-12-03 08:45:00', 'updated_at' => '2026-12-03 08:45:00'],
            ['id' => 16, 'employee_id' => 23, 'leave_type' => 'unpaid', 'start_date' => '2026-12-09', 'end_date' => '2026-12-09', 'total_days' => 1.0, 'reason' => 'Xin nghỉ không lương 1 ngày làm thủ tục nhận bằng tốt nghiệp.', 'status' => 'pending', 'approved_by' => null, 'approval_note' => null, 'created_at' => '2026-12-03 09:05:00', 'updated_at' => '2026-12-03 09:05:00'],
        ]);

        // 6. Bổ sung công chờ duyệt & đã duyệt
        DB::table('attendance_adjustments')->insertOrIgnore([
            ['id' => 5, 'attendance_id' => null, 'employee_id' => 12, 'date' => '2026-12-01', 'original_check_in' => '08:18:00', 'original_check_out' => '17:45:00', 'proposed_check_in' => '08:00:00', 'proposed_check_out' => '17:45:00', 'reason' => 'Mạng Wi-Fi tầng 4 gián đoạn lúc 7h55 nên không gửi được chấm công.', 'status' => 'pending', 'created_at' => '2026-12-01 09:20:00', 'updated_at' => '2026-12-01 09:20:00'],
            ['id' => 6, 'attendance_id' => null, 'employee_id' => 16, 'date' => '2026-12-02', 'original_check_in' => '08:12:00', 'original_check_out' => '17:30:00', 'proposed_check_in' => '08:00:00', 'proposed_check_out' => '18:30:00', 'reason' => 'Hỗ trợ ký hợp đồng khách hàng ở Bình Dương về trễ.', 'status' => 'pending', 'created_at' => '2026-12-02 19:05:00', 'updated_at' => '2026-12-02 19:05:00'],
            ['id' => 7, 'attendance_id' => null, 'employee_id' => 20, 'date' => '2026-12-02', 'original_check_in' => '08:22:00', 'original_check_out' => '17:32:00', 'proposed_check_in' => '08:00:00', 'proposed_check_out' => '17:32:00', 'reason' => 'Ra ngoài quay tư liệu truyền thông đầu giờ sáng cùng team Marketing.', 'status' => 'pending', 'created_at' => '2026-12-03 08:15:00', 'updated_at' => '2026-12-03 08:15:00'],
        ]);

        // 7. Thông báo nội bộ tháng 11-12/2026
        DB::table('announcements')->insertOrIgnore([
            ['id' => 5, 'title' => 'Lịch nghỉ Tết Dương lịch 2027 & Tiệc Tất Niên Year-End Party 2026', 'content' => 'Ban Giám đốc trân trọng thông báo lịch nghỉ Tết Dương lịch 2027 (01/01/2027) và Gala Year-End Party 2026 tối Thứ Sáu 25/12/2026 tại Gem Center, Quận 1.', 'category' => 'Hoạt động', 'author_id' => 1, 'is_pinned' => 1, 'published_at' => '2026-12-02 09:00:00', 'created_at' => '2026-12-02 09:00:00', 'updated_at' => '2026-12-02 09:00:00'],
            ['id' => 6, 'title' => 'Thông báo lịch chốt công tháng 11 & kế hoạch chi trả lương ngày 05/12', 'content' => 'Phòng Nhân sự và Kế toán đã hoàn tất duyệt bảng lương tháng 11/2026. Lương được chuyển khoản sáng Thứ Bảy 05/12/2026.', 'category' => 'Nội quy', 'author_id' => 7, 'is_pinned' => 1, 'published_at' => '2026-12-01 15:30:00', 'created_at' => '2026-12-01 15:30:00', 'updated_at' => '2026-12-01 15:30:00'],
            ['id' => 7, 'title' => 'Chào đón 02 thành viên mới gia nhập đại gia đình HRPro!', 'content' => 'Chào mừng Trần Ngọc Minh Anh (UI/UX Designer - Marketing) và Nguyễn Bảo Trâm (Chuyên viên Tuyển dụng - Nhân sự).', 'category' => 'Hoạt động', 'author_id' => 7, 'is_pinned' => 0, 'published_at' => '2026-11-28 10:00:00', 'created_at' => '2026-11-28 10:00:00', 'updated_at' => '2026-11-28 10:00:00'],
            ['id' => 8, 'title' => 'Chương trình khám sức khỏe tổng quát định kỳ tháng 12/2026', 'content' => 'Công ty phối hợp Bệnh viện Vinmec tổ chức khám sức khỏe định kỳ vào 17/12 và 18/12/2026.', 'category' => 'Phúc lợi', 'author_id' => 7, 'is_pinned' => 0, 'published_at' => '2026-11-25 08:45:00', 'created_at' => '2026-11-25 08:45:00', 'updated_at' => '2026-11-25 08:45:00'],
        ]);
    }
}
