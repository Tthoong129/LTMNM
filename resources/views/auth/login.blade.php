<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - HRPro</title>

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body, button, input, select, textarea, .form-control, .btn, h1, h2, h3, h4, h5, h6 {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            color: #0f172a;
        }

        .login-card {
            background: #ffffff;
            border-radius: 0.75rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            max-width: 880px;
            width: 100%;
            overflow: hidden;
        }

        .login-sidebar-panel {
            background-color: #1e293b;
            color: #ffffff;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .demo-btn {
            text-align: left;
            transition: all 0.15s ease;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            cursor: pointer;
            width: 100%;
        }

        .demo-btn:hover {
            border-color: #2563eb;
            background-color: #eff6ff;
        }

        .avatar-thumb {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        .form-control {
            font-size: 0.875rem;
            padding: 0.55rem 0.75rem;
            border-color: #cbd5e1;
            border-radius: 0.375rem;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="row g-0">
            <!-- Left Info Panel -->
            <div class="col-lg-5 login-sidebar-panel d-none d-lg-flex">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <div class="bg-primary text-white rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; font-weight: 700; font-size: 1.1rem;">
                            HR
                        </div>
                        <h4 class="mb-0 fw-bold text-white tracking-tight">HRPro</h4>
                    </div>

                    <h5 class="fw-bold mb-2 text-white">Quản lý nhân sự & chấm công</h5>
                    <p class="text-white-50 small mb-4">
                        Hệ thống quản lý thông tin nhân viên, cơ cấu phòng ban, chấm công hàng ngày và xét duyệt nghỉ phép trực tuyến.
                    </p>

                    <div class="d-flex flex-column gap-2 text-white-50 small">
                        <div><i class="bi bi-check2 text-primary me-2"></i>Phân quyền 2 vai trò HR & Nhân viên</div>
                        <div><i class="bi bi-check2 text-primary me-2"></i>Chấm công trực tuyến & bảng ma trận</div>
                        <div><i class="bi bi-check2 text-primary me-2"></i>Duyệt đơn nghỉ & xuất báo cáo CSV</div>
                    </div>
                </div>

                <div class="text-white-50 small">
                    &copy; 2026 HRPro
                </div>
            </div>

            <!-- Right Login Form Panel -->
            <div class="col-lg-7 p-4 p-md-5">
                <div class="mb-4">
                    <h5 class="fw-bold text-dark mb-1">Đăng nhập</h5>
                    <p class="text-muted small mb-0">Nhập email công vụ và mật khẩu để tiếp tục</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger py-2 px-3 small border-0 mb-3">
                        {{ session('error') }}
                    </div>
                @endif
                @if(session('info'))
                    <div class="alert alert-info py-2 px-3 small border-0 mb-3">
                        {{ session('info') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mb-4">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-medium">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', 'hr@company.com') }}" required autofocus
                            class="form-control @error('email') is-invalid @enderror" placeholder="name@company.com">
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label small fw-medium mb-0">Mật khẩu</label>
                            <span class="text-muted small">Mặc định: <code>password123</code></span>
                        </div>
                        <input type="password" id="password" name="password" value="password123" required
                            class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                            <label class="form-check-label text-muted small" for="remember">
                                Ghi nhớ đăng nhập
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-medium">
                        Đăng nhập
                    </button>
                </form>

                <!-- 1-Click Fast Demo Logins -->
                <div class="pt-3 border-top">
                    <div class="text-muted small fw-medium mb-2">Đăng nhập nhanh 1-Click:</div>

                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ route('switch.user', 7) }}" class="demo-btn text-decoration-none d-flex align-items-center gap-2">
                                <img src="{{ asset('uploads/avatars/avatar_7.jpg') }}" class="avatar-thumb" alt="HR">
                                <div class="overflow-hidden">
                                    <div class="fw-semibold text-dark text-truncate small">Mai Phương</div>
                                    <div class="text-primary small" style="font-size: 0.72rem;">Quản lý (HR)</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('switch.user', 3) }}" class="demo-btn text-decoration-none d-flex align-items-center gap-2">
                                <img src="{{ asset('uploads/avatars/avatar_3.jpg') }}" class="avatar-thumb" alt="Dev">
                                <div class="overflow-hidden">
                                    <div class="fw-semibold text-dark text-truncate small">Tấn Thông</div>
                                    <div class="text-success small" style="font-size: 0.72rem;">Lead Dev (HUIT)</div>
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
