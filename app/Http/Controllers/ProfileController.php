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

        return view('profile.show', compact('user', 'employee'));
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

        return view('profile.edit', compact('user', 'employee'));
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
     * Cập nhật thông tin hồ sơ cá nhân trực tiếp (Self-Service Direct Update)
     * Người dùng tự cập nhật số điện thoại, quê quán, nơi ở, tài khoản ngân hàng và liên hệ khẩn cấp
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết hồ sơ nhân sự.');
        }

        $request->validate([
            'phone' => 'nullable|string|max:20',
            'hometown' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relation' => 'nullable|string|max:50',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'avatar' => 'nullable|string|max:500',
        ], [
            'avatar_file.image' => 'File tải lên phải là hình ảnh hợp lệ.',
            'avatar_file.max' => 'Dung lượng ảnh đại diện không quá 2MB.',
        ]);

        // Cập nhật avatar nếu có gửi kèm file hoặc URL
        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $uploadDir = public_path('uploads/avatars');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $fileName);
            $avatarPath = 'uploads/avatars/' . $fileName;
            $employee->avatar = $avatarPath;
            $user->avatar = $avatarPath;
            $user->save();
        } elseif ($request->filled('avatar')) {
            $employee->avatar = $request->avatar;
            $user->avatar = $request->avatar;
            $user->save();
        }

        $employee->phone = $request->input('phone');
        $employee->hometown = $request->input('hometown');
        $employee->address = $request->input('address');
        $employee->bank_name = $request->input('bank_name');
        $employee->bank_account_number = $request->input('bank_account_number');
        $employee->emergency_contact_name = $request->input('emergency_contact_name');
        $employee->emergency_contact_phone = $request->input('emergency_contact_phone');
        $employee->emergency_contact_relation = $request->input('emergency_contact_relation');
        $employee->save();

        AuditLog::record(
            'UPDATE',
            'EmployeeProfile',
            "Nhân viên {$employee->full_name} ({$employee->employee_code}) đã tự cập nhật thông tin hồ sơ cá nhân thành công.",
            $employee->id,
            null,
            $request->except(['_token', 'avatar_file', 'current_password', 'new_password'])
        );

        return redirect()->route('profile.show')->with('success', 'Thông tin hồ sơ cá nhân của bạn đã được lưu và cập nhật thành công!');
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

