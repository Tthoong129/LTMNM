<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ProfileChangeRequestController;
use App\Http\Controllers\AttendanceAdjustmentController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\OrgChartController;

/*
|--------------------------------------------------------------------------
| Web Routes - Hệ Thống Quản Lý Nhân Sự Chuyên Nghiệp (HRPro HRM)
|--------------------------------------------------------------------------
*/

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Quick Demo Account Switcher
Route::get('/switch-user/{id}', [AuthController::class, 'switchUser'])->name('switch.user');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Root & Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // === TÍNH NĂNG CÁ NHÂN CỦA NHÂN VIÊN (EMPLOYEE SELF-SERVICE) ===
    // Hồ sơ cá nhân
    Route::get('/ho-so-ca-nhan', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/ho-so-ca-nhan/chinh-sua', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/ho-so-ca-nhan/cap-nhat', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/ho-so-ca-nhan/cap-nhat-avatar', [ProfileController::class, 'updateAvatar'])->name('profile.update_avatar');
    Route::post('/ho-so-ca-nhan/doi-mat-khau', [ProfileController::class, 'changePassword'])->name('profile.password');

    // Chấm công cá nhân & Điểm danh trực tuyến Camera
    Route::get('/cham-cong-ca-nhan', [AttendanceController::class, 'myAttendance'])->name('attendance.my');
    Route::post('/cham-cong/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
    Route::post('/cham-cong/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');

    // Phiếu lương điện tử cá nhân
    Route::get('/phieu-luong-ca-nhan', [PayrollController::class, 'myPayroll'])->name('payrolls.my');
    Route::get('/phieu-luong/{id}/in', [PayrollController::class, 'printPayslip'])->name('payrolls.print');

    // Đơn xin nghỉ phép cá nhân
    Route::get('/nghi-phep-ca-nhan', [LeaveRequestController::class, 'myLeaves'])->name('leaves.my');
    Route::post('/nghi-phep/gui-don', [LeaveRequestController::class, 'store'])->name('leaves.store');
    Route::delete('/nghi-phep/{id}/huy', [LeaveRequestController::class, 'destroy'])->name('leaves.destroy');

    // Lịch làm việc & Lịch nghỉ phép (Working & Leave Calendar)
    Route::get('/lich-lam-viec-nghi-phep', [CalendarController::class, 'index'])->name('calendar.index');

    // Sơ đồ tổ chức cơ cấu doanh nghiệp (Organization Chart)
    Route::get('/so-do-to-chuc', [OrgChartController::class, 'index'])->name('orgchart.index');

    // Cổng thông tin nhân viên (Self-Service Profile Request)
    Route::post('/ho-so-ca-nhan/yeu-cau-thay-doi', [ProfileChangeRequestController::class, 'store'])->name('profile.request_change');

    // Giải trình chấm công cá nhân
    Route::get('/giai-trinh-cham-cong-ca-nhan', [AttendanceAdjustmentController::class, 'myAdjustments'])->name('adjustments.my');
    Route::post('/giai-trinh-cham-cong/gui-don', [AttendanceAdjustmentController::class, 'store'])->name('adjustments.store');

    // === TÍNH NĂNG QUẢN TRỊ DÀNH CHO HR / ADMIN ===
    Route::middleware('hr')->group(function () {
        // Quản lý Nhân sự
        Route::get('/nhan-vien/xuat-file', [EmployeeController::class, 'export'])->name('employees.export');
        Route::resource('nhan-vien', EmployeeController::class)->names([
            'index' => 'employees.index',
            'create' => 'employees.create',
            'store' => 'employees.store',
            'show' => 'employees.show',
            'edit' => 'employees.edit',
            'update' => 'employees.update',
            'destroy' => 'employees.destroy',
        ]);

        // Quản lý Phòng Ban
        Route::resource('phong-ban', DepartmentController::class)->names([
            'index' => 'departments.index',
            'store' => 'departments.store',
            'show' => 'departments.show',
            'update' => 'departments.update',
            'destroy' => 'departments.destroy',
        ]);

        // Quản lý Chấm công toàn công ty
        Route::get('/quan-ly-cham-cong', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/quan-ly-cham-cong/ma-tran-thang', [AttendanceController::class, 'matrix'])->name('attendance.matrix');
        Route::post('/quan-ly-cham-cong/cap-nhat-ban-ghi', [AttendanceController::class, 'updateRecord'])->name('attendance.updateRecord');

        // Quản lý Bảng Lương Toàn Doanh Nghiệp (Payroll System)
        Route::get('/quan-ly-bang-luong', [PayrollController::class, 'index'])->name('payrolls.index');
        Route::post('/quan-ly-bang-luong/tinh-luong', [PayrollController::class, 'generate'])->name('payrolls.generate');
        Route::post('/quan-ly-bang-luong/cap-nhat-cau-hinh', [PayrollController::class, 'updateSettings'])->name('payrolls.updateSettings');
        Route::get('/quan-ly-bang-luong/xuat-csv', [PayrollController::class, 'exportCsv'])->name('payrolls.export.csv');
        Route::get('/quan-ly-bang-luong/{id}', [PayrollController::class, 'show'])->name('payrolls.show');
        Route::post('/quan-ly-bang-luong/{id}/dieu-chinh', [PayrollController::class, 'updateRecord'])->name('payrolls.updateRecord');

        // Quản lý & Phê duyệt Đơn Nghỉ Phép
        Route::get('/quan-ly-nghi-phep', [LeaveRequestController::class, 'index'])->name('leaves.index');
        Route::post('/quan-ly-nghi-phep/{id}/phe-duyet', [LeaveRequestController::class, 'approve'])->name('leaves.approve');
        Route::post('/quan-ly-nghi-phep/{id}/tu-choi', [LeaveRequestController::class, 'reject'])->name('leaves.reject');

        // Báo Cáo & Thống Kê
        Route::get('/bao-cao-cham-cong', [ReportController::class, 'attendance'])->name('reports.attendance');
        Route::get('/bao-cao-cham-cong/xuat-csv', [ReportController::class, 'exportAttendanceCsv'])->name('reports.attendance.csv');
        Route::get('/bao-cao-cham-cong/in-an', [ReportController::class, 'printAttendance'])->name('reports.attendance.print');
        Route::get('/bao-cao-thong-ke-nhan-su', [ReportController::class, 'hrStats'])->name('reports.hrStats');

        // 1. Quản lý Yêu Cầu Thay Đổi Thông Tin Hồ Sơ (Self-Service)
        Route::get('/quan-ly-yeu-cau-ho-so', [ProfileChangeRequestController::class, 'index'])->name('profile_requests.index');
        Route::post('/quan-ly-yeu-cau-ho-so/{id}/phe-duyet', [ProfileChangeRequestController::class, 'approve'])->name('profile_requests.approve');
        Route::post('/quan-ly-yeu-cau-ho-so/{id}/tu-choi', [ProfileChangeRequestController::class, 'reject'])->name('profile_requests.reject');

        // 2. Quản lý Đơn Giải Trình & Điều Chỉnh Chấm Công
        Route::get('/quan-ly-giai-trinh-cham-cong', [AttendanceAdjustmentController::class, 'index'])->name('adjustments.index');
        Route::post('/quan-ly-giai-trinh-cham-cong/{id}/phe-duyet', [AttendanceAdjustmentController::class, 'approve'])->name('adjustments.approve');
        Route::post('/quan-ly-giai-trinh-cham-cong/{id}/tu-choi', [AttendanceAdjustmentController::class, 'reject'])->name('adjustments.reject');

        // 3. Quản lý Hợp Đồng Lao Động & Cảnh Báo Sắp Hết Hạn
        Route::get('/quan-ly-hop-dong', [ContractController::class, 'index'])->name('contracts.index');
        Route::get('/quan-ly-hop-dong/tao-moi', [ContractController::class, 'create'])->name('contracts.create');
        Route::post('/quan-ly-hop-dong', [ContractController::class, 'store'])->name('contracts.store');
        Route::get('/quan-ly-hop-dong/{id}', [ContractController::class, 'show'])->name('contracts.show');

        // 4. Nhật Ký Hoạt Động Hệ Thống (Audit Logs)
        Route::get('/nhat-ky-hoat-dong', [AuditLogController::class, 'index'])->name('audit_logs.index');
    });
});
