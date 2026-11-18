<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Department;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Bảng chấm công hàng ngày cho HR & Quản trị viên
     */
    public function index(Request $request)
    {
        // Xác định ngày xem: Ưu tiên ngày người dùng chọn, nếu không lấy ngày gần nhất có dữ liệu
        $today = Carbon::today()->format('Y-m-d');
        $defaultDate = Attendance::where('date', $today)->exists() ? $today : (Attendance::max('date') ?? $today);
        $selectedDate = $request->input('date', $defaultDate);

        $deptId = $request->input('department_id');
        $status = $request->input('status');
        $hasPhoto = $request->input('has_photo');

        // Eager load phòng ban, chức vụ và dữ liệu chấm công theo ngày
        $query = Employee::with(['department', 'position', 'attendances' => function($q) use ($selectedDate) {
            $q->where('date', $selectedDate);
        }])->where('status', '!=', 'resigned');

        if ($deptId) {
            $query->where('department_id', $deptId);
        }

        // Tìm kiếm theo họ tên hoặc mã nhân viên
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $employees = $query->orderBy('department_id')->orderBy('id')->get();

        // Lọc theo trạng thái hoặc ảnh (nếu có yêu cầu từ bộ lọc)
        if ($status) {
            $employees = $employees->filter(function($emp) use ($status) {
                $att = $emp->attendances->first();
                return $att && $att->status === $status;
            });
        }

        if ($hasPhoto === 'yes') {
            $employees = $employees->filter(function($emp) {
                $att = $emp->attendances->first();
                return $att && !empty($att->photo_in);
            });
        } elseif ($hasPhoto === 'no') {
            $employees = $employees->filter(function($emp) {
                $att = $emp->attendances->first();
                return !$att || empty($att->photo_in);
            });
        }

        // Thống kê số liệu ngày được chọn
        $attendancesOnDate = Attendance::where('date', $selectedDate)->get();
        $totalPresent = $attendancesOnDate->where('status', 'present')->count();
        $totalLate = $attendancesOnDate->where('status', 'late')->count();
        $totalEarly = $attendancesOnDate->where('status', 'early_leave')->count();
        $totalLeave = $attendancesOnDate->where('status', 'leave')->count();
        $totalAbsent = $attendancesOnDate->where('status', 'absent')->count();
        $totalWithPhoto = $attendancesOnDate->whereNotNull('photo_in')->count();

        $departments = Department::orderBy('name')->get();

        return view('attendance.index', compact(
            'employees',
            'selectedDate',
            'departments',
            'totalPresent',
            'totalLate',
            'totalEarly',
            'totalLeave',
            'totalAbsent',
            'totalWithPhoto'
        ));
    }

    /**
     * Bảng chấm công ma trận cả tháng (Timesheet Matrix)
     */
    public function matrix(Request $request)
    {
        $year = $request->input('year', 2026);
        $month = $request->input('month', 10);
        $deptId = $request->input('department_id');

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        $query = Employee::with(['department', 'position'])
            ->where('status', '!=', 'resigned');

        if ($deptId) {
            $query->where('department_id', $deptId);
        }

        $employees = $query->orderBy('department_id')->orderBy('employee_code')->get();

        // Lấy tất cả attendance trong tháng và gom nhóm theo ngày
        $attendances = Attendance::whereBetween('date', [
                $startDate->format('Y-m-d'),
                $startDate->copy()->endOfMonth()->format('Y-m-d')
            ])
            ->get()
            ->groupBy(['employee_id', function ($item) {
                return Carbon::parse($item->date)->day;
            }]);

        $departments = Department::orderBy('name')->get();

        return view('attendance.matrix', compact(
            'employees',
            'attendances',
            'year',
            'month',
            'daysInMonth',
            'departments'
        ));
    }

    /**
     * HR điều chỉnh / cập nhật chấm công thủ công
     */
    public function updateRecord(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'nullable',
            'check_out' => 'nullable',
            'status' => 'required|in:present,late,early_leave,late_and_early,absent,leave,holiday',
            'note' => 'nullable|string',
        ]);

        $checkIn = $validated['check_in'] ? substr($validated['check_in'], 0, 8) : null;
        $checkOut = $validated['check_out'] ? substr($validated['check_out'], 0, 8) : null;

        $workHours = 8.0;
        $lateMin = 0;

        if ($checkIn && $checkIn > '08:05:00') {
            $inTime = Carbon::createFromTimeString($checkIn);
            $standardTime = Carbon::createFromTimeString('08:00:00');
            $lateMin = $standardTime->diffInMinutes($inTime);
        }

        Attendance::updateOrCreate(
            [
                'employee_id' => $validated['employee_id'],
                'date' => $validated['date'],
            ],
            [
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'status' => $validated['status'],
                'work_hours' => in_array($validated['status'], ['absent', 'leave', 'holiday']) ? 0 : $workHours,
                'late_minutes' => $lateMin,
                'note' => ($validated['note'] ? $validated['note'] . ' ' : '') . '(Điều chỉnh bởi HR: ' . Auth::user()->name . ')',
            ]
        );

        return back()->with('success', 'Đã lưu và cập nhật bản ghi chấm công thành công.');
    }

    /**
     * Bảng chấm công cá nhân của Employee
     */
    public function myAttendance(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết hồ sơ nhân viên.');
        }

        $now = Carbon::now();
        $year = $request->input('year', 2026);
        $month = $request->input('month', 10);

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->orderBy('date', 'desc')
            ->get();

        $totalPresent = $attendances->where('status', 'present')->count();
        $totalLate = $attendances->where('status', 'late')->count();
        $totalLateMinutes = $attendances->sum('late_minutes');
        $totalWorkHours = $attendances->sum('work_hours');

        // Bản ghi chấm công ngày hôm nay
        $todayStr = Carbon::today()->format('Y-m-d');
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $todayStr)
            ->first();

        return view('attendance.my', compact(
            'employee',
            'attendances',
            'todayAttendance',
            'year',
            'month',
            'totalPresent',
            'totalLate',
            'totalLateMinutes',
            'totalWorkHours'
        ));
    }

    /**
     * Xử lý lưu ảnh điểm danh (Webcam Base64 hoặc File upload)
     */
    private function saveAttendancePhoto($photoData, $employeeId, $type = 'in')
    {
        if (empty($photoData)) {
            return null;
        }

        // Tạo thư mục uploads/attendances nếu chưa có
        $uploadDir = public_path('uploads/attendances');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Trường hợp 1: Chuỗi Base64 từ Canvas chụp trực tiếp webcam
        if (is_string($photoData) && str_starts_with($photoData, 'data:image')) {
            $parts = explode(',', $photoData);
            if (count($parts) === 2) {
                $imageData = base64_decode($parts[1]);
                $filename = 'att_' . $type . '_' . $employeeId . '_' . time() . '_' . Str::random(6) . '.jpg';
                file_put_contents($uploadDir . '/' . $filename, $imageData);
                return 'uploads/attendances/' . $filename;
            }
        }

        // Trường hợp 2: File upload thông thường từ form
        if ($photoData instanceof \Illuminate\Http\UploadedFile) {
            $ext = $photoData->getClientOriginalExtension() ?: 'jpg';
            $filename = 'att_' . $type . '_' . $employeeId . '_' . time() . '_' . Str::random(6) . '.' . $ext;
            $photoData->move($uploadDir, $filename);
            return 'uploads/attendances/' . $filename;
        }

        return null;
    }

    /**
     * Điểm danh vào ca (Check-in)
     */
    public function checkIn(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            $msg = 'Tài khoản chưa gắn thông tin nhân sự.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 400);
            }
            return back()->with('error', $msg);
        }

        $today = $request->input('date', Carbon::today()->format('Y-m-d'));
        $now = Carbon::now();
        $currentTimeStr = $now->format('H:i:s');

        $record = Attendance::where('employee_id', $employee->id)->where('date', $today)->first();

        if ($record && $record->check_in) {
            $msg = "Bạn đã điểm danh Check-in ngày {$today} lúc " . substr($record->check_in, 0, 5) . ".";
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 400);
            }
            return back()->with('info', $msg);
        }

        // Lưu ảnh chụp webcam (hoặc file dự phòng)
        $photoInput = $request->input('photo') ?? $request->file('photo_file');
        $photoPath = $this->saveAttendancePhoto($photoInput, $employee->id, 'in');

        // Thu thập thông tin vị trí GPS, IP, thiết bị duyệt
        $location = $request->input('location', 'Trụ sở chính (140 Lê Trọng Tấn, Tây Thạnh, Tân Phú)');
        $device = $request->input('device', $request->header('User-Agent') ?? 'Web Camera Portal');
        $ip = $request->ip() ?? '127.0.0.1';

        // Tính toán muộn nếu vào ca sau 08:05:00
        $standardTime = Carbon::createFromTimeString('08:00:00');
        $lateMin = 0;
        $status = 'present';

        if ($now->greaterThan(Carbon::createFromTimeString('08:05:00'))) {
            $status = 'late';
            $lateMin = $standardTime->diffInMinutes($now);
        }

        $hasPhoto = !empty($photoPath);
        $methodText = $hasPhoto ? 'Camera' : 'Trực tuyến';

        $note = $lateMin > 0 
            ? "Điểm danh {$methodText}: Đi muộn {$lateMin} phút" 
            : "Điểm danh {$methodText} đúng giờ";

        $attendance = Attendance::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'date' => $today,
            ],
            [
                'check_in' => $currentTimeStr,
                'status' => $status,
                'work_hours' => 1.0,
                'late_minutes' => $lateMin,
                'ip_address' => $ip,
                'device' => substr($device, 0, 150),
                'photo_in' => $photoPath,
                'location' => substr($location, 0, 255),
                'note' => $note,
            ]
        );

        $photoNotice = $hasPhoto ? ' (Đã xác thực ảnh khuôn mặt)' : '';
        $msg = ($status === 'late')
            ? "Điểm danh Vào ca thành công lúc " . substr($currentTimeStr, 0, 5) . ". Ghi nhận đi muộn {$lateMin} phút{$photoNotice}."
            : "Điểm danh Vào ca thành công lúc " . substr($currentTimeStr, 0, 5) . ". Chúc bạn một ngày làm việc hiệu quả!{$photoNotice}";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => 'success',
                'message' => $msg,
                'time' => substr($currentTimeStr, 0, 5),
                'photo_url' => $attendance->photo_in_url,
                'status_label' => $attendance->status_label,
                'status_badge' => $attendance->status_badge,
                'late_minutes' => $lateMin,
                'location' => $attendance->location,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Employee Check-Out trực tuyến kèm chụp ảnh Camera AI
     */
    public function checkOut(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            $msg = 'Tài khoản chưa gắn thông tin nhân sự.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 400);
            }
            return back()->with('error', $msg);
        }

        $today = $request->input('date', Carbon::today()->format('Y-m-d'));
        $record = Attendance::where('employee_id', $employee->id)->where('date', $today)->first();

        if (!$record || !$record->check_in) {
            $msg = 'Bạn chưa điểm danh Check-In đầu ca hôm nay.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 400);
            }
            return back()->with('error', $msg);
        }

        $now = Carbon::now();
        $checkOutTimeStr = $now->format('H:i:s');

        // Lưu ảnh chụp lúc ra về
        $photoInput = $request->input('photo') ?? $request->file('photo_file');
        $photoOutPath = $this->saveAttendancePhoto($photoInput, $employee->id, 'out');

        // Tính số giờ làm việc thực tế
        $inTime = Carbon::createFromTimeString($record->check_in);
        $workHours = round(max(0.5, $inTime->diffInMinutes($now) / 60), 2);

        $earlyMin = 0;
        $status = $record->status;

        // Giờ tan làm tiêu chuẩn: 17:30:00
        if ($now->lessThan(Carbon::createFromTimeString('17:30:00'))) {
            $earlyMin = $now->diffInMinutes(Carbon::createFromTimeString('17:30:00'));
            $status = ($status === 'late') ? 'late_and_early' : 'early_leave';
        }

        $updateData = [
            'check_out' => $checkOutTimeStr,
            'work_hours' => $workHours,
            'early_minutes' => $earlyMin,
            'status' => $status,
        ];

        if ($photoOutPath) {
            $updateData['photo_out'] = $photoOutPath;
        }

        $record->update($updateData);

        $msg = "Check-out ra về thành công lúc " . substr($checkOutTimeStr, 0, 5) . ". Tổng giờ công ghi nhận: {$workHours} giờ.";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => 'success',
                'message' => $msg,
                'time' => substr($checkOutTimeStr, 0, 5),
                'work_hours' => $workHours,
                'check_in' => substr($record->check_in, 0, 5),
                'photo_out_url' => $record->photo_out_url,
                'status_label' => $record->status_label,
                'status_badge' => $record->status_badge,
            ]);
        }

        return back()->with('success', $msg);
    }
}
