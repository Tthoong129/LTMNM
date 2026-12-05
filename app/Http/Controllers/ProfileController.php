<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Employee;
use App\Models\AuditLog;
use App\Support\HrmValidation;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết hồ sơ nhân sự.');
        }

        return view('profile.show', compact('user', 'employee'));
    }

    public function edit()
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết hồ sơ nhân sự.');
        }

        return view('profile.edit', compact('user', 'employee'));
    }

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

    public function update(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('dashboard')->with('error', 'Tài khoản chưa được liên kết hồ sơ nhân sự.');
        }

        $request->merge([
            'phone' => HrmValidation::normalizeDigits($request->input('phone')),
            'id_card' => HrmValidation::normalizeDigits($request->input('id_card')),
            'bank_account_number' => HrmValidation::normalizeDigits($request->input('bank_account_number')),
            'emergency_contact_name' => HrmValidation::normalizeSpaces($request->input('emergency_contact_name')),
            'emergency_contact_phone' => HrmValidation::normalizeDigits($request->input('emergency_contact_phone')),
        ]);

        $request->validate([
            'phone' => ['nullable', 'string', 'max:20', 'regex:' . HrmValidation::VN_PHONE_REGEX],
            'id_card' => ['nullable', 'string', 'max:30', 'regex:' . HrmValidation::ID_CARD_REGEX, "unique:employees,id_card,{$employee->id}"],
            'hometown' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => ['nullable', 'string', 'max:50', 'regex:' . HrmValidation::BANK_ACCOUNT_REGEX],
            'emergency_contact_name' => ['nullable', 'string', 'min:2', 'max:100', 'regex:' . HrmValidation::PERSON_NAME_REGEX],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20', 'regex:' . HrmValidation::VN_PHONE_REGEX],
            'emergency_contact_relation' => 'nullable|string|max:50',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'avatar' => 'nullable|string|max:500',
        ], array_merge(HrmValidation::employeeMessages(), [
            'id_card.max' => 'Số CCCD/CMND không được vượt quá 30 ký tự.',
            'avatar_file.image' => 'File tải lên phải là hình ảnh hợp lệ.',
            'avatar_file.max' => 'Dung lượng ảnh đại diện không quá 2MB.',
        ]));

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
        $employee->id_card = $request->input('id_card');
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

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|different:current_password|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'new_password.required' => 'Vui lòng nhập mật khẩu mới.',
            'new_password.min' => 'Mật khẩu mới phải có tối thiểu 6 ký tự.',
            'new_password.different' => 'Mật khẩu mới không được trùng với mật khẩu hiện tại.',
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
