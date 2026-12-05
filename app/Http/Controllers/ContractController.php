<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Contract;
use App\Models\Employee;
use App\Models\AuditLog;
use App\Support\HrmValidation;
use Carbon\Carbon;

class ContractController extends Controller
{
    public function index(Request $request)
    {
        Contract::syncExpiredContracts();

        $status = $request->query('status', 'all');
        $query = Contract::with(['employee.department', 'employee.position'])->latest();

        $today = Carbon::today();
        if ($status === 'expiring') {
            $in30Days = $today->copy()->addDays(30);
            $query->where('status', 'active')
                  ->whereNotNull('end_date')
                  ->whereBetween('end_date', [$today, $in30Days]);
        } elseif ($status === 'expired') {
            $query->where('status', 'expired');
        } elseif ($status === 'terminated') {
            $query->where('status', 'terminated');
        } elseif ($status === 'active') {
            $query->where('status', 'active');
        }

        $contracts = $query->paginate(15)->withQueryString();

        $expiringCount = Contract::where('status', 'active')
            ->whereNotNull('end_date')
            ->whereBetween('end_date', [$today, $today->copy()->addDays(30)])
            ->count();
        $expiredCount = Contract::where('status', 'expired')->count();
        $terminatedCount = Contract::where('status', 'terminated')->count();
        $activeCount = Contract::where('status', 'active')->count();

        return view('contracts.index', compact(
            'contracts',
            'status',
            'expiringCount',
            'expiredCount',
            'terminatedCount',
            'activeCount'
        ));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $selectedEmployeeId = (int) $request->query('employee_id', 0);
        $employees = Employee::with(['position', 'department'])
            ->orderByRaw("CASE WHEN status = 'resigned' THEN 1 ELSE 0 END")
            ->orderBy('full_name')
            ->get()
            ->filter(fn ($emp) => $user->canCreateContractFor($emp))
            ->values();

        $selectedEmployee = $selectedEmployeeId ? $employees->firstWhere('id', $selectedEmployeeId) : null;
        $defaultSalary = $selectedEmployee ? (int) $selectedEmployee->salary : 20000000;

        return view('contracts.create', compact('employees', 'selectedEmployeeId', 'defaultSalary'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'contract_number' => HrmValidation::normalizeUpperCode($request->input('contract_number')),
            'salary' => HrmValidation::normalizeCurrency($request->input('salary')),
        ]);

        $maxSigned = Carbon::today()->addMonth()->toDateString();
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'contract_number' => ['required', 'string', 'min:4', 'max:50', 'regex:' . HrmValidation::CONTRACT_NO_REGEX, 'unique:contracts,contract_number'],
            'contract_type' => 'required|string|max:100',
            'start_date' => 'required|date|after_or_equal:1990-01-01',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'salary' => 'required|numeric|min:1000000|max:500000000',
            'signed_date' => "nullable|date|before_or_equal:{$maxSigned}",
            'note' => 'nullable|string|max:500',
            'contract_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ], [
            'employee_id.required' => 'Vui lòng chọn nhân viên.',
            'employee_id.exists' => 'Nhân viên không tồn tại.',
            'contract_number.required' => 'Vui lòng nhập số hợp đồng.',
            'contract_number.regex' => 'Số hợp đồng chỉ gồm chữ in hoa, số, dấu gạch chéo (/) hoặc gạch ngang (-), tối thiểu 4 ký tự.',
            'contract_number.unique' => 'Số hợp đồng này đã tồn tại trong hệ thống.',
            'start_date.required' => 'Vui lòng chọn ngày bắt đầu hiệu lực.',
            'end_date.after_or_equal' => 'Ngày kết thúc hợp đồng phải sau hoặc bằng ngày bắt đầu.',
            'salary.required' => 'Vui lòng nhập mức lương hợp đồng.',
            'salary.numeric' => 'Mức lương phải là chữ số.',
            'salary.min' => 'Mức lương hợp đồng tối thiểu phải từ 1.000.000 VNĐ.',
            'salary.max' => 'Mức lương hợp đồng không vượt quá 500.000.000 VNĐ.',
            'signed_date.before_or_equal' => 'Ngày ký hợp đồng không hợp lệ.',
            'contract_file.mimes' => 'File đính kèm chỉ hỗ trợ định dạng PDF, DOC hoặc DOCX.',
            'contract_file.max' => 'Dung lượng file hợp đồng tối đa 5MB.',
        ]);

        $targetEmployee = Employee::with('position')->findOrFail($validated['employee_id']);
        $user = Auth::user();
        if (!$user->canCreateContractFor($targetEmployee)) {
            $isSelf = $user->employee && (int) $user->employee->id === (int) $targetEmployee->id;
            abort(403, $isSelf
                ? 'Bạn không thể tự lập hợp đồng lao động cho chính mình.'
                : 'Chỉ Ban Giám đốc mới có quyền lập hợp đồng cho nhân sự cấp Giám đốc.');
        }

        $isIndefinite = $validated['contract_type'] === 'Hợp đồng không xác định thời hạn';
        $isFlexible = $validated['contract_type'] === 'Hợp đồng cộng tác viên / Thời vụ';

        if (!$isIndefinite && !$isFlexible && empty($validated['end_date'])) {
            return back()->withInput()->withErrors([
                'end_date' => 'Hợp đồng xác định thời hạn / thử việc bắt buộc phải có ngày hết hạn.',
            ]);
        }

        $validated['end_date'] = $isIndefinite ? null : ($validated['end_date'] ?? null);

        if ($targetEmployee->isResigned() && !$request->boolean('reactivate_employee')) {
            return back()->withInput()->withErrors([
                'employee_id' => 'Nhân sự này đã thôi việc. Hãy tick "Nhận việc lại & mở khóa tài khoản" hoặc khôi phục hồ sơ trước khi lập hợp đồng.',
            ]);
        }

        $filePath = null;
        if ($request->hasFile('contract_file')) {
            $file = $request->file('contract_file');
            $filename = 'hd_' . time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/contracts'), $filename);
            $filePath = 'uploads/contracts/' . $filename;
        }

        $contract = DB::transaction(function () use ($validated, $targetEmployee, $filePath, $request) {
            Contract::where('employee_id', $targetEmployee->id)
                ->where('status', 'active')
                ->get()
                ->each(function (Contract $old) use ($validated) {
                    $prefix = $old->note ? $old->note . ' | ' : '';
                    $old->update([
                        'status' => 'expired',
                        'note' => $prefix . "Đã kết thúc để tái ký hợp đồng {$validated['contract_number']}.",
                    ]);
                });

            $newContract = Contract::create([
                'employee_id' => $validated['employee_id'],
                'contract_number' => $validated['contract_number'],
                'contract_type' => $validated['contract_type'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'salary' => $validated['salary'],
                'file_path' => $filePath,
                'signed_date' => $validated['signed_date'] ?? null,
                'note' => $validated['note'] ?? null,
                'status' => 'active',
            ]);

            $empUpdates = [
                'contract_type' => $validated['contract_type'],
                'salary' => $validated['salary'],
            ];
            $lowerType = mb_strtolower($validated['contract_type']);
            $isTrialType = str_contains($lowerType, 'thử việc') || str_contains($lowerType, 'thực tập');

            if ($targetEmployee->isResigned() && $request->boolean('reactivate_employee')) {
                $empUpdates['status'] = $isTrialType ? 'probation' : 'active';
                if ($targetEmployee->user) {
                    $targetEmployee->user->update(['is_active' => true]);
                }
            } elseif ($targetEmployee->status === 'probation' && !$isTrialType) {
                $empUpdates['status'] = 'active';
            }
            $targetEmployee->update($empUpdates);

            return $newContract;
        });

        AuditLog::record(
            'CREATE',
            'Contract',
            "Tạo hợp đồng số {$contract->contract_number} cho nhân viên " . $targetEmployee->full_name,
            $contract->id
        );

        return redirect()->route('contracts.index')->with('success', 'Đã lưu hợp đồng lao động và đồng bộ hồ sơ nhân sự thành công!');
    }

    public function show($id)
    {
        Contract::syncExpiredContracts();
        $contract = Contract::with(['employee.department', 'employee.position'])->findOrFail($id);
        return view('contracts.show', compact('contract'));
    }

    public function edit($id)
    {
        $contract = Contract::with(['employee.department', 'employee.position'])->findOrFail($id);
        $user = Auth::user();
        if (!$user->canCreateContractFor($contract->employee)) {
            abort(403, 'Bạn không có quyền chỉnh sửa hợp đồng của nhân sự này.');
        }
        if ($contract->isTerminated()) {
            return redirect()->route('contracts.show', $contract->id)
                ->with('warning', 'Hợp đồng đã hủy / chấm dứt không thể chỉnh sửa.');
        }

        return view('contracts.edit', compact('contract'));
    }

    public function update(Request $request, $id)
    {
        $contract = Contract::with(['employee.position'])->findOrFail($id);
        $user = Auth::user();
        if (!$user->canCreateContractFor($contract->employee)) {
            abort(403, 'Bạn không có quyền chỉnh sửa hợp đồng của nhân sự này.');
        }
        if ($contract->isTerminated()) {
            return redirect()->route('contracts.show', $contract->id)
                ->with('error', 'Hợp đồng đã hủy / chấm dứt không thể chỉnh sửa.');
        }

        $request->merge([
            'contract_number' => HrmValidation::normalizeUpperCode($request->input('contract_number')),
            'salary' => HrmValidation::normalizeCurrency($request->input('salary')),
        ]);

        $maxSigned = Carbon::today()->addMonth()->toDateString();
        $validated = $request->validate([
            'contract_number' => ['required', 'string', 'min:4', 'max:50', 'regex:' . HrmValidation::CONTRACT_NO_REGEX, "unique:contracts,contract_number,{$contract->id}"],
            'contract_type' => 'required|string|max:100',
            'start_date' => 'required|date|after_or_equal:1990-01-01',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'salary' => 'required|numeric|min:1000000|max:500000000',
            'signed_date' => "nullable|date|before_or_equal:{$maxSigned}",
            'note' => 'nullable|string|max:500',
            'contract_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ], [
            'contract_number.required' => 'Vui lòng nhập số hợp đồng.',
            'contract_number.regex' => 'Số hợp đồng chỉ gồm chữ in hoa, số, dấu gạch chéo (/) hoặc gạch ngang (-), tối thiểu 4 ký tự.',
            'contract_number.unique' => 'Số hợp đồng này đã tồn tại trong hệ thống.',
            'start_date.required' => 'Vui lòng chọn ngày bắt đầu hiệu lực.',
            'end_date.after_or_equal' => 'Ngày kết thúc hợp đồng phải sau hoặc bằng ngày bắt đầu.',
            'salary.required' => 'Vui lòng nhập mức lương hợp đồng.',
            'salary.min' => 'Mức lương hợp đồng tối thiểu phải từ 1.000.000 VNĐ.',
            'salary.max' => 'Mức lương hợp đồng không vượt quá 500.000.000 VNĐ.',
            'signed_date.before_or_equal' => 'Ngày ký hợp đồng không hợp lệ.',
            'contract_file.mimes' => 'File đính kèm chỉ hỗ trợ định dạng PDF, DOC hoặc DOCX.',
            'contract_file.max' => 'Dung lượng file hợp đồng tối đa 5MB.',
        ]);

        $isIndefinite = $validated['contract_type'] === 'Hợp đồng không xác định thời hạn';
        $isFlexible = $validated['contract_type'] === 'Hợp đồng cộng tác viên / Thời vụ';

        if (!$isIndefinite && !$isFlexible && empty($validated['end_date'])) {
            return back()->withInput()->withErrors([
                'end_date' => 'Hợp đồng xác định thời hạn / thử việc bắt buộc phải có ngày hết hạn.',
            ]);
        }

        $validated['end_date'] = $isIndefinite ? null : ($validated['end_date'] ?? null);

        $filePath = $contract->file_path;
        if ($request->hasFile('contract_file')) {
            $file = $request->file('contract_file');
            $filename = 'hd_' . time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/contracts'), $filename);
            $filePath = 'uploads/contracts/' . $filename;
        }

        $newStatus = $contract->status;
        if ($validated['end_date'] && Carbon::parse($validated['end_date'])->lt(Carbon::today())) {
            $newStatus = 'expired';
        } elseif ($contract->status === 'expired' && (!$validated['end_date'] || Carbon::parse($validated['end_date'])->gte(Carbon::today()))) {
            $newStatus = 'active';
        }

        DB::transaction(function () use ($contract, $validated, $filePath, $newStatus) {
            $contract->update([
                'contract_number' => $validated['contract_number'],
                'contract_type' => $validated['contract_type'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'salary' => $validated['salary'],
                'signed_date' => $validated['signed_date'] ?? null,
                'note' => $validated['note'] ?? null,
                'file_path' => $filePath,
                'status' => $newStatus,
            ]);

            if ($newStatus === 'active' && $contract->employee && !$contract->employee->isResigned()) {
                $contract->employee->update([
                    'contract_type' => $validated['contract_type'],
                    'salary' => $validated['salary'],
                ]);
            }
        });

        AuditLog::record(
            'UPDATE',
            'Contract',
            "{$user->name} đã cập nhật hợp đồng {$contract->contract_number} ({$contract->employee->full_name}).",
            $contract->id
        );

        return redirect()->route('contracts.show', $contract->id)
            ->with('success', "Đã cập nhật hợp đồng {$contract->contract_number} thành công!");
    }

    public function terminate(Request $request, $id)
    {
        $contract = Contract::with(['employee.position', 'employee.user'])->findOrFail($id);
        $user = Auth::user();

        if (!$user->canCreateContractFor($contract->employee)) {
            abort(403, 'Bạn không có quyền chấm dứt hợp đồng của nhân sự này.');
        }

        if ($contract->isTerminated()) {
            return back()->with('warning', 'Hợp đồng này đã được hủy / chấm dứt trước đó.');
        }

        $request->merge([
            'compensation_amount' => HrmValidation::normalizeCurrency($request->input('compensation_amount')),
        ]);

        $minDate = $contract->start_date->toDateString();
        $todayStr = Carbon::today()->toDateString();

        $validated = $request->validate([
            'terminated_date' => "required|date|after_or_equal:{$minDate}|before_or_equal:{$todayStr}",
            'termination_reason' => 'required|string|min:5|max:300',
            'compensation_amount' => 'nullable|numeric|min:0|max:500000000',
            'mark_resigned' => 'nullable|boolean',
        ], [
            'terminated_date.required' => 'Vui lòng chọn ngày chấm dứt hợp đồng.',
            'terminated_date.after_or_equal' => 'Ngày chấm dứt không thể trước ngày hợp đồng có hiệu lực.',
            'terminated_date.before_or_equal' => 'Ngày chấm dứt không được vượt quá ngày hôm nay.',
            'termination_reason.required' => 'Vui lòng ghi rõ lý do hủy / chấm dứt hợp đồng.',
            'termination_reason.min' => 'Lý do chấm dứt tối thiểu 5 ký tự.',
            'compensation_amount.numeric' => 'Khoản bồi thường phải là chữ số.',
        ]);

        $comp = (float) ($validated['compensation_amount'] ?? 0);
        $compText = $comp > 0
            ? ' | Bồi thường / đền bù: ' . number_format($comp, 0, ',', '.') . ' VNĐ'
            : '';
        $termNote = 'Chấm dứt ngày ' . Carbon::parse($validated['terminated_date'])->format('d/m/Y')
            . ' — Lý do: ' . trim($validated['termination_reason']) . $compText;

        DB::transaction(function () use ($contract, $validated, $termNote, $request) {
            $prefix = $contract->note ? $contract->note . ' | ' : '';
            $contract->update([
                'status' => 'terminated',
                'end_date' => $validated['terminated_date'],
                'note' => $prefix . $termNote,
            ]);

            if ($request->boolean('mark_resigned') && $contract->employee) {
                $contract->employee->update(['status' => 'resigned']);
                if ($contract->employee->user) {
                    $contract->employee->user->update(['is_active' => false]);
                }
                Contract::where('employee_id', $contract->employee->id)
                    ->where('id', '!=', $contract->id)
                    ->where('status', 'active')
                    ->update(['status' => 'terminated']);
            }
        });

        AuditLog::record(
            'UPDATE',
            'Contract',
            "{$user->name} đã chấm dứt hợp đồng {$contract->contract_number} ({$contract->employee->full_name}). {$termNote}",
            $contract->id
        );

        return back()->with('success', "Đã hủy / chấm dứt hợp đồng {$contract->contract_number} thành công.");
    }
}
