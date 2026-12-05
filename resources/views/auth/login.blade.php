<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - HRPro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body, button, input, select, textarea, .form-control, .btn, h1, h2, h3, h4, h5, h6 {
            font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        }

        body {
            background:
                radial-gradient(circle at 15% 20%, rgba(91, 92, 230, 0.14), transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(245, 158, 11, 0.09), transparent 42%),
                #eef0fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            color: #14172b;
            font-size: 0.9rem;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        @keyframes loginFadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .login-card {
            background: #ffffff;
            border: none;
            border-radius: 24px;
            box-shadow: 0 24px 60px -18px rgba(79, 70, 229, 0.16);
            max-width: 880px;
            width: 100%;
            overflow: hidden;
            animation: loginFadeIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .login-sidebar-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(150deg, #5d5ee8 0%, #6f71f5 55%, #4d4ed4 100%);
            color: #ffffff;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .login-sidebar-panel::before {
            content: '';
            position: absolute;
            width: 240px;
            height: 240px;
            right: -80px;
            bottom: -70px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .login-sidebar-panel > * { position: relative; z-index: 1; }

        .login-brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            box-shadow: 0 6px 16px -4px rgba(245, 158, 11, 0.55);
            font-weight: 800;
            font-size: 0.92rem;
            letter-spacing: -0.02em;
        }

        .login-feature-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.83rem;
        }

        .login-feature-dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background-color: #fbbf24;
            flex-shrink: 0;
        }

        .demo-btn {
            text-align: left;
            transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
            border: none;
            background: #f4f5fc;
            padding: 0.65rem 0.9rem;
            border-radius: 14px;
            cursor: pointer;
            width: 100%;
        }

        .demo-btn:hover {
            background-color: #e8ebfb;
            transform: translateY(-1px);
        }

        .avatar-thumb {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }

        .form-control {
            font-size: 0.875rem;
            padding: 0.65rem 0.9rem;
            background-color: #f6f7fd;
            border: 1px solid #e7e9f5;
            border-radius: 12px;
            color: #1e2140;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: #5b5ce6;
            box-shadow: 0 0 0 3px rgba(91, 92, 230, 0.14);
        }

        .btn-primary {
            background-color: #5b5ce6;
            border-color: #5b5ce6;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 8px 20px -6px rgba(91, 92, 230, 0.55);
            transition: all 0.2s ease;
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: #4b4cd6;
            border-color: #4b4cd6;
            transform: translateY(-1px);
        }
    </style>
</head>

<body>

    <div class="login-card">
        <div class="row g-0">

            <div class="col-lg-5 login-sidebar-panel d-none d-lg-flex">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-5">
                        <div class="login-brand-mark text-white d-flex align-items-center justify-content-center">
                            HR
                        </div>
                        <h4 class="mb-0 fw-bold text-white" style="letter-spacing: -0.02em;">HRPro</h4>
                    </div>

                    <h5 class="fw-bold mb-2 text-white">Quản trị nhân sự hiện đại</h5>
                    <p class="small mb-4" style="color: rgba(255, 255, 255, 0.78); line-height: 1.65;">
                        Theo dõi nhân sự, chấm công trực tuyến, xét duyệt nghỉ phép và tổng hợp bảng lương trong một không gian thống nhất.
                    </p>

                    <div class="my-3 text-center">
                        <img src="{{ asset('images/hero-hr-team.jpg') }}" alt="HRPro Team"
                            style="width: 100%; max-width: 280px; border-radius: 16px; -webkit-mask-image: radial-gradient(ellipse 84% 84% at 50% 50%, #000 66%, transparent 100%); mask-image: radial-gradient(ellipse 84% 84% at 50% 50%, #000 66%, transparent 100%);">
                    </div>

                    <div class="d-flex flex-column gap-2 pt-3" style="border-top: 1px solid rgba(255, 255, 255, 0.18);">
                        <div class="login-feature-item"><span class="login-feature-dot"></span><span>Phân quyền Quản trị, Quản lý &amp; Nhân viên</span></div>
                        <div class="login-feature-item"><span class="login-feature-dot"></span><span>Chấm công trực tuyến &amp; bảng công tháng</span></div>
                        <div class="login-feature-item"><span class="login-feature-dot"></span><span>Phê duyệt đơn nghỉ &amp; bảng lương tự động</span></div>
                    </div>
                </div>
                <div class="small" style="color: rgba(255, 255, 255, 0.58); font-size: 0.74rem;">
                    HRPro Workspace &middot; Enterprise HRM
                </div>
            </div>

            <div class="col-lg-7 p-4 p-md-5">
                <div class="mb-4">
                    <h4 class="fw-bold mb-1" style="color: #1e2140;">Đăng nhập</h4>
                    <p class="text-muted small mb-0">Chào mừng bạn quay trở lại không gian làm việc HRPro.</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger py-2 px-3 small border-0 mb-3" style="border-radius: 12px;">
                        {{ session('error') }}
                    </div>
                @endif
                @if(session('info'))
                    <div class="alert alert-info py-2 px-3 small border-0 mb-3" style="border-radius: 12px;">
                        {{ session('info') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mb-4">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-muted">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', 'hr@company.com') }}"
                            required autofocus class="form-control @error('email') is-invalid @enderror"
                            placeholder="name@company.com">
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label small fw-semibold text-muted mb-0">Mật khẩu</label>
                            <span class="text-muted small" style="font-size: 0.74rem;">HR: <code>admin123</code> &middot; NV: <code>password123</code></span>
                        </div>
                        <input type="password" id="password" name="password" value="admin123" required
                            class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                            <label class="form-check-label text-muted small" for="remember">
                                Ghi nhớ đăng nhập
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        Đăng nhập
                    </button>
                </form>

                <div class="pt-3" style="border-top: 1px solid #eef0f9;">
                    <div class="text-muted small mb-2" style="font-size: 0.75rem;">Truy cập nhanh tài khoản mẫu</div>
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ route('switch.user', 7) }}"
                                class="demo-btn text-decoration-none d-flex align-items-center gap-2">
                                <img src="{{ asset('uploads/avatars/avatar_7.jpg') }}" class="avatar-thumb" alt="HR">
                                <div class="overflow-hidden">
                                    <div class="fw-semibold text-dark text-truncate small">Mai Phương</div>
                                    <div style="font-size: 0.72rem; color: #5b5ce6; font-weight: 600;">HR Manager</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('switch.user', 3) }}"
                                class="demo-btn text-decoration-none d-flex align-items-center gap-2">
                                <img src="{{ asset('uploads/avatars/avatar_3.jpg') }}" class="avatar-thumb" alt="Dev">
                                <div class="overflow-hidden">
                                    <div class="fw-semibold text-dark text-truncate small">Tấn Thông</div>
                                    <div style="font-size: 0.72rem; color: #169c5b; font-weight: 600;">Lead Dev</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
