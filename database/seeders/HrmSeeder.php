<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Announcement;
use App\Models\Payroll;

class HrmSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Phong ban (6 Phong ban thuc te)
        $departmentsData = [
            [
                'code' => 'BGD',
                'name' => 'Ban Giám đốc',
                'description' => 'Hội đồng quản trị và điều hành toàn bộ chiến lược phát triển công ty',
                'manager_name' => 'Nguyễn Hoàng Nam',
                'phone' => '02838123456',
                'email' => 'bgd@hrpro.com',
                'location' => 'Tầng 12, Tòa nhà Innovation Center, Quận 1, TP.HCM',
                'budget' => 1200000000,
                'status' => 'active',
            ],
            [
                'code' => 'IT',
                'name' => 'Phòng Kỹ thuật & Công nghệ',
                'description' => 'Nghiên cứu, phát triển kiến trúc hệ thống, phát triển phần mềm và hạ tầng Cloud',
                'manager_name' => 'Vũ Quốc Đạt',
                'phone' => '02838123457',
                'email' => 'it@hrpro.com',
                'location' => 'Tầng 10, Tòa nhà Innovation Center, Quận 1, TP.HCM',
                'budget' => 850000000,
                'status' => 'active',
            ],
            [
                'code' => 'HR',
                'name' => 'Phòng Nhân sự & Hành chính',
                'description' => 'Hoạch định nhân sự, thu hút nhân tài, đào tạo, C&B và xây dựng văn hóa doanh nghiệp',
                'manager_name' => 'Trần Thị Mai Phương',
                'phone' => '02838123458',
                'email' => 'hr@hrpro.com',
                'location' => 'Tầng 9, Tòa nhà Innovation Center, Quận 1, TP.HCM',
                'budget' => 400000000,
                'status' => 'active',
            ],
            [
                'code' => 'KT',
                'name' => 'Phòng Kế toán - Tài chính',
                'description' => 'Quản trị dòng tiền, hạch toán kế toán, quyết toán thuế và lập báo cáo tài chính',
                'manager_name' => 'Lê Thanh Bình',
                'phone' => '02838123459',
                'email' => 'ketoan@hrpro.com',
                'location' => 'Tầng 9, Tòa nhà Innovation Center, Quận 1, TP.HCM',
                'budget' => 300000000,
                'status' => 'active',
            ],
            [
                'code' => 'KD',
                'name' => 'Phòng Kinh doanh & Đối tác',
                'description' => 'Phát triển thị trường, kinh doanh giải pháp B2B, quản lý quan hệ khách hàng',
                'manager_name' => 'Lê Minh Đức',
                'phone' => '02838123460',
                'email' => 'kinhdoanh@hrpro.com',
                'location' => 'Tầng 8, Tòa nhà Innovation Center, Quận 1, TP.HCM',
                'budget' => 600000000,
                'status' => 'active',
            ],
            [
                'code' => 'MKT',
                'name' => 'Phòng Tiếp thị & Truyền thông',
                'description' => 'Xây dựng thương hiệu số, chiến dịch truyền thông đa kênh, thiết kế và nội dung số',
                'manager_name' => 'Vũ Thảo Vy',
                'phone' => '02838123461',
                'email' => 'marketing@hrpro.com',
                'location' => 'Tầng 8, Tòa nhà Innovation Center, Quận 1, TP.HCM',
                'budget' => 500000000,
                'status' => 'active',
            ],
        ];

        $deptModels = [];
        foreach ($departmentsData as $d) {
            $dept = Department::create($d);
            $deptModels[$d['code']] = $dept;
        }

        // 2. Chuc vu (17 Chuc vu ro rang)
        $positionsData = [
            ['dept' => 'BGD', 'code' => 'CEO', 'title' => 'Tổng Giám đốc (CEO)', 'level' => 'Giám đốc', 'min' => 50000000, 'max' => 100000000, 'desc' => 'Điều hành toàn bộ chiến lược và hoạt động doanh nghiệp'],
            ['dept' => 'BGD', 'code' => 'COO', 'title' => 'Phó Tổng Giám đốc (COO)', 'level' => 'Giám đốc', 'min' => 40000000, 'max' => 70000000, 'desc' => 'Chỉ đạo vận hành và triển khai kế hoạch sản xuất kinh doanh'],
            ['dept' => 'IT', 'code' => 'IT_LEAD', 'title' => 'Trưởng phòng Kỹ thuật', 'level' => 'Trưởng phòng', 'min' => 35000000, 'max' => 60000000, 'desc' => 'Quản lý toàn diện đội ngũ công nghệ và kiến trúc phần mềm'],
            ['dept' => 'IT', 'code' => 'DEV_LEAD', 'title' => 'Kỹ sư Trưởng / Lead Developer', 'level' => 'Chuyên viên cao cấp', 'min' => 28000000, 'max' => 45000000, 'desc' => 'Chịu trách nhiệm kỹ thuật lõi, thiết kế CSDL và dẫn dắt đội ngũ phát triển'],
            ['dept' => 'IT', 'code' => 'DEV_BE', 'title' => 'Lập trình viên Backend', 'level' => 'Chuyên viên', 'min' => 20000000, 'max' => 35000000, 'desc' => 'Phát triển API, kiến trúc vi dịch vụ và xử lý logic nghiệp vụ backend'],
            ['dept' => 'IT', 'code' => 'DEV_FE', 'title' => 'Lập trình viên Frontend', 'level' => 'Chuyên viên', 'min' => 18000000, 'max' => 32000000, 'desc' => 'Xây dựng giao diện người dùng đáp ứng, tương tác thời gian thực'],
            ['dept' => 'IT', 'code' => 'DEVOPS', 'title' => 'Kỹ sư DevOps & Cloud', 'level' => 'Chuyên viên', 'min' => 25000000, 'max' => 45000000, 'desc' => 'Vận hành hệ thống máy chủ, CI/CD pipeline và giám sát hiệu năng'],
            ['dept' => 'IT', 'code' => 'TESTER', 'title' => 'Chuyên viên Kiểm thử QA/QC', 'level' => 'Chuyên viên', 'min' => 14000000, 'max' => 24000000, 'desc' => 'Kiểm thử tính năng, kiểm thử tự động và đảm bảo chất lượng phần mềm'],
            ['dept' => 'HR', 'code' => 'HR_LEAD', 'title' => 'Trưởng phòng Nhân sự', 'level' => 'Trưởng phòng', 'min' => 28000000, 'max' => 45000000, 'desc' => 'Quản lý toàn diện công tác nhân sự, chính sách đãi ngộ và tuyển dụng'],
            ['dept' => 'HR', 'code' => 'HR_REC', 'title' => 'Chuyên viên Tuyển dụng', 'level' => 'Chuyên viên', 'min' => 14000000, 'max' => 22000000, 'desc' => 'Tìm kiếm, sàng lọc ứng viên và đón tiếp hội nhập nhân sự mới'],
            ['dept' => 'HR', 'code' => 'HR_CB', 'title' => 'Chuyên viên C&B (Lương & Chế độ)', 'level' => 'Chuyên viên', 'min' => 15000000, 'max' => 25000000, 'desc' => 'Chấm công, tính lương thưởng, bảo hiểm xã hội và thuế TNCN'],
            ['dept' => 'KT', 'code' => 'ACC_LEAD', 'title' => 'Kế toán trưởng', 'level' => 'Trưởng phòng', 'min' => 30000000, 'max' => 50000000, 'desc' => 'Tổ chức bộ máy kế toán, kiểm soát tài chính và ký duyệt chứng từ'],
            ['dept' => 'KT', 'code' => 'ACC_STAFF', 'title' => 'Kế toán viên', 'level' => 'Nhân viên', 'min' => 13000000, 'max' => 20000000, 'desc' => 'Hạch toán sổ sách chứng từ, quản lý thu chi và hóa đơn'],
            ['dept' => 'KD', 'code' => 'SALE_LEAD', 'title' => 'Trưởng phòng Kinh doanh', 'level' => 'Trưởng phòng', 'min' => 30000000, 'max' => 55000000, 'desc' => 'Thiết lập mục tiêu doanh số và điều hành đội ngũ kinh doanh'],
            ['dept' => 'KD', 'code' => 'SALE_STAFF', 'title' => 'Chuyên viên Kinh doanh B2B', 'level' => 'Chuyên viên', 'min' => 15000000, 'max' => 30000000, 'desc' => 'Tìm kiếm khách hàng doanh nghiệp, tư vấn và đàm phán hợp đồng'],
            ['dept' => 'MKT', 'code' => 'MKT_LEAD', 'title' => 'Trưởng phòng Tiếp thị', 'level' => 'Trưởng phòng', 'min' => 26000000, 'max' => 45000000, 'desc' => 'Định hướng chiến lược thương hiệu và phân bổ ngân sách marketing'],
            ['dept' => 'MKT', 'code' => 'MKT_CONTENT', 'title' => 'Chuyên viên Nội dung & Truyền thông', 'level' => 'Nhân viên', 'min' => 12000000, 'max' => 18000000, 'desc' => 'Sáng tạo nội dung truyền thông, quản lý mạng xã hội và sự kiện'],
            ['dept' => 'MKT', 'code' => 'MKT_DESIGN', 'title' => 'Chuyên viên Thiết kế UI/UX & Đồ họa', 'level' => 'Chuyên viên', 'min' => 15000000, 'max' => 24000000, 'desc' => 'Thiết kế giao diện sản phẩm số, nhận diện thương hiệu và ấn phẩm'],
        ];

        $posModels = [];
        foreach ($positionsData as $p) {
            $pos = Position::create([
                'department_id' => $deptModels[$p['dept']]->id,
                'code' => $p['code'],
                'title' => $p['title'],
                'level' => $p['level'],
                'base_salary_min' => $p['min'],
                'base_salary_max' => $p['max'],
                'description' => $p['desc'] ?? null,
            ]);
            $posModels[$p['code']] = $pos;
        }

        // 3. Danh sach 22 Nhan su thuc te (Real Profiles + Local Human Avatars)
        $defaultPassword = Hash::make('password123');
        $adminPassword = Hash::make('admin123');

        $employeesData = [
            // 1. CEO
            [
                'code' => 'EMP-001', 'last_name' => 'Nguyễn Hoàng', 'first_name' => 'Nam', 'gender' => 'Nam',
                'dept' => 'BGD', 'pos' => 'CEO', 'salary' => 65000000, 'role' => 'hr',
                'email' => 'admin@company.com', 'phone' => '0903123456', 'birth' => '1982-05-14',
                'hometown' => 'Hà Nội', 'address' => '124 Nguyễn Thị Minh Khai, P. Bến Nghé, Quận 1, TP.HCM',
                'education' => 'Thạc sĩ Quản trị Kinh doanh - ĐH Kinh Tế TP.HCM',
                'join' => '2019-01-02', 'contract' => 'Hợp đồng không xác định thời hạn',
                'bank' => 'Vietcombank', 'bank_acc' => '0071000987654', 'tax' => '8384460448',
                'contact_name' => 'Nguyễn Văn Hùng', 'contact_rel' => 'Bố', 'contact_phone' => '0912111222',
                'notes' => 'Người đại diện theo pháp luật của công ty.',
            ],
            // 2. COO
            [
                'code' => 'EMP-002', 'last_name' => 'Phạm Quang', 'first_name' => 'Huy', 'gender' => 'Nam',
                'dept' => 'BGD', 'pos' => 'COO', 'salary' => 48000000, 'role' => 'employee',
                'email' => 'huy.pham@company.com', 'phone' => '0912345678', 'birth' => '1985-08-20',
                'hometown' => 'Đà Nẵng', 'address' => '45 Lê Duẩn, P. Bến Nghé, Quận 1, TP.HCM',
                'education' => 'Thạc sĩ Quản lý Công nghiệp - ĐH Bách Khoa TP.HCM',
                'join' => '2019-06-15', 'contract' => 'Hợp đồng không xác định thời hạn',
                'bank' => 'MB Bank', 'bank_acc' => '1010188999999', 'tax' => '8574761012',
                'contact_name' => 'Phạm Thị Mai', 'contact_rel' => 'Vợ', 'contact_phone' => '0912555666',
                'notes' => 'Ủy quyền ký duyệt chứng từ mua sắm và vận hành.',
            ],
            // 3. BUI TAN THONG (Lead Engineer)
            [
                'code' => 'EMP-003', 'last_name' => 'Bùi Tấn', 'first_name' => 'Thông', 'gender' => 'Nam',
                'dept' => 'IT', 'pos' => 'DEV_LEAD', 'salary' => 32000000, 'role' => 'employee',
                'email' => 'nv.thong@hrpro.com', 'phone' => '0988665544', 'birth' => '2004-01-01',
                'hometown' => 'TP. Hồ Chí Minh', 'address' => '140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM',
                'education' => 'Đại học - ĐH Công Thương TP.HCM (HUIT)',
                'join' => '2023-08-01', 'contract' => 'Hợp đồng không xác định thời hạn',
                'bank' => 'Vietcombank', 'bank_acc' => '2001230938888', 'tax' => '8566173524',
                'contact_name' => 'Bùi Văn Thành', 'contact_rel' => 'Bố', 'contact_phone' => '0988111222',
                'notes' => 'Kỹ sư phụ trách kiến trúc và phát triển phần mềm nội bộ.',
            ],
            // 4. IT LEAD
            [
                'code' => 'EMP-004', 'last_name' => 'Vũ Quốc', 'first_name' => 'Đạt', 'gender' => 'Nam',
                'dept' => 'IT', 'pos' => 'IT_LEAD', 'salary' => 42000000, 'role' => 'employee',
                'email' => 'dat.vu@company.com', 'phone' => '0938123888', 'birth' => '1990-11-12',
                'hometown' => 'Hải Phòng', 'address' => '88 Cộng Hòa, P. 4, Q. Tân Bình, TP.HCM',
                'education' => 'Kỹ sư CNTT - ĐH Khoa Học Tự Nhiên TP.HCM',
                'join' => '2020-03-01', 'contract' => 'Hợp đồng không xác định thời hạn',
                'bank' => 'Techcombank', 'bank_acc' => '19033456789999', 'tax' => '8539349907',
                'contact_name' => 'Vũ Văn Nam', 'contact_rel' => 'Anh trai', 'contact_phone' => '0938111222',
                'notes' => 'Đã hoàn thành chứng chỉ AWS Solutions Architect Professional.',
            ],
            // 5. DEV FE
            [
                'code' => 'EMP-005', 'last_name' => 'Nguyễn Văn', 'first_name' => 'An', 'gender' => 'Nam',
                'dept' => 'IT', 'pos' => 'DEV_FE', 'salary' => 26000000, 'role' => 'employee',
                'email' => 'an.nguyen@company.com', 'phone' => '0977112233', 'birth' => '1999-03-15',
                'hometown' => 'Nam Định', 'address' => '56 Trường Chinh, P. 13, Q. Tân Bình, TP.HCM',
                'education' => 'Cử nhân CNTT - ĐH Công Thương TP.HCM (HUIT)',
                'join' => '2022-04-10', 'contract' => 'Hợp đồng xác định thời hạn (3 năm)',
                'bank' => 'Vietcombank', 'bank_acc' => '1021476444', 'tax' => '8840725567',
                'contact_name' => 'Lê Thị Mai', 'contact_rel' => 'Mẹ', 'contact_phone' => '0977111222',
                'notes' => 'Chuyển từ thử việc sang chính thức từ tháng 06/2022.',
            ],
            // 6. DEV BE
            [
                'code' => 'EMP-006', 'last_name' => 'Lê Hoàng', 'first_name' => 'Long', 'gender' => 'Nam',
                'dept' => 'IT', 'pos' => 'DEV_BE', 'salary' => 28000000, 'role' => 'employee',
                'email' => 'long.le@company.com', 'phone' => '0966445566', 'birth' => '1997-09-24',
                'hometown' => 'Thanh Hóa', 'address' => '23 Hoàng Hoa Thám, P. 12, Q. Tân Bình, TP.HCM',
                'education' => 'Kỹ sư CNTT - ĐH Bách Khoa TP.HCM',
                'join' => '2021-07-01', 'contract' => 'Hợp đồng không xác định thời hạn',
                'bank' => 'Vietcombank', 'bank_acc' => '1051659684', 'tax' => '8949862292',
                'contact_name' => 'Nguyễn Thu Hà', 'contact_rel' => 'Vợ', 'contact_phone' => '0966111222',
                'notes' => 'Đã nộp đủ hồ sơ gốc và chứng chỉ công chứng.',
            ],
            // 7. HR LEAD
            [
                'code' => 'EMP-007', 'last_name' => 'Trần Thị Mai', 'first_name' => 'Phương', 'gender' => 'Nữ',
                'dept' => 'HR', 'pos' => 'HR_LEAD', 'salary' => 35000000, 'role' => 'hr',
                'email' => 'admin@hrpro.com', 'phone' => '0909888999', 'birth' => '1992-06-18',
                'hometown' => 'Hà Nội', 'address' => '15 Thảo Điền, P. Thảo Điền, TP. Thủ Đức, TP.HCM',
                'education' => 'Thạc sĩ Quản trị Nguồn Nhân lực - ĐH Kinh Tế TP.HCM',
                'join' => '2020-02-01', 'contract' => 'Hợp đồng không xác định thời hạn',
                'bank' => 'Techcombank', 'bank_acc' => '1903344556677', 'tax' => '8604434143',
                'contact_name' => 'Trần Văn Hải', 'contact_rel' => 'Bố', 'contact_phone' => '0909111222',
                'notes' => 'Quản trị viên phụ trách phân quyền và phê duyệt toàn hệ thống.',
            ],
            // 8. HR REC
            [
                'code' => 'EMP-008', 'last_name' => 'Ngô Thị Kim', 'first_name' => 'Ngân', 'gender' => 'Nữ',
                'dept' => 'HR', 'pos' => 'HR_REC', 'salary' => 17500000, 'role' => 'employee',
                'email' => 'ngan.ngo@company.com', 'phone' => '0989223344', 'birth' => '1998-12-05',
                'hometown' => 'Cần Thơ', 'address' => '42 Phan Xích Long, P. 2, Q. Phú Nhuận, TP.HCM',
                'education' => 'Cử nhân Quản trị Nhân lực - ĐH Mở TP.HCM',
                'join' => '2022-03-01', 'contract' => 'Hợp đồng xác định thời hạn (3 năm)',
                'bank' => 'VPBank', 'bank_acc' => '1568902345', 'tax' => '8601167627',
                'contact_name' => 'Ngô Văn Toàn', 'contact_rel' => 'Bố', 'contact_phone' => '0989111222',
                'notes' => null,
            ],
            // 9. HR CB
            [
                'code' => 'EMP-009', 'last_name' => 'Hoàng Thùy', 'first_name' => 'Linh', 'gender' => 'Nữ',
                'dept' => 'HR', 'pos' => 'HR_CB', 'salary' => 19000000, 'role' => 'employee',
                'email' => 'linh.hoang@company.com', 'phone' => '0918776655', 'birth' => '1999-07-21',
                'hometown' => 'Nghệ An', 'address' => '108 Trần Huy Liệu, P. 15, Q. Phú Nhuận, TP.HCM',
                'education' => 'Cử nhân Kinh tế Lao động - ĐH Lao động Xã hội CS2',
                'join' => '2022-05-15', 'contract' => 'Hợp đồng xác định thời hạn (3 năm)',
                'bank' => 'ACB', 'bank_acc' => '234567891', 'tax' => '8493021948',
                'contact_name' => 'Hoàng Văn Đức', 'contact_rel' => 'Bố', 'contact_phone' => '0918111222',
                'notes' => 'Chuyên viên phụ trách bảng lương và bảo hiểm xã hội.',
            ],
            // 10. ACC LEAD
            [
                'code' => 'EMP-010', 'last_name' => 'Lê Thanh', 'first_name' => 'Bình', 'gender' => 'Nam',
                'dept' => 'KT', 'pos' => 'ACC_LEAD', 'salary' => 38000000, 'role' => 'employee',
                'email' => 'binh.le@company.com', 'phone' => '0908112233', 'birth' => '1988-02-14',
                'hometown' => 'Thừa Thiên Huế', 'address' => '72 Nguyễn Văn Trỗi, P. 8, Q. Phú Nhuận, TP.HCM',
                'education' => 'Thạc sĩ Tài chính - Kế toán - ĐH Kinh Tế TP.HCM',
                'join' => '2019-11-01', 'contract' => 'Hợp đồng không xác định thời hạn',
                'bank' => 'VietinBank', 'bank_acc' => '108000456789', 'tax' => '8392019485',
                'contact_name' => 'Trần Thị Thu', 'contact_rel' => 'Vợ', 'contact_phone' => '0908555666',
                'notes' => 'Có chứng chỉ Kế toán trưởng do Bộ Tài chính cấp.',
            ],
            // 11. ACC STAFF 1
            [
                'code' => 'EMP-011', 'last_name' => 'Dương Ngọc', 'first_name' => 'Hương', 'gender' => 'Nữ',
                'dept' => 'KT', 'pos' => 'ACC_STAFF', 'salary' => 18000000, 'role' => 'employee',
                'email' => 'huong.duong@company.com', 'phone' => '0933556677', 'birth' => '1996-10-30',
                'hometown' => 'Quảng Nam', 'address' => '19 Cách Mạng Tháng 8, P. 7, Q. Tân Bình, TP.HCM',
                'education' => 'Cử nhân Kế toán - ĐH Tài chính Marketing',
                'join' => '2021-08-01', 'contract' => 'Hợp đồng xác định thời hạn (3 năm)',
                'bank' => 'Vietcombank', 'bank_acc' => '0071001234567', 'tax' => '8493028475',
                'contact_name' => 'Dương Văn Hải', 'contact_rel' => 'Bố', 'contact_phone' => '0933111222',
                'notes' => null,
            ],
            // 12. DEVOPS
            [
                'code' => 'EMP-012', 'last_name' => 'Hoàng Minh', 'first_name' => 'Tuấn', 'gender' => 'Nam',
                'dept' => 'IT', 'pos' => 'DEVOPS', 'salary' => 36000000, 'role' => 'employee',
                'email' => 'tuan.hoang@company.com', 'phone' => '0907223344', 'birth' => '1995-05-19',
                'hometown' => 'Vĩnh Phúc', 'address' => '304 Bạch Đằng, P. 14, Q. Bình Thạnh, TP.HCM',
                'education' => 'Kỹ sư Mạng máy tính & Viễn thông - ĐH CNTT TP.HCM (UIT)',
                'join' => '2021-03-15', 'contract' => 'Hợp đồng không xác định thời hạn',
                'bank' => 'MB Bank', 'bank_acc' => '0907223344', 'tax' => '8503928475',
                'contact_name' => 'Hoàng Văn Lâm', 'contact_rel' => 'Bố', 'contact_phone' => '0907111222',
                'notes' => 'Quản trị hệ thống máy chủ và bảo mật mạng.',
            ],
            // 13. SALE LEAD
            [
                'code' => 'EMP-013', 'last_name' => 'Lê Minh', 'first_name' => 'Đức', 'gender' => 'Nam',
                'dept' => 'KD', 'pos' => 'SALE_LEAD', 'salary' => 36000000, 'role' => 'employee',
                'email' => 'duc.le@company.com', 'phone' => '0913998877', 'birth' => '1991-08-03',
                'hometown' => 'Quảng Ngãi', 'address' => '58 Bàu Cát 2, P. 14, Q. Tân Bình, TP.HCM',
                'education' => 'Cử nhân Quản trị Kinh doanh - ĐH Kinh Tế TP.HCM',
                'join' => '2020-09-01', 'contract' => 'Hợp đồng không xác định thời hạn',
                'bank' => 'Techcombank', 'bank_acc' => '19033488991122', 'tax' => '8493019283',
                'contact_name' => 'Lê Văn Quyết', 'contact_rel' => 'Bố', 'contact_phone' => '0913111222',
                'notes' => null,
            ],
            // 14. QA TESTER
            [
                'code' => 'EMP-014', 'last_name' => 'Phạm Quỳnh', 'first_name' => 'Trang', 'gender' => 'Nữ',
                'dept' => 'IT', 'pos' => 'TESTER', 'salary' => 17000000, 'role' => 'employee',
                'email' => 'trang.pham@company.com', 'phone' => '0978334455', 'birth' => '1999-11-08',
                'hometown' => 'Bắc Ninh', 'address' => '18 Phan Đăng Lưu, P. 6, Q. Bình Thạnh, TP.HCM',
                'education' => 'Cử nhân CNTT - ĐH Công Thương TP.HCM (HUIT)',
                'join' => '2022-10-01', 'contract' => 'Hợp đồng xác định thời hạn (3 năm)',
                'bank' => 'VPBank', 'bank_acc' => '198273645', 'tax' => '8594039281',
                'contact_name' => 'Phạm Văn Hòa', 'contact_rel' => 'Bố', 'contact_phone' => '0978111222',
                'notes' => 'Chuẩn bị làm thủ tục gia hạn hợp đồng lao động đợt tới.',
            ],
            // 15. MKT LEAD
            [
                'code' => 'EMP-015', 'last_name' => 'Vũ Thảo', 'first_name' => 'Vy', 'gender' => 'Nữ',
                'dept' => 'MKT', 'pos' => 'MKT_LEAD', 'salary' => 32000000, 'role' => 'employee',
                'email' => 'vy.vu@company.com', 'phone' => '0902446688', 'birth' => '1994-12-10',
                'hometown' => 'Khánh Hòa', 'address' => '37 Nguyễn Đình Chiểu, P. Đa Kao, Q. 1, TP.HCM',
                'education' => 'Thạc sĩ Marketing - ĐH Quốc Tế RMIT',
                'join' => '2021-02-15', 'contract' => 'Hợp đồng không xác định thời hạn',
                'bank' => 'Vietcombank', 'bank_acc' => '0071005544332', 'tax' => '8493018475',
                'contact_name' => 'Vũ Đình Cường', 'contact_rel' => 'Bố', 'contact_phone' => '0902111222',
                'notes' => null,
            ],
            // 16. SALE B2B
            [
                'code' => 'EMP-016', 'last_name' => 'Phan Nhật', 'first_name' => 'Quang', 'gender' => 'Nam',
                'dept' => 'KD', 'pos' => 'SALE_STAFF', 'salary' => 20000000, 'role' => 'employee',
                'email' => 'quang.phan@company.com', 'phone' => '0968119922', 'birth' => '1997-01-26',
                'hometown' => 'Đồng Nai', 'address' => '12 Âu Cơ, P. 9, Q. Tân Bình, TP.HCM',
                'education' => 'Cử nhân Thương mại Quốc tế - ĐH Kinh Tế Luật',
                'join' => '2022-06-01', 'contract' => 'Hợp đồng xác định thời hạn (3 năm)',
                'bank' => 'MB Bank', 'bank_acc' => '0968119922', 'tax' => '8504938271',
                'contact_name' => 'Phan Văn Hậu', 'contact_rel' => 'Bố', 'contact_phone' => '0968111222',
                'notes' => null,
            ],
            // 17. ACC STAFF 2
            [
                'code' => 'EMP-017', 'last_name' => 'Phạm Thùy', 'first_name' => 'Linh', 'gender' => 'Nữ',
                'dept' => 'KT', 'pos' => 'ACC_STAFF', 'salary' => 15000000, 'role' => 'employee',
                'email' => 'linh.pham@company.com', 'phone' => '0945667788', 'birth' => '2000-04-12',
                'hometown' => 'Bình Dương', 'address' => '215 Điện Biên Phủ, P. 15, Q. Bình Thạnh, TP.HCM',
                'education' => 'Cử nhân Kế toán Doanh nghiệp - ĐH Công Thương TP.HCM (HUIT)',
                'join' => '2023-01-10', 'contract' => 'Hợp đồng xác định thời hạn (1 năm)',
                'bank' => 'Techcombank', 'bank_acc' => '19033477889900', 'tax' => '8604938271',
                'contact_name' => 'Phạm Văn Tuấn', 'contact_rel' => 'Bố', 'contact_phone' => '0945111222',
                'notes' => null,
            ],
            // 18. MKT CONTENT
            [
                'code' => 'EMP-018', 'last_name' => 'Đỗ Tuấn', 'first_name' => 'Kiệt', 'gender' => 'Nam',
                'dept' => 'MKT', 'pos' => 'MKT_CONTENT', 'salary' => 15000000, 'role' => 'employee',
                'email' => 'kiet.do@company.com', 'phone' => '0979881122', 'birth' => '2001-07-04',
                'hometown' => 'Tiền Giang', 'address' => '84 Hoàng Văn Thụ, P. 4, Q. Tân Bình, TP.HCM',
                'education' => 'Cử nhân Báo chí & Truyền thông - ĐH KHXH&NV TP.HCM',
                'join' => '2023-03-01', 'contract' => 'Hợp đồng xác định thời hạn (1 năm)',
                'bank' => 'ACB', 'bank_acc' => '345678912', 'tax' => '8604938299',
                'contact_name' => 'Đỗ Văn Thành', 'contact_rel' => 'Bố', 'contact_phone' => '0979111222',
                'notes' => 'Hợp đồng xác định thời hạn 1 năm, chuẩn bị xét duyệt tái ký.',
            ],
            // 19. CSKH
            [
                'code' => 'EMP-019', 'last_name' => 'Trần Thị Thu', 'first_name' => 'Hà', 'gender' => 'Nữ',
                'dept' => 'KD', 'pos' => 'SALE_STAFF', 'salary' => 19000000, 'role' => 'employee',
                'email' => 'ha.tran@company.com', 'phone' => '0984556611', 'birth' => '1998-09-17',
                'hometown' => 'Lâm Đồng', 'address' => '49 Lý Thường Kiệt, P. 7, Q. Tân Bình, TP.HCM',
                'education' => 'Cử nhân Ngôn ngữ Anh - ĐH Ngoại Ngữ Tin Học TP.HCM (HUFLIT)',
                'join' => '2022-07-15', 'contract' => 'Hợp đồng xác định thời hạn (3 năm)',
                'bank' => 'Vietcombank', 'bank_acc' => '0071008899776', 'tax' => '8504938210',
                'contact_name' => 'Trần Văn Tiến', 'contact_rel' => 'Bố', 'contact_phone' => '0984111222',
                'notes' => 'Đã nộp giấy tờ đăng ký giảm trừ người phụ thuộc.',
            ],
            // 20. UI/UX DESIGNER
            [
                'code' => 'EMP-020', 'last_name' => 'Nguyễn Khánh', 'first_name' => 'Huyền', 'gender' => 'Nữ',
                'dept' => 'MKT', 'pos' => 'MKT_DESIGN', 'salary' => 18500000, 'role' => 'employee',
                'email' => 'huyen.nguyen@company.com', 'phone' => '0919223366', 'birth' => '2000-02-18',
                'hometown' => 'An Giang', 'address' => '15 Nguyễn Trãi, P. Bến Thành, Q. 1, TP.HCM',
                'education' => 'Cử nhân Thiết kế Đồ họa - ĐH Kiến Trúc TP.HCM',
                'join' => '2023-02-01', 'contract' => 'Hợp đồng xác định thời hạn (1 năm)',
                'bank' => 'TPBank', 'bank_acc' => '0129384756', 'tax' => '8604938102',
                'contact_name' => 'Nguyễn Văn Quang', 'contact_rel' => 'Bố', 'contact_phone' => '0919111222',
                'notes' => null,
            ],
            // 21. DIGITAL MARKETING
            [
                'code' => 'EMP-021', 'last_name' => 'Trịnh Minh', 'first_name' => 'Khang', 'gender' => 'Nam',
                'dept' => 'MKT', 'pos' => 'MKT_CONTENT', 'salary' => 18000000, 'role' => 'employee',
                'email' => 'khang.trinh@company.com', 'phone' => '0937889900', 'birth' => '1998-05-30',
                'hometown' => 'Kiên Giang', 'address' => '62 Sư Vạn Hạnh, P. 12, Q. 10, TP.HCM',
                'education' => 'Cử nhân Thương mại Điện tử - ĐH Công Nghệ TP.HCM (HUTECH)',
                'join' => '2022-11-01', 'contract' => 'Hợp đồng xác định thời hạn (3 năm)',
                'bank' => 'VPBank', 'bank_acc' => '201928374', 'tax' => '8504938199',
                'contact_name' => 'Trịnh Văn Hưng', 'contact_rel' => 'Bố', 'contact_phone' => '0937111222',
                'notes' => null,
            ],
            // 22. HR INTERN
            [
                'code' => 'EMP-022', 'last_name' => 'Lâm Mỹ', 'first_name' => 'Duyên', 'gender' => 'Nữ',
                'dept' => 'HR', 'pos' => 'HR_REC', 'salary' => 12000000, 'role' => 'employee',
                'email' => 'duyen.lam@company.com', 'phone' => '0981335577', 'birth' => '2002-09-09',
                'hometown' => 'Bến Tre', 'address' => '104 Nguyễn Gia Trí, P. 25, Q. Bình Thạnh, TP.HCM',
                'education' => 'Đại học - ĐH Công Thương TP.HCM (HUIT)',
                'join' => '2024-02-15', 'contract' => 'Hợp đồng thực tập sinh tiềm năng',
                'bank' => 'Vietcombank', 'bank_acc' => '0071009988112', 'tax' => '8704938100',
                'contact_name' => 'Lâm Văn Phước', 'contact_rel' => 'Bố', 'contact_phone' => '0981111222',
                'notes' => 'Thực tập sinh tốt nghiệp khoa Quản trị Kinh doanh.',
            ],
        ];

        $employeeModels = [];

        foreach ($employeesData as $idx => $empData) {
            $fullName = $empData['last_name'] . ' ' . $empData['first_name'];
            $avatarPath = 'uploads/avatars/avatar_' . ($idx + 1) . '.jpg';
            $password = ($empData['role'] === 'hr' || $empData['email'] === 'admin@hrpro.com') ? $adminPassword : $defaultPassword;

            $user = User::create([
                'name' => $fullName,
                'email' => $empData['email'],
                'password' => $password,
                'role' => $empData['role'],
                'avatar' => $avatarPath,
                'is_active' => true,
                'last_login_at' => Carbon::now()->subHours(rand(1, 24)),
            ]);

            $emp = Employee::create([
                'user_id' => $user->id,
                'employee_code' => $empData['code'],
                'first_name' => $empData['first_name'],
                'last_name' => $empData['last_name'],
                'full_name' => $fullName,
                'avatar' => $avatarPath,
                'gender' => $empData['gender'],
                'birth_date' => $empData['birth'],
                'id_card' => '079' . rand(180, 204) . sprintf('%06d', rand(100000, 999999)),
                'phone' => $empData['phone'],
                'email' => $empData['email'],
                'address' => $empData['address'],
                'hometown' => $empData['hometown'],
                'department_id' => $deptModels[$empData['dept']]->id,
                'position_id' => $posModels[$empData['pos']]->id,
                'join_date' => $empData['join'],
                'contract_type' => $empData['contract'],
                'salary' => $empData['salary'],
                'status' => 'active',
                'bank_name' => $empData['bank'],
                'bank_account_number' => $empData['bank_acc'],
                'tax_code' => $empData['tax'],
                'emergency_contact_name' => $empData['contact_name'],
                'emergency_contact_phone' => $empData['contact_phone'],
                'emergency_contact_relation' => $empData['contact_rel'],
                'education' => $empData['education'],
                'notes' => $empData['notes'],
            ]);

            $employeeModels[] = $emp;
        }

        // Tạo thêm tài khoản phụ hr@company.com nếu cần đăng nhập song song
        if (!User::where('email', 'hr@company.com')->exists()) {
            User::create([
                'name' => 'Trần Thị Mai Phương',
                'email' => 'hr@company.com',
                'password' => $adminPassword,
                'role' => 'hr',
                'avatar' => 'uploads/avatars/avatar_7.jpg',
                'is_active' => true,
                'last_login_at' => Carbon::now(),
            ]);
        }

        // Thiết lập mối quan hệ Quản lý (manager_id)
        $ceo = $employeeModels[0];    // Nam
        $coo = $employeeModels[1];    // Huy
        $thong = $employeeModels[2];  // Thông
        $itLead = $employeeModels[3]; // Đạt
        $hrLead = $employeeModels[6]; // Phương
        $accLead = $employeeModels[9]; // Bình
        $saleLead = $employeeModels[12]; // Đức
        $mktLead = $employeeModels[14]; // Vy

        $leadMap = [
            'IT' => $itLead->id,
            'HR' => $hrLead->id,
            'KT' => $accLead->id,
            'KD' => $saleLead->id,
            'MKT' => $mktLead->id,
        ];

        foreach ($employeeModels as $emp) {
            if ($emp->id == $ceo->id) continue;
            if (in_array($emp->id, [$coo->id, $itLead->id, $hrLead->id, $accLead->id, $saleLead->id, $mktLead->id])) {
                $emp->update(['manager_id' => $ceo->id]);
            } else {
                $deptCode = $emp->department->code;
                $emp->update(['manager_id' => $leadMap[$deptCode] ?? $ceo->id]);
            }
        }

        // 4. Cham cong Thuc te co Anh Chup Camera (Tháng 10/2026 và đầu tháng 11/2026)
        $startDate = Carbon::create(2026, 10, 1);
        $endDate = Carbon::create(2026, 10, 31);
        $period = new \DatePeriod($startDate, new \DateInterval('P1D'), $endDate->copy()->addDay());

        $lateNotes = [null, null, 'Kẹt xe tuyến đường giờ cao điểm', 'Mưa lớn ngập đường cục bộ', 'Hỏng xe trên đường đến công ty', 'Họp đột xuất với đối tác ngoài văn phòng'];
        $userAgents = [
            'Chrome 128 (Windows 11)',
            'Edge 124 (Windows 11)',
            'Chrome 126 (macOS Sonoma)',
            'Safari 17.4 (iOS / iPhone)',
            'Chrome Mobile (Android 14)',
            'Firefox 125 (Windows 10)',
        ];
        $attendancesToInsert = [];

        foreach ($period as $dt) {
            $date = Carbon::instance($dt);
            if ($date->isWeekend()) {
                continue;
            }

            $dateStr = $date->format('Y-m-d');

            foreach ($employeeModels as $emp) {
                if ($emp->join_date && $emp->join_date->gt($date)) {
                    continue;
                }

                $rand = rand(1, 100);

                if ($rand <= 88) {
                    // Di dung gio
                    $inHour = (rand(1, 10) <= 8) ? 7 : 8;
                    $inMinute = ($inHour == 7) ? rand(45, 59) : 0;
                    $checkIn = sprintf('%02d:%02d:00', $inHour, $inMinute);

                    $outHour = rand(17, 19);
                    $outMinute = rand(30, 50);
                    $checkOut = sprintf('%02d:%02d:00', $outHour, $outMinute);
                    $workHours = 8.0 + ($outHour >= 18 ? ($outHour - 17.5) : 0);

                    $attendancesToInsert[] = [
                        'employee_id' => $emp->id,
                        'date' => $dateStr,
                        'check_in' => $checkIn,
                        'check_out' => $checkOut,
                        'status' => 'present',
                        'work_hours' => round($workHours, 2),
                        'overtime_hours' => ($workHours > 8.0) ? round($workHours - 8.0, 2) : 0,
                        'late_minutes' => 0,
                        'early_minutes' => 0,
                        'ip_address' => '192.168.1.' . rand(10, 150),
                        'device' => $userAgents[array_rand($userAgents)],
                        'photo_in' => 'uploads/attendances/att_in_' . $emp->id . '.jpg',
                        'photo_out' => null,
                        'location' => 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM',
                        'note' => null,
                        'created_at' => $date->copy()->setTime($inHour, $inMinute),
                        'updated_at' => $date->copy()->setTime($outHour, $outMinute),
                    ];
                } elseif ($rand <= 96) {
                    // Di muon
                    $lateMin = rand(6, 25);
                    $checkIn = sprintf('08:%02d:00', $lateMin);
                    $checkOut = '17:45:00';

                    $attendancesToInsert[] = [
                        'employee_id' => $emp->id,
                        'date' => $dateStr,
                        'check_in' => $checkIn,
                        'check_out' => $checkOut,
                        'status' => 'late',
                        'work_hours' => 7.8,
                        'overtime_hours' => 0,
                        'late_minutes' => $lateMin,
                        'early_minutes' => 0,
                        'ip_address' => '192.168.1.' . rand(10, 150),
                        'device' => $userAgents[array_rand($userAgents)],
                        'photo_in' => 'uploads/attendances/att_in_' . $emp->id . '.jpg',
                        'photo_out' => null,
                        'location' => 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM',
                        'note' => $lateNotes[array_rand($lateNotes)],
                        'created_at' => $date->copy()->setTime(8, $lateMin),
                        'updated_at' => $date->copy()->setTime(17, 45),
                    ];
                }
            }
        }

        // Chèn vào CSDL theo từng batch 100 bản ghi để tối ưu
        foreach (array_chunk($attendancesToInsert, 100) as $chunk) {
            DB::table('attendances')->insert($chunk);
        }

        // 5. Don xin nghi phep (Leave Requests thuc te)
        $adminUserId = $employeeModels[6]->user_id; // HR Lead Phuong

        $leaveData = [
            [
                'emp' => $employeeModels[2]->id, // Thong
                'type' => 'annual',
                'start' => '2026-10-16', 'end' => '2026-10-16', 'days' => 1.0,
                'reason' => 'Nghỉ phép giải quyết công việc cá nhân gia đình',
                'status' => 'approved',
                'approved_by' => $adminUserId,
                'approval_note' => 'Đã duyệt trừ vào quỹ phép năm còn lại',
            ],
            [
                'emp' => $employeeModels[4]->id, // An
                'type' => 'annual',
                'start' => '2026-10-12', 'end' => '2026-10-13', 'days' => 2.0,
                'reason' => 'Nghỉ phép đi du lịch cùng gia đình tại Đà Lạt',
                'status' => 'approved',
                'approved_by' => $adminUserId,
                'approval_note' => 'Đã duyệt theo phép năm',
            ],
            [
                'emp' => $employeeModels[5]->id, // Long
                'type' => 'sick',
                'start' => '2026-10-20', 'end' => '2026-10-21', 'days' => 2.0,
                'reason' => 'Bị cảm sốt theo dõi y tế có giấy khám của bác sĩ',
                'status' => 'approved',
                'approved_by' => $adminUserId,
                'approval_note' => 'Đã duyệt chế độ nghỉ ốm hưởng BHXH',
            ],
            [
                'emp' => $employeeModels[12]->id, // Duc
                'type' => 'business',
                'start' => '2026-10-26', 'end' => '2026-10-27', 'days' => 2.0,
                'reason' => 'Đi công tác Hà Nội ký kết hợp đồng với đối tác',
                'status' => 'approved',
                'approved_by' => $adminUserId,
                'approval_note' => 'Đã phê duyệt công tác phí theo quy chế',
            ],
            [
                'emp' => $employeeModels[7]->id, // Ngan
                'type' => 'annual',
                'start' => '2026-11-04', 'end' => '2026-11-05', 'days' => 2.0,
                'reason' => 'Về quê ăn cưới em gái ruột',
                'status' => 'pending',
                'approved_by' => null,
                'approval_note' => null,
            ],
            [
                'emp' => $employeeModels[13]->id, // Trang
                'type' => 'unpaid',
                'start' => '2026-11-06', 'end' => '2026-11-06', 'days' => 1.0,
                'reason' => 'Giải quyết việc riêng gia đình đột xuất',
                'status' => 'pending',
                'approved_by' => null,
                'approval_note' => null,
            ],
            [
                'emp' => $employeeModels[16]->id, // Linh
                'type' => 'annual',
                'start' => '2026-10-22', 'end' => '2026-10-22', 'days' => 1.0,
                'reason' => 'Đi thi sát hạch bằng lái xe ô tô',
                'status' => 'rejected',
                'approved_by' => $adminUserId,
                'approval_note' => 'Trùng thời điểm quyết toán thuế cuối tháng, vui lòng dời sang tháng sau',
            ],
        ];

        foreach ($leaveData as $lv) {
            LeaveRequest::create([
                'employee_id' => $lv['emp'],
                'leave_type' => $lv['type'],
                'start_date' => $lv['start'],
                'end_date' => $lv['end'],
                'total_days' => $lv['days'],
                'reason' => $lv['reason'],
                'status' => $lv['status'],
                'approved_by' => $lv['approved_by'],
                'approval_note' => $lv['approval_note'],
            ]);
        }

        // 6. Tinh Bang Luong Thang 10/2026 (Payroll tu dong cho tat ca 22 nhan su)
        $standardWorkDays = 22;
        foreach ($employeeModels as $emp) {
            $baseSalary = (float)$emp->salary;

            // Thống kê công từ bảng attendances tháng 10
            $attStats = Attendance::where('employee_id', $emp->id)
                ->whereBetween('date', ['2026-10-01', '2026-10-31'])
                ->selectRaw('COUNT(*) as total_days, SUM(overtime_hours) as ot_hours, SUM(late_minutes) as total_late')
                ->first();

            $actualDays = min(22, max(20, (int)($attStats->total_days ?? 22)));
            $otHours = round((float)($attStats->ot_hours ?? 0), 2);
            $lateCount = (int)(Attendance::where('employee_id', $emp->id)
                ->whereBetween('date', ['2026-10-01', '2026-10-31'])
                ->where('status', 'late')
                ->count());

            // Công thức chuẩn doanh nghiệp
            $hourlyRate = ($baseSalary / $standardWorkDays) / 8;
            $overtimePay = round($hourlyRate * 1.5 * $otHours);

            // Phụ cấp ăn trưa 730,000 + phụ cấp chức vụ
            $isLeader = in_array($emp->position->level, ['Giám đốc', 'Trưởng phòng']);
            $allowance = 730000 + ($isLeader ? 2500000 : 500000);
            $bonus = ($actualDays >= 22 && $lateCount == 0) ? 1000000 : 0;
            $lateDeduction = $lateCount * 100000;

            // Trích BHXH 10.5% (BHXH 8%, BHYT 1.5%, BHTN 1%), mức trần 36,000,000
            $insuredSalary = min($baseSalary, 36000000);
            $socialInsurance = round($insuredSalary * 0.105);

            // Thuế TNCN lũy tiến
            $taxableIncome = max(0, $baseSalary - 11000000 - $socialInsurance);
            $tax = 0;
            if ($taxableIncome > 0) {
                if ($taxableIncome <= 5000000) {
                    $tax = $taxableIncome * 0.05;
                } elseif ($taxableIncome <= 10000000) {
                    $tax = (5000000 * 0.05) + (($taxableIncome - 5000000) * 0.10);
                } else {
                    $tax = (5000000 * 0.05) + (5000000 * 0.10) + (($taxableIncome - 10000000) * 0.15);
                }
            }
            $tax = round($tax);

            // Lương thực tế theo ngày công
            $salaryByWorkDays = round(($baseSalary / $standardWorkDays) * $actualDays);
            $netSalary = $salaryByWorkDays + $overtimePay + $allowance + $bonus - $lateDeduction - $socialInsurance - $tax;

            Payroll::create([
                'employee_id' => $emp->id,
                'month' => 10,
                'year' => 2026,
                'base_salary' => $baseSalary,
                'standard_days' => $standardWorkDays,
                'actual_days' => $actualDays,
                'overtime_hours' => $otHours,
                'overtime_pay' => $overtimePay,
                'allowance' => $allowance,
                'late_penalty' => $lateDeduction,
                'insurance' => $socialInsurance,
                'tax' => $tax,
                'net_salary' => $netSalary,
                'status' => 'paid',
                'paid_at' => '2026-11-05 09:00:00',
                'note' => 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản ' . $emp->bank_name . ' (' . $emp->bank_account_number . ').',
            ]);
        }

        // 7. Thong bao noi bo doanh nghiep (Announcements)
        $announcements = [
            [
                'title' => 'Thông báo vinh danh tập thể và cá nhân có thành tích xuất sắc Quý 3/2026',
                'content' => 'Ban Giám đốc xin chúc mừng tập thể Phòng Kỹ thuật & Công nghệ cùng các cá nhân đã hoàn thành đúng tiến độ các dự án trọng điểm trong Quý 3/2026. Công ty quyết định trao thưởng khích lệ tinh thần làm việc của toàn thể cán bộ nhân viên.',
                'category' => 'Khen thưởng',
                'is_pinned' => true,
                'published_at' => Carbon::create(2026, 11, 01, 8, 30),
            ],
            [
                'title' => 'Quy định chấm công trực tuyến và điểm danh hình ảnh camera',
                'content' => 'Nhằm nâng cao tính tiện lợi và minh bạch trong ghi nhận thời gian làm việc, toàn thể nhân viên thực hiện chấm công Check-in / Check-out qua cổng thông tin nội bộ HRPro. Hệ thống hỗ trợ Điểm danh nhanh 1 chạm và Chụp ảnh camera xác thực.',
                'category' => 'Nội quy',
                'is_pinned' => true,
                'published_at' => Carbon::create(2026, 10, 28, 9, 0),
            ],
            [
                'title' => 'Kế hoạch khám sức khỏe định kỳ doanh nghiệp năm 2026',
                'content' => 'Công ty tổ chức khám sức khỏe tổng quát định kỳ vào sáng thứ Bảy ngày 15/11 tại Bệnh viện Quốc tế Hoàn Mỹ. Đề nghị toàn thể nhân sự chú ý nhịn ăn sáng trước khi lấy mẫu máu xét nghiệm.',
                'category' => 'Phúc lợi',
                'is_pinned' => false,
                'published_at' => Carbon::create(2026, 10, 20, 14, 30),
            ],
            [
                'title' => 'Đăng ký tham gia Giải bóng đá giao hữu Doanh nghiệp ICT 2026',
                'content' => 'Giải bóng đá phong trào thường niên giữa các công ty khối công nghệ sẽ khai mạc vào ngày 22/11 tới tại sân bóng Chảo Lửa. Các phòng ban gửi danh sách vận động viên cho phòng Nhân sự trước ngày 18/11.',
                'category' => 'Hoạt động',
                'is_pinned' => false,
                'published_at' => Carbon::create(2026, 10, 10, 10, 0),
            ],
        ];

        foreach ($announcements as $ann) {
            Announcement::create([
                'title' => $ann['title'],
                'content' => $ann['content'],
                'category' => $ann['category'],
                'author_id' => $employeeModels[0]->user_id,
                'is_pinned' => $ann['is_pinned'],
                'published_at' => $ann['published_at'],
            ]);
        }
    }
}
