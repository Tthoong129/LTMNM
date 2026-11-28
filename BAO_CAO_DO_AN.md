# BÁO CÁO ĐỒ ÁN HỌC PHẦN
## MÔN: LẬP TRÌNH MÃ NGUỒN MỞ (LARAVEL FRAMEWORK)

**ĐỀ TÀI:**  
### **XÂY DỰNG HỆ THỐNG QUẢN TRỊ NHÂN SỰ VÀ TIỀN LƯƠNG DOANH NGHIỆP (HRPRO)**

---

* **Đơn vị đào tạo:** TRƯỜNG ĐẠI HỌC CÔNG THƯƠNG TP. HỒ CHÍ MINH (HUIT)  
* **Khoa:** KHOA CÔNG NGHỆ THÔNG TIN  
* **Giảng viên hướng dẫn:** *[Thầy/Cô phụ trách bộ môn]*  
* **Sinh viên thực hiện (Nhóm trưởng):** Bùi Tấn Thông — **MSSV:** 2001230938 — **Lớp:** 14DHTH07  
* **Nhóm sinh viên thực hiện:** 4 thành viên  
* **Link Source Code GitHub:** `https://github.com/Tthoong129/LTMNM.git`  
* **Thời gian thực hiện:** Tháng 11/2026  

---

## BẢNG PHÂN CÔNG NHIỆM VỤ THÀNH VIÊN TRONG NHÓM

| STT | Họ và Tên | MSSV | Vai Trò | Nhiệm Vụ Cụ Thể Phụ Trách | Đánh Giá Hoàn Thành |
| :---: | :--- | :---: | :--- | :--- | :---: |
| **1** | **Bùi Tấn Thông** | 2001230938 | **Nhóm trưởng** (Full-Stack) | • Thiết kế kiến trúc tổng thể, xây dựng Database Schema (13 Migrations).<br/>• Xây dựng hệ thống Xác thực (Auth), Middleware phân quyền 2 Role (Admin & Employee).<br/>• Quản lý Nhân sự (CRUD), Quản lý Phòng ban, Chức vụ và Sơ đồ cây tổ chức (Org Chart).<br/>• Tích hợp Demo Role Switcher 1-click và triển khai Git repository. | **100%** |
| **2** | **Thành viên 2** | [Điền MSSV] | Backend Dev | • Xây dựng phân hệ Chấm công: Chấm công thời gian thực bằng Camera Webcam snapshot.<br/>• Bảng công hôm nay và Ma trận chấm công tháng (Matrix Grid).<br/>• Xây dựng phân hệ Giải trình giờ công (gửi đơn và HR phê duyệt). | **100%** |
| **3** | **Thành viên 3** | [Điền MSSV] | Backend Dev | • Xây dựng phân hệ Quản lý Đơn xin nghỉ phép: Quỹ phép năm (12 ngày), gửi đơn, duyệt/từ chối đơn.<br/>• Xây dựng thuật toán Cảnh báo trùng lịch nghỉ giữa các nhân sự cùng phòng ban.<br/>• Phân hệ Quản lý Hợp đồng lao động và lọc cảnh báo hợp đồng sắp hết hạn trong 30 ngày. | **100%** |
| **4** | **Thành viên 4** | [Điền MSSV] | Frontend & Report | • Xây dựng phân hệ Tiền lương: Tự động tính lương từ công thực tế, phụ cấp, OT, bảo hiểm và thuế TNCN.<br/>• Tính năng điều chỉnh Thưởng KPI và Khấu trừ vi phạm nội quy, in phiếu lương A4 và xuất CSV.<br/>• Viết Database Seeder nạp dữ liệu mẫu (22 nhân viên) và hoàn thiện Báo cáo đồ án. | **100%** |

---

## BẢNG ĐỐI CHIẾU TIÊU CHÍ ĐÁNH GIÁ CỦA ĐỀ TÀI

