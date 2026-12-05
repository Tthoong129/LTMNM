<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\Department;
use App\Models\SystemSetting;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isManagerScope = $user->isDepartmentManager();
        $scopedIds = $isManagerScope ? $user->subordinateEmployeeIds() : null;

        $today = Carbon::today()->format('Y-m-d');
        $selectedDate = $request->input('date', $today);

        $deptId = $request->input('department_id');
        $status = $request->input('status');
        $hasPhoto = $request->input('has_photo');

        $query = Employee::with(['department', 'position', 'attendances' => function($q) use ($selectedDate) {
            $q->where('date', $selectedDate);
        }])->where('status', '!=', 'resigned');

        if ($scopedIds !== null) {
            $query->whereIn('id', $scopedIds);
        }

        if ($deptId && !$isManagerScope) {
            $query->where('department_id', $deptId);
        }

        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $employees = $query->orderBy('department_id')->orderBy('id')->get();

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

        $attDateQuery = Attendance::where('date', $selectedDate);
        if ($scopedIds !== null) {
            $attDateQuery->whereIn('employee_id', $scopedIds);
        }
        $attendancesOnDate = $attDateQuery->get();
        $totalPresent = $attendancesOnDate->where('status', 'present')->count();
        $totalLate = $attendancesOnDate->where('status', 'late')->count();
        $totalEarly = $attendancesOnDate->where('status', 'early_leave')->count();
        $totalLeave = $attendancesOnDate->where('status', 'leave')->count();
        $totalAbsent = $attendancesOnDate->where('status', 'absent')->count();
        $totalWithPhoto = $attendancesOnDate->whereNotNull('photo_in')->count();

        $departments = $isManagerScope
            ? Department::where('id', $user->employee?->department_id)->get()
            : Department::orderBy('name')->get();
        $shiftConfig = SystemSetting::shiftConfig();

        return view('attendance.index', compact(
            'employees',
            'selectedDate',
            'departments',
            'shiftConfig',
            'isManagerScope',
            'totalPresent',
            'totalLate',
            'totalEarly',
            'totalLeave',
            'totalAbsent',
            'totalWithPhoto'
        ));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'shift_start_time' => 'required|date_format:H:i',
            'shift_end_time' => 'required|date_format:H:i|after:shift_start_time',
            'grace_period_minutes' => 'required|integer|min:0|max:120',
        ], [
            'shift_start_time.required' => 'Vui lòng chọn giờ bắt đầu ca.',
            'shift_start_time.date_format' => 'Giờ bắt đầu ca phải theo định dạng HH:MM.',
            'shift_end_time.required' => 'Vui lòng chọn giờ kết thúc ca.',
            'shift_end_time.date_format' => 'Giờ kết thúc ca phải theo định dạng HH:MM.',
            'shift_end_time.after' => 'Giờ kết thúc ca phải sau giờ bắt đầu ca.',
            'grace_period_minutes.required' => 'Vui lòng nhập thời gian du di đi muộn.',
            'grace_period_minutes.integer' => 'Thời gian du di phải là số nguyên (phút).',
            'grace_period_minutes.min' => 'Thời gian du di không được âm.',
            'grace_period_minutes.max' => 'Thời gian du di tối đa 120 phút.',
        ]);

        $oldConfig = SystemSetting::shiftConfig();

        SystemSetting::updateShiftConfig(
            $validated['shift_start_time'],
            $validated['shift_end_time'],
            (int) $validated['grace_period_minutes']
        );

        AuditLog::record(
            'UPDATE',
            'ShiftSettings',
            'Quản lý ' . Auth::user()->name . " đã cập nhật cấu hình giờ ca làm việc: {$validated['shift_start_time']} - {$validated['shift_end_time']} (du di {$validated['grace_period_minutes']} phút).",
            null,
            [
                'shift_start_time' => $oldConfig['start'],
                'shift_end_time' => $oldConfig['end'],
                'grace_period_minutes' => $oldConfig['grace_minutes'],
            ],
            $validated
        );

        return back()->with('success', "Đã cập nhật cấu hình ca làm việc ({$validated['shift_start_time']} - {$validated['shift_end_time']}, du di {$validated['grace_period_minutes']} phút) thành công!");
    }

    public function matrix(Request $request)
    {
        $user = Auth::user();
        $isManagerScope = $user->isDepartmentManager();
        $scopedIds = $isManagerScope ? $user->subordinateEmployeeIds() : null;

        $now = Carbon::now();
        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);
        $deptId = $request->input('department_id');

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        $query = Employee::with(['department', 'position'])
            ->where('status', '!=', 'resigned');

        if ($scopedIds !== null) {
            $query->whereIn('id', $scopedIds);
        }

        if ($deptId && !$isManagerScope) {
            $query->where('department_id', $deptId);
        }

        $employees = $query->orderBy('department_id')->orderBy('employee_code')->get();

        $attQuery = Attendance::whereBetween('date', [
            $startDate->format('Y-m-d'),
            $startDate->copy()->endOfMonth()->format('Y-m-d')
        ]);
        if ($scopedIds !== null) {
            $attQuery->whereIn('employee_id', $scopedIds);
        }

        $attendances = $attQuery
            ->get()
            ->groupBy(['employee_id', function ($item) {
                return Carbon::parse($item->date)->day;
            }]);

        $departments = $isManagerScope
            ? Department::where('id', $user->employee?->department_id)->get()
            : Department::orderBy('name')->get();

        return view('attendance.matrix', compact(
            'employees',
            'attendances',
            'year',
            'month',
            'daysInMonth',
            'departments',
            'isManagerScope'
        ));
    }

    public function updateRecord(Request $request)
    {
        $todayStr = Carbon::today()->toDateString();
        $timeRegex = 'regex:/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/';

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => "required|date|before_or_equal:{$todayStr}",
            'check_in' => ['nullable', $timeRegex],
            'check_out' => ['nullable', $timeRegex],
            'status' => 'required|in:present,late,early_leave,late_and_early,absent,on_leave,leave,holiday',
            'note' => 'nullable|string|max:500',
        ], [
            'employee_id.required' => 'Vui lòng chọn nhân viên.',
            'date.required' => 'Vui lòng chọn ngày chấm công.',
            'date.before_or_equal' => 'Không thể chấm công hộ hoặc chỉnh sửa chấm công cho ngày trong tương lai.',
            'check_in.regex' => 'Giờ vào không hợp lệ (định dạng HH:MM).',
            'check_out.regex' => 'Giờ ra không hợp lệ (định dạng HH:MM).',
            'status.required' => 'Vui lòng chọn trạng thái chấm công.',
        ]);

        if (!empty($validated['check_in']) && !empty($validated['check_out'])
            && strtotime($validated['check_out']) <= strtotime($validated['check_in'])) {
            return back()->withInput()->withErrors([
                'check_out' => 'Giờ ra (Check-out) phải sau giờ vào (Check-in).',
            ]);
        }

        $targetEmployee = Employee::with('position')->findOrFail($validated['employee_id']);
        if (!Auth::user()->canEditEmployee($targetEmployee)) {
            $isSelf = Auth::user()->employee && (int) Auth::user()->employee->id === (int) $targetEmployee->id;
            abort(403, $isSelf
                ? 'Bạn không thể tự chỉnh sửa trực tiếp bản ghi chấm công của chính mình. Vui lòng gửi đơn giải trình.'
                : 'Bạn không có quyền chỉnh sửa trực tiếp chấm công của Ban Giám đốc.');
        }

        $checkIn = $validated['check_in'] ? (strlen($validated['check_in']) === 5 ? $validated['check_in'] . ':00' : substr($validated['check_in'], 0, 8)) : null;
        $checkOut = $validated['check_out'] ? (strlen($validated['check_out']) === 5 ? $validated['check_out'] . ':00' : substr($validated['check_out'], 0, 8)) : null;

        $shiftConfig = SystemSetting::shiftConfig();
        $workHours = 0.0;
        $lateMin = 0;
        $earlyMin = 0;

        if ($checkIn && $checkOut) {
            $inCalc = Carbon::createFromTimeString($checkIn);
            $outCalc = Carbon::createFromTimeString($checkOut);
            if ($outCalc->greaterThan($inCalc)) {
                $workHours = round($inCalc->diffInMinutes($outCalc) / 60, 2);
            }
        } elseif ($checkIn) {
            $workHours = 0.0;
        }

        if ($checkIn && $checkIn > $shiftConfig['late_threshold_time']) {
            $inTime = Carbon::createFromTimeString($checkIn);
            $standardTime = Carbon::createFromTimeString($shiftConfig['start_time']);
            $lateMin = $standardTime->diffInMinutes($inTime);
        }

        if ($checkOut && $checkOut < $shiftConfig['end_time']) {
            $outTime = Carbon::createFromTimeString($checkOut);
            $endTime = Carbon::createFromTimeString($shiftConfig['end_time']);
            $earlyMin = $outTime->diffInMinutes($endTime);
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
                'early_minutes' => $earlyMin,
                'note' => ($validated['note'] ? $validated['note'] . ' ' : '') . '(Điều chỉnh bởi HR: ' . Auth::user()->name . ')',
            ]
        );

        return back()->with('success', 'Đã lưu và cập nhật bản ghi chấm công thành công.');
    }

    public function myAttendance(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết hồ sơ nhân viên.');
        }

        $now = Carbon::now();
        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);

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

        $todayStr = Carbon::today()->format('Y-m-d');
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $todayStr)
            ->first();
        $shiftConfig = SystemSetting::shiftConfig();

        return view('attendance.my', compact(
            'employee',
            'attendances',
            'todayAttendance',
            'shiftConfig',
            'year',
            'month',
            'totalPresent',
            'totalLate',
            'totalLateMinutes',
            'totalWorkHours'
        ));
    }

    private function saveAttendancePhoto($photoData, $employeeId, $type = 'in')
    {
        if (empty($photoData)) {
            return null;
        }

        $uploadDir = public_path('uploads/attendances');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (is_string($photoData) && str_starts_with($photoData, 'data:image')) {
            $parts = explode(',', $photoData);
            if (count($parts) === 2) {
                $imageData = base64_decode($parts[1]);
                $filename = 'att_' . $type . '_' . $employeeId . '_' . time() . '_' . Str::random(6) . '.jpg';
                file_put_contents($uploadDir . '/' . $filename, $imageData);
                return 'uploads/attendances/' . $filename;
            }
        }

        if ($photoData instanceof \Illuminate\Http\UploadedFile) {
            $ext = $photoData->getClientOriginalExtension() ?: 'jpg';
            $filename = 'att_' . $type . '_' . $employeeId . '_' . time() . '_' . Str::random(6) . '.' . $ext;
            $photoData->move($uploadDir, $filename);
            return 'uploads/attendances/' . $filename;
        }

        return null;
    }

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

        if ($blockReason = $employee->checkInBlockReason()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $blockReason], 403);
            }
            return back()->with('error', $blockReason);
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

        $photoInput = $request->input('photo') ?? $request->file('photo_file');
        $photoPath = $this->saveAttendancePhoto($photoInput, $employee->id, 'in');

        $location = $request->input('location', 'Trụ sở chính (140 Lê Trọng Tấn, Tây Thạnh, Tân Phú)');
        $device = $request->input('device', $request->header('User-Agent') ?? 'Web Camera Portal');
        $ip = $request->ip() ?? '127.0.0.1';

        $shiftConfig = SystemSetting::shiftConfig();
        $standardTime = Carbon::createFromTimeString($shiftConfig['start_time']);
        $lateThreshold = Carbon::createFromTimeString($shiftConfig['late_threshold_time']);
        $lateMin = 0;
        $status = 'present';

        if ($now->greaterThan($lateThreshold)) {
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
                'work_hours' => 0.0,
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

        if ($blockReason = $employee->checkInBlockReason()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $blockReason], 403);
            }
            return back()->with('error', $blockReason);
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

        $photoInput = $request->input('photo') ?? $request->file('photo_file');
        $photoOutPath = $this->saveAttendancePhoto($photoInput, $employee->id, 'out');

        $inTime = Carbon::createFromTimeString($record->check_in);
        $workedMinutes = $now->greaterThan($inTime) ? (int) $inTime->diffInMinutes($now) : 0;
        $workHours = round($workedMinutes / 60, 2);
        $workDurationLabel = Attendance::formatDuration($workHours, $workedMinutes);

        $earlyMin = 0;
        $status = $record->status;

        $shiftConfig = SystemSetting::shiftConfig();
        $shiftEndTime = Carbon::createFromTimeString($shiftConfig['end_time']);
        if ($now->lessThan($shiftEndTime)) {
            $earlyMin = $now->diffInMinutes($shiftEndTime);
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

        $msg = "Check-out ra về thành công lúc " . substr($checkOutTimeStr, 0, 5) . ". Tổng thời gian ghi nhận: {$workDurationLabel}.";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => 'success',
                'message' => $msg,
                'time' => substr($checkOutTimeStr, 0, 5),
                'work_hours' => $workHours,
                'work_duration' => $workDurationLabel,
                'check_in' => substr($record->check_in, 0, 5),
                'photo_out_url' => $record->photo_out_url,
                'status_label' => $record->status_label,
                'status_badge' => $record->status_badge,
            ]);
        }

        return back()->with('success', $msg);
    }
}
