<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Contract;
use App\Models\Employee;
use App\Models\AuditLog;
use Carbon\Carbon;

class ContractController extends Controller
{
    /**
     * Danh sách hợp đồng lao động & Cảnh báo sắp hết hạn
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        $query = Contract::with(['employee.department', 'employee.position'])->latest();

        if ($status === 'expiring') {
            $today = Carbon::today();
            $in30Days = Carbon::today()->addDays(30);
            $query->whereNotNull('end_date')
                  ->whereBetween('end_date', [$today, $in30Days]);
        } elseif ($status === 'expired') {
            $query->whereNotNull('end_date')
                  ->where('end_date', '<', Carbon::today());
        } elseif ($status === 'active') {
            $query->where(function ($q) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', Carbon::today());
            });
        }

        $contracts = $query->paginate(15)->withQueryString();

        // Thống kê hợp đồng
        $today = Carbon::today();
        $expiringCount = Contract::whereNotNull('end_date')
            ->whereBetween('end_date', [$today, $today->copy()->addDays(30)])
            ->count();
        $expiredCount = Contract::whereNotNull('end_date')
            ->where('end_date', '<', $today)
            ->count();
        $activeCount = Contract::where(function ($q) use ($today) {
            $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
        })->count();

        return view('contracts.index', compact('contracts', 'status', 'expiringCount', 'expiredCount', 'activeCount'));
    }

    /**
     * Tạo hợp đồng mới
     */
    public function create()
    {
        $employees = Employee::orderBy('full_name')->get();
        return view('contracts.create', compact('employees'));
    }

    /**
     * Lưu hợp đồng mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'contract_number' => 'required|string|max:50|unique:contracts,contract_number',
            'contract_type' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'salary' => 'required|numeric|min:0',
            'signed_date' => 'nullable|date',
            'note' => 'nullable|string|max:500',
            'contract_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $filePath = null;
        if ($request->hasFile('contract_file')) {
            $file = $request->file('contract_file');
            $filename = 'hd_' . time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/contracts'), $filename);
            $filePath = 'uploads/contracts/' . $filename;
        }

        $contract = Contract::create([
            'employee_id' => $validated['employee_id'],
            'contract_number' => $validated['contract_number'],
            'contract_type' => $validated['contract_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'salary' => $validated['salary'],
            'file_path' => $filePath,
            'signed_date' => $validated['signed_date'],
            'note' => $validated['note'],
            'status' => 'active',
        ]);

        AuditLog::record(
            'CREATE',
            'Contract',
            "Tạo hợp đồng số {$contract->contract_number} cho nhân viên " . $contract->employee->full_name,
            $contract->id
        );

        return redirect()->route('contracts.index')->with('success', 'Đã lưu hợp đồng lao động thành công!');
    }

    /**
     * Xem chi tiết hợp đồng
     */
    public function show($id)
    {
        $contract = Contract::with(['employee.department', 'employee.position'])->findOrFail($id);
        return view('contracts.show', compact('contract'));
    }
}
