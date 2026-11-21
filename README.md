# HRPro Enterprise - Hệ Thống Quản Lý Nhân Sự & Chấm Công Doanh Nghiệp

> **HRPro** là giải pháp phần mềm quản trị nguồn nhân lực (Human Resource Management - HRM) toàn diện cấp doanh nghiệp, được xây dựng trên nền tảng **Laravel 12** kết hợp **Bootstrap 5.3**, **Bootstrap Icons** và **Chart.js**. Hệ thống được thiết kế theo chuẩn văn phòng hiện đại, tối ưu 100% hiển thị tiếng Việt, đi kèm đầy đủ dữ liệu mẫu và quy trình nghiệp vụ thực tế.

---

## 🚀 Hướng Dẫn Clone & Chạy Nhanh Dự Án (Quick Start)

Dành cho bạn bè / thành viên nhóm muốn clone project về máy để chạy:

### Bước 1: Clone dự án về máy
```bash
git clone https://github.com/Tthoong129/LTMNM.git project
cd project
```
*(Nếu dùng XAMPP, bạn clone hoặc đặt thư mục `project` vào `C:\xampp\htdocs\`)*

### Bước 2: Tạo file cấu hình môi trường (.env)
Copy file cấu hình mẫu đã thiết lập sẵn:
```bash
# Trên Windows PowerShell / Command Prompt:
copy .env.example .env

# Hoặc trên Linux / macOS / Git Bash:
cp .env.example .env
```
*(File `.env.example` đã được cấu hình sẵn chuẩn kết nối MySQL XAMPP `root` / không mật khẩu và có sẵn APP_KEY)*

### Bước 3: Cài đặt thư viện
```bash
composer install
```

### Bước 4: Khởi tạo Cơ sở dữ liệu (Database)
1. Mở **XAMPP Control Panel**, bấm **Start** cả `Apache` và `MySQL`.
2. Truy cập phpMyAdmin: `http://localhost/phpmyadmin`
3. Tạo mới database có tên: **`ql_nhansu`** (chọn bảng mã `utf8mb4_unicode_ci`).
4. Bấm tab **Import** $\rightarrow$ Chọn file **`database/ql_nhansu.sql`** có sẵn trong thư mục dự án $\rightarrow$ Bấm **Import** (hoặc chạy lệnh: `php artisan migrate --seed`).

### Bước 5: Truy cập hệ thống
Mở trình duyệt truy cập:
* **`http://localhost/project/public`** (hoặc chạy lệnh `php artisan serve` rồi vào `http://127.0.0.1:8000`)
* Hệ thống có sẵn nút **"1-Click Chuyển Tài Khoản Demo"** ở góc trên cùng bên phải để đăng nhập nhanh vai trò **Quản trị HR** (`admin@hrpro.com` / `123456`) hoặc **Nhân viên Bùi Tấn Thông** (`nv.thong@hrpro.com` / `123456`).

---

## 🌟 Tính Năng Nổi Bật & Nghiệp Vụ Chuyên Sâu

### 1. Phân Quyền Vai Trò Nghiêm Ngặt (Role-Based Access Control - RBAC)
* **Role: HR (Quản Lý Nhân Sự / Quản Trị Viên)**:
  * **Dashboard Thống Kê Điều Hành**: Theo dõi tổng quy mô nhân sự, tỷ lệ nhân viên chính thức/thử việc, tình hình chuyên cần hôm nay theo thời gian thực (check-in đúng giờ, đi muộn, về sớm, vắng mặt), danh sách đơn nghỉ phép chờ duyệt, biểu đồ tròn phân bổ nhân sự theo phòng ban, biểu đồ cột chuyên cần 7 ngày gần nhất.
  * **Quản Lý Hồ Sơ Nhân Viên**:
    * Danh mục nhân sự xem dạng Bảng (Table View) hoặc Thẻ lưới (Grid Cards View).
    * Bộ lọc nâng cao: Tìm kiếm theo họ tên/mã NV/email/SĐT, lọc theo phòng ban, lọc theo trạng thái làm việc (Chính thức, Thử việc, Tạm nghỉ, Đã thôi việc).
    * Hồ sơ nhân sự 360 độ: Phân tab khoa học gồm Lý lịch nhân thân & CCCD, Vị trí & Hợp đồng lao động, Mức lương cơ bản, Ngân hàng & Mã số thuế, Liên hệ khẩn cấp (SOS), Lịch sử chấm công chi tiết và Lịch sử đơn nghỉ phép.
    * Thêm mới nhân sự với mã nhân viên tự động tăng (`EMP-xxx`), tự động khởi tạo tài khoản đăng nhập người dùng gắn liền với vai trò tương ứng.
    * Chỉnh sửa, bảo toàn dữ liệu lịch sử khi nhân viên thôi việc.
    * **Xuất dữ liệu nhân sự ra file Excel / CSV** chuẩn UTF-8 BOM hiển thị tiếng Việt có dấu.
  * **Cơ Cấu Tổ Chức & Phòng Ban**:
    * Quản lý các khối/phòng ban: Ban Giám Đốc, Công Nghệ Phần Mềm, Quản Trị Nhân Sự, Tài Chính Kế Toán, Kinh Doanh B2B, Tiếp Thị Số (Marketing), Vận Hành & Khách Hàng.
    * Quản lý chức vụ, cấp bậc (Thực tập, Nhân viên, Chuyên viên, Trưởng nhóm, Trưởng phòng, Giám đốc) và khung lương (Salary band).
    * Quản lý định mức ngân sách hoạt động và người đứng đầu bộ phận.
  * **Quản Lý Chấm Công Toàn Diện**:
    * **Chấm công hàng ngày**: Tra cứu theo ngày bất kỳ, thống kê số lượng đúng giờ, đi muộn (kèm số phút), về sớm, vắng mặt; HR có thể can thiệp điều chỉnh chấm công có ghi chú giải trình.
    * **Bảng Ma Trận Công Cả Tháng (Monthly Timesheet Matrix)**: Bảng ngang từ ngày 1 đến ngày 31 với cột nhân sự cố định (sticky column) và hệ thống ký hiệu trực quan (✓: Đúng giờ, M: Đi muộn, S: Về sớm, P: Nghỉ phép, V: Vắng, -: Cuối tuần).
  * **Quản Lý & Phê Duyệt Đơn Nghỉ Phép**:
    * Tiếp nhận các loại đơn: Phép năm, nghỉ ốm, việc riêng không lương, thai sản, công tác.
    * Phê duyệt nhanh hoặc từ chối kèm phản hồi lý do chi tiết; tự động đồng bộ ngày nghỉ vào bảng chấm công của nhân viên.
  * **Báo Cáo & Thống Kê Chuyên Sâu**:
    * **Báo Cáo Chấm Công Tổng Hợp Theo Tháng**: Thống kê chuẩn xác Ngày công chuẩn, Công thực tế, Số lần & số phút đi muộn, Về sớm, Nghỉ phép có lương, Nghỉ không lương, Giờ làm thêm (OT), Tỷ lệ chuyên cần (%).
    * **Xuất File CSV / Excel**: Tải trực tiếp file bảng tính chuẩn UTF-8 BOM mở bằng Microsoft Excel không lỗi font.
    * **Chế Độ In Ấn Văn Bản Hành Chính (A4 Print Preview)**: Chuẩn thể thức văn bản hành chính Việt Nam (Quốc hiệu, Tiêu ngữ, Tên cơ quan, Bảng số liệu, 3 chữ ký: Người lập biểu, Trưởng phòng HR, Tổng Giám Đốc).
    * **Thống Kê Cơ Cấu Nhân Sự**: Phân tích độ tuổi (<25, 25-30, 31-40, >40), tỷ lệ nam/nữ, cơ cấu hợp đồng lao động và dự toán quỹ lương cơ bản hàng tháng.

* **Role: Employee (Cổng Nhân Viên Tự Phục Vụ - Self-Service Portal)**:
  * **Bảng Điều Khiển Cá Nhân**: Thẻ thông tin công tác, người quản lý trực tiếp, tiến độ ngày công tháng hiện tại.
  * **Trạm Điểm Danh Điện Tử Trực Tuyến (Live Digital Attendance Station)**:
    * Đồng hồ kỹ thuật số thời gian thực (GMT+7).
    * Nút bấm **"Check-In Vào Ca"** (tự động tính đi muộn nếu vào ca sau 08:05).
    * Nút bấm **"Check-Out Ra Về"** (tự động tính tổng giờ công thực tế và cảnh báo về sớm nếu trước 17:30).
    * Tự động lưu địa chỉ IP mạng nội bộ và thông tin thiết bị.
  * **Bảng Chấm Công Của Tôi**: Tra cứu toàn bộ lịch sử giờ vào, giờ ra, số phút muộn, thời lượng làm việc từng ngày theo các tháng.
  * **Quản Lý Nghỉ Phép Cá Nhân**: Theo dõi hạn mức phép năm (12 ngày chuẩn), số ngày đã dùng, ngày phép còn lại; gửi đơn xin nghỉ trực tuyến và theo dõi phản hồi phê duyệt từ phòng HR.
  * **Hồ Sơ Của Tôi**: Xem toàn bộ lý lịch công tác, tự cập nhật số điện thoại, địa chỉ cư trú, quê quán, số tài khoản ngân hàng, thông tin liên hệ khẩn cấp (SOS), ảnh đại diện (avatar) và đổi mật khẩu tài khoản.

---

## 🔑 Tài Khoản Trải Nghiệm Mẫu (Demo Credentials)

Hệ thống tích hợp sẵn **Thanh chuyển đổi tài khoản 1-click (Demo Role Switcher)** ở góc trên cùng của website, hoặc đăng nhập trực tiếp qua trang `/login`:

| STT | Họ và Tên | Email Đăng Nhập | Mật Khẩu | Vai Trò (Role) | Chức Danh & Phòng Ban |
|---|---|---|---|---|---|
| **1** | **Trần Thị Mai Phương** | `hr@company.com` | `password123` | **HR (Quản lý)** | Trưởng Phòng Quản Trị Nhân Sự |
| **2** | **Nguyễn Hoàng Nam** | `admin@company.com` | `password123` | **HR / Admin** | Tổng Giám Đốc Điều Hành (CEO) |
| **3** | **Nguyễn Văn An** | `an.nguyen@company.com` | `password123` | **Employee** | Kỹ Sư Phần Mềm Cao Cấp (Khối Công Nghệ) |
| **4** | **Phạm Thùy Linh** | `linh.pham@company.com` | `password123` | **Employee** | Chuyên Viên Content (Khối Marketing) |
| **5** | **Lê Minh Đức** | `duc.le@company.com` | `password123` | **Employee** | Trưởng Nhóm Bán Hàng B2B (Khối Sales) |

*(Toàn bộ 26 cán bộ nhân viên đều có tài khoản theo mẫu: `ten.ho@company.com` / `password123`)*

---

## 🗄️ Dữ Liệu Thu Thập & Seed Sẵn (Real Crawled / Seeded Data)

* **Cơ sở dữ liệu**: MySQL (`ql_nhansu`).
* **Quy mô dữ liệu**:
  * **26 Nhân sự chính thức**: Đầy đủ thông tin thực tế Việt Nam, họ tên, ngày sinh, số CCCD 12 số, quê quán (Hà Nội, Hải Phòng, Nam Định, Đà Nẵng, TP.HCM...), trình độ học vấn (ĐH Bách Khoa, KTQD, Ngoại Thương, RMIT...), số tài khoản ngân hàng Vietcombank, mã số thuế cá nhân, người thân khẩn cấp và ảnh đại diện chân dung chuẩn doanh nghiệp.
  * **7 Phòng ban & Khối hoạt động**: Ban Tổng Giám Đốc (BGD), Khối Công Nghệ (TECH), Quản Trị Nhân Sự (HRM), Tài Chính - Kế Toán (FIN), Kinh Doanh B2B (SALES), Tiếp Thị Số (MKT), Vận Hành Dịch Vụ (OPS).
  * **25 Chức danh / Vị trí công tác**: Định mức khung lương min - max, cấp bậc chức danh.
  * **1.140+ Bản ghi chấm công lịch sử**: Được sinh thực tế cho toàn bộ ngày làm việc tháng 9 và tháng 10 năm 2026 với đầy đủ biến thiên: 82% đúng giờ, 10% đi muộn (kèm số phút muộn chính xác), 4% nghỉ phép, 2% về sớm, 2% vắng mặt.
  * **Đơn nghỉ phép đa dạng**: Có đơn đã duyệt, đơn chờ HR phê duyệt và đơn từ chối kèm lý do.
  * **Thông báo nội bộ & Chính sách công ty**: Lịch nghỉ lễ, chính sách điều chỉnh KPI Q4/2026, gói bảo hiểm Bảo Việt Healthcare.

---

## 💻 Cấu Trúc Mã Nguồn Chính

```
project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php           # Đăng nhập, đăng xuất, switch user demo
│   │   │   ├── DashboardController.php      # Dashboard phân luồng HR & Employee
│   │   │   ├── EmployeeController.php       # CRUD hồ sơ, lọc, xuất CSV
│   │   │   ├── DepartmentController.php     # Quản lý khối phòng ban & vị trí
│   │   │   ├── AttendanceController.php     # Chấm công ngày, ma trận tháng, check-in/out
│   │   │   ├── LeaveRequestController.php   # Duyệt đơn nghỉ phép, gửi đơn cá nhân
│   │   │   ├── ReportController.php         # Báo cáo chấm công, in A4, thống kê nhân sự
│   │   │   └── ProfileController.php        # Cổng nhân viên tự cập nhật hồ sơ & đổi pass
│   │   └── Middleware/
│   │       └── EnsureUserIsHr.php           # Middleware bảo vệ quyền quản trị HR
│   └── Models/
│       ├── User.php                         # Tài khoản & xác thực
│       ├── Employee.php                     # Hồ sơ nhân sự chi tiết
│       ├── Department.php                   # Phòng ban
│       ├── Position.php                     # Vị trí / chức danh
│       ├── Attendance.php                   # Bản ghi chấm công
│       ├── LeaveRequest.php                 # Đơn xin nghỉ phép
│       └── Announcement.php                 # Thông báo nội bộ
├── database/
│   ├── migrations/                          # 6 migration tables chuẩn quan hệ khóa ngoại
│   └── seeders/
│       └── HrmSeeder.php                    # Seeder 26 nhân viên, 7 phòng, 1.144 chấm công
├── resources/views/
│   ├── layouts/
│   │   └── hrm.blade.php                    # Layout chuẩn doanh nghiệp, live clock, switcher
│   ├── auth/login.blade.php                 # Màn hình đăng nhập doanh nghiệp & 1-click login
│   ├── dashboard/
│   │   ├── hr.blade.php                     # Dashboard quản trị nhân sự & Chart.js
│   │   └── employee.blade.php               # Dashboard nhân viên & trạm check-in trực tuyến
│   ├── employees/                           # Danh sách, thêm mới, xem 360, chỉnh sửa hồ sơ
│   ├── departments/                         # Danh sách phòng ban, chi tiết nhân sự bộ phận
│   ├── attendance/                          # Chấm công ngày, ma trận tháng, chấm công của tôi
│   ├── leaves/                              # Duyệt đơn nghỉ phép, đơn xin nghỉ cá nhân
│   ├── reports/                             # Báo cáo chấm công, in A4, thống kê nhân sự
│   └── profile/                             # Xem và cập nhật hồ sơ nhân viên, đổi mật khẩu
└── routes/web.php                           # 44 routes phân quyền chặt chẽ
```

---

## 🚀 Hướng Dẫn Sử Dụng Trên Môi Trường XAMPP

1. **Khởi động Apache & MySQL** trên XAMPP Control Panel (hoặc đã chạy sẵn tại cổng 80 & 3306).
2. **Truy cập ứng dụng trực tiếp trên trình duyệt**:
   ```
   http://localhost/project/public
   ```
   hoặc trang đăng nhập:
   ```
   http://localhost/project/public/login
   ```
3. Bấm vào bất kỳ nút **1-Click Demo Login** để trải nghiệm ngay với vai trò **HR Manager** hoặc **Nhân Viên**.
