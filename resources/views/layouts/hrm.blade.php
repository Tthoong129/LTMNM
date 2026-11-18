<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HRPro - Hệ Thống Quản Lý Nhân Sự')</title>

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons 1.11.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Inter Chuẩn Quốc Tế & Tối Ưu Tiếng Việt Tuyệt Đối -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js 4.4 -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --hrm-primary: #2563eb;
            --hrm-primary-hover: #1d4ed8;
            --hrm-sidebar-bg: #0f172a;
            --hrm-sidebar-card: #1e293b;
            --hrm-sidebar-text: #94a3b8;
            --hrm-sidebar-hover: rgba(255, 255, 255, 0.05);
            --hrm-sidebar-active: #2563eb;
            --hrm-card-border: #e2e8f0;
            --hrm-body-bg: #f8fafc;
            --hrm-radius: 12px;
            --hrm-transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            --hrm-font-sans: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            --bs-body-font-family: var(--hrm-font-sans);
            --bs-font-sans-serif: var(--hrm-font-sans);
        }

        html, body {
            font-family: var(--hrm-font-sans) !important;
            background-color: var(--hrm-body-bg);
            color: #0f172a;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            font-size: 0.875rem;
            line-height: 1.55;
            letter-spacing: normal;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        /* Đồng bộ tuyệt đối typography cho toàn bộ UI components */
        button, input, optgroup, select, textarea,
        .btn, .form-control, .form-select, .form-label,
        .table, .table th, .table td,
        .card, .card-header, .card-title, .card-body,
        .modal, .modal-title, .modal-body, .modal-footer,
        .dropdown-menu, .dropdown-item,
        .nav, .nav-link, .nav-item,
        .alert, .badge, .breadcrumb, .breadcrumb-item,
        h1, h2, h3, h4, h5, h6,
        .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: var(--hrm-font-sans) !important;
        }

        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.015em;
            line-height: 1.3;
        }
        h4 { font-size: 1.25rem; }
        h5 { font-size: 1.1rem; }
        h6 { font-size: 0.95rem; }

        /* Top Bar */
        .hrm-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--hrm-card-border);
            height: 56px;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        /* Layout Container */
        .hrm-layout {
            display: flex;
            flex: 1;
        }

        /* Sidebar - Matte Minimalist Dark */
        .hrm-sidebar {
            width: 240px;
            background-color: var(--hrm-sidebar-bg);
            flex-shrink: 0;
            min-height: calc(100vh - 56px);
            padding: 1rem 0.75rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid #1e293b;
            transition: transform 0.2s ease;
        }

        @media (max-width: 991.98px) {
            .hrm-sidebar {
                position: fixed;
                top: 56px;
                left: 0;
                bottom: 0;
                z-index: 1025;
                transform: translateX(-100%);
                box-shadow: 4px 0 20px rgba(0, 0, 0, 0.2);
            }
            .hrm-sidebar.show-mobile {
                transform: translateX(0);
            }
        }

        .sidebar-section-title {
            font-size: 0.6875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 600;
            padding: 0.65rem 0.65rem 0.25rem;
            margin-top: 0.2rem;
        }

        .hrm-nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.45rem 0.65rem;
            color: var(--hrm-sidebar-text);
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.8125rem;
            font-weight: 500;
            transition: var(--hrm-transition);
            margin-bottom: 0.1rem;
        }

        .hrm-nav-link:hover {
            color: #ffffff;
            background-color: var(--hrm-sidebar-hover);
        }

        .hrm-nav-link.active {
            color: #ffffff;
            background-color: var(--hrm-sidebar-active);
            font-weight: 600;
        }

        .hrm-nav-link i {
            font-size: 0.95rem;
            opacity: 0.85;
        }

        /* Main Content */
        .hrm-main {
            flex: 1;
            padding: 1.5rem 1.75rem;
            overflow-x: hidden;
            max-width: 100%;
        }

        @media (max-width: 767.98px) {
            .hrm-main {
                padding: 1rem;
            }
        }

        /* Cards & Clean Surfaces */
        .card {
            border: 1px solid var(--hrm-card-border);
            border-radius: var(--hrm-radius);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
            background-color: #ffffff;
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid var(--hrm-card-border);
            padding: 0.75rem 1rem;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .card-body {
            padding: 1rem;
        }

        /* Stat Card */
        .stat-card {
            border-radius: var(--hrm-radius);
            border: 1px solid var(--hrm-card-border);
            padding: 1rem;
            background: #ffffff;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        /* Table custom styling */
        .table-custom th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            font-weight: 600;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.65rem 0.85rem;
            white-space: nowrap;
        }

        .table-custom td {
            padding: 0.65rem 0.85rem;
            vertical-align: middle;
            font-size: 0.84rem;
            color: #1e293b;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-custom tr:hover td {
            background-color: #f8fafc;
        }

        /* Avatar styling */
        .avatar-sm {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }
        .avatar-md {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        .avatar-lg {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Form elements */
        .form-control, .form-select {
            font-size: 0.84rem;
            border-color: #cbd5e1;
            border-radius: 6px;
            padding: 0.45rem 0.75rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--hrm-primary);
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }
        .form-label {
            font-size: 0.8125rem;
            font-weight: 500;
            color: #334155;
            margin-bottom: 0.35rem;
        }

        .btn {
            font-size: 0.84rem;
            font-weight: 500;
            border-radius: 6px;
            padding: 0.45rem 0.85rem;
        }

        .btn-primary {
            background-color: var(--hrm-primary);
            border-color: var(--hrm-primary);
        }
        .btn-primary:hover {
            background-color: var(--hrm-primary-hover);
            border-color: var(--hrm-primary-hover);
        }

        /* Print styles */
        @media print {
            .hrm-topbar, .hrm-sidebar, .no-print, .btn, .breadcrumb {
                display: none !important;
            }
            .hrm-main {
                padding: 0 !important;
                margin: 0 !important;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Header Topbar -->
    <header class="hrm-topbar d-flex align-items-center justify-content-between px-3 px-lg-4">
        <!-- Logo & Sidebar Toggle -->
        <div class="d-flex align-items-center gap-2 gap-md-3">
            <button class="btn btn-sm btn-light border d-lg-none" id="mobileSidebarToggle" type="button" title="Menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <a href="{{ route('dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
                <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.95rem;">
                    HR
                </div>
                <span class="fw-bold text-dark fs-5 tracking-tight lh-1">HRPro</span>
            </a>
        </div>

        <!-- Right Utilities & User Profile -->
        <div class="d-flex align-items-center gap-3">
            <!-- Simple Clean Greeting & Live Info (Flat, No Plastic Pills) -->
            <div class="d-none d-lg-flex align-items-center gap-2 text-secondary" style="font-size: 0.8125rem;">
                <span id="humanGreeting" class="text-dark fw-medium">Xin chào</span>
                <span class="text-muted">·</span>
                <span id="headerWeatherText">TP.HCM 31°C</span>
                <span class="text-muted">·</span>
                <span id="headerLiveClock" class="font-monospace text-dark">--:--:--</span>
            </div>

            <!-- Role Switcher Dropdown (1-Click Demo) -->
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-1.5" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.8rem;">
                    <i class="bi bi-arrow-left-right"></i>
                    <span class="d-none d-sm-inline text-muted">Vai trò:</span>
                    <strong>{{ Auth::user()->isHr() ? 'HR Manager' : 'Nhân viên' }}</strong>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-1 mt-1" style="font-size: 0.8125rem; min-width: 230px;">
                    <li class="px-2 py-1 text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Tài khoản Quản lý (HR)</li>
                    <li>
                        <a class="dropdown-item py-1.5 px-2 rounded {{ Auth::user()->id == 7 ? 'active' : '' }}" href="{{ route('switch.user', 7) }}">
                            <div class="fw-medium">Trần Thị Mai Phương</div>
                            <div class="small opacity-75" style="font-size: 0.72rem;">Trưởng phòng Nhân sự</div>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-1.5 px-2 rounded {{ Auth::user()->id == 1 ? 'active' : '' }}" href="{{ route('switch.user', 1) }}">
                            <div class="fw-medium">Nguyễn Hoàng Nam</div>
                            <div class="small opacity-75" style="font-size: 0.72rem;">Giám đốc Điều hành</div>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li class="px-2 py-1 text-muted text-uppercase fw-semibold" style="font-size: 0.72rem;">Tài khoản Nhân viên</li>
                    <li>
                        <a class="dropdown-item py-1.5 px-2 rounded {{ Auth::user()->id == 3 ? 'active' : '' }}" href="{{ route('switch.user', 3) }}">
                            <div class="fw-medium">Bùi Tấn Thông <span class="badge bg-success-subtle text-success py-0 px-1" style="font-size: 0.72rem;">MSSV</span></div>
                            <div class="small opacity-75" style="font-size: 0.72rem;">Kỹ sư Phần mềm (HUIT)</div>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-1.5 px-2 rounded {{ Auth::user()->id == 5 ? 'active' : '' }}" href="{{ route('switch.user', 5) }}">
                            <div class="fw-medium">Nguyễn Văn An</div>
                            <div class="small opacity-75" style="font-size: 0.72rem;">Frontend Developer</div>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- User Avatar & Dropdown -->
            <div class="dropdown">
                <button class="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="avatar-sm border">
                    <div class="text-start d-none d-md-block">
                        <div class="fw-semibold text-dark lh-1" style="font-size: 0.8125rem;">{{ Auth::user()->name }}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">{{ Auth::user()->isHr() ? 'Quản lý' : 'Nhân sự' }}</div>
                    </div>
                    <i class="bi bi-chevron-down text-muted d-none d-md-inline" style="font-size: 0.7rem;"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-1 mt-1" style="min-width: 190px; font-size: 0.8125rem;">
                    <li>
                        <div class="px-2 py-1.5 border-bottom mb-1">
                            <div class="fw-semibold text-dark">{{ Auth::user()->name }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ Auth::user()->email }}</div>
                        </div>
                    </li>
                    <li><a class="dropdown-item py-1.5 px-2 rounded" href="{{ route('profile.show') }}"><i class="bi bi-person me-2 text-primary"></i>Hồ sơ cá nhân</a></li>
                    <li><a class="dropdown-item py-1.5 px-2 rounded" href="{{ route('attendance.my') }}"><i class="bi bi-calendar-check me-2 text-success"></i>Chấm công hôm nay</a></li>
                    <li><a class="dropdown-item py-1.5 px-2 rounded" href="{{ route('payrolls.my') }}"><i class="bi bi-receipt me-2 text-warning"></i>Phiếu lương</a></li>
                    <li><a class="dropdown-item py-1.5 px-2 rounded" href="{{ route('leaves.my') }}"><i class="bi bi-send me-2 text-info"></i>Đơn xin nghỉ</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item py-1.5 px-2 rounded text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Layout: Sidebar + Main Content -->
    <div class="hrm-layout">
        <!-- Sidebar Navigation -->
        <aside class="hrm-sidebar no-print">
            <div>
                <!-- User Profile Card in Sidebar: Đã sửa màu chữ tương phản rõ ràng 100% -->
                <div class="p-2 mb-3 rounded d-flex align-items-center gap-2" style="background-color: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08);">
                    <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="avatar-sm rounded-circle" style="border: 1px solid rgba(255, 255, 255, 0.15);">
                    <div class="overflow-hidden">
                        <div class="text-truncate" style="color: #ffffff; font-weight: 600; font-size: 0.84rem;">
                            {{ Auth::user()->name }}
                        </div>
                        <div class="text-truncate" style="color: #94a3b8; font-size: 0.72rem;">
                            {{ Auth::user()->employee->position->title ?? (Auth::user()->isHr() ? 'Trưởng phòng Nhân sự' : 'Chuyên viên') }}
                        </div>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav>
                    <a href="{{ route('dashboard') }}" class="hrm-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2"></i>
                        <span>Tổng quan</span>
                    </a>

                    @if(Auth::user()->isHr())
                        <!-- NHÓM 1: QUẢN LÝ NHÂN SỰ -->
                        <div class="sidebar-section-title">Nhân sự</div>

                        <a href="{{ route('employees.index') }}" class="hrm-nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span>Danh sách nhân viên</span>
                        </a>

                        <a href="{{ route('orgchart.index') }}" class="hrm-nav-link {{ request()->routeIs('orgchart.index') ? 'active' : '' }}">
                            <i class="bi bi-diagram-3"></i>
                            <span>Sơ đồ tổ chức</span>
                        </a>

                        <a href="{{ route('contracts.index') }}" class="hrm-nav-link {{ request()->routeIs('contracts.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>Hợp đồng lao động</span>
                        </a>

                        <a href="{{ route('profile_requests.index') }}" class="hrm-nav-link {{ request()->routeIs('profile_requests.*') ? 'active' : '' }}">
                            <i class="bi bi-person-lines-fill"></i>
                            <span>Yêu cầu sửa hồ sơ</span>
                            @php
                                $pendingProfileReqCount = \App\Models\ProfileChangeRequest::where('status', 'pending')->count();
                            @endphp
                            @if($pendingProfileReqCount > 0)
                                <span class="badge bg-warning text-dark ms-auto" style="font-size: 0.72rem;">{{ $pendingProfileReqCount }}</span>
                            @endif
                        </a>

                        <!-- NHÓM 2: CHẤM CÔNG & NGHỈ PHÉP -->
                        <div class="sidebar-section-title">Chấm công & Phép</div>

                        <a href="{{ route('attendance.index') }}" class="hrm-nav-link {{ request()->routeIs('attendance.index') ? 'active' : '' }}">
                            <i class="bi bi-clock"></i>
                            <span>Bảng công hôm nay</span>
                        </a>

                        <a href="{{ route('attendance.matrix') }}" class="hrm-nav-link {{ request()->routeIs('attendance.matrix') ? 'active' : '' }}">
                            <i class="bi bi-calendar3"></i>
                            <span>Bảng công tháng</span>
                        </a>

                        <a href="{{ route('adjustments.index') }}" class="hrm-nav-link {{ request()->routeIs('adjustments.index') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>Duyệt giải trình công</span>
                            @php
                                $pendingAdjCount = \App\Models\AttendanceAdjustment::where('status', 'pending')->count();
                            @endphp
                            @if($pendingAdjCount > 0)
                                <span class="badge bg-danger ms-auto" style="font-size: 0.72rem;">{{ $pendingAdjCount }}</span>
                            @endif
                        </a>

                        <a href="{{ route('leaves.index') }}" class="hrm-nav-link {{ request()->routeIs('leaves.index') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-check"></i>
                            <span>Duyệt đơn nghỉ</span>
                            @php
                                $pendingLeaveCount = \App\Models\LeaveRequest::where('status', 'pending')->count();
                            @endphp
                            @if($pendingLeaveCount > 0)
                                <span class="badge bg-danger ms-auto" style="font-size: 0.72rem;">{{ $pendingLeaveCount }}</span>
                            @endif
                        </a>

                        <a href="{{ route('calendar.index') }}" class="hrm-nav-link {{ request()->routeIs('calendar.index') ? 'active' : '' }}">
                            <i class="bi bi-calendar-week"></i>
                            <span>Lịch làm việc & Phép</span>
                        </a>

                        <!-- NHÓM 3: TIỀN LƯƠNG & BÁO CÁO -->
                        <div class="sidebar-section-title">Lương & Báo cáo</div>

                        <a href="{{ route('payrolls.index') }}" class="hrm-nav-link {{ request()->routeIs('payrolls.index*') || request()->routeIs('payrolls.show*') ? 'active' : '' }}">
                            <i class="bi bi-cash-stack"></i>
                            <span>Bảng lương công ty</span>
                        </a>

                        <a href="{{ route('reports.attendance') }}" class="hrm-nav-link {{ request()->routeIs('reports.attendance*') ? 'active' : '' }}">
                            <i class="bi bi-bar-chart"></i>
                            <span>Báo cáo thống kê</span>
                        </a>

                        <a href="{{ route('audit_logs.index') }}" class="hrm-nav-link {{ request()->routeIs('audit_logs.index') ? 'active' : '' }}">
                            <i class="bi bi-shield-check"></i>
                            <span>Nhật ký hệ thống</span>
                        </a>

                    @else
                        <!-- DÀNH CHO NHÂN VIÊN: CỰC KỲ GỌN GÀNG -->
                        <div class="sidebar-section-title">Không gian làm việc</div>

                        <a href="{{ route('attendance.my') }}" class="hrm-nav-link {{ request()->routeIs('attendance.my') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>Chấm công của tôi</span>
                        </a>

                        <a href="{{ route('adjustments.my') }}" class="hrm-nav-link {{ request()->routeIs('adjustments.my') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>Giải trình giờ công</span>
                        </a>

                        <a href="{{ route('calendar.index') }}" class="hrm-nav-link {{ request()->routeIs('calendar.index') ? 'active' : '' }}">
                            <i class="bi bi-calendar-week"></i>
                            <span>Lịch làm việc & Phép</span>
                        </a>

                        <a href="{{ route('leaves.my') }}" class="hrm-nav-link {{ request()->routeIs('leaves.my') ? 'active' : '' }}">
                            <i class="bi bi-send"></i>
                            <span>Đơn xin nghỉ phép</span>
                        </a>

                        <div class="sidebar-section-title">Cá nhân</div>

                        <a href="{{ route('payrolls.my') }}" class="hrm-nav-link {{ request()->routeIs('payrolls.my*') ? 'active' : '' }}">
                            <i class="bi bi-receipt"></i>
                            <span>Phiếu lương của tôi</span>
                        </a>

                        <a href="{{ route('profile.show') }}" class="hrm-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <i class="bi bi-person"></i>
                            <span>Hồ sơ cá nhân</span>
                        </a>
                    @endif
                </nav>
            </div>

            <!-- Footer Sidebar Note -->
            <div class="pt-2 border-top border-secondary border-opacity-10 text-center" style="font-size: 0.72rem; color: #64748b;">
                HRPro Enterprise &bull; 2026
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="hrm-main">
            <!-- Flash Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 py-2 px-3 mb-3 small" role="alert">
                    <i class="bi bi-check-circle"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 py-2 px-3 mb-3 small" role="alert">
                    <i class="bi bi-exclamation-triangle"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 py-2 px-3 mb-3 small" role="alert">
                    <i class="bi bi-info-circle"></i>
                    <div>{{ session('warning') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3 small" role="alert">
                    <div class="fw-semibold mb-1">Vui lòng kiểm tra lại thông tin:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Dynamic View Content -->
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Realtime Live Clock & Greeting Script -->
    <script>
        function updateLiveClock() {
            const clockEl = document.getElementById('headerLiveClock');
            const greetingEl = document.getElementById('humanGreeting');
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');

            if (clockEl) {
                clockEl.textContent = `${hours}:${minutes}:${seconds}`;
            }

            if (greetingEl) {
                const h = now.getHours();
                if (h >= 5 && h < 12) {
                    greetingEl.textContent = 'Chào buổi sáng';
                } else if (h >= 12 && h < 18) {
                    greetingEl.textContent = 'Chào buổi chiều';
                } else {
                    greetingEl.textContent = 'Chào buổi tối';
                }
            }
        }
        setInterval(updateLiveClock, 1000);
        updateLiveClock();

        // Weather API (TP. Hồ Chí Minh)
        fetch('https://api.open-meteo.com/v1/forecast?latitude=10.8231&longitude=106.6297&current_weather=true')
            .then(res => res.json())
            .then(data => {
                if (data && data.current_weather) {
                    const temp = Math.round(data.current_weather.temperature);
                    const txtEl = document.getElementById('headerWeatherText');
                    if (txtEl) txtEl.textContent = `TP.HCM ${temp}°C`;
                }
            })
            .catch(() => {});

        // Mobile Sidebar Toggle
        const mobileToggle = document.getElementById('mobileSidebarToggle');
        const sidebarEl = document.querySelector('.hrm-sidebar');
        if (mobileToggle && sidebarEl) {
            mobileToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebarEl.classList.toggle('show-mobile');
            });

            document.addEventListener('click', function(e) {
                if (sidebarEl.classList.contains('show-mobile') && !sidebarEl.contains(e.target) && e.target !== mobileToggle) {
                    sidebarEl.classList.remove('show-mobile');
                }
            });
        }
    </script>

    <!-- SweetAlert2 for Professional Corporate Dialogs -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @yield('scripts')
</body>
</html>
