<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ProfileChangeRequest;
use App\Models\AuditLog;
use Carbon\Carbon;

class ProfileChangeRequestController extends Controller
{
    /**
     * Danh sách yêu cầu thay đổi hồ sơ (Dành cho Quản lý HR)
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        
        $query = ProfileChangeRequest::with(['employee.department', 'employee.position', 'reviewer'])
            ->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $requests = $query->paginate(15)->withQueryString();
        $pendingCount = ProfileChangeRequest::where('status', 'pending')->count();

        return view('profile_requests.index', compact('requests', 'status', 'pendingCount'));
    }

    /**
     * Nhân viên gửi yêu cầu thay đổi thông tin cá nhân
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return back()->with('error', 'Tài khoản chưa được liên kết hồ sơ nhân sự.');
        }

        $existingPending = ProfileChangeRequest::where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->first();

        if ($existingPending) {
            return back()->with('warning', 'Bạn đang có một yêu cầu thay đổi hồ sơ đang chờ duyệt. Vui lòng chờ phòng Nhân sự xử lý trước khi gửi yêu cầu mới.');
        }

        $validated = $request->validate([
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'hometown' => 'nullable|string|max:150',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:30',
            'emergency_contact_relation' => 'nullable|string|max:50',
            'reason' => 'required|string|max:500',
        ]);

        $reason = $validated['reason'];
        unset($validated['reason']);

        // So sánh để lấy các trường có sự thay đổi
        $changes = [];
        foreach ($validated as $field => $newValue) {
            $oldValue = $employee->{$field};
            if ($newValue !== null && trim($newValue) !== trim((string)$oldValue)) {
                $changes[$field] = [
                    'old' => $oldValue,
                    'new' => $newValue,
                ];
            }
        }

        if (empty($changes)) {
            return back()->with('info', 'Bạn chưa thay đổi thông tin nào so với hồ sơ hiện tại.');
        }

        $req = ProfileChangeRequest::create([
            'employee_id' => $employee->id,
            'requested_changes' => $changes,
            'reason' => $reason,
            'status' => 'pending',
        ]);

        AuditLog::record(
            'CREATE',
            'ProfileChange',
            "Nhân viên {$employee->full_name} đã gửi yêu cầu thay đổi " . count($changes) . " mục thông tin cá nhân.",
            $req->id,
            null,
            $changes
        );

        return redirect()->route('profile.show')->with('success', 'Yêu cầu thay đổi thông tin đã được gửi tới phòng Nhân sự (HR) để phê duyệt!');
    }

    /**
     * HR Phê duyệt yêu cầu thay đổi hồ sơ
     */
    public function approve(Request $request, $id)
    {
        $changeReq = ProfileChangeRequest::findOrFail($id);

        if (!$changeReq->isPending()) {
            return back()->with('error', 'Yêu cầu này đã được xử lý trước đó.');
        }

        $employee = $changeReq->employee;
        $changes = $changeReq->requested_changes;
        $updates = [];

        foreach ($changes as $field => $val) {
            $updates[$field] = $val['new'];
        }

        $employee->update($updates);

        $changeReq->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'review_note' => $request->input('review_note', 'Đã phê duyệt và cập nhật vào hồ sơ chính thức.'),
            'reviewed_at' => Carbon::now(),
        ]);

        AuditLog::record(
            'APPROVE',
            'ProfileChange',
            "Quản lý " . Auth::user()->name . " đã phê duyệt yêu cầu thay đổi thông tin của nhân viên {$employee->full_name}.",
            $changeReq->id,
            null,
            $updates
        );

        return back()->with('success', "Đã phê duyệt và cập nhật hồ sơ cho nhân viên {$employee->full_name}!");
    }

    /**
     * HR Từ chối yêu cầu thay đổi hồ sơ
     */
    public function reject(Request $request, $id)
    {
        $changeReq = ProfileChangeRequest::findOrFail($id);

        if (!$changeReq->isPending()) {
            return back()->with('error', 'Yêu cầu này đã được xử lý trước đó.');
        }

        $request->validate([
            'review_note' => 'required|string|max:500',
        ]);

        $changeReq->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'review_note' => $request->input('review_note'),
            'reviewed_at' => Carbon::now(),
        ]);

        AuditLog::record(
            'REJECT',
            'ProfileChange',
            "Quản lý " . Auth::user()->name . " đã từ chối yêu cầu thay đổi thông tin của nhân viên {$changeReq->employee->full_name}. Lý do: " . $request->input('review_note'),
            $changeReq->id
        );

        return back()->with('success', 'Đã từ chối yêu cầu thay đổi thông tin.');
    }
}
