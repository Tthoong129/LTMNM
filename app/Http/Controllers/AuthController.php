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

        $demoUsers = User::with('employee.department', 'employee.position')
            ->whereIn('email', [
                'admin@company.com',
                'admin@hrpro.com',
                'dat.vu@company.com',
                'nv.thong@hrpro.com',
                'an.nguyen@company.com',
            ])
            ->get();

        return view('auth.login', compact('demoUsers'));
    }

    public function login(Request $request)
    {
        $input = $request->input('email');
        $password = $request->input('password');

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
            $user = Auth::user();
            if (!$user->is_active || $user->employee?->isResigned()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Tài khoản đã bị khóa hoặc nhân sự đã thôi việc, không thể đăng nhập.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            $request->session()->forget('workspace_mode');

            $user->update(['last_login_at' => Carbon::now()]);

            $roleName = $user->role_display_name;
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

        return redirect()->route('login')->with('info', 'Bạn đã đăng xuất khỏi hệ thống.');
    }

    public function switchUser($id)
    {
        $targetUser = User::with('employee')->findOrFail($id);
        if (!$targetUser->is_active || $targetUser->employee?->isResigned()) {
            return back()->with('error', 'Không thể chuyển sang tài khoản đã khóa hoặc đã thôi việc.');
        }
        Auth::login($targetUser);
        session()->regenerate();
        session()->forget('workspace_mode');

        $roleName = $targetUser->role_display_name;
        return redirect()->route('dashboard')->with('success', "Đã chuyển sang tài khoản: {$targetUser->name} ({$roleName}).");
    }

    public function switchWorkspace(Request $request, string $mode)
    {
        $user = Auth::user();

        if (!$user->canManageTeam()) {
            return redirect()->route('dashboard');
        }

        if ($mode === 'personal' && !$user->employee) {
            return redirect()->route('dashboard')->with('warning', 'Tài khoản quản trị này chưa được liên kết hồ sơ nhân sự cá nhân.');
        }

        $request->session()->put('workspace_mode', $mode);

        $label = $mode === 'personal' ? 'Không gian Cá nhân (Nhân viên)' : ($user->isHr() ? 'Không gian Quản trị (HR/Admin)' : 'Không gian Quản lý phòng ban');
        return redirect()->route('dashboard')->with('success', "Đã chuyển sang {$label}.");
    }
}