| STT | Tiêu Chí Quy Định Của Giảng Viên | Mức Độ Đáp Ứng Của HRPro | Minh Chứng Cụ Thể Trong Mã Nguồn Dự Án |
| :---: | :--- | :---: | :--- |
| **1** | **Laravel + MySQL** (Eloquent, Migration, Seeder) | **Đạt 100%** | • Framework: **Laravel 12** + **MySQL 8.0**.<br/>• 13 file Migration tại `database/migrations/`.<br/>• Database Seeders (`DatabaseSeeder`, `HrmSeeder`) tạo sẵn 22 nhân viên mẫu có dữ liệu đầy đủ. |
| **2** | **Blade Template + Bootstrap** | **Đạt 100%** | • Giao diện sử dụng 100% Blade Template (`resources/views/layouts/hrm.blade.php`).<br/>• Thiết kế trên nền **Bootstrap 5.3 + Bootstrap Icons**, tương thích tốt trên máy tính và điện thoại. |
| **3** | **Ít nhất 2 Role người dùng** (Admin & User) | **Đạt 100%** | • **Role Admin (HR Manager / Ban Giám đốc)**: Quản lý nhân sự, duyệt đơn, bảng công, tính lương, báo cáo.<br/>• **Role User (Employee / Nhân viên)**: Cổng thông tin tự phục vụ (chấm công camera, xem phiếu lương, gửi đơn xin nghỉ, tự cập nhật hồ sơ cá nhân). |
| **4** | **CRUD trên ít nhất 2 bảng có quan hệ** *(Yêu cầu tối thiểu)* | **Vượt chuẩn** *(CRUD trên 8+ bảng có quan hệ)* | • `departments` (1) — `employees` (N)<br/>• `positions` (1) — `employees` (N)<br/>• `employees` (1) — `attendances` (N)<br/>• `employees` (1) — `leave_requests` (N)<br/>• `employees` (1) — `payrolls` (N)<br/>• `employees` (1) — `contracts` (N)<br/>• Đầy đủ 4 thao tác Tạo (Create), Xem (Read), Sửa (Update), Xóa (Delete - có áp dụng Soft Delete). |
| **5** | **Đăng nhập / Đăng xuất & Phân quyền** | **Đạt 100%** | • Xác thực bảo mật qua `AuthController` (Session, mã hóa mật khẩu Bcrypt, CSRF token).<br/>• Phân quyền qua `AdminMiddleware` (alias `hr`), ngăn chặn nhân viên truy cập trái phép vào các trang quản lý của công ty. |
| **6** | **Tìm kiếm + Phân trang dữ liệu** | **Đạt 100%** | • Phân trang chuẩn Laravel `paginate(...)` kết hợp giữ nguyên tham số lọc `withQueryString()`.<br/>• Hỗ trợ tìm kiếm từ khóa theo tên, mã NV, email, SĐT, lọc theo phòng ban và trạng thái làm việc. |
| **7** | **Validation dữ liệu khi nhập form** | **Đạt 100%** | • Form thêm/sửa nhân viên: Kiểm tra bắt buộc, độ dài, định dạng email duy nhất, căn cước công dân (CCCD).<br/>• Form xin nghỉ phép: Kiểm tra logic ngày bắt đầu/kết thúc.<br/>• Form đổi mật khẩu, giải trình công: Kiểm tra định dạng file ảnh upload, dung lượng tối đa 2MB. |
| **8** | **Tính năng sáng tạo (Điểm cộng)** | **Vượt trội** | • Chấm công thực tế chụp ảnh Camera Webcam chống gian lận.<br/>• Bảng lương linh hoạt cho phép thêm Thưởng KPI và Khấu trừ vi phạm nội quy.<br/>• Tự động phát hiện và cảnh báo trùng lịch nghỉ giữa các nhân sự cùng phòng.<br/>• In phiếu lương và xuất danh sách ra file Excel/CSV chuẩn UTF-8 BOM tiếng Việt. |

