<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Lấy danh sách tài khoản demo phổ biến để người dùng trải nghiệm nhanh
        $demoUsers = User::with('employee.department', 'employee.position')
            ->whereIn('email', [
                'hr@company.com',
                'admin@company.com',
                'an.nguyen@company.com',
                'linh.pham@company.com',
                'duc.le@company.com'
            ])
            ->get();

        return view('auth.login', compact('demoUsers'));
    }

    public function login(Request $request)
    {
        $input = $request->input('email');
        $password = $request->input('password');

        // Hỗ trợ đăng nhập linh hoạt bằng: Email, Tên 'admin', hoặc Mã nhân viên (EMP-xxx)
        $email = $input;
        if ($input === 'admin') {
            $email = 'admin@company.com';
        } elseif (str_starts_with(strtoupper($input), 'EMP-')) {
            $emp = \App\Models\Employee::where('employee_code', strtoupper($input))->first();
            if ($emp && $emp->user) {
                $email = $emp->user->email;
            }
        }

        $credentials = [
            'email' => $email,
            'password' => $password,
        ];

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $user->update(['last_login_at' => Carbon::now()]);

            $roleName = $user->isHr() ? 'Quản lý Nhân sự (HR)' : 'Nhân viên';
            return redirect()->intended(route('dashboard'))
                ->with('success', "Chào mừng {$user->name} đăng nhập thành công với vai trò {$roleName}.");
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác hoặc tài khoản đã bị khóa.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Bạn đã đăng xuất khỏi hệ thống an toàn.');
    }

    public function switchUser($id)
    {
        $targetUser = User::findOrFail($id);
        Auth::login($targetUser);
        session()->regenerate();

        $roleName = $targetUser->isHr() ? 'HR Manager' : 'Nhân viên';
        return redirect()->route('dashboard')->with('success', "Đã chuyển sang tài khoản: {$targetUser->name} ({$roleName}).");
    }
}

