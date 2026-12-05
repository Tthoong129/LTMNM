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
use App\Http\Controllers\AttendanceAdjustmentController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\OrgChartController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\SystemSettingController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/switch-user/{id}', [AuthController::class, 'switchUser'])->name('switch.user');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/chuyen-khong-gian/{mode}', [AuthController::class, 'switchWorkspace'])
        ->whereIn('mode', ['management', 'personal'])
        ->name('workspace.switch');

    Route::get('/ho-so-ca-nhan', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/ho-so-ca-nhan/chinh-sua', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/ho-so-ca-nhan/cap-nhat', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/ho-so-ca-nhan/cap-nhat-avatar', [ProfileController::class, 'updateAvatar'])->name('profile.update_avatar');
    Route::post('/ho-so-ca-nhan/doi-mat-khau', [ProfileController::class, 'changePassword'])->name('profile.password');

    Route::get('/cham-cong-ca-nhan', [AttendanceController::class, 'myAttendance'])->name('attendance.my');
    Route::post('/cham-cong/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
    Route::post('/cham-cong/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');

    Route::get('/phieu-luong-ca-nhan', [PayrollController::class, 'myPayroll'])->name('payrolls.my');
    Route::get('/phieu-luong/{id}/in', [PayrollController::class, 'printPayslip'])->name('payrolls.print');

    Route::get('/nghi-phep-ca-nhan', [LeaveRequestController::class, 'myLeaves'])->name('leaves.my');
    Route::post('/nghi-phep/gui-don', [LeaveRequestController::class, 'store'])->name('leaves.store');
    Route::delete('/nghi-phep/{id}/huy', [LeaveRequestController::class, 'destroy'])->name('leaves.destroy');

    Route::get('/lich-lam-viec-nghi-phep', [CalendarController::class, 'index'])->name('calendar.index');

    Route::get('/so-do-to-chuc', [OrgChartController::class, 'index'])->name('orgchart.index');

    Route::get('/giai-trinh-cham-cong-ca-nhan', [AttendanceAdjustmentController::class, 'myAdjustments'])->name('adjustments.my');
    Route::post('/giai-trinh-cham-cong/gui-don', [AttendanceAdjustmentController::class, 'store'])->name('adjustments.store');

    Route::get('/thong-bao-noi-bo', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/thong-bao-noi-bo/{id}', [AnnouncementController::class, 'show'])->whereNumber('id')->name('announcements.show');

    Route::middleware('manager_or_hr')->group(function () {
        Route::get('/quan-ly-cham-cong', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/quan-ly-cham-cong/ma-tran-thang', [AttendanceController::class, 'matrix'])->name('attendance.matrix');

        Route::get('/quan-ly-nghi-phep', [LeaveRequestController::class, 'index'])->name('leaves.index');
        Route::post('/quan-ly-nghi-phep/{id}/phe-duyet', [LeaveRequestController::class, 'approve'])->name('leaves.approve');
        Route::post('/quan-ly-nghi-phep/{id}/tu-choi', [LeaveRequestController::class, 'reject'])->name('leaves.reject');

        Route::get('/quan-ly-giai-trinh-cham-cong', [AttendanceAdjustmentController::class, 'index'])->name('adjustments.index');
        Route::post('/quan-ly-giai-trinh-cham-cong/{id}/phe-duyet', [AttendanceAdjustmentController::class, 'approve'])->name('adjustments.approve');
        Route::post('/quan-ly-giai-trinh-cham-cong/{id}/tu-choi', [AttendanceAdjustmentController::class, 'reject'])->name('adjustments.reject');
    });

    Route::middleware('hr')->group(function () {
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

        Route::resource('phong-ban', DepartmentController::class)->names([
            'index' => 'departments.index',
            'store' => 'departments.store',
            'show' => 'departments.show',
            'update' => 'departments.update',
            'destroy' => 'departments.destroy',
        ]);

        Route::post('/quan-ly-cham-cong/cap-nhat-ban-ghi', [AttendanceController::class, 'updateRecord'])->name('attendance.updateRecord');
        Route::post('/quan-ly-cham-cong/cap-nhat-ca-lam', [AttendanceController::class, 'updateSettings'])->name('attendance.updateSettings');

        Route::get('/quan-ly-bang-luong', [PayrollController::class, 'index'])->name('payrolls.index');
        Route::post('/quan-ly-bang-luong/tinh-luong', [PayrollController::class, 'generate'])->name('payrolls.generate');
        Route::post('/quan-ly-bang-luong/chot-ky', [PayrollController::class, 'confirmPeriod'])->name('payrolls.confirmPeriod');
        Route::post('/quan-ly-bang-luong/xac-nhan-chi-tra', [PayrollController::class, 'markPaidPeriod'])->name('payrolls.markPaidPeriod');
        Route::post('/quan-ly-bang-luong/cap-nhat-cau-hinh', [PayrollController::class, 'updateSettings'])->name('payrolls.updateSettings');
        Route::get('/quan-ly-bang-luong/xuat-csv', [PayrollController::class, 'exportCsv'])->name('payrolls.export.csv');
        Route::get('/quan-ly-bang-luong/{id}', [PayrollController::class, 'show'])->name('payrolls.show');
        Route::post('/quan-ly-bang-luong/{id}/dieu-chinh', [PayrollController::class, 'updateRecord'])->name('payrolls.updateRecord');

        Route::get('/bao-cao-cham-cong', [ReportController::class, 'attendance'])->name('reports.attendance');
        Route::get('/bao-cao-cham-cong/xuat-csv', [ReportController::class, 'exportAttendanceCsv'])->name('reports.attendance.csv');
        Route::get('/bao-cao-cham-cong/in-an', [ReportController::class, 'printAttendance'])->name('reports.attendance.print');
        Route::get('/bao-cao-thong-ke-nhan-su', [ReportController::class, 'hrStats'])->name('reports.hrStats');

        Route::get('/quan-ly-hop-dong', [ContractController::class, 'index'])->name('contracts.index');
        Route::get('/quan-ly-hop-dong/tao-moi', [ContractController::class, 'create'])->name('contracts.create');
        Route::post('/quan-ly-hop-dong', [ContractController::class, 'store'])->name('contracts.store');
        Route::get('/quan-ly-hop-dong/{id}', [ContractController::class, 'show'])->name('contracts.show');
        Route::get('/quan-ly-hop-dong/{id}/chinh-sua', [ContractController::class, 'edit'])->name('contracts.edit');
        Route::put('/quan-ly-hop-dong/{id}', [ContractController::class, 'update'])->name('contracts.update');
        Route::post('/quan-ly-hop-dong/{id}/cham-dut', [ContractController::class, 'terminate'])->name('contracts.terminate');

        Route::get('/nhat-ky-hoat-dong', [AuditLogController::class, 'index'])->name('audit_logs.index');
        Route::get('/cau-hinh-he-thong', [SystemSettingController::class, 'index'])->name('settings.index');
        Route::post('/cau-hinh-he-thong', [SystemSettingController::class, 'update'])->name('settings.update');

        Route::post('/thong-bao-noi-bo', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::put('/thong-bao-noi-bo/{id}', [AnnouncementController::class, 'update'])->whereNumber('id')->name('announcements.update');
        Route::post('/thong-bao-noi-bo/{id}/ghim', [AnnouncementController::class, 'togglePin'])->whereNumber('id')->name('announcements.togglePin');
        Route::delete('/thong-bao-noi-bo/{id}', [AnnouncementController::class, 'destroy'])->whereNumber('id')->name('announcements.destroy');
    });
});
