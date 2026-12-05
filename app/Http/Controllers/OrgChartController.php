<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Employee;

class OrgChartController extends Controller
{
    public function index()
    {
        $ceo = Employee::where('position_id', 1)->first() ?? Employee::first();
        $coo = Employee::where('position_id', 2)->first();

        $departments = Department::with(['employees' => function ($q) {
            $q->with('position')->orderBy('position_id');
        }])->get();

        $deptConfigs = [
            'IT' => [
                'color' => '#2563eb',
                'display_name' => 'Công nghệ & Kỹ thuật',
            ],
            'HR' => [
                'color' => '#7c3aed',
                'display_name' => 'Nhân sự & Hành chính',
            ],
            'KT' => [
                'color' => '#059669',
                'display_name' => 'Kế toán - Tài chính',
            ],
            'KD' => [
                'color' => '#d97706',
                'display_name' => 'Kinh doanh & Phát triển',
            ],
            'MKT' => [
                'color' => '#e11d48',
                'display_name' => 'Tiếp thị & Truyền thông',
            ],
        ];

        foreach ($departments as $dept) {
            $dept->leader = $dept->employees->first(function ($emp) {
                return in_array($emp->position?->level, ['Giám đốc', 'Trưởng phòng']);
            }) ?? $dept->employees->first();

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
