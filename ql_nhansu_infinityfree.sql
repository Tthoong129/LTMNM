-- ====================================================================
-- HỆ THỐNG QUẢN LÝ NHÂN SỰ & CHẤM CÔNG DOANH NGHIỆP - HRPRO HRM
-- Đồ án: Chuyên đề Phát triển Ứng dụng Web (PHP Laravel & MySQL)
-- Sinh viên thực hiện: Bùi Tấn Thông (MSSV: 2001230938 - Lớp: 14DHTH07)
-- Trường: Đại học Công Thương TP.HCM (HUIT)
-- Ngày tạo: 16/11/2026
-- Chuẩn mã hóa: UTF-8 Unicode (utf8mb4_unicode_ci)
-- ====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

-- --------------------------------------------------------------------
-- 1. BẢNG PHÒNG BAN (departments) - Cơ cấu tổ chức phòng ban doanh nghiệp
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `departments`;
CREATE TABLE `departments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `manager_name` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `budget` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `departments_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `departments`
INSERT INTO `departments` (`id`, `code`, `name`, `description`, `manager_name`, `phone`, `email`, `location`, `budget`, `status`, `created_at`, `updated_at`) VALUES
    (1, 'BGD', 'Ban Giám đốc', 'Hội đồng quản trị và điều hành toàn bộ chiến lược phát triển công ty', 'Nguyễn Hoàng Nam', '02838123456', 'bgd@hrpro.com', 'Tầng 12, Tòa nhà Innovation Center, Quận 1, TP.HCM', '1200000000.00', 'active', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (2, 'IT', 'Phòng Kỹ thuật & Công nghệ', 'Nghiên cứu, phát triển kiến trúc hệ thống, phát triển phần mềm và hạ tầng Cloud', 'Vũ Quốc Đạt', '02838123457', 'it@hrpro.com', 'Tầng 10, Tòa nhà Innovation Center, Quận 1, TP.HCM', '850000000.00', 'active', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (3, 'HR', 'Phòng Nhân sự & Hành chính', 'Hoạch định nhân sự, thu hút nhân tài, đào tạo, C&B và xây dựng văn hóa doanh nghiệp', 'Trần Thị Mai Phương', '02838123458', 'hr@hrpro.com', 'Tầng 9, Tòa nhà Innovation Center, Quận 1, TP.HCM', '400000000.00', 'active', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (4, 'KT', 'Phòng Kế toán - Tài chính', 'Quản trị dòng tiền, hạch toán kế toán, quyết toán thuế và lập báo cáo tài chính', 'Lê Thanh Bình', '02838123459', 'ketoan@hrpro.com', 'Tầng 9, Tòa nhà Innovation Center, Quận 1, TP.HCM', '300000000.00', 'active', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (5, 'KD', 'Phòng Kinh doanh & Đối tác', 'Phát triển thị trường, kinh doanh giải pháp B2B, quản lý quan hệ khách hàng', 'Lê Minh Đức', '02838123460', 'kinhdoanh@hrpro.com', 'Tầng 8, Tòa nhà Innovation Center, Quận 1, TP.HCM', '600000000.00', 'active', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (6, 'MKT', 'Phòng Tiếp thị & Truyền thông', 'Xây dựng thương hiệu số, chiến dịch truyền thông đa kênh, thiết kế và nội dung số', 'Vũ Thảo Vy', '02838123461', 'marketing@hrpro.com', 'Tầng 8, Tòa nhà Innovation Center, Quận 1, TP.HCM', '500000000.00', 'active', '2026-11-16 08:50:47', '2026-11-16 08:50:47');


-- --------------------------------------------------------------------
-- 2. BẢNG CHỨC VỤ (positions) - Chức danh chuyên môn từng bộ phận
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `positions`;
CREATE TABLE `positions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `code` varchar(30) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `level` varchar(50) NOT NULL DEFAULT 'Nhân viên',
  `base_salary_min` decimal(15,2) NOT NULL DEFAULT 0.00,
  `base_salary_max` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `positions_department_id_foreign` (`department_id`),
  CONSTRAINT `positions_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `positions`
INSERT INTO `positions` (`id`, `department_id`, `code`, `title`, `description`, `level`, `base_salary_min`, `base_salary_max`, `created_at`, `updated_at`) VALUES
    (1, 1, 'CEO', 'Tổng Giám đốc (CEO)', 'Điều hành toàn bộ chiến lược và hoạt động doanh nghiệp', 'Giám đốc', '50000000.00', '100000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (2, 1, 'COO', 'Phó Tổng Giám đốc (COO)', 'Chỉ đạo vận hành và triển khai kế hoạch sản xuất kinh doanh', 'Giám đốc', '40000000.00', '70000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (3, 2, 'IT_LEAD', 'Trưởng phòng Kỹ thuật', 'Quản lý toàn diện đội ngũ công nghệ và kiến trúc phần mềm', 'Trưởng phòng', '35000000.00', '60000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (4, 2, 'DEV_LEAD', 'Kỹ sư Trưởng / Lead Developer', 'Chịu trách nhiệm kỹ thuật lõi, thiết kế CSDL và dẫn dắt đội ngũ phát triển', 'Chuyên viên cao cấp', '28000000.00', '45000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (5, 2, 'DEV_BE', 'Lập trình viên Backend', 'Phát triển API, kiến trúc vi dịch vụ và xử lý logic nghiệp vụ backend', 'Chuyên viên', '20000000.00', '35000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (6, 2, 'DEV_FE', 'Lập trình viên Frontend', 'Xây dựng giao diện người dùng đáp ứng, tương tác thời gian thực', 'Chuyên viên', '18000000.00', '32000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (7, 2, 'DEVOPS', 'Kỹ sư DevOps & Cloud', 'Vận hành hệ thống máy chủ, CI/CD pipeline và giám sát hiệu năng', 'Chuyên viên', '25000000.00', '45000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (8, 2, 'TESTER', 'Chuyên viên Kiểm thử QA/QC', 'Kiểm thử tính năng, kiểm thử tự động và đảm bảo chất lượng phần mềm', 'Chuyên viên', '14000000.00', '24000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (9, 3, 'HR_LEAD', 'Trưởng phòng Nhân sự', 'Quản lý toàn diện công tác nhân sự, chính sách đãi ngộ và tuyển dụng', 'Trưởng phòng', '28000000.00', '45000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (10, 3, 'HR_REC', 'Chuyên viên Tuyển dụng', 'Tìm kiếm, sàng lọc ứng viên và đón tiếp hội nhập nhân sự mới', 'Chuyên viên', '14000000.00', '22000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (11, 3, 'HR_CB', 'Chuyên viên C&B (Lương & Chế độ)', 'Chấm công, tính lương thưởng, bảo hiểm xã hội và thuế TNCN', 'Chuyên viên', '15000000.00', '25000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (12, 4, 'ACC_LEAD', 'Kế toán trưởng', 'Tổ chức bộ máy kế toán, kiểm soát tài chính và ký duyệt chứng từ', 'Trưởng phòng', '30000000.00', '50000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (13, 4, 'ACC_STAFF', 'Kế toán viên', 'Hạch toán sổ sách chứng từ, quản lý thu chi và hóa đơn', 'Nhân viên', '13000000.00', '20000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (14, 5, 'SALE_LEAD', 'Trưởng phòng Kinh doanh', 'Thiết lập mục tiêu doanh số và điều hành đội ngũ kinh doanh', 'Trưởng phòng', '30000000.00', '55000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (15, 5, 'SALE_STAFF', 'Chuyên viên Kinh doanh B2B', 'Tìm kiếm khách hàng doanh nghiệp, tư vấn và đàm phán hợp đồng', 'Chuyên viên', '15000000.00', '30000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (16, 6, 'MKT_LEAD', 'Trưởng phòng Tiếp thị', 'Định hướng chiến lược thương hiệu và phân bổ ngân sách marketing', 'Trưởng phòng', '26000000.00', '45000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (17, 6, 'MKT_CONTENT', 'Chuyên viên Nội dung & Truyền thông', 'Sáng tạo nội dung truyền thông, quản lý mạng xã hội và sự kiện', 'Nhân viên', '12000000.00', '18000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (18, 6, 'MKT_DESIGN', 'Chuyên viên Thiết kế UI/UX & Đồ họa', 'Thiết kế giao diện sản phẩm số, nhận diện thương hiệu và ấn phẩm', 'Chuyên viên', '15000000.00', '24000000.00', '2026-11-16 08:50:47', '2026-11-16 08:50:47');


-- --------------------------------------------------------------------
-- 3. BẢNG TÀI KHOẢN (users) - Phân quyền đăng nhập hệ thống (Admin/HR/Nhân viên)
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'employee',
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `users`
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `avatar`, `is_active`, `last_login_at`, `remember_token`, `created_at`, `updated_at`) VALUES
    (1, 'Nguyễn Hoàng Nam', 'admin@company.com', NULL, '$2y$12$Baa6v4kyxVn.0EprYfjL9erNY5jxW8Sg87pekdBZMz1pv9agdm0d6', 'hr', 'uploads/avatars/avatar_1.jpg', 1, '2026-11-15 17:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (2, 'Phạm Quang Huy', 'huy.pham@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_2.jpg', 1, '2026-11-15 19:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (3, 'Bùi Tấn Thông', 'nv.thong@hrpro.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_3.jpg', 1, '2026-11-15 19:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (4, 'Vũ Quốc Đạt', 'dat.vu@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_4.jpg', 1, '2026-11-15 16:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (5, 'Nguyễn Văn An', 'an.nguyen@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_5.jpg', 1, '2026-11-15 22:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (6, 'Lê Hoàng Long', 'long.le@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_6.jpg', 1, '2026-11-15 12:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (7, 'Trần Thị Mai Phương', 'admin@hrpro.com', NULL, '$2y$12$Baa6v4kyxVn.0EprYfjL9erNY5jxW8Sg87pekdBZMz1pv9agdm0d6', 'hr', 'uploads/avatars/avatar_7.jpg', 1, '2026-11-16 01:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (8, 'Ngô Thị Kim Ngân', 'ngan.ngo@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_8.jpg', 1, '2026-11-15 22:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (9, 'Hoàng Thùy Linh', 'linh.hoang@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_9.jpg', 1, '2026-11-15 16:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (10, 'Lê Thanh Bình', 'binh.le@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_10.jpg', 1, '2026-11-15 10:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (11, 'Dương Ngọc Hương', 'huong.duong@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_11.jpg', 1, '2026-11-15 23:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (12, 'Hoàng Minh Tuấn', 'tuan.hoang@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_12.jpg', 1, '2026-11-15 09:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (13, 'Lê Minh Đức', 'duc.le@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_13.jpg', 1, '2026-11-15 23:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (14, 'Phạm Quỳnh Trang', 'trang.pham@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_14.jpg', 1, '2026-11-16 05:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (15, 'Vũ Thảo Vy', 'vy.vu@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_15.jpg', 1, '2026-11-15 20:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (16, 'Phan Nhật Quang', 'quang.phan@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_16.jpg', 1, '2026-11-16 07:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (17, 'Phạm Thùy Linh', 'linh.pham@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_17.jpg', 1, '2026-11-15 17:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (18, 'Đỗ Tuấn Kiệt', 'kiet.do@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_18.jpg', 1, '2026-11-16 00:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (19, 'Trần Thị Thu Hà', 'ha.tran@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_19.jpg', 1, '2026-11-15 11:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (20, 'Nguyễn Khánh Huyền', 'huyen.nguyen@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_20.jpg', 1, '2026-11-15 09:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (21, 'Trịnh Minh Khang', 'khang.trinh@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_21.jpg', 1, '2026-11-15 14:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (22, 'Lâm Mỹ Duyên', 'duyen.lam@company.com', NULL, '$2y$12$ZcjLDG7NGUh9PzhQaW6nEeMc0xWVoogoPKkcekCZ.EbuuqXkI.7lW', 'employee', 'uploads/avatars/avatar_22.jpg', 1, '2026-11-15 23:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (23, 'Trần Thị Mai Phương', 'hr@company.com', NULL, '$2y$12$Baa6v4kyxVn.0EprYfjL9erNY5jxW8Sg87pekdBZMz1pv9agdm0d6', 'hr', 'uploads/avatars/avatar_7.jpg', 1, '2026-11-16 08:50:47', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47');


-- --------------------------------------------------------------------
-- 4. BẢNG HỒ SƠ NHÂN SỰ (employees) - Thông tin cá nhân, hợp đồng và bảo hiểm
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `employees`;
CREATE TABLE `employees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `employee_code` varchar(30) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `avatar` varchar(500) DEFAULT NULL,
  `gender` enum('Nam','Nữ','Khác') NOT NULL DEFAULT 'Nam',
  `birth_date` date DEFAULT NULL,
  `id_card` varchar(30) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `hometown` varchar(150) DEFAULT NULL,
  `department_id` bigint(20) unsigned DEFAULT NULL,
  `position_id` bigint(20) unsigned DEFAULT NULL,
  `manager_id` bigint(20) unsigned DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `contract_type` varchar(100) NOT NULL DEFAULT 'Hợp đồng xác định thời hạn (1 năm)',
  `salary` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` varchar(30) NOT NULL DEFAULT 'active',
  `bank_name` varchar(100) DEFAULT NULL,
  `bank_account_number` varchar(50) DEFAULT NULL,
  `tax_code` varchar(50) DEFAULT NULL,
  `emergency_contact_name` varchar(100) DEFAULT NULL,
  `emergency_contact_phone` varchar(30) DEFAULT NULL,
  `emergency_contact_relation` varchar(50) DEFAULT NULL,
  `education` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_employee_code_unique` (`employee_code`),
  UNIQUE KEY `employees_email_unique` (`email`),
  KEY `employees_user_id_foreign` (`user_id`),
  KEY `employees_department_id_foreign` (`department_id`),
  KEY `employees_position_id_foreign` (`position_id`),
  KEY `employees_manager_id_foreign` (`manager_id`),
  CONSTRAINT `employees_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employees_manager_id_foreign` FOREIGN KEY (`manager_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employees_position_id_foreign` FOREIGN KEY (`position_id`) REFERENCES `positions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `employees`
INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `first_name`, `last_name`, `full_name`, `avatar`, `gender`, `birth_date`, `id_card`, `phone`, `email`, `address`, `hometown`, `department_id`, `position_id`, `manager_id`, `join_date`, `contract_type`, `salary`, `status`, `bank_name`, `bank_account_number`, `tax_code`, `emergency_contact_name`, `emergency_contact_phone`, `emergency_contact_relation`, `education`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
    (1, 1, 'EMP-001', 'Nam', 'Nguyễn Hoàng', 'Nguyễn Hoàng Nam', 'uploads/avatars/avatar_1.jpg', 'Nam', '1982-05-14', '079188298380', '0903123456', 'admin@company.com', '124 Nguyễn Thị Minh Khai, P. Bến Nghé, Quận 1, TP.HCM', 'Hà Nội', 1, 1, NULL, '2019-01-02', 'Hợp đồng không xác định thời hạn', '65000000.00', 'active', 'Vietcombank', '0071000987654', '8384460448', 'Nguyễn Văn Hùng', '0912111222', 'Bố', 'Thạc sĩ Quản trị Kinh doanh - ĐH Kinh Tế TP.HCM', 'Người đại diện theo pháp luật của công ty.', '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (2, 2, 'EMP-002', 'Huy', 'Phạm Quang', 'Phạm Quang Huy', 'uploads/avatars/avatar_2.jpg', 'Nam', '1985-08-20', '079181558443', '0912345678', 'huy.pham@company.com', '45 Lê Duẩn, P. Bến Nghé, Quận 1, TP.HCM', 'Đà Nẵng', 1, 2, 1, '2019-06-15', 'Hợp đồng không xác định thời hạn', '48000000.00', 'active', 'MB Bank', '1010188999999', '8574761012', 'Phạm Thị Mai', '0912555666', 'Vợ', 'Thạc sĩ Quản lý Công nghiệp - ĐH Bách Khoa TP.HCM', 'Ủy quyền ký duyệt chứng từ mua sắm và vận hành.', '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (3, 3, 'EMP-003', 'Thông', 'Bùi Tấn', 'Bùi Tấn Thông', 'uploads/avatars/avatar_3.jpg', 'Nam', '2004-01-01', '079202634204', '0988665544', 'nv.thong@hrpro.com', '140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'TP. Hồ Chí Minh', 2, 4, 4, '2023-08-01', 'Hợp đồng không xác định thời hạn', '32000000.00', 'active', 'Vietcombank', '2001230938888', '8566173524', 'Bùi Văn Thành', '0988111222', 'Bố', 'Đại học - ĐH Công Thương TP.HCM (HUIT)', 'Kỹ sư phụ trách kiến trúc và phát triển phần mềm nội bộ.', '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (4, 4, 'EMP-004', 'Đạt', 'Vũ Quốc', 'Vũ Quốc Đạt', 'uploads/avatars/avatar_4.jpg', 'Nam', '1990-11-12', '079187683742', '0938123888', 'dat.vu@company.com', '88 Cộng Hòa, P. 4, Q. Tân Bình, TP.HCM', 'Hải Phòng', 2, 3, 1, '2020-03-01', 'Hợp đồng không xác định thời hạn', '42000000.00', 'active', 'Techcombank', '19033456789999', '8539349907', 'Vũ Văn Nam', '0938111222', 'Anh trai', 'Kỹ sư CNTT - ĐH Khoa Học Tự Nhiên TP.HCM', 'Đã hoàn thành chứng chỉ AWS Solutions Architect Professional.', '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (5, 5, 'EMP-005', 'An', 'Nguyễn Văn', 'Nguyễn Văn An', 'uploads/avatars/avatar_5.jpg', 'Nam', '1999-03-15', '079200517252', '0977112233', 'an.nguyen@company.com', '56 Trường Chinh, P. 13, Q. Tân Bình, TP.HCM', 'Nam Định', 2, 6, 4, '2022-04-10', 'Hợp đồng xác định thời hạn (3 năm)', '26000000.00', 'active', 'Vietcombank', '1021476444', '8840725567', 'Lê Thị Mai', '0977111222', 'Mẹ', 'Cử nhân CNTT - ĐH Công Thương TP.HCM (HUIT)', 'Chuyển từ thử việc sang chính thức từ tháng 06/2022.', '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (6, 6, 'EMP-006', 'Long', 'Lê Hoàng', 'Lê Hoàng Long', 'uploads/avatars/avatar_6.jpg', 'Nam', '1997-09-24', '079180173599', '0966445566', 'long.le@company.com', '23 Hoàng Hoa Thám, P. 12, Q. Tân Bình, TP.HCM', 'Thanh Hóa', 2, 5, 4, '2021-07-01', 'Hợp đồng không xác định thời hạn', '28000000.00', 'active', 'Vietcombank', '1051659684', '8949862292', 'Nguyễn Thu Hà', '0966111222', 'Vợ', 'Kỹ sư CNTT - ĐH Bách Khoa TP.HCM', 'Đã nộp đủ hồ sơ gốc và chứng chỉ công chứng.', '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (7, 7, 'EMP-007', 'Phương', 'Trần Thị Mai', 'Trần Thị Mai Phương', 'uploads/avatars/avatar_7.jpg', 'Nữ', '1992-06-18', '079188499479', '0909888999', 'admin@hrpro.com', '15 Thảo Điền, P. Thảo Điền, TP. Thủ Đức, TP.HCM', 'Hà Nội', 3, 9, 1, '2020-02-01', 'Hợp đồng không xác định thời hạn', '35000000.00', 'active', 'Techcombank', '1903344556677', '8604434143', 'Trần Văn Hải', '0909111222', 'Bố', 'Thạc sĩ Quản trị Nguồn Nhân lực - ĐH Kinh Tế TP.HCM', 'Quản trị viên phụ trách phân quyền và phê duyệt toàn hệ thống.', '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (8, 8, 'EMP-008', 'Ngân', 'Ngô Thị Kim', 'Ngô Thị Kim Ngân', 'uploads/avatars/avatar_8.jpg', 'Nữ', '1998-12-05', '079186114101', '0989223344', 'ngan.ngo@company.com', '42 Phan Xích Long, P. 2, Q. Phú Nhuận, TP.HCM', 'Cần Thơ', 3, 10, 7, '2022-03-01', 'Hợp đồng xác định thời hạn (3 năm)', '17500000.00', 'active', 'VPBank', '1568902345', '8601167627', 'Ngô Văn Toàn', '0989111222', 'Bố', 'Cử nhân Quản trị Nhân lực - ĐH Mở TP.HCM', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (9, 9, 'EMP-009', 'Linh', 'Hoàng Thùy', 'Hoàng Thùy Linh', 'uploads/avatars/avatar_9.jpg', 'Nữ', '1999-07-21', '079197958303', '0918776655', 'linh.hoang@company.com', '108 Trần Huy Liệu, P. 15, Q. Phú Nhuận, TP.HCM', 'Nghệ An', 3, 11, 7, '2022-05-15', 'Hợp đồng xác định thời hạn (3 năm)', '19000000.00', 'active', 'ACB', '234567891', '8493021948', 'Hoàng Văn Đức', '0918111222', 'Bố', 'Cử nhân Kinh tế Lao động - ĐH Lao động Xã hội CS2', 'Chuyên viên phụ trách bảng lương và bảo hiểm xã hội.', '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (10, 10, 'EMP-010', 'Bình', 'Lê Thanh', 'Lê Thanh Bình', 'uploads/avatars/avatar_10.jpg', 'Nam', '1988-02-14', '079202280183', '0908112233', 'binh.le@company.com', '72 Nguyễn Văn Trỗi, P. 8, Q. Phú Nhuận, TP.HCM', 'Thừa Thiên Huế', 4, 12, 1, '2019-11-01', 'Hợp đồng không xác định thời hạn', '38000000.00', 'active', 'VietinBank', '108000456789', '8392019485', 'Trần Thị Thu', '0908555666', 'Vợ', 'Thạc sĩ Tài chính - Kế toán - ĐH Kinh Tế TP.HCM', 'Có chứng chỉ Kế toán trưởng do Bộ Tài chính cấp.', '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (11, 11, 'EMP-011', 'Hương', 'Dương Ngọc', 'Dương Ngọc Hương', 'uploads/avatars/avatar_11.jpg', 'Nữ', '1996-10-30', '079181513886', '0933556677', 'huong.duong@company.com', '19 Cách Mạng Tháng 8, P. 7, Q. Tân Bình, TP.HCM', 'Quảng Nam', 4, 13, 10, '2021-08-01', 'Hợp đồng xác định thời hạn (3 năm)', '18000000.00', 'active', 'Vietcombank', '0071001234567', '8493028475', 'Dương Văn Hải', '0933111222', 'Bố', 'Cử nhân Kế toán - ĐH Tài chính Marketing', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (12, 12, 'EMP-012', 'Tuấn', 'Hoàng Minh', 'Hoàng Minh Tuấn', 'uploads/avatars/avatar_12.jpg', 'Nam', '1995-05-19', '079183996937', '0907223344', 'tuan.hoang@company.com', '304 Bạch Đằng, P. 14, Q. Bình Thạnh, TP.HCM', 'Vĩnh Phúc', 2, 7, 4, '2021-03-15', 'Hợp đồng không xác định thời hạn', '36000000.00', 'active', 'MB Bank', '0907223344', '8503928475', 'Hoàng Văn Lâm', '0907111222', 'Bố', 'Kỹ sư Mạng máy tính & Viễn thông - ĐH CNTT TP.HCM (UIT)', 'Quản trị hệ thống máy chủ và bảo mật mạng.', '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (13, 13, 'EMP-013', 'Đức', 'Lê Minh', 'Lê Minh Đức', 'uploads/avatars/avatar_13.jpg', 'Nam', '1991-08-03', '079198768425', '0913998877', 'duc.le@company.com', '58 Bàu Cát 2, P. 14, Q. Tân Bình, TP.HCM', 'Quảng Ngãi', 5, 14, 1, '2020-09-01', 'Hợp đồng không xác định thời hạn', '36000000.00', 'active', 'Techcombank', '19033488991122', '8493019283', 'Lê Văn Quyết', '0913111222', 'Bố', 'Cử nhân Quản trị Kinh doanh - ĐH Kinh Tế TP.HCM', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (14, 14, 'EMP-014', 'Trang', 'Phạm Quỳnh', 'Phạm Quỳnh Trang', 'uploads/avatars/avatar_14.jpg', 'Nữ', '1999-11-08', '079204847544', '0978334455', 'trang.pham@company.com', '18 Phan Đăng Lưu, P. 6, Q. Bình Thạnh, TP.HCM', 'Bắc Ninh', 2, 8, 4, '2022-10-01', 'Hợp đồng xác định thời hạn (3 năm)', '17000000.00', 'active', 'VPBank', '198273645', '8594039281', 'Phạm Văn Hòa', '0978111222', 'Bố', 'Cử nhân CNTT - ĐH Công Thương TP.HCM (HUIT)', 'Chuẩn bị làm thủ tục gia hạn hợp đồng lao động đợt tới.', '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (15, 15, 'EMP-015', 'Vy', 'Vũ Thảo', 'Vũ Thảo Vy', 'uploads/avatars/avatar_15.jpg', 'Nữ', '1994-12-10', '079189579390', '0902446688', 'vy.vu@company.com', '37 Nguyễn Đình Chiểu, P. Đa Kao, Q. 1, TP.HCM', 'Khánh Hòa', 6, 16, 1, '2021-02-15', 'Hợp đồng không xác định thời hạn', '32000000.00', 'active', 'Vietcombank', '0071005544332', '8493018475', 'Vũ Đình Cường', '0902111222', 'Bố', 'Thạc sĩ Marketing - ĐH Quốc Tế RMIT', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (16, 16, 'EMP-016', 'Quang', 'Phan Nhật', 'Phan Nhật Quang', 'uploads/avatars/avatar_16.jpg', 'Nam', '1997-01-26', '079187824720', '0968119922', 'quang.phan@company.com', '12 Âu Cơ, P. 9, Q. Tân Bình, TP.HCM', 'Đồng Nai', 5, 15, 13, '2022-06-01', 'Hợp đồng xác định thời hạn (3 năm)', '20000000.00', 'active', 'MB Bank', '0968119922', '8504938271', 'Phan Văn Hậu', '0968111222', 'Bố', 'Cử nhân Thương mại Quốc tế - ĐH Kinh Tế Luật', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (17, 17, 'EMP-017', 'Linh', 'Phạm Thùy', 'Phạm Thùy Linh', 'uploads/avatars/avatar_17.jpg', 'Nữ', '2000-04-12', '079183748689', '0945667788', 'linh.pham@company.com', '215 Điện Biên Phủ, P. 15, Q. Bình Thạnh, TP.HCM', 'Bình Dương', 4, 13, 10, '2023-01-10', 'Hợp đồng xác định thời hạn (1 năm)', '15000000.00', 'active', 'Techcombank', '19033477889900', '8604938271', 'Phạm Văn Tuấn', '0945111222', 'Bố', 'Cử nhân Kế toán Doanh nghiệp - ĐH Công Thương TP.HCM (HUIT)', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:47', NULL),
    (18, 18, 'EMP-018', 'Kiệt', 'Đỗ Tuấn', 'Đỗ Tuấn Kiệt', 'uploads/avatars/avatar_18.jpg', 'Nam', '2001-07-04', '079188301249', '0979881122', 'kiet.do@company.com', '84 Hoàng Văn Thụ, P. 4, Q. Tân Bình, TP.HCM', 'Tiền Giang', 6, 17, 15, '2023-03-01', 'Hợp đồng xác định thời hạn (1 năm)', '15000000.00', 'active', 'ACB', '345678912', '8604938299', 'Đỗ Văn Thành', '0979111222', 'Bố', 'Cử nhân Báo chí & Truyền thông - ĐH KHXH&NV TP.HCM', 'Hợp đồng xác định thời hạn 1 năm, chuẩn bị xét duyệt tái ký.', '2026-11-16 08:50:47', '2026-11-16 08:50:48', NULL),
    (19, 19, 'EMP-019', 'Hà', 'Trần Thị Thu', 'Trần Thị Thu Hà', 'uploads/avatars/avatar_19.jpg', 'Nữ', '1998-09-17', '079190335068', '0984556611', 'ha.tran@company.com', '49 Lý Thường Kiệt, P. 7, Q. Tân Bình, TP.HCM', 'Lâm Đồng', 5, 15, 13, '2022-07-15', 'Hợp đồng xác định thời hạn (3 năm)', '19000000.00', 'active', 'Vietcombank', '0071008899776', '8504938210', 'Trần Văn Tiến', '0984111222', 'Bố', 'Cử nhân Ngôn ngữ Anh - ĐH Ngoại Ngữ Tin Học TP.HCM (HUFLIT)', 'Đã nộp giấy tờ đăng ký giảm trừ người phụ thuộc.', '2026-11-16 08:50:47', '2026-11-16 08:50:48', NULL),
    (20, 20, 'EMP-020', 'Huyền', 'Nguyễn Khánh', 'Nguyễn Khánh Huyền', 'uploads/avatars/avatar_20.jpg', 'Nữ', '2000-02-18', '079189943775', '0919223366', 'huyen.nguyen@company.com', '15 Nguyễn Trãi, P. Bến Thành, Q. 1, TP.HCM', 'An Giang', 6, 18, 15, '2023-02-01', 'Hợp đồng xác định thời hạn (1 năm)', '18500000.00', 'active', 'TPBank', '0129384756', '8604938102', 'Nguyễn Văn Quang', '0919111222', 'Bố', 'Cử nhân Thiết kế Đồ họa - ĐH Kiến Trúc TP.HCM', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:48', NULL),
    (21, 21, 'EMP-021', 'Khang', 'Trịnh Minh', 'Trịnh Minh Khang', 'uploads/avatars/avatar_21.jpg', 'Nam', '1998-05-30', '079201863878', '0937889900', 'khang.trinh@company.com', '62 Sư Vạn Hạnh, P. 12, Q. 10, TP.HCM', 'Kiên Giang', 6, 17, 15, '2022-11-01', 'Hợp đồng xác định thời hạn (3 năm)', '18000000.00', 'active', 'VPBank', '201928374', '8504938199', 'Trịnh Văn Hưng', '0937111222', 'Bố', 'Cử nhân Thương mại Điện tử - ĐH Công Nghệ TP.HCM (HUTECH)', NULL, '2026-11-16 08:50:47', '2026-11-16 08:50:48', NULL),
    (22, 22, 'EMP-022', 'Duyên', 'Lâm Mỹ', 'Lâm Mỹ Duyên', 'uploads/avatars/avatar_22.jpg', 'Nữ', '2002-09-09', '079180368033', '0981335577', 'duyen.lam@company.com', '104 Nguyễn Gia Trí, P. 25, Q. Bình Thạnh, TP.HCM', 'Bến Tre', 3, 10, 7, '2024-02-15', 'Hợp đồng thực tập sinh tiềm năng', '12000000.00', 'active', 'Vietcombank', '0071009988112', '8704938100', 'Lâm Văn Phước', '0981111222', 'Bố', 'Đại học - ĐH Công Thương TP.HCM (HUIT)', 'Thực tập sinh tốt nghiệp khoa Quản trị Kinh doanh.', '2026-11-16 08:50:47', '2026-11-16 08:50:48', NULL);


-- --------------------------------------------------------------------
-- 5. BẢNG HỢP ĐỒNG LAO ĐỘNG (contracts) - Quản lý hồ sơ pháp lý lao động
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `contracts`;
CREATE TABLE `contracts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `contract_number` varchar(50) NOT NULL,
  `contract_type` varchar(100) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `salary` decimal(15,2) NOT NULL DEFAULT 0.00,
  `file_path` varchar(255) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'active',
  `signed_date` date DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contracts_contract_number_unique` (`contract_number`),
  KEY `contracts_employee_id_foreign` (`employee_id`),
  CONSTRAINT `contracts_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `contracts`
INSERT INTO `contracts` (`id`, `employee_id`, `contract_number`, `contract_type`, `start_date`, `end_date`, `salary`, `file_path`, `status`, `signed_date`, `note`, `created_at`, `updated_at`) VALUES
    (1, 1, 'HĐLĐ-2026/001', 'Hợp đồng không xác định thời hạn', '2019-01-02', NULL, '65000000.00', NULL, 'active', '2018-12-30', 'Hợp đồng lao động ký lần 1 theo quy định.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (2, 2, 'HĐLĐ-2026/002', 'Hợp đồng không xác định thời hạn', '2019-06-15', NULL, '48000000.00', NULL, 'active', '2019-06-12', 'Tái ký hợp đồng lao động không xác định thời hạn.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (3, 3, 'HĐLĐ-2026/003', 'Hợp đồng không xác định thời hạn', '2023-08-01', NULL, '32000000.00', NULL, 'active', '2023-07-29', 'Hợp đồng lao động xác định thời hạn 03 năm.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (4, 4, 'HĐLĐ-2026/004', 'Hợp đồng không xác định thời hạn', '2020-03-01', NULL, '42000000.00', NULL, 'active', '2020-02-27', 'Hợp đồng thử việc và đào tạo nghiệp vụ chuyên môn.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (5, 5, 'HĐLĐ-2026/005', 'Hợp đồng xác định thời hạn (3 năm)', '2022-04-10', '2027-12-16', '26000000.00', NULL, 'active', '2022-04-07', NULL, '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (6, 6, 'HĐLĐ-2026/006', 'Hợp đồng không xác định thời hạn', '2021-07-01', NULL, '28000000.00', NULL, 'active', '2021-06-28', NULL, '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (7, 7, 'HĐLĐ-2026/007', 'Hợp đồng không xác định thời hạn', '2020-02-01', NULL, '35000000.00', NULL, 'active', '2020-01-29', 'Hợp đồng lao động ký lần 1 theo quy định.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (8, 8, 'HĐLĐ-2026/008', 'Hợp đồng xác định thời hạn (3 năm)', '2022-03-01', '2027-05-16', '17500000.00', NULL, 'active', '2022-02-26', 'Tái ký hợp đồng lao động không xác định thời hạn.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (9, 9, 'HĐLĐ-2026/009', 'Hợp đồng xác định thời hạn (3 năm)', '2022-05-15', '2028-03-16', '19000000.00', NULL, 'active', '2022-05-12', 'Hợp đồng lao động xác định thời hạn 03 năm.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (10, 10, 'HĐLĐ-2026/010', 'Hợp đồng không xác định thời hạn', '2019-11-01', NULL, '38000000.00', NULL, 'active', '2019-10-29', 'Hợp đồng thử việc và đào tạo nghiệp vụ chuyên môn.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (11, 11, 'HĐLĐ-2026/011', 'Hợp đồng xác định thời hạn (3 năm)', '2021-08-01', '2027-07-16', '18000000.00', NULL, 'active', '2021-07-29', NULL, '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (12, 12, 'HĐLĐ-2026/012', 'Hợp đồng không xác định thời hạn', '2021-03-15', NULL, '36000000.00', NULL, 'active', '2021-03-12', NULL, '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (13, 13, 'HĐLĐ-2026/013', 'Hợp đồng không xác định thời hạn', '2020-09-01', NULL, '36000000.00', NULL, 'active', '2020-08-29', 'Hợp đồng lao động ký lần 1 theo quy định.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (14, 14, 'HĐLĐ-2026/014', 'Hợp đồng xác định thời hạn (3 năm)', '2022-10-01', '2026-11-30', '17000000.00', NULL, 'expiring_soon', '2022-09-28', 'Tái ký hợp đồng lao động không xác định thời hạn.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (15, 15, 'HĐLĐ-2026/015', 'Hợp đồng không xác định thời hạn', '2021-02-15', NULL, '32000000.00', NULL, 'active', '2021-02-12', 'Hợp đồng lao động xác định thời hạn 03 năm.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (16, 16, 'HĐLĐ-2026/016', 'Hợp đồng xác định thời hạn (3 năm)', '2022-06-01', '2027-12-16', '20000000.00', NULL, 'active', '2022-05-29', 'Hợp đồng thử việc và đào tạo nghiệp vụ chuyên môn.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (17, 17, 'HĐLĐ-2026/017', 'Hợp đồng xác định thời hạn (1 năm)', '2023-01-10', '2027-09-16', '15000000.00', NULL, 'active', '2023-01-07', NULL, '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (18, 18, 'HĐLĐ-2026/018', 'Hợp đồng xác định thời hạn (1 năm)', '2023-03-01', '2026-12-04', '15000000.00', NULL, 'expiring_soon', '2023-02-26', NULL, '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (19, 19, 'HĐLĐ-2026/019', 'Hợp đồng xác định thời hạn (3 năm)', '2022-07-15', '2028-02-16', '19000000.00', NULL, 'active', '2022-07-12', 'Hợp đồng lao động ký lần 1 theo quy định.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (20, 20, 'HĐLĐ-2026/020', 'Hợp đồng xác định thời hạn (1 năm)', '2023-02-01', '2027-05-16', '18500000.00', NULL, 'active', '2023-01-29', 'Tái ký hợp đồng lao động không xác định thời hạn.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (21, 21, 'HĐLĐ-2026/021', 'Hợp đồng xác định thời hạn (3 năm)', '2022-11-01', '2027-06-16', '18000000.00', NULL, 'active', '2022-10-29', 'Hợp đồng lao động xác định thời hạn 03 năm.', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (22, 22, 'HĐLĐ-2026/022', 'Hợp đồng thực tập sinh tiềm năng', '2024-02-15', '2027-01-16', '12000000.00', NULL, 'active', '2024-02-12', 'Hợp đồng thử việc và đào tạo nghiệp vụ chuyên môn.', '2026-11-16 08:50:48', '2026-11-16 08:50:48');


-- --------------------------------------------------------------------
-- 6. BẢNG CHẤM CÔNG (attendances) - Nhật ký điểm danh vào/ra, thiết bị và định vị
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `attendances`;
CREATE TABLE `attendances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `date` date NOT NULL,
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'present',
  `work_hours` decimal(4,2) NOT NULL DEFAULT 0.00,
  `overtime_hours` decimal(4,2) NOT NULL DEFAULT 0.00,
  `late_minutes` int(11) NOT NULL DEFAULT 0,
  `early_minutes` int(11) NOT NULL DEFAULT 0,
  `ip_address` varchar(45) DEFAULT NULL,
  `device` varchar(150) DEFAULT NULL,
  `photo_in` varchar(255) DEFAULT NULL,
  `photo_out` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendances_employee_id_date_unique` (`employee_id`,`date`),
  CONSTRAINT `attendances_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `attendances`
INSERT INTO `attendances` (`id`, `employee_id`, `date`, `check_in`, `check_out`, `status`, `work_hours`, `overtime_hours`, `late_minutes`, `early_minutes`, `ip_address`, `device`, `photo_in`, `photo_out`, `location`, `note`, `created_at`, `updated_at`) VALUES
    (1, 1, '2026-10-01', '07:56:00', '17:38:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.126', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:56:00', '2026-10-01 17:38:00'),
    (2, 2, '2026-10-01', '07:59:00', '17:37:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.139', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:59:00', '2026-10-01 17:37:00'),
    (3, 3, '2026-10-01', '07:47:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.75', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:47:00', '2026-10-01 18:32:00'),
    (4, 4, '2026-10-01', '08:00:00', '19:50:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.141', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 08:00:00', '2026-10-01 19:50:00'),
    (5, 5, '2026-10-01', '07:50:00', '18:45:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.91', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:50:00', '2026-10-01 18:45:00'),
    (6, 6, '2026-10-01', '08:19:00', '17:45:00', 'late', '7.80', '0.00', 19, 0, '192.168.1.102', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Hỏng xe trên đường đến công ty', '2026-10-01 08:19:00', '2026-10-01 17:45:00'),
    (7, 7, '2026-10-01', '07:57:00', '19:32:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.150', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:57:00', '2026-10-01 19:32:00'),
    (8, 8, '2026-10-01', '07:58:00', '18:30:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.89', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:58:00', '2026-10-01 18:30:00'),
    (9, 9, '2026-10-01', '07:54:00', '19:30:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.147', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:54:00', '2026-10-01 19:30:00'),
    (10, 10, '2026-10-01', '07:46:00', '17:38:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.82', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:46:00', '2026-10-01 17:38:00'),
    (11, 11, '2026-10-01', '07:46:00', '19:33:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.29', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:46:00', '2026-10-01 19:33:00'),
    (12, 12, '2026-10-01', '08:20:00', '17:45:00', 'late', '7.80', '0.00', 20, 0, '192.168.1.37', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Họp đột xuất với đối tác ngoài văn phòng', '2026-10-01 08:20:00', '2026-10-01 17:45:00'),
    (13, 13, '2026-10-01', '07:47:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.98', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:47:00', '2026-10-01 18:32:00'),
    (14, 14, '2026-10-01', '07:58:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.93', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:58:00', '2026-10-01 18:32:00'),
    (15, 15, '2026-10-01', '08:00:00', '19:36:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.63', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 08:00:00', '2026-10-01 19:36:00'),
    (16, 16, '2026-10-01', '07:46:00', '19:40:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.139', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:46:00', '2026-10-01 19:40:00'),
    (17, 17, '2026-10-01', '07:51:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.137', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:51:00', '2026-10-01 18:32:00'),
    (18, 18, '2026-10-01', '07:56:00', '19:32:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.143', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:56:00', '2026-10-01 19:32:00'),
    (19, 19, '2026-10-01', '07:58:00', '18:46:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.139', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:58:00', '2026-10-01 18:46:00'),
    (20, 20, '2026-10-01', '07:52:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.136', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:52:00', '2026-10-01 19:44:00'),
    (21, 22, '2026-10-01', '07:53:00', '17:32:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.36', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-01 07:53:00', '2026-10-01 17:32:00'),
    (22, 1, '2026-10-02', '07:53:00', '19:32:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.141', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:53:00', '2026-10-02 19:32:00'),
    (23, 2, '2026-10-02', '07:57:00', '18:31:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.132', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:57:00', '2026-10-02 18:31:00'),
    (24, 3, '2026-10-02', '07:57:00', '19:33:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.97', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:57:00', '2026-10-02 19:33:00'),
    (25, 4, '2026-10-02', '07:59:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.38', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:59:00', '2026-10-02 19:46:00'),
    (26, 5, '2026-10-02', '07:45:00', '17:30:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.119', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:45:00', '2026-10-02 17:30:00'),
    (27, 6, '2026-10-02', '07:46:00', '19:49:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.88', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:46:00', '2026-10-02 19:49:00'),
    (28, 7, '2026-10-02', '07:51:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.31', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:51:00', '2026-10-02 18:32:00'),
    (29, 8, '2026-10-02', '07:45:00', '18:39:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.84', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:45:00', '2026-10-02 18:39:00'),
    (30, 9, '2026-10-02', '07:46:00', '18:35:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.95', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:46:00', '2026-10-02 18:35:00'),
    (31, 10, '2026-10-02', '07:50:00', '17:39:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.77', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:50:00', '2026-10-02 17:39:00'),
    (32, 11, '2026-10-02', '07:47:00', '18:41:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.50', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:47:00', '2026-10-02 18:41:00'),
    (33, 12, '2026-10-02', '07:56:00', '19:43:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.90', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:56:00', '2026-10-02 19:43:00'),
    (34, 13, '2026-10-02', '07:55:00', '19:34:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.33', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:55:00', '2026-10-02 19:34:00'),
    (35, 14, '2026-10-02', '08:00:00', '19:40:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.56', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 08:00:00', '2026-10-02 19:40:00'),
    (36, 15, '2026-10-02', '08:00:00', '19:30:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.135', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 08:00:00', '2026-10-02 19:30:00'),
    (37, 16, '2026-10-02', '07:51:00', '19:50:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.48', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:51:00', '2026-10-02 19:50:00'),
    (38, 17, '2026-10-02', '07:54:00', '17:38:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.145', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:54:00', '2026-10-02 17:38:00'),
    (39, 18, '2026-10-02', '07:54:00', '18:35:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.93', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:54:00', '2026-10-02 18:35:00'),
    (40, 19, '2026-10-02', '08:00:00', '19:45:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.150', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 08:00:00', '2026-10-02 19:45:00'),
    (41, 20, '2026-10-02', '07:52:00', '18:37:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.37', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:52:00', '2026-10-02 18:37:00'),
    (42, 21, '2026-10-02', '07:49:00', '17:36:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.28', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:49:00', '2026-10-02 17:36:00'),
    (43, 22, '2026-10-02', '07:55:00', '19:40:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.138', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-02 07:55:00', '2026-10-02 19:40:00'),
    (44, 2, '2026-10-05', '07:46:00', '19:30:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.71', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:46:00', '2026-10-05 19:30:00'),
    (45, 3, '2026-10-05', '07:46:00', '17:37:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.51', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:46:00', '2026-10-05 17:37:00'),
    (46, 4, '2026-10-05', '08:00:00', '18:37:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.111', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 08:00:00', '2026-10-05 18:37:00'),
    (47, 5, '2026-10-05', '07:50:00', '18:30:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.105', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:50:00', '2026-10-05 18:30:00'),
    (48, 6, '2026-10-05', '07:49:00', '17:47:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.127', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:49:00', '2026-10-05 17:47:00'),
    (49, 7, '2026-10-05', '08:00:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.58', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 08:00:00', '2026-10-05 19:46:00'),
    (50, 8, '2026-10-05', '08:00:00', '17:38:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.97', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 08:00:00', '2026-10-05 17:38:00'),
    (51, 10, '2026-10-05', '08:00:00', '17:39:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.89', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 08:00:00', '2026-10-05 17:39:00'),
    (52, 11, '2026-10-05', '07:55:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.38', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:55:00', '2026-10-05 18:32:00'),
    (53, 12, '2026-10-05', '08:14:00', '17:45:00', 'late', '7.80', '0.00', 14, 0, '192.168.1.90', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Hỏng xe trên đường đến công ty', '2026-10-05 08:14:00', '2026-10-05 17:45:00'),
    (54, 13, '2026-10-05', '07:46:00', '17:45:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.46', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:46:00', '2026-10-05 17:45:00'),
    (55, 14, '2026-10-05', '07:46:00', '18:43:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.115', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:46:00', '2026-10-05 18:43:00'),
    (56, 15, '2026-10-05', '08:00:00', '18:40:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.41', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 08:00:00', '2026-10-05 18:40:00'),
    (57, 16, '2026-10-05', '07:57:00', '18:43:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.26', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:57:00', '2026-10-05 18:43:00'),
    (58, 17, '2026-10-05', '07:58:00', '18:49:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.67', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:58:00', '2026-10-05 18:49:00'),
    (59, 18, '2026-10-05', '07:55:00', '18:50:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.27', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:55:00', '2026-10-05 18:50:00'),
    (60, 19, '2026-10-05', '07:51:00', '18:42:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.85', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:51:00', '2026-10-05 18:42:00'),
    (61, 20, '2026-10-05', '07:47:00', '19:45:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.54', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:47:00', '2026-10-05 19:45:00'),
    (62, 21, '2026-10-05', '07:50:00', '19:32:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.46', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 07:50:00', '2026-10-05 19:32:00'),
    (63, 22, '2026-10-05', '08:00:00', '18:42:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.53', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-05 08:00:00', '2026-10-05 18:42:00'),
    (64, 1, '2026-10-06', '07:45:00', '18:46:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.123', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:45:00', '2026-10-06 18:46:00'),
    (65, 2, '2026-10-06', '07:56:00', '18:42:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.128', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:56:00', '2026-10-06 18:42:00'),
    (66, 3, '2026-10-06', '07:59:00', '17:50:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.51', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:59:00', '2026-10-06 17:50:00'),
    (67, 4, '2026-10-06', '08:00:00', '19:42:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.28', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 08:00:00', '2026-10-06 19:42:00'),
    (68, 5, '2026-10-06', '07:50:00', '17:30:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.40', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:50:00', '2026-10-06 17:30:00'),
    (69, 6, '2026-10-06', '07:49:00', '17:46:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.115', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:49:00', '2026-10-06 17:46:00'),
    (70, 7, '2026-10-06', '07:46:00', '17:41:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.131', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:46:00', '2026-10-06 17:41:00'),
    (71, 8, '2026-10-06', '07:48:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.79', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:48:00', '2026-10-06 19:44:00'),
    (72, 9, '2026-10-06', '07:59:00', '17:37:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.89', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:59:00', '2026-10-06 17:37:00'),
    (73, 10, '2026-10-06', '07:57:00', '19:48:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.99', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:57:00', '2026-10-06 19:48:00'),
    (74, 11, '2026-10-06', '08:00:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.111', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 08:00:00', '2026-10-06 17:43:00'),
    (75, 12, '2026-10-06', '07:47:00', '19:39:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.82', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:47:00', '2026-10-06 19:39:00'),
    (76, 13, '2026-10-06', '07:56:00', '18:39:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.105', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:56:00', '2026-10-06 18:39:00'),
    (77, 14, '2026-10-06', '07:45:00', '18:48:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.137', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:45:00', '2026-10-06 18:48:00'),
    (78, 15, '2026-10-06', '07:46:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.110', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:46:00', '2026-10-06 19:44:00'),
    (79, 16, '2026-10-06', '07:58:00', '19:45:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.122', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:58:00', '2026-10-06 19:45:00'),
    (80, 17, '2026-10-06', '08:00:00', '17:49:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.18', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 08:00:00', '2026-10-06 17:49:00'),
    (81, 18, '2026-10-06', '07:50:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.146', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:50:00', '2026-10-06 19:44:00'),
    (82, 20, '2026-10-06', '08:00:00', '19:40:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.142', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 08:00:00', '2026-10-06 19:40:00'),
    (83, 21, '2026-10-06', '08:00:00', '17:45:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.89', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 08:00:00', '2026-10-06 17:45:00'),
    (84, 22, '2026-10-06', '07:55:00', '19:36:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.31', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-06 07:55:00', '2026-10-06 19:36:00'),
    (85, 1, '2026-10-07', '07:52:00', '18:45:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.69', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:52:00', '2026-10-07 18:45:00'),
    (86, 2, '2026-10-07', '07:56:00', '19:45:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.76', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:56:00', '2026-10-07 19:45:00'),
    (87, 3, '2026-10-07', '07:49:00', '19:45:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.149', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:49:00', '2026-10-07 19:45:00'),
    (88, 4, '2026-10-07', '07:56:00', '18:38:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.61', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:56:00', '2026-10-07 18:38:00'),
    (89, 5, '2026-10-07', '07:57:00', '17:44:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.105', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:57:00', '2026-10-07 17:44:00'),
    (90, 6, '2026-10-07', '07:53:00', '18:45:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.135', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:53:00', '2026-10-07 18:45:00'),
    (91, 7, '2026-10-07', '08:25:00', '17:45:00', 'late', '7.80', '0.00', 25, 0, '192.168.1.67', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Kẹt xe tuyến đường giờ cao điểm', '2026-10-07 08:25:00', '2026-10-07 17:45:00'),
    (92, 8, '2026-10-07', '08:20:00', '17:45:00', 'late', '7.80', '0.00', 20, 0, '192.168.1.10', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 08:20:00', '2026-10-07 17:45:00'),
    (93, 9, '2026-10-07', '08:00:00', '18:38:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.98', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 08:00:00', '2026-10-07 18:38:00'),
    (94, 10, '2026-10-07', '08:00:00', '18:44:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.61', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 08:00:00', '2026-10-07 18:44:00'),
    (95, 11, '2026-10-07', '07:56:00', '17:48:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.86', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:56:00', '2026-10-07 17:48:00'),
    (96, 12, '2026-10-07', '07:53:00', '18:31:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.54', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:53:00', '2026-10-07 18:31:00'),
    (97, 13, '2026-10-07', '07:47:00', '17:41:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.138', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:47:00', '2026-10-07 17:41:00'),
    (98, 14, '2026-10-07', '08:17:00', '17:45:00', 'late', '7.80', '0.00', 17, 0, '192.168.1.101', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Mưa lớn ngập đường cục bộ', '2026-10-07 08:17:00', '2026-10-07 17:45:00'),
    (99, 15, '2026-10-07', '08:00:00', '17:41:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.80', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 08:00:00', '2026-10-07 17:41:00'),
    (100, 16, '2026-10-07', '08:20:00', '17:45:00', 'late', '7.80', '0.00', 20, 0, '192.168.1.136', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 08:20:00', '2026-10-07 17:45:00');

INSERT INTO `attendances` (`id`, `employee_id`, `date`, `check_in`, `check_out`, `status`, `work_hours`, `overtime_hours`, `late_minutes`, `early_minutes`, `ip_address`, `device`, `photo_in`, `photo_out`, `location`, `note`, `created_at`, `updated_at`) VALUES
    (101, 17, '2026-10-07', '07:50:00', '18:46:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.103', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:50:00', '2026-10-07 18:46:00'),
    (102, 18, '2026-10-07', '08:00:00', '17:46:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.75', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 08:00:00', '2026-10-07 17:46:00'),
    (103, 19, '2026-10-07', '08:00:00', '18:45:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.75', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 08:00:00', '2026-10-07 18:45:00'),
    (104, 20, '2026-10-07', '07:58:00', '17:31:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.142', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:58:00', '2026-10-07 17:31:00'),
    (105, 21, '2026-10-07', '07:46:00', '18:36:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.36', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:46:00', '2026-10-07 18:36:00'),
    (106, 22, '2026-10-07', '07:51:00', '17:45:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.137', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-07 07:51:00', '2026-10-07 17:45:00'),
    (107, 1, '2026-10-08', '08:06:00', '17:45:00', 'late', '7.80', '0.00', 6, 0, '192.168.1.27', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Họp đột xuất với đối tác ngoài văn phòng', '2026-10-08 08:06:00', '2026-10-08 17:45:00'),
    (108, 2, '2026-10-08', '08:00:00', '19:40:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.79', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 08:00:00', '2026-10-08 19:40:00'),
    (109, 3, '2026-10-08', '07:54:00', '18:47:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.36', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:54:00', '2026-10-08 18:47:00'),
    (110, 4, '2026-10-08', '07:56:00', '17:35:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.104', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:56:00', '2026-10-08 17:35:00'),
    (111, 5, '2026-10-08', '08:00:00', '19:49:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.57', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 08:00:00', '2026-10-08 19:49:00'),
    (112, 6, '2026-10-08', '07:57:00', '19:48:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.145', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:57:00', '2026-10-08 19:48:00'),
    (113, 7, '2026-10-08', '08:00:00', '18:44:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.119', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 08:00:00', '2026-10-08 18:44:00'),
    (114, 8, '2026-10-08', '07:58:00', '17:45:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.61', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:58:00', '2026-10-08 17:45:00'),
    (115, 9, '2026-10-08', '08:00:00', '17:42:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.50', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 08:00:00', '2026-10-08 17:42:00'),
    (116, 10, '2026-10-08', '07:58:00', '18:48:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.79', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:58:00', '2026-10-08 18:48:00'),
    (117, 11, '2026-10-08', '07:48:00', '19:45:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.118', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:48:00', '2026-10-08 19:45:00'),
    (118, 12, '2026-10-08', '08:00:00', '17:41:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.43', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 08:00:00', '2026-10-08 17:41:00'),
    (119, 13, '2026-10-08', '07:45:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.20', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:45:00', '2026-10-08 19:44:00'),
    (120, 14, '2026-10-08', '07:57:00', '18:39:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.58', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:57:00', '2026-10-08 18:39:00'),
    (121, 15, '2026-10-08', '08:14:00', '17:45:00', 'late', '7.80', '0.00', 14, 0, '192.168.1.29', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 08:14:00', '2026-10-08 17:45:00'),
    (122, 16, '2026-10-08', '07:57:00', '18:38:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.78', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:57:00', '2026-10-08 18:38:00'),
    (123, 17, '2026-10-08', '07:46:00', '19:50:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.82', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:46:00', '2026-10-08 19:50:00'),
    (124, 18, '2026-10-08', '08:00:00', '19:48:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.12', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 08:00:00', '2026-10-08 19:48:00'),
    (125, 19, '2026-10-08', '08:00:00', '17:40:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.115', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 08:00:00', '2026-10-08 17:40:00'),
    (126, 20, '2026-10-08', '07:59:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.98', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:59:00', '2026-10-08 19:46:00'),
    (127, 21, '2026-10-08', '07:50:00', '17:49:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.76', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:50:00', '2026-10-08 17:49:00'),
    (128, 22, '2026-10-08', '07:53:00', '18:42:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.95', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-08 07:53:00', '2026-10-08 18:42:00'),
    (129, 1, '2026-10-09', '07:50:00', '17:33:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.54', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:50:00', '2026-10-09 17:33:00'),
    (130, 2, '2026-10-09', '08:00:00', '17:44:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.70', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 08:00:00', '2026-10-09 17:44:00'),
    (131, 3, '2026-10-09', '08:00:00', '19:30:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.41', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 08:00:00', '2026-10-09 19:30:00'),
    (132, 4, '2026-10-09', '07:47:00', '17:34:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.84', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:47:00', '2026-10-09 17:34:00'),
    (133, 5, '2026-10-09', '07:49:00', '18:46:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.89', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:49:00', '2026-10-09 18:46:00'),
    (134, 6, '2026-10-09', '07:49:00', '19:41:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.84', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:49:00', '2026-10-09 19:41:00'),
    (135, 7, '2026-10-09', '07:49:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.53', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:49:00', '2026-10-09 19:46:00'),
    (136, 8, '2026-10-09', '07:55:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.107', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:55:00', '2026-10-09 17:43:00'),
    (137, 9, '2026-10-09', '07:57:00', '19:37:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.140', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:57:00', '2026-10-09 19:37:00'),
    (138, 10, '2026-10-09', '07:51:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.128', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:51:00', '2026-10-09 17:43:00'),
    (139, 11, '2026-10-09', '07:56:00', '19:42:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.147', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:56:00', '2026-10-09 19:42:00'),
    (140, 12, '2026-10-09', '07:55:00', '17:45:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.18', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:55:00', '2026-10-09 17:45:00'),
    (141, 13, '2026-10-09', '07:57:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.41', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:57:00', '2026-10-09 17:43:00'),
    (142, 14, '2026-10-09', '07:56:00', '17:40:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.41', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:56:00', '2026-10-09 17:40:00'),
    (143, 15, '2026-10-09', '07:46:00', '18:33:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.132', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:46:00', '2026-10-09 18:33:00'),
    (144, 16, '2026-10-09', '07:53:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.44', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:53:00', '2026-10-09 19:46:00'),
    (145, 17, '2026-10-09', '08:00:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.132', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 08:00:00', '2026-10-09 18:32:00'),
    (146, 18, '2026-10-09', '07:46:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.36', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:46:00', '2026-10-09 19:44:00'),
    (147, 19, '2026-10-09', '07:46:00', '17:36:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.11', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:46:00', '2026-10-09 17:36:00'),
    (148, 20, '2026-10-09', '07:49:00', '18:44:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.95', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:49:00', '2026-10-09 18:44:00'),
    (149, 21, '2026-10-09', '07:54:00', '18:36:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.33', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 07:54:00', '2026-10-09 18:36:00'),
    (150, 22, '2026-10-09', '08:00:00', '18:46:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.16', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-09 08:00:00', '2026-10-09 18:46:00'),
    (151, 1, '2026-10-12', '07:48:00', '18:47:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.34', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:48:00', '2026-10-12 18:47:00'),
    (152, 2, '2026-10-12', '07:54:00', '18:36:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.47', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:54:00', '2026-10-12 18:36:00'),
    (153, 3, '2026-10-12', '07:46:00', '17:48:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.53', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:46:00', '2026-10-12 17:48:00'),
    (154, 4, '2026-10-12', '07:52:00', '18:49:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.54', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:52:00', '2026-10-12 18:49:00'),
    (155, 5, '2026-10-12', '07:47:00', '17:45:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.57', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:47:00', '2026-10-12 17:45:00'),
    (156, 6, '2026-10-12', '07:58:00', '19:36:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.92', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:58:00', '2026-10-12 19:36:00'),
    (157, 7, '2026-10-12', '07:59:00', '17:41:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.46', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:59:00', '2026-10-12 17:41:00'),
    (158, 8, '2026-10-12', '07:56:00', '18:40:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.71', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:56:00', '2026-10-12 18:40:00'),
    (159, 9, '2026-10-12', '08:00:00', '17:32:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.138', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 08:00:00', '2026-10-12 17:32:00'),
    (160, 10, '2026-10-12', '08:00:00', '19:32:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.55', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 08:00:00', '2026-10-12 19:32:00'),
    (161, 11, '2026-10-12', '08:00:00', '17:40:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.97', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 08:00:00', '2026-10-12 17:40:00'),
    (162, 12, '2026-10-12', '07:55:00', '18:37:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.71', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:55:00', '2026-10-12 18:37:00'),
    (163, 13, '2026-10-12', '07:59:00', '19:39:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.108', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:59:00', '2026-10-12 19:39:00'),
    (164, 14, '2026-10-12', '07:48:00', '17:46:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.75', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:48:00', '2026-10-12 17:46:00'),
    (165, 15, '2026-10-12', '07:55:00', '17:36:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.83', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:55:00', '2026-10-12 17:36:00'),
    (166, 16, '2026-10-12', '07:47:00', '18:45:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.97', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:47:00', '2026-10-12 18:45:00'),
    (167, 17, '2026-10-12', '07:46:00', '18:40:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.113', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:46:00', '2026-10-12 18:40:00'),
    (168, 18, '2026-10-12', '07:47:00', '18:40:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.99', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:47:00', '2026-10-12 18:40:00'),
    (169, 19, '2026-10-12', '07:56:00', '19:40:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.101', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:56:00', '2026-10-12 19:40:00'),
    (170, 20, '2026-10-12', '08:24:00', '17:45:00', 'late', '7.80', '0.00', 24, 0, '192.168.1.85', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 08:24:00', '2026-10-12 17:45:00'),
    (171, 21, '2026-10-12', '07:52:00', '19:48:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.79', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:52:00', '2026-10-12 19:48:00'),
    (172, 22, '2026-10-12', '07:53:00', '19:31:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.106', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-12 07:53:00', '2026-10-12 19:31:00'),
    (173, 1, '2026-10-13', '08:25:00', '17:45:00', 'late', '7.80', '0.00', 25, 0, '192.168.1.17', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Hỏng xe trên đường đến công ty', '2026-10-13 08:25:00', '2026-10-13 17:45:00'),
    (174, 2, '2026-10-13', '07:54:00', '18:31:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.63', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:54:00', '2026-10-13 18:31:00'),
    (175, 3, '2026-10-13', '08:00:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.70', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 08:00:00', '2026-10-13 19:46:00'),
    (176, 4, '2026-10-13', '07:53:00', '17:32:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.90', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:53:00', '2026-10-13 17:32:00'),
    (177, 5, '2026-10-13', '07:58:00', '18:40:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.54', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:58:00', '2026-10-13 18:40:00'),
    (178, 6, '2026-10-13', '07:57:00', '19:36:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.53', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:57:00', '2026-10-13 19:36:00'),
    (179, 7, '2026-10-13', '07:53:00', '18:34:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.41', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:53:00', '2026-10-13 18:34:00'),
    (180, 8, '2026-10-13', '08:00:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.78', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 08:00:00', '2026-10-13 17:43:00'),
    (181, 9, '2026-10-13', '07:58:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.12', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:58:00', '2026-10-13 19:46:00'),
    (182, 11, '2026-10-13', '07:47:00', '19:31:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.17', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:47:00', '2026-10-13 19:31:00'),
    (183, 12, '2026-10-13', '07:47:00', '17:33:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.74', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:47:00', '2026-10-13 17:33:00'),
    (184, 13, '2026-10-13', '08:00:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.26', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 08:00:00', '2026-10-13 19:44:00'),
    (185, 14, '2026-10-13', '07:50:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.80', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:50:00', '2026-10-13 19:46:00'),
    (186, 15, '2026-10-13', '07:54:00', '17:35:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.117', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:54:00', '2026-10-13 17:35:00'),
    (187, 16, '2026-10-13', '07:50:00', '19:38:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.14', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:50:00', '2026-10-13 19:38:00'),
    (188, 17, '2026-10-13', '07:59:00', '19:35:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.93', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:59:00', '2026-10-13 19:35:00'),
    (189, 18, '2026-10-13', '07:51:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.148', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:51:00', '2026-10-13 18:32:00'),
    (190, 19, '2026-10-13', '07:54:00', '17:34:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.54', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:54:00', '2026-10-13 17:34:00'),
    (191, 21, '2026-10-13', '07:49:00', '17:49:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.149', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:49:00', '2026-10-13 17:49:00'),
    (192, 22, '2026-10-13', '07:56:00', '18:39:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.98', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-13 07:56:00', '2026-10-13 18:39:00'),
    (193, 1, '2026-10-14', '07:45:00', '19:41:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.76', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:45:00', '2026-10-14 19:41:00'),
    (194, 2, '2026-10-14', '07:51:00', '18:47:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.113', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:51:00', '2026-10-14 18:47:00'),
    (195, 3, '2026-10-14', '07:57:00', '18:47:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.21', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:57:00', '2026-10-14 18:47:00'),
    (196, 4, '2026-10-14', '07:58:00', '18:48:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.42', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:58:00', '2026-10-14 18:48:00'),
    (197, 5, '2026-10-14', '07:56:00', '17:44:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.118', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:56:00', '2026-10-14 17:44:00'),
    (198, 6, '2026-10-14', '07:52:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.97', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:52:00', '2026-10-14 19:44:00'),
    (199, 7, '2026-10-14', '08:00:00', '17:50:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.136', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 08:00:00', '2026-10-14 17:50:00'),
    (200, 8, '2026-10-14', '07:57:00', '17:44:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.143', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:57:00', '2026-10-14 17:44:00');

INSERT INTO `attendances` (`id`, `employee_id`, `date`, `check_in`, `check_out`, `status`, `work_hours`, `overtime_hours`, `late_minutes`, `early_minutes`, `ip_address`, `device`, `photo_in`, `photo_out`, `location`, `note`, `created_at`, `updated_at`) VALUES
    (201, 10, '2026-10-14', '08:16:00', '17:45:00', 'late', '7.80', '0.00', 16, 0, '192.168.1.29', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Họp đột xuất với đối tác ngoài văn phòng', '2026-10-14 08:16:00', '2026-10-14 17:45:00'),
    (202, 11, '2026-10-14', '08:17:00', '17:45:00', 'late', '7.80', '0.00', 17, 0, '192.168.1.134', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 08:17:00', '2026-10-14 17:45:00'),
    (203, 12, '2026-10-14', '07:50:00', '17:50:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.32', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:50:00', '2026-10-14 17:50:00'),
    (204, 13, '2026-10-14', '07:52:00', '18:37:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.133', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:52:00', '2026-10-14 18:37:00'),
    (205, 14, '2026-10-14', '07:55:00', '17:41:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.84', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:55:00', '2026-10-14 17:41:00'),
    (206, 15, '2026-10-14', '08:17:00', '17:45:00', 'late', '7.80', '0.00', 17, 0, '192.168.1.20', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Hỏng xe trên đường đến công ty', '2026-10-14 08:17:00', '2026-10-14 17:45:00'),
    (207, 16, '2026-10-14', '07:49:00', '19:43:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.127', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:49:00', '2026-10-14 19:43:00'),
    (208, 17, '2026-10-14', '07:57:00', '18:39:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.41', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:57:00', '2026-10-14 18:39:00'),
    (209, 18, '2026-10-14', '07:59:00', '18:45:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.112', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:59:00', '2026-10-14 18:45:00'),
    (210, 19, '2026-10-14', '07:57:00', '19:38:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.17', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:57:00', '2026-10-14 19:38:00'),
    (211, 20, '2026-10-14', '08:00:00', '17:41:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.63', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 08:00:00', '2026-10-14 17:41:00'),
    (212, 21, '2026-10-14', '07:49:00', '19:36:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.62', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-14 07:49:00', '2026-10-14 19:36:00'),
    (213, 22, '2026-10-14', '08:19:00', '17:45:00', 'late', '7.80', '0.00', 19, 0, '192.168.1.78', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Kẹt xe tuyến đường giờ cao điểm', '2026-10-14 08:19:00', '2026-10-14 17:45:00'),
    (214, 1, '2026-10-15', '07:56:00', '19:42:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.98', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:56:00', '2026-10-15 19:42:00'),
    (215, 2, '2026-10-15', '08:00:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.94', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 08:00:00', '2026-10-15 19:44:00'),
    (216, 3, '2026-10-15', '08:00:00', '18:39:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.133', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 08:00:00', '2026-10-15 18:39:00'),
    (217, 4, '2026-10-15', '08:00:00', '17:50:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.123', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 08:00:00', '2026-10-15 17:50:00'),
    (218, 5, '2026-10-15', '07:59:00', '19:30:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.20', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:59:00', '2026-10-15 19:30:00'),
    (219, 6, '2026-10-15', '08:00:00', '17:49:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.24', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 08:00:00', '2026-10-15 17:49:00'),
    (220, 7, '2026-10-15', '08:18:00', '17:45:00', 'late', '7.80', '0.00', 18, 0, '192.168.1.38', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 08:18:00', '2026-10-15 17:45:00'),
    (221, 8, '2026-10-15', '07:47:00', '19:50:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.18', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:47:00', '2026-10-15 19:50:00'),
    (222, 10, '2026-10-15', '07:53:00', '18:30:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.116', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:53:00', '2026-10-15 18:30:00'),
    (223, 11, '2026-10-15', '08:15:00', '17:45:00', 'late', '7.80', '0.00', 15, 0, '192.168.1.93', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 08:15:00', '2026-10-15 17:45:00'),
    (224, 12, '2026-10-15', '07:47:00', '19:43:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.26', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:47:00', '2026-10-15 19:43:00'),
    (225, 13, '2026-10-15', '07:50:00', '18:38:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.148', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:50:00', '2026-10-15 18:38:00'),
    (226, 14, '2026-10-15', '07:55:00', '17:40:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.40', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:55:00', '2026-10-15 17:40:00'),
    (227, 15, '2026-10-15', '08:14:00', '17:45:00', 'late', '7.80', '0.00', 14, 0, '192.168.1.84', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Họp đột xuất với đối tác ngoài văn phòng', '2026-10-15 08:14:00', '2026-10-15 17:45:00'),
    (228, 16, '2026-10-15', '07:58:00', '17:46:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.68', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:58:00', '2026-10-15 17:46:00'),
    (229, 17, '2026-10-15', '07:53:00', '17:32:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.112', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:53:00', '2026-10-15 17:32:00'),
    (230, 19, '2026-10-15', '07:47:00', '17:42:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.20', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:47:00', '2026-10-15 17:42:00'),
    (231, 20, '2026-10-15', '07:47:00', '17:45:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.60', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:47:00', '2026-10-15 17:45:00'),
    (232, 21, '2026-10-15', '07:47:00', '19:41:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.57', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:47:00', '2026-10-15 19:41:00'),
    (233, 22, '2026-10-15', '07:55:00', '19:50:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.11', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-15 07:55:00', '2026-10-15 19:50:00'),
    (234, 1, '2026-10-16', '07:45:00', '19:34:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.96', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:45:00', '2026-10-16 19:34:00'),
    (235, 2, '2026-10-16', '07:48:00', '17:47:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.116', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:48:00', '2026-10-16 17:47:00'),
    (236, 3, '2026-10-16', '08:06:00', '17:45:00', 'late', '7.80', '0.00', 6, 0, '192.168.1.104', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 08:06:00', '2026-10-16 17:45:00'),
    (237, 4, '2026-10-16', '07:56:00', '19:43:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.81', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:56:00', '2026-10-16 19:43:00'),
    (238, 5, '2026-10-16', '07:55:00', '17:44:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.88', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:55:00', '2026-10-16 17:44:00'),
    (239, 6, '2026-10-16', '07:47:00', '19:40:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.61', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:47:00', '2026-10-16 19:40:00'),
    (240, 7, '2026-10-16', '07:50:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.80', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:50:00', '2026-10-16 18:32:00'),
    (241, 8, '2026-10-16', '07:56:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.20', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:56:00', '2026-10-16 19:44:00'),
    (242, 9, '2026-10-16', '07:50:00', '19:40:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.103', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:50:00', '2026-10-16 19:40:00'),
    (243, 10, '2026-10-16', '07:45:00', '18:47:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.92', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:45:00', '2026-10-16 18:47:00'),
    (244, 11, '2026-10-16', '08:00:00', '17:44:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.143', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 08:00:00', '2026-10-16 17:44:00'),
    (245, 12, '2026-10-16', '07:52:00', '18:34:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.67', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:52:00', '2026-10-16 18:34:00'),
    (246, 13, '2026-10-16', '07:56:00', '19:31:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.25', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:56:00', '2026-10-16 19:31:00'),
    (247, 14, '2026-10-16', '07:53:00', '17:48:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.147', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:53:00', '2026-10-16 17:48:00'),
    (248, 15, '2026-10-16', '07:57:00', '18:48:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.79', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:57:00', '2026-10-16 18:48:00'),
    (249, 16, '2026-10-16', '08:08:00', '17:45:00', 'late', '7.80', '0.00', 8, 0, '192.168.1.42', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 08:08:00', '2026-10-16 17:45:00'),
    (250, 17, '2026-10-16', '07:45:00', '19:34:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.119', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:45:00', '2026-10-16 19:34:00'),
    (251, 18, '2026-10-16', '08:18:00', '17:45:00', 'late', '7.80', '0.00', 18, 0, '192.168.1.22', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Mưa lớn ngập đường cục bộ', '2026-10-16 08:18:00', '2026-10-16 17:45:00'),
    (252, 19, '2026-10-16', '07:51:00', '17:44:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.97', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:51:00', '2026-10-16 17:44:00'),
    (253, 20, '2026-10-16', '07:51:00', '17:41:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.17', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:51:00', '2026-10-16 17:41:00'),
    (254, 21, '2026-10-16', '07:55:00', '18:46:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.15', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 07:55:00', '2026-10-16 18:46:00'),
    (255, 22, '2026-10-16', '08:00:00', '18:36:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.69', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-16 08:00:00', '2026-10-16 18:36:00'),
    (256, 2, '2026-10-19', '08:09:00', '17:45:00', 'late', '7.80', '0.00', 9, 0, '192.168.1.127', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Kẹt xe tuyến đường giờ cao điểm', '2026-10-19 08:09:00', '2026-10-19 17:45:00'),
    (257, 3, '2026-10-19', '07:54:00', '18:45:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.126', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:54:00', '2026-10-19 18:45:00'),
    (258, 4, '2026-10-19', '07:45:00', '18:36:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.12', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:45:00', '2026-10-19 18:36:00'),
    (259, 5, '2026-10-19', '07:52:00', '19:30:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.97', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:52:00', '2026-10-19 19:30:00'),
    (260, 7, '2026-10-19', '07:53:00', '17:47:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.72', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:53:00', '2026-10-19 17:47:00'),
    (261, 8, '2026-10-19', '08:00:00', '17:45:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.56', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 08:00:00', '2026-10-19 17:45:00'),
    (262, 9, '2026-10-19', '07:49:00', '19:50:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.35', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:49:00', '2026-10-19 19:50:00'),
    (263, 10, '2026-10-19', '07:55:00', '18:40:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.134', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:55:00', '2026-10-19 18:40:00'),
    (264, 12, '2026-10-19', '07:45:00', '17:40:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.113', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:45:00', '2026-10-19 17:40:00'),
    (265, 13, '2026-10-19', '07:47:00', '17:33:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.16', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:47:00', '2026-10-19 17:33:00'),
    (266, 14, '2026-10-19', '07:45:00', '19:38:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.42', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:45:00', '2026-10-19 19:38:00'),
    (267, 15, '2026-10-19', '07:53:00', '19:42:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.129', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:53:00', '2026-10-19 19:42:00'),
    (268, 16, '2026-10-19', '07:45:00', '18:41:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.96', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:45:00', '2026-10-19 18:41:00'),
    (269, 17, '2026-10-19', '07:58:00', '19:40:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.21', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:58:00', '2026-10-19 19:40:00'),
    (270, 18, '2026-10-19', '07:54:00', '17:37:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.12', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:54:00', '2026-10-19 17:37:00'),
    (271, 19, '2026-10-19', '07:52:00', '17:34:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.130', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:52:00', '2026-10-19 17:34:00'),
    (272, 20, '2026-10-19', '07:47:00', '18:38:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.79', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:47:00', '2026-10-19 18:38:00'),
    (273, 21, '2026-10-19', '07:54:00', '17:45:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.114', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:54:00', '2026-10-19 17:45:00'),
    (274, 22, '2026-10-19', '07:56:00', '17:32:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.115', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-19 07:56:00', '2026-10-19 17:32:00'),
    (275, 1, '2026-10-20', '07:54:00', '18:34:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.104', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:54:00', '2026-10-20 18:34:00'),
    (276, 2, '2026-10-20', '07:53:00', '18:42:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.138', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:53:00', '2026-10-20 18:42:00'),
    (277, 3, '2026-10-20', '07:57:00', '17:42:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.29', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:57:00', '2026-10-20 17:42:00'),
    (278, 4, '2026-10-20', '08:21:00', '17:45:00', 'late', '7.80', '0.00', 21, 0, '192.168.1.112', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 08:21:00', '2026-10-20 17:45:00'),
    (279, 5, '2026-10-20', '07:49:00', '17:40:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.85', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:49:00', '2026-10-20 17:40:00'),
    (280, 6, '2026-10-20', '07:49:00', '17:50:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.25', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:49:00', '2026-10-20 17:50:00'),
    (281, 7, '2026-10-20', '07:55:00', '19:37:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.135', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:55:00', '2026-10-20 19:37:00'),
    (282, 8, '2026-10-20', '07:54:00', '18:41:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.114', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:54:00', '2026-10-20 18:41:00'),
    (283, 9, '2026-10-20', '07:52:00', '17:40:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.44', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:52:00', '2026-10-20 17:40:00'),
    (284, 10, '2026-10-20', '07:46:00', '17:47:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.79', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:46:00', '2026-10-20 17:47:00'),
    (285, 11, '2026-10-20', '07:58:00', '19:49:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.105', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:58:00', '2026-10-20 19:49:00'),
    (286, 12, '2026-10-20', '07:55:00', '17:49:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.142', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:55:00', '2026-10-20 17:49:00'),
    (287, 13, '2026-10-20', '07:51:00', '18:42:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.82', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:51:00', '2026-10-20 18:42:00'),
    (288, 14, '2026-10-20', '07:54:00', '17:31:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.55', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:54:00', '2026-10-20 17:31:00'),
    (289, 15, '2026-10-20', '07:59:00', '19:36:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.28', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:59:00', '2026-10-20 19:36:00'),
    (290, 16, '2026-10-20', '08:00:00', '19:42:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.142', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 08:00:00', '2026-10-20 19:42:00'),
    (291, 17, '2026-10-20', '07:50:00', '17:50:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.11', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:50:00', '2026-10-20 17:50:00'),
    (292, 18, '2026-10-20', '07:49:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.76', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:49:00', '2026-10-20 18:32:00'),
    (293, 19, '2026-10-20', '07:48:00', '17:37:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.72', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:48:00', '2026-10-20 17:37:00'),
    (294, 20, '2026-10-20', '08:00:00', '19:42:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.18', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 08:00:00', '2026-10-20 19:42:00'),
    (295, 21, '2026-10-20', '08:00:00', '17:45:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.64', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 08:00:00', '2026-10-20 17:45:00'),
    (296, 22, '2026-10-20', '07:56:00', '19:30:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.63', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-20 07:56:00', '2026-10-20 19:30:00'),
    (297, 1, '2026-10-21', '08:00:00', '18:35:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.13', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 08:00:00', '2026-10-21 18:35:00'),
    (298, 2, '2026-10-21', '07:45:00', '19:43:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.73', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:45:00', '2026-10-21 19:43:00'),
    (299, 3, '2026-10-21', '07:51:00', '18:47:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.140', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:51:00', '2026-10-21 18:47:00'),
    (300, 4, '2026-10-21', '07:53:00', '18:38:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.144', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:53:00', '2026-10-21 18:38:00');

INSERT INTO `attendances` (`id`, `employee_id`, `date`, `check_in`, `check_out`, `status`, `work_hours`, `overtime_hours`, `late_minutes`, `early_minutes`, `ip_address`, `device`, `photo_in`, `photo_out`, `location`, `note`, `created_at`, `updated_at`) VALUES
    (301, 5, '2026-10-21', '07:52:00', '19:38:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.82', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:52:00', '2026-10-21 19:38:00'),
    (302, 6, '2026-10-21', '08:00:00', '17:31:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.89', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 08:00:00', '2026-10-21 17:31:00'),
    (303, 7, '2026-10-21', '07:49:00', '19:41:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.57', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:49:00', '2026-10-21 19:41:00'),
    (304, 8, '2026-10-21', '07:49:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.141', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:49:00', '2026-10-21 18:32:00'),
    (305, 9, '2026-10-21', '07:49:00', '19:38:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.16', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:49:00', '2026-10-21 19:38:00'),
    (306, 10, '2026-10-21', '07:48:00', '17:45:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.88', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:48:00', '2026-10-21 17:45:00'),
    (307, 11, '2026-10-21', '07:51:00', '17:47:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.72', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:51:00', '2026-10-21 17:47:00'),
    (308, 12, '2026-10-21', '07:58:00', '18:47:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.110', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:58:00', '2026-10-21 18:47:00'),
    (309, 13, '2026-10-21', '07:50:00', '19:49:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.104', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:50:00', '2026-10-21 19:49:00'),
    (310, 14, '2026-10-21', '08:00:00', '19:30:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.97', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 08:00:00', '2026-10-21 19:30:00'),
    (311, 16, '2026-10-21', '08:00:00', '19:30:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.64', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 08:00:00', '2026-10-21 19:30:00'),
    (312, 17, '2026-10-21', '07:54:00', '18:43:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.30', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:54:00', '2026-10-21 18:43:00'),
    (313, 18, '2026-10-21', '07:50:00', '19:39:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.21', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:50:00', '2026-10-21 19:39:00'),
    (314, 19, '2026-10-21', '07:49:00', '19:49:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.120', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:49:00', '2026-10-21 19:49:00'),
    (315, 20, '2026-10-21', '07:57:00', '18:34:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.117', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 07:57:00', '2026-10-21 18:34:00'),
    (316, 21, '2026-10-21', '08:00:00', '18:38:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.20', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-21 08:00:00', '2026-10-21 18:38:00'),
    (317, 22, '2026-10-21', '08:07:00', '17:45:00', 'late', '7.80', '0.00', 7, 0, '192.168.1.101', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Họp đột xuất với đối tác ngoài văn phòng', '2026-10-21 08:07:00', '2026-10-21 17:45:00'),
    (318, 1, '2026-10-22', '08:00:00', '18:33:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.95', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 08:00:00', '2026-10-22 18:33:00'),
    (319, 2, '2026-10-22', '08:00:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.138', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 08:00:00', '2026-10-22 17:43:00'),
    (320, 3, '2026-10-22', '08:00:00', '17:47:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.132', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 08:00:00', '2026-10-22 17:47:00'),
    (321, 4, '2026-10-22', '07:59:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.143', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:59:00', '2026-10-22 18:32:00'),
    (322, 5, '2026-10-22', '08:00:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.11', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 08:00:00', '2026-10-22 17:43:00'),
    (323, 6, '2026-10-22', '07:53:00', '18:37:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.102', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:53:00', '2026-10-22 18:37:00'),
    (324, 7, '2026-10-22', '07:55:00', '19:34:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.116', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:55:00', '2026-10-22 19:34:00'),
    (325, 8, '2026-10-22', '07:50:00', '18:47:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.48', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:50:00', '2026-10-22 18:47:00'),
    (326, 9, '2026-10-22', '08:00:00', '19:45:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.32', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 08:00:00', '2026-10-22 19:45:00'),
    (327, 10, '2026-10-22', '07:47:00', '19:49:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.110', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:47:00', '2026-10-22 19:49:00'),
    (328, 11, '2026-10-22', '07:57:00', '18:44:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.45', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:57:00', '2026-10-22 18:44:00'),
    (329, 12, '2026-10-22', '08:00:00', '17:38:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.63', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 08:00:00', '2026-10-22 17:38:00'),
    (330, 13, '2026-10-22', '07:47:00', '17:47:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.60', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:47:00', '2026-10-22 17:47:00'),
    (331, 14, '2026-10-22', '08:00:00', '18:47:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.33', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 08:00:00', '2026-10-22 18:47:00'),
    (332, 15, '2026-10-22', '07:50:00', '19:32:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.50', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:50:00', '2026-10-22 19:32:00'),
    (333, 16, '2026-10-22', '07:53:00', '18:33:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.61', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:53:00', '2026-10-22 18:33:00'),
    (334, 17, '2026-10-22', '08:24:00', '17:45:00', 'late', '7.80', '0.00', 24, 0, '192.168.1.16', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 08:24:00', '2026-10-22 17:45:00'),
    (335, 18, '2026-10-22', '07:59:00', '17:46:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.27', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:59:00', '2026-10-22 17:46:00'),
    (336, 19, '2026-10-22', '07:51:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.64', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:51:00', '2026-10-22 19:46:00'),
    (337, 20, '2026-10-22', '08:00:00', '19:38:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.28', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 08:00:00', '2026-10-22 19:38:00'),
    (338, 21, '2026-10-22', '07:55:00', '17:48:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.31', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:55:00', '2026-10-22 17:48:00'),
    (339, 22, '2026-10-22', '07:54:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.124', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-22 07:54:00', '2026-10-22 19:46:00'),
    (340, 1, '2026-10-23', '07:45:00', '17:32:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.83', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:45:00', '2026-10-23 17:32:00'),
    (341, 2, '2026-10-23', '07:48:00', '19:32:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.100', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:48:00', '2026-10-23 19:32:00'),
    (342, 3, '2026-10-23', '08:00:00', '18:47:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.26', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 08:00:00', '2026-10-23 18:47:00'),
    (343, 4, '2026-10-23', '07:48:00', '19:48:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.82', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:48:00', '2026-10-23 19:48:00'),
    (344, 5, '2026-10-23', '07:55:00', '18:35:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.26', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:55:00', '2026-10-23 18:35:00'),
    (345, 6, '2026-10-23', '07:56:00', '17:47:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.48', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:56:00', '2026-10-23 17:47:00'),
    (346, 7, '2026-10-23', '07:50:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.119', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:50:00', '2026-10-23 17:43:00'),
    (347, 8, '2026-10-23', '08:00:00', '17:37:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.23', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 08:00:00', '2026-10-23 17:37:00'),
    (348, 9, '2026-10-23', '08:17:00', '17:45:00', 'late', '7.80', '0.00', 17, 0, '192.168.1.138', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 08:17:00', '2026-10-23 17:45:00'),
    (349, 10, '2026-10-23', '07:50:00', '19:49:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.12', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:50:00', '2026-10-23 19:49:00'),
    (350, 11, '2026-10-23', '07:49:00', '18:46:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.59', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:49:00', '2026-10-23 18:46:00'),
    (351, 12, '2026-10-23', '08:00:00', '19:33:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.118', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 08:00:00', '2026-10-23 19:33:00'),
    (352, 13, '2026-10-23', '07:55:00', '18:35:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.100', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:55:00', '2026-10-23 18:35:00'),
    (353, 14, '2026-10-23', '07:53:00', '17:48:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.56', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:53:00', '2026-10-23 17:48:00'),
    (354, 15, '2026-10-23', '07:50:00', '17:39:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.150', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:50:00', '2026-10-23 17:39:00'),
    (355, 16, '2026-10-23', '07:59:00', '18:45:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.110', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:59:00', '2026-10-23 18:45:00'),
    (356, 18, '2026-10-23', '07:47:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.88', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:47:00', '2026-10-23 19:44:00'),
    (357, 19, '2026-10-23', '08:00:00', '17:39:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.142', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 08:00:00', '2026-10-23 17:39:00'),
    (358, 20, '2026-10-23', '07:56:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.58', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:56:00', '2026-10-23 17:43:00'),
    (359, 21, '2026-10-23', '07:45:00', '17:46:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.10', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:45:00', '2026-10-23 17:46:00'),
    (360, 22, '2026-10-23', '07:57:00', '19:49:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.17', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-23 07:57:00', '2026-10-23 19:49:00'),
    (361, 1, '2026-10-26', '07:51:00', '19:37:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.22', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:51:00', '2026-10-26 19:37:00'),
    (362, 2, '2026-10-26', '08:00:00', '17:39:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.58', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 08:00:00', '2026-10-26 17:39:00'),
    (363, 4, '2026-10-26', '07:59:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.73', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:59:00', '2026-10-26 19:44:00'),
    (364, 5, '2026-10-26', '08:00:00', '18:30:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.58', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 08:00:00', '2026-10-26 18:30:00'),
    (365, 6, '2026-10-26', '08:00:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.48', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 08:00:00', '2026-10-26 18:32:00'),
    (366, 7, '2026-10-26', '07:51:00', '17:35:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.135', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:51:00', '2026-10-26 17:35:00'),
    (367, 8, '2026-10-26', '07:46:00', '18:32:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.46', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:46:00', '2026-10-26 18:32:00'),
    (368, 9, '2026-10-26', '07:55:00', '18:44:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.89', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:55:00', '2026-10-26 18:44:00'),
    (369, 10, '2026-10-26', '07:46:00', '18:50:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.106', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:46:00', '2026-10-26 18:50:00'),
    (370, 11, '2026-10-26', '07:47:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.66', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:47:00', '2026-10-26 19:46:00'),
    (371, 12, '2026-10-26', '08:00:00', '19:35:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.116', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 08:00:00', '2026-10-26 19:35:00'),
    (372, 13, '2026-10-26', '08:00:00', '17:48:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.50', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 08:00:00', '2026-10-26 17:48:00'),
    (373, 14, '2026-10-26', '07:50:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.65', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:50:00', '2026-10-26 17:43:00'),
    (374, 15, '2026-10-26', '07:47:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.51', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:47:00', '2026-10-26 19:46:00'),
    (375, 16, '2026-10-26', '07:59:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.136', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:59:00', '2026-10-26 19:44:00'),
    (376, 17, '2026-10-26', '07:46:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.119', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:46:00', '2026-10-26 19:44:00'),
    (377, 18, '2026-10-26', '07:59:00', '17:37:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.123', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:59:00', '2026-10-26 17:37:00'),
    (378, 19, '2026-10-26', '07:49:00', '17:45:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.79', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:49:00', '2026-10-26 17:45:00'),
    (379, 20, '2026-10-26', '07:49:00', '19:49:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.21', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:49:00', '2026-10-26 19:49:00'),
    (380, 21, '2026-10-26', '08:00:00', '19:45:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.12', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 08:00:00', '2026-10-26 19:45:00'),
    (381, 22, '2026-10-26', '07:51:00', '19:40:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.142', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-26 07:51:00', '2026-10-26 19:40:00'),
    (382, 1, '2026-10-27', '08:25:00', '17:45:00', 'late', '7.80', '0.00', 25, 0, '192.168.1.49', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Kẹt xe tuyến đường giờ cao điểm', '2026-10-27 08:25:00', '2026-10-27 17:45:00'),
    (383, 2, '2026-10-27', '07:45:00', '18:50:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.119', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:45:00', '2026-10-27 18:50:00'),
    (384, 3, '2026-10-27', '07:58:00', '17:41:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.98', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:58:00', '2026-10-27 17:41:00'),
    (385, 4, '2026-10-27', '07:53:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.120', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:53:00', '2026-10-27 19:44:00'),
    (386, 5, '2026-10-27', '07:57:00', '17:47:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.76', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:57:00', '2026-10-27 17:47:00'),
    (387, 6, '2026-10-27', '08:00:00', '18:49:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.58', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 08:00:00', '2026-10-27 18:49:00'),
    (388, 7, '2026-10-27', '07:53:00', '18:31:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.42', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:53:00', '2026-10-27 18:31:00'),
    (389, 8, '2026-10-27', '07:54:00', '19:38:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.89', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:54:00', '2026-10-27 19:38:00'),
    (390, 9, '2026-10-27', '07:57:00', '18:34:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.94', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:57:00', '2026-10-27 18:34:00'),
    (391, 10, '2026-10-27', '07:54:00', '19:46:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.121', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:54:00', '2026-10-27 19:46:00'),
    (392, 11, '2026-10-27', '07:49:00', '17:30:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.128', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:49:00', '2026-10-27 17:30:00'),
    (393, 12, '2026-10-27', '07:54:00', '18:42:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.74', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:54:00', '2026-10-27 18:42:00'),
    (394, 13, '2026-10-27', '07:46:00', '17:38:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.53', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:46:00', '2026-10-27 17:38:00'),
    (395, 14, '2026-10-27', '07:50:00', '18:39:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.88', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:50:00', '2026-10-27 18:39:00'),
    (396, 15, '2026-10-27', '07:52:00', '17:36:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.75', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:52:00', '2026-10-27 17:36:00'),
    (397, 16, '2026-10-27', '07:50:00', '17:49:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.25', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:50:00', '2026-10-27 17:49:00'),
    (398, 17, '2026-10-27', '07:46:00', '18:44:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.76', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:46:00', '2026-10-27 18:44:00'),
    (399, 18, '2026-10-27', '07:47:00', '19:49:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.70', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:47:00', '2026-10-27 19:49:00'),
    (400, 19, '2026-10-27', '08:00:00', '17:33:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.146', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 08:00:00', '2026-10-27 17:33:00');

INSERT INTO `attendances` (`id`, `employee_id`, `date`, `check_in`, `check_out`, `status`, `work_hours`, `overtime_hours`, `late_minutes`, `early_minutes`, `ip_address`, `device`, `photo_in`, `photo_out`, `location`, `note`, `created_at`, `updated_at`) VALUES
    (401, 20, '2026-10-27', '07:54:00', '18:33:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.38', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:54:00', '2026-10-27 18:33:00'),
    (402, 21, '2026-10-27', '08:20:00', '17:45:00', 'late', '7.80', '0.00', 20, 0, '192.168.1.59', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 08:20:00', '2026-10-27 17:45:00'),
    (403, 22, '2026-10-27', '07:53:00', '17:37:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.57', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-27 07:53:00', '2026-10-27 17:37:00'),
    (404, 1, '2026-10-28', '07:51:00', '18:41:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.114', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:51:00', '2026-10-28 18:41:00'),
    (405, 2, '2026-10-28', '07:59:00', '18:47:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.78', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:59:00', '2026-10-28 18:47:00'),
    (406, 3, '2026-10-28', '07:51:00', '18:38:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.19', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:51:00', '2026-10-28 18:38:00'),
    (407, 4, '2026-10-28', '07:50:00', '17:41:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.117', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:50:00', '2026-10-28 17:41:00'),
    (408, 5, '2026-10-28', '07:45:00', '19:30:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.83', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:45:00', '2026-10-28 19:30:00'),
    (409, 6, '2026-10-28', '07:59:00', '18:50:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.21', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:59:00', '2026-10-28 18:50:00'),
    (410, 7, '2026-10-28', '07:51:00', '18:38:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.40', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:51:00', '2026-10-28 18:38:00'),
    (411, 8, '2026-10-28', '07:51:00', '18:37:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.33', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:51:00', '2026-10-28 18:37:00'),
    (412, 9, '2026-10-28', '08:00:00', '17:41:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.81', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 08:00:00', '2026-10-28 17:41:00'),
    (413, 10, '2026-10-28', '07:57:00', '19:44:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.76', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:57:00', '2026-10-28 19:44:00'),
    (414, 11, '2026-10-28', '07:50:00', '17:32:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.102', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:50:00', '2026-10-28 17:32:00'),
    (415, 12, '2026-10-28', '08:20:00', '17:45:00', 'late', '7.80', '0.00', 20, 0, '192.168.1.88', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Mưa lớn ngập đường cục bộ', '2026-10-28 08:20:00', '2026-10-28 17:45:00'),
    (416, 13, '2026-10-28', '07:54:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.41', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:54:00', '2026-10-28 17:43:00'),
    (417, 14, '2026-10-28', '07:59:00', '17:39:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.106', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:59:00', '2026-10-28 17:39:00'),
    (418, 15, '2026-10-28', '08:00:00', '18:34:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.65', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 08:00:00', '2026-10-28 18:34:00'),
    (419, 16, '2026-10-28', '07:49:00', '19:36:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.102', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:49:00', '2026-10-28 19:36:00'),
    (420, 17, '2026-10-28', '08:12:00', '17:45:00', 'late', '7.80', '0.00', 12, 0, '192.168.1.92', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Mưa lớn ngập đường cục bộ', '2026-10-28 08:12:00', '2026-10-28 17:45:00'),
    (421, 18, '2026-10-28', '08:00:00', '18:40:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.128', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 08:00:00', '2026-10-28 18:40:00'),
    (422, 19, '2026-10-28', '07:57:00', '17:30:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.63', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:57:00', '2026-10-28 17:30:00'),
    (423, 20, '2026-10-28', '07:55:00', '18:40:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.14', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:55:00', '2026-10-28 18:40:00'),
    (424, 21, '2026-10-28', '07:59:00', '18:40:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.46', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:59:00', '2026-10-28 18:40:00'),
    (425, 22, '2026-10-28', '07:59:00', '19:33:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.26', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-28 07:59:00', '2026-10-28 19:33:00'),
    (426, 1, '2026-10-29', '08:00:00', '18:43:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.133', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 08:00:00', '2026-10-29 18:43:00'),
    (427, 2, '2026-10-29', '07:57:00', '17:34:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.43', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:57:00', '2026-10-29 17:34:00'),
    (428, 3, '2026-10-29', '07:46:00', '18:33:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.150', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:46:00', '2026-10-29 18:33:00'),
    (429, 4, '2026-10-29', '07:46:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.75', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:46:00', '2026-10-29 17:43:00'),
    (430, 5, '2026-10-29', '07:54:00', '19:35:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.144', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:54:00', '2026-10-29 19:35:00'),
    (431, 6, '2026-10-29', '07:49:00', '18:38:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.114', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:49:00', '2026-10-29 18:38:00'),
    (432, 7, '2026-10-29', '08:00:00', '17:43:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.86', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 08:00:00', '2026-10-29 17:43:00'),
    (433, 8, '2026-10-29', '08:19:00', '17:45:00', 'late', '7.80', '0.00', 19, 0, '192.168.1.140', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Kẹt xe tuyến đường giờ cao điểm', '2026-10-29 08:19:00', '2026-10-29 17:45:00'),
    (434, 9, '2026-10-29', '08:00:00', '19:39:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.31', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 08:00:00', '2026-10-29 19:39:00'),
    (435, 10, '2026-10-29', '07:49:00', '18:38:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.33', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:49:00', '2026-10-29 18:38:00'),
    (436, 11, '2026-10-29', '08:13:00', '17:45:00', 'late', '7.80', '0.00', 13, 0, '192.168.1.103', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 08:13:00', '2026-10-29 17:45:00'),
    (437, 12, '2026-10-29', '07:55:00', '18:49:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.72', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:55:00', '2026-10-29 18:49:00'),
    (438, 13, '2026-10-29', '07:58:00', '19:32:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.123', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:58:00', '2026-10-29 19:32:00'),
    (439, 14, '2026-10-29', '07:48:00', '17:32:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.90', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:48:00', '2026-10-29 17:32:00'),
    (440, 15, '2026-10-29', '07:49:00', '19:48:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.39', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:49:00', '2026-10-29 19:48:00'),
    (441, 16, '2026-10-29', '08:00:00', '18:44:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.77', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 08:00:00', '2026-10-29 18:44:00'),
    (442, 17, '2026-10-29', '07:49:00', '18:48:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.149', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:49:00', '2026-10-29 18:48:00'),
    (443, 18, '2026-10-29', '07:57:00', '18:37:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.44', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:57:00', '2026-10-29 18:37:00'),
    (444, 19, '2026-10-29', '08:06:00', '17:45:00', 'late', '7.80', '0.00', 6, 0, '192.168.1.28', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 08:06:00', '2026-10-29 17:45:00'),
    (445, 20, '2026-10-29', '08:00:00', '19:31:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.42', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 08:00:00', '2026-10-29 19:31:00'),
    (446, 21, '2026-10-29', '07:55:00', '18:40:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.98', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_21.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-29 07:55:00', '2026-10-29 18:40:00'),
    (447, 1, '2026-10-30', '07:49:00', '17:37:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.93', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_1.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:49:00', '2026-10-30 17:37:00'),
    (448, 2, '2026-10-30', '08:00:00', '19:50:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.147', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_2.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 08:00:00', '2026-10-30 19:50:00'),
    (449, 3, '2026-10-30', '08:00:00', '17:37:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.138', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_3.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 08:00:00', '2026-10-30 17:37:00'),
    (450, 4, '2026-10-30', '07:51:00', '17:33:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.102', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_4.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:51:00', '2026-10-30 17:33:00'),
    (451, 5, '2026-10-30', '07:47:00', '17:33:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.125', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_5.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:47:00', '2026-10-30 17:33:00'),
    (452, 6, '2026-10-30', '07:56:00', '18:42:00', 'present', '8.50', '0.50', 0, 0, '192.168.1.130', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_6.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:56:00', '2026-10-30 18:42:00'),
    (453, 7, '2026-10-30', '07:50:00', '17:50:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.97', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_7.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:50:00', '2026-10-30 17:50:00'),
    (454, 8, '2026-10-30', '07:48:00', '19:36:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.75', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_8.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:48:00', '2026-10-30 19:36:00'),
    (455, 9, '2026-10-30', '07:52:00', '17:36:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.67', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_9.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:52:00', '2026-10-30 17:36:00'),
    (456, 10, '2026-10-30', '07:54:00', '17:41:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.84', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_10.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:54:00', '2026-10-30 17:41:00'),
    (457, 11, '2026-10-30', '07:50:00', '17:33:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.73', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_11.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:50:00', '2026-10-30 17:33:00'),
    (458, 12, '2026-10-30', '08:00:00', '17:34:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.94', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_12.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 08:00:00', '2026-10-30 17:34:00'),
    (459, 13, '2026-10-30', '07:45:00', '17:39:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.120', 'Chrome 126 (macOS Sonoma)', 'uploads/attendances/att_in_13.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:45:00', '2026-10-30 17:39:00'),
    (460, 14, '2026-10-30', '08:13:00', '17:45:00', 'late', '7.80', '0.00', 13, 0, '192.168.1.141', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_14.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Mưa lớn ngập đường cục bộ', '2026-10-30 08:13:00', '2026-10-30 17:45:00'),
    (461, 15, '2026-10-30', '07:51:00', '17:30:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.133', 'Chrome Mobile (Android 14)', 'uploads/attendances/att_in_15.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:51:00', '2026-10-30 17:30:00'),
    (462, 16, '2026-10-30', '07:56:00', '19:50:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.119', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_16.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:56:00', '2026-10-30 19:50:00'),
    (463, 17, '2026-10-30', '07:49:00', '17:46:00', 'present', '8.00', '0.00', 0, 0, '192.168.1.62', 'Safari 17.4 (iOS / iPhone)', 'uploads/attendances/att_in_17.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:49:00', '2026-10-30 17:46:00'),
    (464, 18, '2026-10-30', '08:00:00', '19:34:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.135', 'Chrome 128 (Windows 11)', 'uploads/attendances/att_in_18.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 08:00:00', '2026-10-30 19:34:00'),
    (465, 19, '2026-10-30', '08:16:00', '17:45:00', 'late', '7.80', '0.00', 16, 0, '192.168.1.149', 'Firefox 125 (Windows 10)', 'uploads/attendances/att_in_19.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', 'Kẹt xe tuyến đường giờ cao điểm', '2026-10-30 08:16:00', '2026-10-30 17:45:00'),
    (466, 20, '2026-10-30', '07:56:00', '19:40:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.47', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_20.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:56:00', '2026-10-30 19:40:00'),
    (467, 22, '2026-10-30', '07:52:00', '19:37:00', 'present', '9.50', '1.50', 0, 0, '192.168.1.87', 'Edge 124 (Windows 11)', 'uploads/attendances/att_in_22.jpg', NULL, 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM', NULL, '2026-10-30 07:52:00', '2026-10-30 19:37:00');


-- --------------------------------------------------------------------
-- 7. BẢNG ĐƠN NGHỈ PHÉP (leave_requests) - Quy trình xin phép và phê duyệt của HR
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `leave_requests`;
CREATE TABLE `leave_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `leave_type` varchar(50) NOT NULL DEFAULT 'annual',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_days` decimal(4,1) NOT NULL DEFAULT 1.0,
  `reason` text NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `approval_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `leave_requests_employee_id_foreign` (`employee_id`),
  KEY `leave_requests_approved_by_foreign` (`approved_by`),
  CONSTRAINT `leave_requests_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `leave_requests_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `leave_requests`
INSERT INTO `leave_requests` (`id`, `employee_id`, `leave_type`, `start_date`, `end_date`, `total_days`, `reason`, `status`, `approved_by`, `approval_note`, `created_at`, `updated_at`) VALUES
    (1, 3, 'annual', '2026-10-16', '2026-10-16', '1.0', 'Nghỉ phép giải quyết công việc cá nhân gia đình', 'approved', 7, 'Đã duyệt trừ vào quỹ phép năm còn lại', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (2, 5, 'annual', '2026-10-12', '2026-10-13', '2.0', 'Nghỉ phép đi du lịch cùng gia đình tại Đà Lạt', 'approved', 7, 'Đã duyệt theo phép năm', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (3, 6, 'sick', '2026-10-20', '2026-10-21', '2.0', 'Bị cảm sốt theo dõi y tế có giấy khám của bác sĩ', 'approved', 7, 'Đã duyệt chế độ nghỉ ốm hưởng BHXH', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (4, 13, 'business', '2026-10-26', '2026-10-27', '2.0', 'Đi công tác Hà Nội ký kết hợp đồng với đối tác', 'approved', 7, 'Đã phê duyệt công tác phí theo quy chế', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (5, 8, 'annual', '2026-11-04', '2026-11-05', '2.0', 'Về quê ăn cưới em gái ruột', 'pending', NULL, NULL, '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (6, 14, 'unpaid', '2026-11-06', '2026-11-06', '1.0', 'Giải quyết việc riêng gia đình đột xuất', 'pending', NULL, NULL, '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (7, 17, 'annual', '2026-10-22', '2026-10-22', '1.0', 'Đi thi sát hạch bằng lái xe ô tô', 'rejected', 7, 'Trùng thời điểm quyết toán thuế cuối tháng, vui lòng dời sang tháng sau', '2026-11-16 08:50:48', '2026-11-16 08:50:48');


-- --------------------------------------------------------------------
-- 8. BẢNG LƯƠNG HÀNG THÁNG (payrolls) - Quyết toán ngày công, phụ cấp, BHXH và thuế TNCN
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `payrolls`;
CREATE TABLE `payrolls` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `month` tinyint(3) unsigned NOT NULL,
  `year` smallint(5) unsigned NOT NULL,
  `base_salary` decimal(15,2) NOT NULL DEFAULT 0.00,
  `standard_days` tinyint(3) unsigned NOT NULL DEFAULT 22,
  `actual_days` decimal(4,2) NOT NULL DEFAULT 0.00,
  `overtime_hours` decimal(4,2) NOT NULL DEFAULT 0.00,
  `overtime_pay` decimal(15,2) NOT NULL DEFAULT 0.00,
  `allowance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `late_penalty` decimal(15,2) NOT NULL DEFAULT 0.00,
  `insurance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(15,2) NOT NULL DEFAULT 0.00,
  `net_salary` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'confirmed',
  `paid_at` timestamp NULL DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payrolls_employee_id_month_year_unique` (`employee_id`,`month`,`year`),
  CONSTRAINT `payrolls_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `payrolls`
INSERT INTO `payrolls` (`id`, `employee_id`, `month`, `year`, `base_salary`, `standard_days`, `actual_days`, `overtime_hours`, `overtime_pay`, `allowance`, `late_penalty`, `insurance`, `tax`, `net_salary`, `status`, `paid_at`, `note`, `created_at`, `updated_at`) VALUES
    (1, 1, 10, 2026, '65000000.00', 22, '20.00', '11.50', '6370739.00', '3230000.00', '300000.00', '3780000.00', '6783000.00', '57828648.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản Vietcombank (0071000987654).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (2, 2, 10, 2026, '48000000.00', 22, '22.00', '14.50', '5931818.00', '3230000.00', '100000.00', '3780000.00', '4233000.00', '49048818.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản MB Bank (1010188999999).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (3, 3, 10, 2026, '32000000.00', 22, '21.00', '10.50', '2863636.00', '1230000.00', '100000.00', '3360000.00', '1896000.00', '29283091.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản Vietcombank (2001230938888).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (4, 4, 10, 2026, '42000000.00', 22, '22.00', '14.00', '5011364.00', '3230000.00', '100000.00', '3780000.00', '3333000.00', '43028364.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản Techcombank (19033456789999).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (5, 5, 10, 2026, '26000000.00', 22, '22.00', '12.00', '2659091.00', '1230000.00', '0.00', '2730000.00', '1090500.00', '27068591.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản Vietcombank (1021476444).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (6, 6, 10, 2026, '28000000.00', 22, '21.00', '14.00', '3340909.00', '1230000.00', '100000.00', '2940000.00', '1359000.00', '26899182.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản Vietcombank (1051659684).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (7, 7, 10, 2026, '35000000.00', 22, '22.00', '12.00', '3579545.00', '3230000.00', '200000.00', '3675000.00', '2298750.00', '35635795.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản Techcombank (1903344556677).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (8, 8, 10, 2026, '17500000.00', 22, '22.00', '11.50', '1715199.00', '1230000.00', '200000.00', '1837500.00', '233125.00', '18174574.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản VPBank (1568902345).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (9, 9, 10, 2026, '19000000.00', 22, '20.00', '14.00', '2267045.00', '1230000.00', '100000.00', '1995000.00', '350500.00', '18324272.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản ACB (234567891).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (10, 10, 10, 2026, '38000000.00', 22, '21.00', '12.50', '4048295.00', '3230000.00', '100000.00', '3780000.00', '2733000.00', '36938022.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản VietinBank (108000456789).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (11, 11, 10, 2026, '18000000.00', 22, '21.00', '11.00', '1687500.00', '1230000.00', '300000.00', '1890000.00', '261000.00', '17648318.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản Vietcombank (0071001234567).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (12, 12, 10, 2026, '36000000.00', 22, '22.00', '10.50', '3221591.00', '1230000.00', '300000.00', '3780000.00', '2433000.00', '33938591.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản MB Bank (0907223344).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (13, 13, 10, 2026, '36000000.00', 22, '22.00', '13.50', '4142045.00', '3230000.00', '0.00', '3780000.00', '2433000.00', '38159045.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản Techcombank (19033488991122).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (14, 14, 10, 2026, '17000000.00', 22, '22.00', '9.00', '1303977.00', '1230000.00', '200000.00', '1785000.00', '210750.00', '17338227.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản VPBank (198273645).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (15, 15, 10, 2026, '32000000.00', 22, '21.00', '14.00', '3818182.00', '3230000.00', '300000.00', '3360000.00', '1896000.00', '32037637.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản Vietcombank (0071005544332).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (16, 16, 10, 2026, '20000000.00', 22, '22.00', '20.00', '3409091.00', '1230000.00', '200000.00', '2100000.00', '440000.00', '21899091.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản MB Bank (0968119922).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (17, 17, 10, 2026, '15000000.00', 22, '21.00', '12.00', '1534091.00', '1230000.00', '200000.00', '1575000.00', '121250.00', '15186023.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản Techcombank (19033477889900).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (18, 18, 10, 2026, '15000000.00', 22, '21.00', '16.00', '2045455.00', '1230000.00', '100000.00', '1575000.00', '121250.00', '15797387.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản ACB (345678912).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (19, 19, 10, 2026, '19000000.00', 22, '21.00', '9.00', '1457386.00', '1230000.00', '200000.00', '1995000.00', '350500.00', '18278250.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản Vietcombank (0071008899776).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (20, 20, 10, 2026, '18500000.00', 22, '21.00', '16.50', '2601563.00', '1230000.00', '100000.00', '1942500.00', '305750.00', '19142404.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản TPBank (0129384756).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (21, 21, 10, 2026, '18000000.00', 22, '20.00', '10.50', '1610795.00', '1230000.00', '100000.00', '1890000.00', '261000.00', '16953431.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản VPBank (201928374).', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (22, 22, 10, 2026, '12000000.00', 22, '21.00', '17.50', '1789773.00', '1230000.00', '200000.00', '1260000.00', '0.00', '13014318.00', 'paid', '2026-11-05 09:00:00', 'Quyết toán lương tháng 10/2026 - Đã chi trả qua tài khoản Vietcombank (0071009988112).', '2026-11-16 08:50:48', '2026-11-16 08:50:48');


-- --------------------------------------------------------------------
-- 9. BẢNG THÔNG BÁO NỘI BỘ (announcements) - Bảng tin truyền thông doanh nghiệp
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `announcements`;
CREATE TABLE `announcements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'Thông báo nội bộ',
  `author_id` bigint(20) unsigned DEFAULT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `announcements_author_id_foreign` (`author_id`),
  CONSTRAINT `announcements_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `announcements`
INSERT INTO `announcements` (`id`, `title`, `content`, `category`, `author_id`, `is_pinned`, `published_at`, `created_at`, `updated_at`) VALUES
    (1, 'Thông báo vinh danh tập thể và cá nhân có thành tích xuất sắc Quý 3/2026', 'Ban Giám đốc xin chúc mừng tập thể Phòng Kỹ thuật & Công nghệ cùng các cá nhân đã hoàn thành đúng tiến độ các dự án trọng điểm trong Quý 3/2026. Công ty quyết định trao thưởng khích lệ tinh thần làm việc của toàn thể cán bộ nhân viên.', 'Khen thưởng', 1, 1, '2026-11-01 08:30:00', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (2, 'Quy định chấm công trực tuyến và điểm danh hình ảnh camera', 'Nhằm nâng cao tính tiện lợi và minh bạch trong ghi nhận thời gian làm việc, toàn thể nhân viên thực hiện chấm công Check-in / Check-out qua cổng thông tin nội bộ HRPro. Hệ thống hỗ trợ Điểm danh nhanh 1 chạm và Chụp ảnh camera xác thực.', 'Nội quy', 1, 1, '2026-10-28 09:00:00', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (3, 'Kế hoạch khám sức khỏe định kỳ doanh nghiệp năm 2026', 'Công ty tổ chức khám sức khỏe tổng quát định kỳ vào sáng thứ Bảy ngày 15/11 tại Bệnh viện Quốc tế Hoàn Mỹ. Đề nghị toàn thể nhân sự chú ý nhịn ăn sáng trước khi lấy mẫu máu xét nghiệm.', 'Phúc lợi', 1, 0, '2026-10-20 14:30:00', '2026-11-16 08:50:48', '2026-11-16 08:50:48'),
    (4, 'Đăng ký tham gia Giải bóng đá giao hữu Doanh nghiệp ICT 2026', 'Giải bóng đá phong trào thường niên giữa các công ty khối công nghệ sẽ khai mạc vào ngày 22/11 tới tại sân bóng Chảo Lửa. Các phòng ban gửi danh sách vận động viên cho phòng Nhân sự trước ngày 18/11.', 'Hoạt động', 1, 0, '2026-10-10 10:00:00', '2026-11-16 08:50:48', '2026-11-16 08:50:48');


-- --------------------------------------------------------------------
-- 10. BẢNG GIẢI TRÌNH CHẤM CÔNG (attendance_adjustments) - Xử lý bù công, điều chỉnh giờ vào/ra
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `attendance_adjustments`;
CREATE TABLE `attendance_adjustments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `attendance_id` bigint(20) unsigned DEFAULT NULL,
  `employee_id` bigint(20) unsigned NOT NULL,
  `date` date NOT NULL,
  `original_check_in` time DEFAULT NULL,
  `original_check_out` time DEFAULT NULL,
  `proposed_check_in` time DEFAULT NULL,
  `proposed_check_out` time DEFAULT NULL,
  `reason` text NOT NULL,
  `evidence_image` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint(20) unsigned DEFAULT NULL,
  `review_note` text DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attendance_adjustments_attendance_id_foreign` (`attendance_id`),
  KEY `attendance_adjustments_employee_id_foreign` (`employee_id`),
  KEY `attendance_adjustments_reviewed_by_foreign` (`reviewed_by`),
  CONSTRAINT `attendance_adjustments_attendance_id_foreign` FOREIGN KEY (`attendance_id`) REFERENCES `attendances` (`id`) ON DELETE SET NULL,
  CONSTRAINT `attendance_adjustments_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_adjustments_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `attendance_adjustments`
INSERT INTO `attendance_adjustments` (`id`, `attendance_id`, `employee_id`, `date`, `original_check_in`, `original_check_out`, `proposed_check_in`, `proposed_check_out`, `reason`, `evidence_image`, `status`, `reviewed_by`, `review_note`, `reviewed_at`, `created_at`, `updated_at`) VALUES
    (1, NULL, 18, '2026-11-15', '08:00:00', NULL, '08:00:00', '17:30:00', 'Quên bấm xác nhận ra về khi kết thúc ca làm việc lúc 17:30.', NULL, 'pending', NULL, NULL, NULL, '2026-11-16 04:50:48', '2026-11-16 08:50:48'),
    (2, NULL, 3, '2026-10-21', '08:25:00', '17:45:00', '08:00:00', '17:45:00', 'Sự cố kẹt xe tuyến đường Cộng Hòa, đã gọi điện báo cho quản lý trực tiếp lúc 07:50.', NULL, 'approved', 1, 'Xác nhận lý do hợp lệ và đã duyệt bổ sung giờ vào ca.', '2026-10-21 14:00:00', '2026-10-21 09:30:00', '2026-11-16 08:50:48');


-- --------------------------------------------------------------------
-- 11. BẢNG YÊU CẦU ĐỔI THÔNG TIN (profile_change_requests) - Cổng Self-Service nhân viên
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `profile_change_requests`;
CREATE TABLE `profile_change_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `requested_changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`requested_changes`)),
  `reason` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint(20) unsigned DEFAULT NULL,
  `review_note` text DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `profile_change_requests_employee_id_foreign` (`employee_id`),
  KEY `profile_change_requests_reviewed_by_foreign` (`reviewed_by`),
  CONSTRAINT `profile_change_requests_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `profile_change_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `profile_change_requests`
INSERT INTO `profile_change_requests` (`id`, `employee_id`, `requested_changes`, `reason`, `status`, `reviewed_by`, `review_note`, `reviewed_at`, `created_at`, `updated_at`) VALUES
    (1, 3, '{\"phone\":{\"old\":\"0988665544\",\"new\":\"0988665599\"},\"address\":{\"old\":\"140 L\\u00ea Tr\\u1ecdng T\\u1ea5n, P. T\\u00e2y Th\\u1ea1nh, Q. T\\u00e2n Ph\\u00fa, TP.HCM\",\"new\":\"140 L\\u00ea Tr\\u1ecdng T\\u1ea5n, P. T\\u00e2y Th\\u1ea1nh, Q. T\\u00e2n Ph\\u00fa, TP.HCM\"}}', 'Cập nhật số điện thoại liên hệ công tác mới và địa chỉ thường trú.', 'pending', NULL, NULL, NULL, '2026-11-16 06:50:48', '2026-11-16 08:50:48'),
    (2, 5, '{\"bank_name\":{\"old\":\"Vietcombank\",\"new\":\"MB Bank\"},\"bank_account_number\":{\"old\":\"1021476444\",\"new\":\"097711223399\"}}', 'Thay đổi tài khoản ngân hàng nhận lương sang ngân hàng Quân Đội (MB Bank).', 'approved', 1, 'Đã xác minh thông tin tài khoản chính chủ của nhân viên.', '2026-11-14 08:50:48', '2026-11-13 08:50:48', '2026-11-16 08:50:48');


-- --------------------------------------------------------------------
-- 12. BẢNG NHẬT KÝ HỆ THỐNG (audit_logs) - Audit Log ghi nhận thao tác của người dùng
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `module` varchar(50) NOT NULL,
  `target_id` bigint(20) unsigned DEFAULT NULL,
  `description` text NOT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `audit_logs`
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `target_id`, `description`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
    (1, 1, 'LOGIN', 'Auth', NULL, 'Quản lý Nguyễn Hoàng Nam đăng nhập vào hệ thống HRPro thành công.', NULL, NULL, '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/128.0.0.0 Safari/537.36', '2026-11-16 05:50:48'),
    (2, 1, 'APPROVE', 'LeaveRequest', NULL, 'HR Mai Phương đã phê duyệt đơn xin nghỉ phép của nhân viên Bùi Tấn Thông.', NULL, NULL, '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/128.0.0.0 Safari/537.36', '2026-11-16 06:20:48'),
    (3, 1, 'CREATE', 'Payroll', NULL, 'HR Mai Phương đã tính toán tự động và phát hành bảng lương Tháng 10/2026 cho 22 nhân viên.', NULL, NULL, '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/128.0.0.0 Safari/537.36', '2026-11-15 08:50:48'),
    (4, 1, 'APPROVE', 'ProfileChange', NULL, 'HR Mai Phương đã duyệt yêu cầu đổi thông tin ngân hàng của nhân viên Nguyễn Văn An.', NULL, NULL, '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/128.0.0.0 Safari/537.36', '2026-11-14 08:50:48'),
    (5, 1, 'APPROVE', 'Adjustment', NULL, 'HR Mai Phương đã duyệt đơn giải trình công ngày 21/10 của nhân viên Bùi Tấn Thông.', NULL, NULL, '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/128.0.0.0 Safari/537.36', '2026-11-11 08:50:48'),
    (6, 1, 'EXPORT', 'Employee', NULL, 'HR Mai Phương đã xuất danh sách hồ sơ nhân sự ra tập tin Excel (22 bản ghi).', NULL, NULL, '192.168.1.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/128.0.0.0 Safari/537.36', '2026-11-10 08:50:48');


-- --------------------------------------------------------------------
-- 13. BẢNG CẤU HÌNH DOANH NGHIỆP (system_settings) - Tham số vận hành công ty
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE `system_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL,
  `value` text NOT NULL,
  `label` varchar(150) NOT NULL,
  `group` varchar(50) NOT NULL DEFAULT 'general',
  `type` varchar(30) NOT NULL DEFAULT 'text',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `system_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `system_settings`
INSERT INTO `system_settings` (`id`, `key`, `value`, `label`, `group`, `type`, `created_at`, `updated_at`) VALUES
    (1, 'shift_start_time', '08:00', 'Giờ bắt đầu ca làm việc buổi sáng', 'shift', 'time', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (2, 'shift_end_time', '17:30', 'Giờ kết thúc ca làm việc buổi chiều', 'shift', 'time', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (3, 'grace_period_minutes', '5', 'Thời gian du di đi muộn không tính phạt (Phút)', 'shift', 'number', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (4, 'lunch_allowance', '730000', 'Mức phụ cấp ăn trưa hàng tháng (VNĐ)', 'payroll', 'number', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (5, 'late_penalty_rate', '100000', 'Mức khấu trừ mỗi lần đi muộn (VNĐ/lần)', 'payroll', 'number', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (6, 'overtime_rate_multiplier', '1.5', 'Hệ số lương làm thêm giờ OT ngày thường (150%)', 'payroll', 'number', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (7, 'social_insurance_rate', '0.105', 'Tỷ lệ trích đóng BHXH, BHYT, BHTN người lao động (10.5%)', 'payroll', 'number', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (8, 'social_insurance_ceiling', '36000000', 'Mức lương tối đa trích đóng bảo hiểm bắt buộc (VNĐ)', 'payroll', 'number', '2026-11-16 08:50:47', '2026-11-16 08:50:47'),
    (9, 'personal_tax_deduction', '11000000', 'Mức giảm trừ gia cảnh bản thân khi tính thuế TNCN (VNĐ)', 'payroll', 'number', '2026-11-16 08:50:47', '2026-11-16 08:50:47');


-- --------------------------------------------------------------------
-- 14. BẢNG QUẢN LÝ MIGRATION LARAVEL (migrations) - Nhật ký cấu trúc CSDL
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng `migrations`
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
    (1, '0001_01_01_000000_create_users_table', 1),
    (2, '0001_01_01_000001_create_cache_table', 1),
    (3, '0001_01_01_000002_create_jobs_table', 1),
    (4, '2026_10_30_000001_create_departments_table', 1),
    (5, '2026_10_30_000002_create_positions_table', 1),
    (6, '2026_10_30_000003_create_employees_table', 1),
    (7, '2026_10_30_000004_create_attendances_table', 1),
    (8, '2026_10_30_000005_create_leave_requests_table', 1),
    (9, '2026_10_30_000006_create_announcements_table', 1),
    (10, '2026_11_16_000001_create_payrolls_table', 1),
    (11, '2026_11_16_000002_create_enterprise_advanced_modules_table', 1),
    (12, '2026_11_16_000003_add_soft_deletes_and_system_settings', 1);


-- --------------------------------------------------------------------
-- 15. BẢNG PHIÊN ĐĂNG NHẬP (sessions) - Quản lý phiên làm việc Laravel
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------------------
-- 16. BẢNG KHÔI PHỤC MẬT KHẨU (password_reset_tokens) - Token đặt lại mật khẩu
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------------------
-- 17. BẢNG HÀNG ĐỢI XỬ LÝ (failed_jobs) - Quản lý tác vụ chạy ngầm
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------------------
-- KẾT THÚC CƠ SỞ DỮ LIỆU
-- --------------------------------------------------------------------
SET FOREIGN_KEY_CHECKS = 1;