<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Position;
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
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:departments,code',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'manager_name' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'location' => 'nullable|string|max:200',
            'budget' => 'nullable|numeric|min:0',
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

        $validated = $request->validate([
            'code' => "required|string|max:30|unique:departments,code,{$dept->id}",
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'manager_name' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'location' => 'nullable|string|max:200',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive',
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