---

# MỤC LỤC CHI TIẾT

* [CHƯƠNG 1: TỔNG QUAN VỀ ĐỀ TÀI](#chương-1-tổng-quan-về-đề-tài)
  * [1.1. Lý do chọn đề tài](#11-lý-do-chọn-đề-tài)
  * [1.2. Mục tiêu của đề tài](#12-mục-tiêu-của-đề-tài)
  * [1.3. Công nghệ và công cụ sử dụng](#13-công-nghệ-và-công-cụ-sử-dụng)
* [CHƯƠNG 2: PHÂN TÍCH VÀ THIẾT KẾ HỆ THỐNG](#chương-2-phân-tích-và-thiết-kế-hệ-thống)
  * [2.1. Phân tích đối tượng người dùng](#21-phân-tích-đối-tượng-người-dùng)
  * [2.2. Biểu đồ Use Case tổng thể](#22-biểu-đồ-use-case-tổng-thể)
  * [2.3. Thiết kế Cơ sở dữ liệu (Sơ đồ ERD)](#23-thiết-kế-cơ-sở-dữ-liệu-sơ-đồ-erd)
  * [2.4. Cấu trúc các bảng dữ liệu cốt lõi](#24-cấu-trúc-các-bảng-dữ-liệu-cốt-lõi)
* [CHƯƠNG 3: HIỆN THỰC HÓA CÁC CHỨC NĂNG CỦA HỆ THỐNG](#chương-3-hiện-thực-hóa-các-chức-năng-của-hệ-thống)
  * [3.1. Chức năng Đăng nhập & Phân quyền (Auth & Middleware)](#31-chức-năng-đăng-nhập--phân-quyền-auth--middleware)
  * [3.2. Phân hệ Quản lý Nhân sự & Phòng ban (CRUD có quan hệ)](#32-phân-hệ-quản-lý-nhân-sự--phòng-ban-crud-có-quan-hệ)
  * [3.3. Phân hệ Chấm công Camera & Giải trình công](#33-phân-hệ-chấm-công-camera--giải-trình-công)
  * [3.4. Phân hệ Quản lý Đơn nghỉ phép & Cảnh báo trùng lịch](#34-phân-hệ-quản-lý-đơn-nghỉ-phép--cảnh-báo-trùng-lịch)
  * [3.5. Phân hệ Bảng lương: Tự động tính, Khen thưởng & Phạt vi phạm](#35-phân-hệ-bảng-lương-tự-động-tính-khen-thưởng--phạt-vi-phạm)
  * [3.6. Cổng Tự phục vụ Nhân viên (Self-Service Profile)](#36-cổng-tự-phục-vụ-nhân-viên-self-service-profile)
* [CHƯƠNG 4: HƯỚNG DẪN CÀI ĐẶT & KẾT LUẬN](#chương-4-hướng-dẫn-cài-đặt--kết-luận)
  * [4.1. Hướng dẫn cài đặt và vận hành trên môi trường Localhost (XAMPP)](#41-hướng-dẫn-cài-đặt-và-vận-hành-trên-môi-trường-localhost-xampp)
  * [4.2. Danh sách tài khoản trải nghiệm mẫu (Demo Credentials)](#42-danh-sách-tài-khoản-trải-nghiệm-mẫu-demo-credentials)
  * [4.3. Đánh giá kết quả đạt được và Hướng phát triển](#43-đánh-giá-kết-quả-đạt-được-và-hướng-phát-triển)

---

# NỘI DUNG CHI TIẾT BÁO CÁO

---

## CHƯƠNG 1: TỔNG QUAN VỀ ĐỀ TÀI

### 1.1. Lý do chọn đề tài
Trong thời đại chuyển đổi số, việc quản lý nhân sự tại các doanh nghiệp theo hình thức sổ sách hoặc Excel truyền thống bộc lộ nhiều hạn chế: dễ sai sót dữ liệu, khó kiểm soát gian lận khi chấm công, tính lương chậm trễ và tốn nhiều thời gian tổng hợp.  
Từ thực tế đó, nhóm đã lựa chọn đề tài **"Xây dựng hệ thống Quản trị Nhân sự và Tiền lương doanh nghiệp (HRPro)"** nhằm số hóa toàn diện quy trình: từ quản lý thông tin nhân viên, chấm công trực tuyến, xét duyệt đơn từ đến tự động hóa tính lương minh bạch.

### 1.2. Mục tiêu của đề tài
1. Ứng dụng kiến thức môn học Lập trình mã nguồn mở để xây dựng ứng dụng web chuẩn mô hình MVC với **Laravel Framework**.
2. Thiết kế cơ sở dữ liệu quan hệ chuẩn hóa trên **MySQL**, sử dụng **Eloquent ORM** để xử lý dữ liệu an toàn và hiệu quả.
3. Hiện thực đầy đủ các chức năng quản trị thực tế: Xác thực, phân quyền (Role-based Authorization), CRUD nâng cao có tìm kiếm, phân trang, kiểm tra tính hợp lệ của dữ liệu (Form Validation).
4. Xây dựng giao diện responsive, thân thiện, dễ sử dụng bằng **Blade Template** kết hợp **Bootstrap 5**.

### 1.3. Công nghệ và công cụ sử dụng
* **Ngôn ngữ lập trình:** PHP (phiên bản 8.2 trở lên).
* **Framework:** Laravel 12 (phiên bản mới nhất).
* **Hệ quản trị CSDL:** MySQL 8.0.
* **Giao diện (Frontend):** Blade Template, Bootstrap 5.3, Bootstrap Icons, Chart.js.
* **Môi trường phát triển & Công cụ:** XAMPP, Visual Studio Code, Composer, Git/GitHub.

---

## CHƯƠNG 2: PHÂN TÍCH VÀ THIẾT KẾ HỆ THỐNG

### 2.1. Phân tích đối tượng người dùng
Hệ thống được thiết kế với **2 vai trò người dùng (Roles)** rõ ràng:
1. **Quản trị viên / Trưởng phòng Nhân sự (Admin / HR Manager):**
   * Quản lý hồ sơ nhân sự, phòng ban, chức vụ, hợp đồng lao động.
   * Xem và quản lý bảng chấm công toàn công ty; duyệt đơn giải trình giờ công.
   * Phê duyệt hoặc từ chối các đơn xin nghỉ phép của nhân viên.
   * Tính toán lương tháng tự động, nhập tiền thưởng hoặc phạt vi phạm nội quy, xuất bảng lương ra Excel/CSV.
2. **Nhân viên (User / Employee):**
   * Đăng nhập, đổi mật khẩu và tự cập nhật thông tin cá nhân (SĐT, địa chỉ, tài khoản ngân hàng, người thân SOS, avatar).
   * Điểm danh vào/ra bằng camera máy tính có chụp ảnh bằng chứng thực tế.
   * Tra cứu lịch sử công, gửi đơn xin nghỉ phép, gửi đơn giải trình khi quên chấm công.
   * Xem và in phiếu lương hàng tháng của chính mình.

### 2.2. Biểu đồ Use Case tổng thể

```mermaid
flowchart LR
    subgraph Actors [Tác nhân]
        A["👤 Admin / HR Manager"]
        E["👥 Employee / Nhân viên"]
    end

    subgraph UC_Common [Chức năng chung]
        UC1([Đăng nhập / Đăng xuất / Đổi mật khẩu])
    end

    subgraph UC_Employee [Cổng Tự phục vụ Nhân viên]
        UC2([Chấm công Camera Snapshot Vào/Ra])
        UC3([Xem quỹ phép & Gửi đơn xin nghỉ])
        UC4([Gửi đơn giải trình chấm công])
        UC5([Xem & Tự cập nhật hồ sơ cá nhân])
        UC6([Tra cứu phiếu lương cá nhân])
    end

    subgraph UC_Admin [Quản trị Doanh nghiệp]
        UC7([CRUD Quản lý Nhân sự & Phòng ban])
        UC8([Phê duyệt / Từ chối đơn nghỉ phép])
        UC9([Phê duyệt giải trình công])
        UC10([Tính lương tự động & Thưởng/Phạt])
        UC11([Quản lý Hợp đồng & Cảnh báo hết hạn])
        UC12([Xuất dữ liệu Excel/CSV & In ấn phiếu A4])
    end

    A --> UC1
    E --> UC1

    E --> UC2
    E --> UC3
    E --> UC4
    E --> UC5
    E --> UC6

    A --> UC7
    A --> UC8
    A --> UC9
    A --> UC10
    A --> UC11
    A --> UC12
```

### 2.3. Thiết kế Cơ sở dữ liệu (Sơ đồ ERD)

```mermaid
erDiagram
    users ||--o| employees : "has_one (user_id)"
    departments ||--o{ employees : "has_many (department_id)"
    positions ||--o{ employees : "has_many (position_id)"
    employees ||--o{ attendances : "has_many"
    employees ||--o{ leave_requests : "has_many"
    employees ||--o{ payrolls : "has_many"
    employees ||--o{ contracts : "has_many"
    employees ||--o{ attendance_adjustments : "has_many"

    users {
        bigint id PK
        string name
        string email UK
        string password "Bcrypt"
        string role "admin | employee"
    }

    departments {
        bigint id PK
        string code UK
        string name
    }

    positions {
        bigint id PK
        string title
        decimal base_salary
    }

    employees {
        bigint id PK
        string employee_code UK
        bigint user_id FK
        bigint department_id FK
        bigint position_id FK
        string full_name
        string phone
        string address
        string hometown
        string bank_account
        string bank_name
        decimal salary
        string status "active | resigned"
        timestamp deleted_at "SoftDeletes"
    }

    attendances {
        bigint id PK
        bigint employee_id FK
        date date
        time check_in
        time check_out
        string in_snapshot "Ảnh webcam"
        int late_minutes
        string status "present | late"
    }

    leave_requests {
        bigint id PK
        bigint employee_id FK
        string leave_type "annual | sick | unpaid"
        date start_date
        date end_date
        decimal days_count
        string status "pending | approved | rejected"
    }

    payrolls {
        bigint id PK
        bigint employee_id FK
        int month
        int year
        decimal base_salary
        decimal actual_days
        decimal overtime_pay
        decimal allowance
        decimal bonus "Thưởng KPI/Dự án"
        string bonus_note
        decimal deduction "Phạt vi phạm"
        string deduction_note
        decimal insurance "BHXH 10.5%"
        decimal tax "Thuế TNCN"
        decimal net_salary "Thực lĩnh"
        string status
    }

    contracts {
        bigint id PK
        bigint employee_id FK
        string contract_number UK
        string contract_type
        date start_date
        date end_date
        decimal base_salary
        string status
    }
```

### 2.4. Cấu trúc các bảng dữ liệu cốt lõi
1. **`users`**: Quản lý tài khoản đăng nhập, lưu hash mật khẩu Bcrypt và phân định quyền (`role: admin | employee`).
2. **`departments` & `positions`**: Lưu danh mục phòng ban (Ban Giám Đốc, CNTT, Kinh Doanh, Kế Toán, Nhân Sự, Marketing) và danh mục chức vụ.
3. **`employees`**: Lưu trữ toàn bộ thông tin nhân sự. Áp dụng `SoftDeletes` của Laravel để khi nhân viên thôi việc, dữ liệu lịch sử không bị mất.
4. **`attendances`**: Lưu trữ dữ liệu chấm công mỗi ngày kèm đường dẫn ảnh chụp từ Webcam máy tính.
5. **`payrolls`**: Lưu trữ chi tiết tiền lương từng tháng gồm ngày công, OT, tiền thưởng, phạt vi phạm, bảo hiểm, thuế và thực lĩnh Net.
6. **`leave_requests`**: Quản lý các đơn xin nghỉ phép và trạng thái phê duyệt của HR.

---

## CHƯƠNG 3: HIỆN THỰC HÓA CÁC CHỨC NĂNG CỦA HỆ THỐNG

### 3.1. Chức năng Đăng nhập & Phân quyền (Auth & Middleware)
* **Xác thực an toàn:** Mật khẩu được mã hóa an toàn bằng thuật toán `Bcrypt`. Toàn bộ form gửi dữ liệu đều được bảo vệ bằng `@csrf` chống tấn công giả mạo.
* **Phân quyền bằng Middleware (`AdminMiddleware`):**
  * Định tuyến (Route) được chia làm 2 vùng riêng biệt: Vùng cá nhân cho nhân viên và Vùng quản trị cho Admin/HR.
  * Nếu nhân viên có `role == 'employee'` cố tình truy cập vào các đường dẫn quản trị như `/quan-ly-bang-luong` hay `/nhan-vien`, hệ thống sẽ chặn ngay lập tức và điều hướng về trang chủ kèm thông báo từ chối quyền truy cập.
* **Demo Switcher 1-Click:** Nhóm tích hợp một thanh điều khiển nhanh ở góc trên màn hình giúp giảng viên có thể chuyển đổi qua lại giữa tài khoản Admin và Nhân viên để kiểm thử mà không cần đăng xuất gõ lại mật khẩu.

### 3.2. Phân hệ Quản lý Nhân sự & Phòng ban (CRUD có quan hệ)
* **Thêm mới nhân sự (Create):** Form nhập liệu có **Form Validation** kiểm tra chặt chẽ: không được để trống họ tên, bắt buộc chọn phòng ban/chức vụ, kiểm tra email và số CCCD không được trùng lặp với nhân sự khác trong CSDL.
* **Hiển thị danh sách & Tìm kiếm (Read):**
  * Hỗ trợ tìm kiếm từ khóa theo Tên, Mã nhân viên, Email, Số điện thoại.
  * Bộ lọc lọc nhanh theo từng Phòng ban và Trạng thái làm việc.
  * Sử dụng tính năng phân trang chuẩn **`paginate(12)->withQueryString()`** giúp tải trang nhanh và giữ nguyên bộ lọc khi chuyển trang.
* **Chỉnh sửa thông tin (Update):** Cập nhật lý lịch nhân sự, thông tin hợp đồng và mức lương cơ bản.
* **Xóa mềm (Delete - Soft Deletes):** Khi nhân viên nghỉ việc, hệ thống cập nhật trường `deleted_at` thay vì xóa vĩnh viễn khỏi Database. Điều này giúp bảo toàn 100% dữ liệu lịch sử chấm công và bảng lương các tháng trước.
* **Sơ đồ cây tổ chức (Org Chart):** Thể hiện trực quan mối quan hệ phân cấp từ Ban Giám đốc đến các Trưởng phòng và Nhân viên trực thuộc.
* **Xuất dữ liệu:** Hỗ trợ xuất toàn bộ danh bạ nhân viên ra file CSV chuẩn UTF-8 BOM, mở bằng Excel không bị lỗi font tiếng Việt.

### 3.3. Phân hệ Chấm công Camera & Giải trình công
* **Chấm công qua Camera Webcam:** 
  * Sử dụng JavaScript API (`navigator.mediaDevices.getUserMedia`) để mở camera trên trình duyệt.
  * Khi bấm "Check-in" hoặc "Check-out", hệ thống chụp lại một bức ảnh thực tế của người dùng tại thời điểm đó, lưu vào thư mục `public/uploads/attendances/` và ghi nhận giờ vào máy chủ.
  * Tự động tính số phút đi muộn nếu vào ca sau 08:05 sáng.
* **Ma trận chấm công tháng (Monthly Matrix):** Bảng hiển thị 31 ngày trong tháng của toàn thể nhân sự với ký hiệu trực quan (✓: Có mặt, M: Đi muộn, P: Có phép, V: Vắng).
* **Giải trình chấm công:** Khi nhân viên đi công tác hoặc quên bấm máy, nhân viên có thể gửi đơn giải trình kèm ảnh chứng từ (vé xe, email giao việc). HR sẽ xem xét và bấm "Duyệt" để hệ thống tự động cập nhật lại giờ công hợp lệ.

### 3.4. Phân hệ Quản lý Đơn nghỉ phép & Cảnh báo trùng lịch
* **Quản lý hạn mức phép năm:** Mỗi nhân viên được cấp định mức chuẩn 12 ngày phép/năm. Khi gửi đơn nghỉ, hệ thống tự động trừ vào quỹ phép còn lại.
* **Cảnh báo trùng lịch thông minh:** Hệ thống tự động kiểm tra xem trong cùng một ngày, phòng ban đó đã có ai xin nghỉ chưa. Nếu có từ 2 nhân sự trở lên trong cùng phòng cùng nghỉ một ngày, hệ thống sẽ bật cảnh báo đỏ trên lịch để HR cân nhắc quân số trực.
* **Xét duyệt 2 chiều:** HR có thể bấm "Phê duyệt" hoặc "Từ chối" kèm lý do phản hồi rõ ràng cho nhân viên.

### 3.5. Phân hệ Bảng lương: Tự động tính, Khen thưởng & Phạt vi phạm
* **Thuật toán tính lương tự động:**
  Hệ thống chạy lệnh tự động quét toàn bộ ngày công thực tế, giờ tăng ca OT, số lần đi muộn để tính toán chính xác:
  $$\text{Lương thực lĩnh (Net)} = (\text{Lương ngày công} + \text{Phụ cấp} + \text{OT} + \mathbf{Thưởng}) - (\text{Phạt muộn} + \mathbf{Phạt\ vi\ phạm} + \text{BHXH} + \text{Thuế TNCN})$$
* **Cơ chế Khen thưởng & Khấu trừ vi phạm linh hoạt:**
  * Giải quyết nhược điểm "tính lương cứng", hệ thống cho phép HR bấm nút **"Điều chỉnh Thưởng / Phạt"** trực tiếp trên từng nhân viên.
  * HR có thể nhập: Tiền thưởng (kèm lý do: vượt KPI, thưởng dự án...) và Tiền phạt (kèm lý do: vi phạm nội quy, làm hỏng thiết bị...).
  * Hệ thống tự động cập nhật lại số tiền Net ngay lập tức.
* **In phiếu lương A4:** Cung cấp mẫu in phiếu lương cá nhân chuẩn thể thức văn bản hành chính khổ A4 có đầy đủ chữ ký của Kế toán, Trưởng phòng HR và Nhân viên nhận tiền.

### 3.6. Cổng Tự phục vụ Nhân viên (Self-Service Profile)
* Nhân viên có thể tự quản lý và lưu trực tiếp các thông tin cá nhân của mình như: Số điện thoại, Quê quán, Địa chỉ nơi ở hiện tại, Số tài khoản ngân hàng nhận lương, Người liên hệ khẩn cấp (SOS) và Ảnh đại diện (Avatar).
* Việc cập nhật này lưu trực tiếp vào cơ sở dữ liệu mà không cần phải chờ Admin duyệt thủ công các thông tin liên lạc thông thường, giúp hệ thống vận hành mượt mà và thực tế hơn.

---

## CHƯƠNG 4: HƯỚNG DẪN CÀI ĐẶT & KẾT LUẬN

### 4.1. Hướng dẫn cài đặt và vận hành trên môi trường Localhost (XAMPP)

1. **Bước 1: Clone mã nguồn từ GitHub:**
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/Tthoong129/LTMNM.git project
   cd project
   ```
2. **Bước 2: Tạo file cấu hình môi trường `.env`:**
   ```bash
   copy .env.example .env
   ```
   *(File `.env.example` đã cấu hình sẵn cổng MySQL XAMPP và APP_KEY, không cần chỉnh sửa).*
3. **Bước 3: Cài đặt thư viện dependencies:**
   ```bash
   composer install
   ```
4. **Bước 4: Tạo cơ sở dữ liệu & Import dữ liệu:**
   * Mở XAMPP Control Panel, khởi động cả 2 dịch vụ **Apache** và **MySQL**.
   * Truy cập phpMyAdmin: `http://localhost/phpmyadmin` $\rightarrow$ Tạo mới CSDL tên: **`ql_nhansu`** (Bảng mã: `utf8mb4_unicode_ci`).
   * Chọn tab **Import** $\rightarrow$ Chọn file **`database/ql_nhansu.sql`** có sẵn trong thư mục dự án $\rightarrow$ Bấm **Import** *(hoặc chạy lệnh: `php artisan migrate --seed`)*.
5. **Bước 5: Khởi chạy website:**
   * Truy cập đường dẫn: **`http://localhost/project/public`** (hoặc chạy lệnh `php artisan serve` rồi vào `http://127.0.0.1:8000`).

### 4.2. Danh sách tài khoản trải nghiệm mẫu (Demo Credentials)

| STT | Họ và Tên | Email Đăng Nhập | Mật Khẩu | Vai Trò (Role) | Chức Danh & Phòng Ban |
| :---: | :--- | :--- | :---: | :---: | :--- |
| **1** | **Nguyễn Hoàng Nam** | `admin@company.com` | `password123` | **Admin (HR)** | Giám Đốc Điều Hành (CEO) |
| **2** | **Trần Thị Mai Phương** | `hr@company.com` | `password123` | **Admin (HR)** | Trưởng Phòng Quản Trị Nhân Sự |
| **3** | **Nguyễn Văn An** | `an.nguyen@company.com` | `password123` | **Employee (User)** | Kỹ Sư Phần Mềm (Khối Công Nghệ) |
| **4** | **Phạm Thùy Linh** | `linh.pham@company.com` | `password123` | **Employee (User)** | Chuyên Viên Content (Khối Marketing) |

*(Ngoài ra trên giao diện có sẵn thanh **"Demo Switcher"** ở góc phải để đổi tài khoản kiểm thử chỉ với 1 cú click chuột).*

### 4.3. Đánh giá kết quả đạt được và Hướng phát triển
* **Kết quả đạt được:**
  * Xây dựng thành công hệ thống Quản lý nhân sự và tiền lương hoàn chỉnh, đáp ứng và vượt mức 100% các tiêu chí trong quy định của môn học.
  * Code sạch, cấu trúc thư mục rõ ràng theo chuẩn Laravel Framework, có Form Validation chặt chẽ, bảo mật CSRF và ngăn chặn tấn công truy cập trái phép bằng Middleware.
  * Cơ sở dữ liệu chuẩn hóa, có Migration và Seeder nạp sẵn dữ liệu mẫu thực tế, hỗ trợ phân trang và tìm kiếm linh hoạt.
* **Hướng phát triển:**
  * Mở rộng ứng dụng trên nền tảng di động (Mobile App) bằng Flutter hoặc React Native.
  * Nâng cấp tính năng chấm công bằng AI Face Recognition nhận diện khuôn mặt tự động.
  * Tích hợp thanh toán lương trực tiếp qua cổng thanh toán ngân hàng (VietQR / Napas).

---
**HẾT BÁO CÁO**
