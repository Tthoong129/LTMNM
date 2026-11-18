<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Employee;
use App\Models\ProfileChangeRequest;
use App\Models\AuditLog;

class ProfileController extends Controller
{
    /**
     * Xem thông tin hồ sơ của bản thân (My Profile)
     */
    public function show()
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết hồ sơ nhân sự.');
        }

        $pendingRequest = ProfileChangeRequest::where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->first();

        $recentRequests = ProfileChangeRequest::where('employee_id', $employee->id)
            ->with('reviewer')
            ->latest()
            ->take(5)
            ->get();

        return view('profile.show', compact('user', 'employee', 'pendingRequest', 'recentRequests'));
    }

    /**
     * Form chỉnh sửa thông tin hồ sơ cá nhân
     */
    public function edit()
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết hồ sơ nhân sự.');
        }

        $pendingRequest = ProfileChangeRequest::where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->first();

        return view('profile.edit', compact('user', 'employee', 'pendingRequest'));
    }

    /**
     * Cập nhật ảnh đại diện cá nhân trực tiếp (Self-Service Instant Avatar)
     */
    public function updateAvatar(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết hồ sơ nhân sự.');
        }

        $request->validate([
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'avatar' => 'nullable|string|max:500',
        ], [
            'avatar_file.image' => 'File tải lên phải là hình ảnh hợp lệ.',
            'avatar_file.max' => 'Dung lượng ảnh đại diện không quá 2MB.',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $uploadDir = public_path('uploads/avatars');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $avatarPath = 'uploads/avatars/' . $fileName;
        } elseif ($request->filled('avatar')) {
            $avatarPath = $request->avatar;
        }

        if ($avatarPath) {
            $employee->update(['avatar' => $avatarPath]);
            $user->update(['avatar' => $avatarPath]);
            return back()->with('success', 'Ảnh đại diện của bạn đã được cập nhật thành công!');
        }

        return back()->with('info', 'Vui lòng chọn file ảnh mới hoặc nhập đường dẫn ảnh.');
    }

    /**
     * Cập nhật hồ sơ cá nhân (Chuyển sang quy trình gửi yêu cầu HR duyệt)
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết hồ sơ nhân sự.');
        }

        // Cập nhật avatar nếu có gửi kèm file
        if ($request->hasFile('avatar_file') || $request->filled('avatar')) {
            $this->updateAvatar($request);
        }

        // Nếu có trường thông tin cá nhân thì chuyển qua store của ProfileChangeRequestController
        if ($request->hasAny(['phone', 'address', 'hometown', 'bank_name', 'bank_account_number', 'emergency_contact_name', 'emergency_contact_phone', 'emergency_contact_relation'])) {
            return app(ProfileChangeRequestController::class)->store($request);
        }

        return redirect()->route('profile.show')->with('success', 'Thông tin đã được lưu.');
    }

    /**
     * Thay đổi mật khẩu tài khoản
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'new_password.required' => 'Vui lòng nhập mật khẩu mới.',
            'new_password.min' => 'Mật khẩu mới phải có tối thiểu 6 ký tự.',
            'new_password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác.']);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Đổi mật khẩu tài khoản thành công!');
    }
}

