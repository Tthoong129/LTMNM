<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Position;
use App\Support\HrmValidation;
use App\Models\Employee;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount(['employees', 'positions'])
            ->with(['employees' => function($q) {
                $q->take(5);
            }])
            ->orderBy('id')
            ->get();

        $totalEmployees = Employee::count();
        $totalBudget = Department::sum('budget');

        return view('departments.index', compact('departments', 'totalEmployees', 'totalBudget'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'code' => HrmValidation::normalizeUpperCode($request->input('code')),
            'name' => HrmValidation::normalizeSpaces($request->input('name')),
            'manager_name' => HrmValidation::normalizeSpaces($request->input('manager_name')),
            'phone' => HrmValidation::normalizeDigits($request->input('phone')),
        ]);

        $validated = $request->validate([
            'code' => ['required', 'string', 'min:2', 'max:30', 'regex:' . HrmValidation::CODE_REGEX, 'unique:departments,code'],
            'name' => 'required|string|min:2|max:150|unique:departments,name',
            'description' => 'nullable|string|max:1000',
            'manager_name' => ['nullable', 'string', 'min:2', 'max:100', 'regex:' . HrmValidation::PERSON_NAME_REGEX],
            'phone' => ['nullable', 'string', 'max:30', 'regex:' . HrmValidation::VN_PHONE_REGEX],
            'email' => 'nullable|email:rfc|max:100',
            'location' => 'nullable|string|max:200',
            'budget' => 'nullable|numeric|min:0|max:100000000000',
        ], [
            'code.required' => 'Vui lòng nhập mã phòng ban.',
            'code.regex' => 'Mã phòng ban chỉ gồm chữ in hoa, số, dấu gạch ngang (-) hoặc gạch dưới (_).',
            'code.unique' => 'Mã phòng ban này đã tồn tại.',
            'name.required' => 'Vui lòng nhập tên phòng ban.',
            'name.unique' => 'Tên phòng ban này đã tồn tại.',
            'manager_name.regex' => 'Tên trưởng phòng chỉ được chứa chữ cái và khoảng trắng.',
            'phone.regex' => 'Số điện thoại phòng ban phải là số Việt Nam hợp lệ (bắt đầu bằng 0 hoặc +84).',
            'email.email' => 'Email phòng ban không đúng định dạng.',
            'budget.numeric' => 'Ngân sách phòng ban phải là chữ số.',
        ]);

        $dept = Department::create($validated);

        return redirect()->route('departments.show', $dept->id)
            ->with('success', "Phòng ban '{$dept->name}' đã được thành lập thành công.");
    }

    public function show($id)
    {
        $department = Department::withCount(['employees', 'positions'])->findOrFail($id);
        $employees = Employee::where('department_id', $department->id)
            ->with('position')
            ->orderBy('id')
            ->paginate(15);
        $positions = Position::where('department_id', $department->id)
            ->withCount('employees')
            ->get();

        return view('departments.show', compact('department', 'employees', 'positions'));
    }

    public function update(Request $request, $id)
    {
        $dept = Department::findOrFail($id);

        $request->merge([
            'code' => HrmValidation::normalizeUpperCode($request->input('code')),
            'name' => HrmValidation::normalizeSpaces($request->input('name')),
            'manager_name' => HrmValidation::normalizeSpaces($request->input('manager_name')),
            'phone' => HrmValidation::normalizeDigits($request->input('phone')),
        ]);

        $validated = $request->validate([
            'code' => ['required', 'string', 'min:2', 'max:30', 'regex:' . HrmValidation::CODE_REGEX, "unique:departments,code,{$dept->id}"],
            'name' => "required|string|min:2|max:150|unique:departments,name,{$dept->id}",
            'description' => 'nullable|string|max:1000',
            'manager_name' => ['nullable', 'string', 'min:2', 'max:100', 'regex:' . HrmValidation::PERSON_NAME_REGEX],
            'phone' => ['nullable', 'string', 'max:30', 'regex:' . HrmValidation::VN_PHONE_REGEX],
            'email' => 'nullable|email:rfc|max:100',
            'location' => 'nullable|string|max:200',
            'budget' => 'nullable|numeric|min:0|max:100000000000',
            'status' => 'required|in:active,inactive',
        ], [
            'code.required' => 'Vui lòng nhập mã phòng ban.',
            'code.regex' => 'Mã phòng ban chỉ gồm chữ in hoa, số, dấu gạch ngang (-) hoặc gạch dưới (_).',
            'code.unique' => 'Mã phòng ban này đã tồn tại.',
            'name.required' => 'Vui lòng nhập tên phòng ban.',
            'name.unique' => 'Tên phòng ban này đã tồn tại.',
            'manager_name.regex' => 'Tên trưởng phòng chỉ được chứa chữ cái và khoảng trắng.',
            'phone.regex' => 'Số điện thoại phòng ban phải là số Việt Nam hợp lệ (bắt đầu bằng 0 hoặc +84).',
            'email.email' => 'Email phòng ban không đúng định dạng.',
            'budget.numeric' => 'Ngân sách phòng ban phải là chữ số.',
        ]);

        $dept->update($validated);

        return redirect()->route('departments.show', $dept->id)
            ->with('success', "Cập nhật thông tin phòng ban '{$dept->name}' thành công.");
    }

    public function destroy($id)
    {
        $dept = Department::findOrFail($id);
        $name = $dept->name;

        if ($dept->employees()->count() > 0) {
            return back()->with('error', "Không thể xóa phòng ban '{$name}' vì hiện vẫn còn {$dept->employees()->count()} nhân sự đang công tác. Vui lòng chuyển công tác các nhân sự trước.");
        }

        $dept->delete();
        return redirect()->route('departments.index')->with('success', "Đã xóa phòng ban '{$name}'.");
    }
}
