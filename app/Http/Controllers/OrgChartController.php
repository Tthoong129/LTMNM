<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Employee;

class OrgChartController extends Controller
{
    /**
     * Sơ đồ tổ chức công ty (Organization Chart)
     */
    public function index()
    {
        // 1. Ban Giám Đốc (Lãnh đạo cấp cao)
        $ceo = Employee::where('position_id', 1)->first() ?? Employee::first();
        $coo = Employee::where('position_id', 2)->first();

        // 2. Danh sách các phòng ban kèm trưởng phòng và nhân viên trực thuộc
        $departments = Department::with(['employees' => function ($q) {
            $q->with('position')->orderBy('position_id');
        }])->get();

        // Bảng màu nhận diện thương hiệu cho từng phòng ban (chuẩn hóa theo mẫu hiện đại)
        $deptConfigs = [
            'IT' => [
                'color' => '#2563eb', // Blue
                'display_name' => 'Công nghệ & Kỹ thuật',
            ],
            'HR' => [
                'color' => '#7c3aed', // Purple
                'display_name' => 'Nhân sự & Hành chính',
            ],
            'KT' => [
                'color' => '#059669', // Emerald
                'display_name' => 'Kế toán - Tài chính',
            ],
            'KD' => [
                'color' => '#d97706', // Amber
                'display_name' => 'Kinh doanh & Phát triển',
            ],
            'MKT' => [
                'color' => '#e11d48', // Rose
                'display_name' => 'Tiếp thị & Truyền thông',
            ],
        ];

        foreach ($departments as $dept) {
            // Xác định Trưởng phòng
            $dept->leader = $dept->employees->first(function ($emp) {
                return in_array($emp->position?->level, ['Giám đốc', 'Trưởng phòng']);
            }) ?? $dept->employees->first();

            // Danh sách thành viên trực thuộc (không bao gồm Trưởng phòng)
            $dept->subordinates = $dept->employees->filter(function ($emp) use ($dept) {
                return $emp->id !== $dept->leader?->id;
            });

            $cfg = $deptConfigs[$dept->code] ?? [
                'color' => '#475569',
                'display_name' => $dept->name,
            ];

            $dept->theme_color = $cfg['color'];
            $dept->display_title = $cfg['display_name'];
            $dept->total_salary = $dept->employees->sum('salary');
            $dept->members_count = $dept->employees->count();
        }

        return view('orgchart.index', compact('ceo', 'coo', 'departments'));
    }
}
