# HRPro - Website Quản Lý Nhân Sự

Đồ án môn **Lập trình mã nguồn mở** — Nhóm 5.  
Hệ thống quản lý nhân sự, chấm công, nghỉ phép và tính lương xây dựng bằng **Laravel 12**, **MySQL**, **Bootstrap 5** và **Chart.js**.

- **Demo trực tuyến:** https://nhom5-quanlynhansu.nfy.fyi
- **Giảng viên hướng dẫn:** ThS. Trần Văn Hùng
- **Thành viên thực hiện (Nhóm 5):**
  1. `2001230938` - Bùi Tấn Thông (Nhóm trưởng)
  2. `2001230894` - Đinh Tấn Thành
  3. `2001230069` - Nguyễn Lê Duy Cương
  4. `2001230913` - Dương Đức Thắng

---

## Chức năng chính

1. **Phân quyền 3 vai trò:**
   - **HR / Ban Giám đốc:** Quản lý hồ sơ nhân sự, phòng ban, chức vụ, hợp đồng lao động, duyệt đơn từ, tính & chốt bảng lương, xem báo cáo và nhật ký hệ thống (Audit Log).
   - **Trưởng phòng:** Theo dõi chấm công và duyệt đơn nghỉ phép, giải trình công cho nhân viên thuộc phòng ban.
   - **Nhân viên:** Check-in / Check-out kèm ảnh xác thực, xem lịch làm việc, gửi đơn nghỉ phép / bổ sung công, tra cứu phiếu lương và cập nhật thông tin cá nhân.
2. **Hồ sơ & Hợp đồng lao động:**
   - Quản lý 24 hồ sơ nhân viên, sơ đồ tổ chức, cảnh báo hợp đồng sắp hết hạn trong 30 ngày.
   - Hỗ trợ gia hạn, chỉnh sửa, hủy/chấm dứt hợp đồng kèm bồi thường và tự động đồng bộ trạng thái thôi việc / nhận việc lại.
3. **Chấm công, Bảng lương & Xuất báo cáo:**
   - Theo dõi chấm công theo ngày và bảng công tháng (ma trận công).
   - Tự động tính lương theo công thực tế, giờ tăng ca (OT), phụ cấp, thưởng, phạt đi muộn, bảo hiểm (10.5%) và thuế TNCN.
   - Xuất file Excel (`.xls`) và in / lưu PDF cho Phiếu lương, Hợp đồng lao động và Báo cáo chấm công.

---

## Hướng dẫn cài đặt chạy local

### 1. Clone dự án & cài thư viện
```bash
git clone https://github.com/Tthoong129/LTMNM.git project
cd project
composer install
```

### 2. Cấu hình môi trường
```bash
copy .env.example .env
php artisan key:generate
```
Cập nhật thông tin kết nối MySQL trong `.env` (`DB_DATABASE=ql_nhansu`, `DB_USERNAME=root`, `DB_PASSWORD=`).

### 3. Khởi tạo cơ sở dữ liệu
- **Cách 1 (khuyên dùng):** Tạo database `ql_nhansu` trong phpMyAdmin rồi import file `ql_nhansu_infinityfree.sql` ở thư mục gốc.
- **Cách 2:** Chạy migration và seeder:
```bash
php artisan migrate --seed
php artisan db:seed --class=RichDemoDataSeeder
```

### 4. Chạy ứng dụng
```bash
php artisan serve
```
Truy cập `http://127.0.0.1:8000` (hoặc `http://localhost/project/public` nếu chạy qua Apache của XAMPP).

---

## Tài khoản đăng nhập mẫu

| Vai trò | Email | Mật khẩu |
| :--- | :--- | :--- |
| Ban Giám đốc (Admin/HR) | `admin@company.com` | `password123` |
| Trưởng phòng Nhân sự (HR) | `hr@company.com` | `password123` |
| Trưởng phòng Kỹ thuật | `dat.vu@company.com` | `password123` |
| Nhân viên | `nv.thong@hrpro.com` | `password123` |
