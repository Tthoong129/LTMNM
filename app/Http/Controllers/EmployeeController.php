<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['department', 'position', 'user']);

        // Tìm kiếm từ khóa (Họ tên, mã NV, email, SĐT)
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Lọc theo phòng ban
        if ($deptId = $request->input('department_id')) {
            $query->where('department_id', $deptId);
        }

        // Lọc theo trạng thái
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Chế độ xem: table hoặc grid
        $viewMode = $request->input('view', 'table');

        $employees = $query->orderBy('id', 'asc')->paginate(12)->withQueryString();

        // Xử lý request AJAX cho Live Search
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

        // Thống kê nhanh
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
        $positions = Position::orderBy('title')->get();
        $managers = Employee::where('status', '!=', 'resigned')->orderBy('full_name')->get();

        // Tự động sinh mã nhân viên tiếp theo
        $lastEmployee = Employee::orderBy('id', 'desc')->first();
        $nextId = $lastEmployee ? ($lastEmployee->id + 1) : 1;
        $suggestedCode = 'EMP-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        return view('employees.create', compact('departments', 'positions', 'managers', 'suggestedCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_code' => 'required|unique:employees,employee_code|max:30',
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|unique:employees,email|unique:users,email|max:100',
            'phone' => 'nullable|string|max:30',
            'gender' => 'required|in:Nam,Nữ,Khác',
            'birth_date' => 'nullable|date',
            'id_card' => 'nullable|string|max:30',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'manager_id' => 'nullable|exists:employees,id',
            'join_date' => 'required|date',
            'contract_type' => 'required|string',
            'salary' => 'required|numeric|min:0',
            'status' => 'required|in:active,probation,on_leave,resigned',
            'address' => 'nullable|string|max:255',
            'hometown' => 'nullable|string|max:150',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'tax_code' => 'nullable|string|max:50',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:30',
            'emergency_contact_relation' => 'nullable|string|max:50',
            'education' => 'nullable|string|max:150',
            'avatar' => 'nullable|string|max:500',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'create_user_account' => 'nullable|boolean',
            'user_role' => 'nullable|in:hr,employee',
        ], [
            'employee_code.required' => 'Vui lòng nhập mã nhân viên.',
            'employee_code.unique' => 'Mã nhân viên này đã tồn tại trong hệ thống.',
            'first_name.required' => 'Vui lòng nhập tên nhân viên.',
            'last_name.required' => 'Vui lòng nhập họ và tên đệm.',
            'email.required' => 'Vui lòng nhập địa chỉ email công vụ.',
            'email.unique' => 'Địa chỉ email này đã được sử dụng.',
            'salary.required' => 'Vui lòng nhập mức lương cơ bản.',
            'salary.numeric' => 'Mức lương cơ bản phải là chữ số.',
            'avatar_file.image' => 'File tải lên phải là định dạng hình ảnh.',
            'avatar_file.max' => 'Dung lượng ảnh đại diện không được vượt quá 2MB.',
        ]);

        $fullName = trim($validated['last_name'] . ' ' . $validated['first_name']);
        $validated['full_name'] = $fullName;

        // Xử lý upload ảnh đại diện (file từ máy tính)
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
            // Tự động tạo tài khoản người dùng tương ứng
            $role = $request->input('user_role', 'employee');
            $user = User::create([
                'name' => $fullName,
                'email' => $validated['email'],
                'password' => Hash::make('password123'),
                'role' => $role,
                'avatar' => $validated['avatar'],
                'is_active' => true,
            ]);

            $validated['user_id'] = $user->id;
            $employee = Employee::create($validated);

            DB::commit();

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

        // Lấy dữ liệu chấm công tháng 10/2026
        $attendances = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->take(25)
            ->get();

        // Thống kê chuyên cần của nhân viên này
        $totalWorkDays = Attendance::where('employee_id', $employee->id)
            ->whereIn('status', ['present', 'late', 'early_leave'])
            ->count();
        $totalLateDays = Attendance::where('employee_id', $employee->id)
            ->where('status', 'late')
            ->count();
        $totalLeaveDays = Attendance::where('employee_id', $employee->id)
            ->where('status', 'leave')
            ->count();

        // Lịch sử đơn nghỉ phép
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
        $employee = Employee::findOrFail($id);
        $departments = Department::where('status', 'active')->orderBy('name')->get();
        $positions = Position::orderBy('title')->get();
        $managers = Employee::where('id', '!=', $employee->id)
            ->where('status', '!=', 'resigned')
            ->orderBy('full_name')
            ->get();

        return view('employees.edit', compact('employee', 'departments', 'positions', 'managers'));
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'employee_code' => "required|max:30|unique:employees,employee_code,{$employee->id}",
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => "required|email|max:100|unique:employees,email,{$employee->id}",
            'phone' => 'nullable|string|max:30',
            'gender' => 'required|in:Nam,Nữ,Khác',
            'birth_date' => 'nullable|date',
            'id_card' => 'nullable|string|max:30',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'manager_id' => 'nullable|exists:employees,id',
            'join_date' => 'required|date',
            'contract_type' => 'required|string',
            'salary' => 'required|numeric|min:0',
            'status' => 'required|in:active,probation,on_leave,resigned',
            'address' => 'nullable|string|max:255',
            'hometown' => 'nullable|string|max:150',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'tax_code' => 'nullable|string|max:50',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:30',
            'emergency_contact_relation' => 'nullable|string|max:50',
            'education' => 'nullable|string|max:150',
            'avatar' => 'nullable|string|max:500',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'notes' => 'nullable|string',
        ], [
            'employee_code.required' => 'Vui lòng nhập mã nhân viên.',
            'first_name.required' => 'Vui lòng nhập tên.',
            'last_name.required' => 'Vui lòng nhập họ & đệm.',
            'email.required' => 'Vui lòng nhập email.',
            'salary.required' => 'Vui lòng nhập mức lương.',
            'avatar_file.image' => 'File tải lên phải là định dạng hình ảnh.',
            'avatar_file.max' => 'Dung lượng ảnh đại diện không vượt quá 2MB.',
        ]);

        $fullName = trim($validated['last_name'] . ' ' . $validated['first_name']);
        $validated['full_name'] = $fullName;

        // Xử lý upload ảnh đại diện mới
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

        // Đồng bộ họ tên và email sang User nếu có
        if ($employee->user) {
            $employee->user->update([
                'name' => $fullName,
                'email' => $validated['email'],
                'avatar' => $validated['avatar'] ?? $employee->user->avatar,
            ]);
        }

        return redirect()->route('employees.show', $employee->id)
            ->with('success', "Cập nhật thông tin nhân viên {$fullName} thành công.");
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $name = $employee->full_name;

        // Thay vì xóa cứng làm mất toàn bộ lịch sử chấm công, chuyển trạng thái thành thôi việc (resigned)
        // hoặc xóa hẳn nếu chưa có chấm công
        if ($employee->attendances()->count() > 0) {
            $employee->update(['status' => 'resigned']);
            if ($employee->user) {
                $employee->user->update(['is_active' => false]);
            }
            return redirect()->route('employees.index')
                ->with('warning', "Nhân viên {$name} đã có dữ liệu chấm công lịch sử nên hệ thống đã chuyển trạng thái sang 'Đã thôi việc' và khóa tài khoản.");
        }

        $employee->delete();
        return redirect()->route('employees.index')->with('success', "Đã xóa hồ sơ nhân viên {$name}.");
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

        $fileName = 'danh_sach_nhan_su_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($employees) {
            $handle = fopen('php://output', 'w');
            // Ghi BOM UTF-8 để Excel hiển thị đúng dấu tiếng Việt
            fputs($handle, "\xEF\xBB\xBF");

            // Header columns
            fputcsv($handle, [
                'Mã Nhân Viên',
                'Họ và Tên',
                'Email',
                'Số Điện Thoại',
                'Giới Tính',
                'Ngày Sinh',
                'CCCD',
                'Phòng Ban',
                'Chức Vụ',
                'Ngày Vào Làm',
                'Loại Hợp Đồng',
                'Lương Cơ Bản (VNĐ)',
                'Trạng Thái',
                'Quê Quán',
                'Địa Chỉ Thường Trú',
                'Ngân Hàng',
                'Số Tài Khoản'
            ]);

            foreach ($employees as $e) {
                fputcsv($handle, [
                    $e->employee_code,
                    $e->full_name,
                    $e->email,
                    $e->phone,
                    $e->gender,
                    $e->birth_date ? $e->birth_date->format('d/m/Y') : '',
                    $e->id_card,
                    $e->department ? $e->department->name : '',
                    $e->position ? $e->position->title : '',
                    $e->join_date ? $e->join_date->format('d/m/Y') : '',
                    $e->contract_type,
                    $e->salary,
                    $e->status_text,
                    $e->hometown,
                    $e->address,
                    $e->bank_name,
                    $e->bank_account_number
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
