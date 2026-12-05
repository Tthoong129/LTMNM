<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\AuditLog;
use App\Models\Contract;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use App\Support\ExcelExporter;
use App\Support\HrmValidation;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['department', 'position', 'user']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($deptId = $request->input('department_id')) {
            $query->where('department_id', $deptId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $viewMode = $request->input('view', 'table');

        $employees = $query->orderBy('id', 'asc')->paginate(12)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('employees.partials.table_rows', compact('employees'))->render(),
                'pagination' => (string) $employees->links('pagination::bootstrap-5'),
                'total' => $employees->total(),
                'firstItem' => $employees->firstItem() ?? 0,
                'lastItem' => $employees->lastItem() ?? 0,
            ]);
        }

        $departments = Department::orderBy('name')->get();
        $positions = Position::orderBy('title')->get();

        $totalCount = Employee::count();
        $activeCount = Employee::where('status', 'active')->count();
        $probationCount = Employee::where('status', 'probation')->count();
        $resignedCount = Employee::where('status', 'resigned')->count();

        return view('employees.index', compact(
            'employees',
            'departments',
            'positions',
            'viewMode',
            'totalCount',
            'activeCount',
            'probationCount',
            'resignedCount'
        ));
    }

    public function create()
    {
        $departments = Department::where('status', 'active')->orderBy('name')->get();
        $positionsQuery = Position::orderBy('title');
        if (!Auth::user()->isExecutiveAdmin()) {
            $positionsQuery->where('level', '!=', 'Giám đốc');
        }
        $positions = $positionsQuery->get();
        $managers = Employee::where('status', '!=', 'resigned')->orderBy('full_name')->get();

        $lastEmployee = Employee::orderBy('id', 'desc')->first();
        $nextId = $lastEmployee ? ($lastEmployee->id + 1) : 1;
        $suggestedCode = 'EMP-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        return view('employees.create', compact('departments', 'positions', 'managers', 'suggestedCode'));
    }

    private function normalizeEmployeeInput(Request $request): void
    {
        $request->merge([
            'employee_code' => HrmValidation::normalizeUpperCode($request->input('employee_code')),
            'first_name' => HrmValidation::normalizeSpaces($request->input('first_name')),
            'last_name' => HrmValidation::normalizeSpaces($request->input('last_name')),
            'email' => $request->filled('email') ? strtolower(trim($request->input('email'))) : null,
            'phone' => HrmValidation::normalizeDigits($request->input('phone')),
            'id_card' => HrmValidation::normalizeDigits($request->input('id_card')),
            'bank_account_number' => HrmValidation::normalizeDigits($request->input('bank_account_number')),
            'tax_code' => HrmValidation::normalizeDigits($request->input('tax_code')),
            'emergency_contact_name' => HrmValidation::normalizeSpaces($request->input('emergency_contact_name')),
            'emergency_contact_phone' => HrmValidation::normalizeDigits($request->input('emergency_contact_phone')),
            'salary' => HrmValidation::normalizeCurrency($request->input('salary')),
        ]);
    }

    public function store(Request $request)
    {
        $this->normalizeEmployeeInput($request);
        $validated = $request->validate(
            HrmValidation::employeeRules(null, $request->input('birth_date')),
            HrmValidation::employeeMessages()
        );

        if (!empty($validated['position_id']) && !Auth::user()->isExecutiveAdmin()) {
            $chosenPosition = Position::find($validated['position_id']);
            if ($chosenPosition && $chosenPosition->level === 'Giám đốc') {
                abort(403, 'Chỉ Ban Giám đốc mới có quyền khởi tạo hồ sơ cấp Giám đốc.');
            }
        }

        $fullName = trim($validated['last_name'] . ' ' . $validated['first_name']);
        $validated['full_name'] = $fullName;
        $validated['is_attendance_exempt'] = $request->boolean('is_attendance_exempt');
        $validated['dependents_count'] = (int) ($validated['dependents_count'] ?? 0);

        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/avatars'), $fileName);
            $validated['avatar'] = 'uploads/avatars/' . $fileName;
        } elseif (empty($validated['avatar'])) {
            $isFemale = ($validated['gender'] === 'Nữ');
            $validated['avatar'] = $isFemale
                ? 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=300&auto=format&fit=crop&q=80'
                : 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300&auto=format&fit=crop&q=80';
        }

        unset($validated['avatar_file']);

        DB::beginTransaction();
        try {
            $role = $request->input('user_role', 'employee');
            $user = User::create([
                'name' => $fullName,
                'email' => $validated['email'],
                'password' => Hash::make('password123'),
                'role' => $role,
                'avatar' => $validated['avatar'],
                'is_active' => ($validated['status'] ?? 'active') !== 'resigned',
            ]);

            $validated['user_id'] = $user->id;
            $employee = Employee::create($validated);

            // Tự động khởi tạo hợp đồng ban đầu đồng bộ với hồ sơ nhân sự
            $joinCarbon = Carbon::parse($employee->join_date);
            $lowerType = mb_strtolower($employee->contract_type);
            $initialEndDate = match (true) {
                str_contains($lowerType, 'không xác định') => null,
                str_contains($lowerType, '3 năm') => $joinCarbon->copy()->addYears(3)->toDateString(),
                str_contains($lowerType, '1 năm') => $joinCarbon->copy()->addYear()->toDateString(),
                str_contains($lowerType, '6 tháng') => $joinCarbon->copy()->addMonths(6)->toDateString(),
                str_contains($lowerType, '3 tháng'), str_contains($lowerType, 'thực tập') => $joinCarbon->copy()->addMonths(3)->toDateString(),
                str_contains($lowerType, '2 tháng') => $joinCarbon->copy()->addMonths(2)->toDateString(),
                str_contains($lowerType, '1 tháng') => $joinCarbon->copy()->addMonth()->toDateString(),
                default => null,
            };
            $contractCodeSuffix = preg_replace('/[^0-9A-Z]/', '', str_replace('EMP-', '', $employee->employee_code));
            $contractNo = 'HĐLĐ-' . $joinCarbon->format('Y') . '/' . $contractCodeSuffix;
            if (Contract::where('contract_number', $contractNo)->exists()) {
                $contractNo .= '-' . time();
            }
            Contract::create([
                'employee_id' => $employee->id,
                'contract_number' => $contractNo,
                'contract_type' => $employee->contract_type,
                'start_date' => $employee->join_date,
                'end_date' => $initialEndDate,
                'salary' => $employee->salary,
                'signed_date' => $employee->join_date,
                'status' => $employee->status === 'resigned' ? 'terminated' : 'active',
                'note' => 'Hợp đồng khởi tạo tự động khi thêm mới hồ sơ nhân sự.',
            ]);

            DB::commit();

            AuditLog::record(
                'CREATE',
                'Employee',
                Auth::user()->name . " đã thêm mới hồ sơ nhân sự {$fullName} ({$employee->employee_code}).",
                $employee->id
            );

            return redirect()->route('employees.show', $employee->id)
                ->with('success', "Thêm mới nhân sự {$fullName} ({$employee->employee_code}) thành công. Tài khoản đăng nhập đã được khởi tạo với mật khẩu mặc định 'password123'.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Lỗi khi lưu dữ liệu: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $employee = Employee::with(['department', 'position', 'manager', 'subordinates', 'user'])
            ->findOrFail($id);

        $attendances = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->take(25)
            ->get();

        $totalWorkDays = Attendance::where('employee_id', $employee->id)
            ->whereIn('status', ['present', 'late', 'early_leave'])
            ->count();
        $totalLateDays = Attendance::where('employee_id', $employee->id)
            ->where('status', 'late')
            ->count();
        $totalLeaveDays = Attendance::where('employee_id', $employee->id)
            ->where('status', 'leave')
            ->count();

        $leaveRequests = LeaveRequest::where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('employees.show', compact(
            'employee',
            'attendances',
            'totalWorkDays',
            'totalLateDays',
            'totalLeaveDays',
            'leaveRequests'
        ));
    }

    public function edit($id)
    {
        $employee = Employee::with('position')->findOrFail($id);
        $user = Auth::user();
        if (!$user->canEditEmployee($employee)) {
            $isSelf = $user->employee && (int) $user->employee->id === (int) $employee->id;
            abort(403, $isSelf
                ? 'Bạn không thể tự chỉnh sửa hồ sơ quản trị và mức lương của chính mình. Vui lòng cập nhật thông tin liên hệ tại mục Hồ sơ cá nhân.'
                : 'Hồ sơ cấp Ban Giám đốc được bảo vệ. Bạn chỉ có quyền xem thông tin.');
        }

        $departments = Department::where('status', 'active')->orderBy('name')->get();
        $positionsQuery = Position::orderBy('title');
        if (!$user->isExecutiveAdmin()) {
            $positionsQuery->where('level', '!=', 'Giám đốc');
        }
        $positions = $positionsQuery->get();
        $managers = Employee::where('id', '!=', $employee->id)
            ->where('status', '!=', 'resigned')
            ->orderBy('full_name')
            ->get();

        return view('employees.edit', compact('employee', 'departments', 'positions', 'managers'));
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::with('position')->findOrFail($id);
        $user = Auth::user();
        if (!$user->canEditEmployee($employee)) {
            $isSelf = $user->employee && (int) $user->employee->id === (int) $employee->id;
            abort(403, $isSelf
                ? 'Bạn không thể tự chỉnh sửa hồ sơ quản trị và mức lương của chính mình.'
                : 'Hồ sơ cấp Ban Giám đốc được bảo vệ. Bạn không có quyền chỉnh sửa.');
        }

        $this->normalizeEmployeeInput($request);
        $validated = $request->validate(
            HrmValidation::employeeRules($employee, $request->input('birth_date')),
            HrmValidation::employeeMessages()
        );

        if (!empty($validated['position_id']) && !$user->isExecutiveAdmin()) {
            $chosenPosition = Position::find($validated['position_id']);
            if ($chosenPosition && $chosenPosition->level === 'Giám đốc') {
                abort(403, 'Chỉ Ban Giám đốc mới có quyền bổ nhiệm chức danh cấp Giám đốc.');
            }
        }

        $oldSnapshot = [
            'salary' => (float) $employee->salary,
            'status' => $employee->status,
            'position_id' => $employee->position_id,
            'is_attendance_exempt' => (bool) $employee->is_attendance_exempt,
        ];

        $fullName = trim($validated['last_name'] . ' ' . $validated['first_name']);
        $validated['full_name'] = $fullName;
        $validated['is_attendance_exempt'] = $request->boolean('is_attendance_exempt');
        $validated['dependents_count'] = (int) ($validated['dependents_count'] ?? 0);

        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/avatars'), $fileName);
            $validated['avatar'] = 'uploads/avatars/' . $fileName;
        } elseif (empty($validated['avatar'])) {
            $validated['avatar'] = $employee->avatar;
        }

        unset($validated['avatar_file']);

        $employee->update($validated);

        if ($employee->user) {
            $employee->user->update([
                'name' => $fullName,
                'email' => $validated['email'],
                'avatar' => $validated['avatar'] ?? $employee->user->avatar,
                'is_active' => $validated['status'] !== 'resigned',
            ]);
        }

        if ($validated['status'] === 'resigned') {
            $this->terminateActiveContracts($employee, 'Chấm dứt ngày ' . Carbon::today()->format('d/m/Y') . ' do nhân sự chuyển trạng thái thôi việc.');
        }

        AuditLog::record(
            'UPDATE',
            'Employee',
            "{$user->name} đã cập nhật hồ sơ nhân sự {$fullName} ({$employee->employee_code}).",
            $employee->id,
            $oldSnapshot,
            [
                'salary' => (float) $employee->salary,
                'status' => $employee->status,
                'position_id' => $employee->position_id,
                'is_attendance_exempt' => (bool) $employee->is_attendance_exempt,
            ]
        );

        return redirect()->route('employees.show', $employee->id)
            ->with('success', "Cập nhật thông tin nhân viên {$fullName} thành công.");
    }

    public function destroy($id)
    {
        $employee = Employee::with('position')->findOrFail($id);
        $user = Auth::user();
        if (!$user->canDeleteEmployee($employee)) {
            $isSelf = $user->employee && (int) $user->employee->id === (int) $employee->id;
            abort(403, $isSelf
                ? 'Bạn không thể tự xóa hoặc khóa tài khoản của chính mình.'
                : 'Hồ sơ cấp Ban Giám đốc được bảo vệ, không thể xóa hoặc khóa tài khoản.');
        }

        $name = $employee->full_name;

        if ($employee->attendances()->count() > 0) {
            $employee->update(['status' => 'resigned']);
            if ($employee->user) {
                $employee->user->update(['is_active' => false]);
            }
            $this->terminateActiveContracts($employee, 'Chấm dứt ngày ' . Carbon::today()->format('d/m/Y') . ' do nhân sự thôi việc.');

            AuditLog::record(
                'DELETE',
                'Employee',
                "{$user->name} đã chuyển trạng thái thôi việc và khóa tài khoản nhân sự {$name} ({$employee->employee_code}).",
                $employee->id
            );

            return redirect()->route('employees.index')
                ->with('warning', "Nhân viên {$name} đã có dữ liệu chấm công lịch sử nên hệ thống đã chuyển trạng thái sang 'Đã thôi việc' và khóa tài khoản.");
        }

        AuditLog::record(
            'DELETE',
            'Employee',
            "{$user->name} đã xóa hồ sơ nhân sự {$name} ({$employee->employee_code}).",
            $employee->id
        );

        $employee->delete();
        return redirect()->route('employees.index')->with('success', "Đã xóa hồ sơ nhân viên {$name}.");
    }

    private function terminateActiveContracts(Employee $employee, string $reasonNote): void
    {
        $employee->contracts()
            ->where('status', 'active')
            ->get()
            ->each(function ($contract) use ($reasonNote) {
                $prefix = $contract->note ? $contract->note . ' | ' : '';
                $contract->update([
                    'status' => 'terminated',
                    'end_date' => Carbon::today()->toDateString(),
                    'note' => $prefix . $reasonNote,
                ]);
            });
    }

    public function export(Request $request)
    {
        $query = Employee::with(['department', 'position']);

        if ($deptId = $request->input('department_id')) {
            $query->where('department_id', $deptId);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $employees = $query->orderBy('employee_code')->get();

        $columns = [
            ['label' => 'STT', 'align' => 'center', 'width' => 50],
            ['label' => 'Mã NV', 'align' => 'center', 'width' => 95, 'type' => 'text'],
            ['label' => 'Họ và Tên', 'align' => 'left', 'width' => 190],
            ['label' => 'Email', 'align' => 'left', 'width' => 210],
            ['label' => 'Số Điện Thoại', 'align' => 'center', 'width' => 120, 'type' => 'text'],
            ['label' => 'Giới Tính', 'align' => 'center', 'width' => 80],
            ['label' => 'Ngày Sinh', 'align' => 'center', 'width' => 105],
            ['label' => 'CCCD', 'align' => 'center', 'width' => 130, 'type' => 'text'],
            ['label' => 'Phòng Ban', 'align' => 'left', 'width' => 170],
            ['label' => 'Chức Vụ', 'align' => 'left', 'width' => 170],
            ['label' => 'Ngày Vào Làm', 'align' => 'center', 'width' => 110],
            ['label' => 'Loại Hợp Đồng', 'align' => 'left', 'width' => 200],
            ['label' => 'Lương Cơ Bản (VNĐ)', 'align' => 'right', 'width' => 145, 'type' => 'num'],
            ['label' => 'Trạng Thái', 'align' => 'center', 'width' => 115],
            ['label' => 'Quê Quán', 'align' => 'left', 'width' => 140],
            ['label' => 'Địa Chỉ Hiện Tại', 'align' => 'left', 'width' => 240],
            ['label' => 'Ngân Hàng', 'align' => 'left', 'width' => 120],
            ['label' => 'Số Tài Khoản', 'align' => 'center', 'width' => 150, 'type' => 'text'],
        ];

        $rows = [];
        $totalSalary = 0;
        foreach ($employees as $idx => $e) {
            $sal = (int) round((float) $e->salary);
            $totalSalary += $sal;
            $rows[] = [
                $idx + 1,
                $e->employee_code,
                $e->full_name,
                $e->email,
                $e->phone ?? '',
                $e->gender,
                $e->birth_date ? $e->birth_date->format('d/m/Y') : '',
                $e->id_card ?? '',
                $e->department?->name ?? '',
                $e->position?->title ?? '',
                $e->join_date ? $e->join_date->format('d/m/Y') : '',
                $e->contract_type,
                $sal,
                $e->status_text,
                $e->hometown ?? '',
                $e->address ?? '',
                $e->bank_name ?? '',
                $e->bank_account_number ?? '',
            ];
        }

        $summaryRow = array_fill(0, count($columns), '');
        $summaryRow[2] = 'Tổng cộng: ' . count($rows) . ' nhân sự';
        $summaryRow[12] = $totalSalary;

        return ExcelExporter::download(
            'danh_sach_nhan_su_' . date('Ymd_His'),
            'DANH SÁCH HỒ SƠ NHÂN SỰ CÔNG TY',
            'Ngày xuất báo cáo: ' . date('d/m/Y H:i'),
            $columns,
            $rows,
            $summaryRow
        );
    }
}
