<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HRPro - Hệ Thống Quản Lý Nhân Sự')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --hrm-primary: #5b5ce6;
            --hrm-primary-hover: #494ad4;
            --hrm-primary-soft: #eef0fe;
            --hrm-amber: #f59e0b;
            --hrm-amber-hover: #d98606;
            --hrm-sidebar-from: #5c5de8;
            --hrm-sidebar-to: #4a4bd2;
            --hrm-body-bg: #f3f5fc;
            --hrm-surface: #ffffff;
            --hrm-ink: #14172b;
            --hrm-body-ink: #2e3454;
            --hrm-muted: #5e6685;
            --hrm-divider: #eef0f9;
            --hrm-shadow-card: 0 2px 6px rgba(30, 33, 64, 0.025), 0 14px 34px -14px rgba(79, 70, 229, 0.11);
            --hrm-shadow-soft: 0 2px 8px rgba(30, 33, 64, 0.03), 0 8px 20px -10px rgba(79, 70, 229, 0.09);
            --hrm-shadow-hover: 0 16px 36px -12px rgba(79, 70, 229, 0.16);
            --hrm-radius: 20px;
            --hrm-transition: all 0.24s cubic-bezier(0.22, 1, 0.36, 1);
            --hrm-font-sans: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --bs-primary: #5b5ce6;
            --bs-primary-rgb: 91, 92, 230;
            --bs-body-font-family: var(--hrm-font-sans);
            --bs-font-sans-serif: var(--hrm-font-sans);
        }

        html,
        body {
            font-family: var(--hrm-font-sans) !important;
            background-color: var(--hrm-body-bg);
            color: var(--hrm-body-ink);
            height: 100vh;
            overflow: hidden;
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.6;
            letter-spacing: 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        button,
        input,
        optgroup,
        select,
        textarea,
        .btn,
        .form-control,
        .form-select,
        .form-label,
        .table,
        .table th,
        .table td,
        .card,
        .card-header,
        .card-title,
        .card-body,
        .modal,
        .modal-title,
        .modal-body,
        .modal-footer,
        .dropdown-menu,
        .dropdown-item,
        .nav,
        .nav-link,
        .nav-item,
        .alert,
        .badge,
        .breadcrumb,
        .breadcrumb-item,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .h1,
        .h2,
        .h3,
        .h4,
        .h5,
        .h6 {
            font-family: var(--hrm-font-sans) !important;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 700;
            color: var(--hrm-ink);
            letter-spacing: -0.02em;
            line-height: 1.3;
        }

        h4 { font-size: 1.28rem; }
        h5 { font-size: 1.08rem; }
        h6 { font-size: 0.94rem; }

        .text-dark { color: var(--hrm-ink) !important; }
        .text-muted, .text-secondary { color: var(--hrm-muted) !important; }

        /* Shell: Full-height indigo sidebar + lavender-mist right canvas */
        .hrm-layout {
            display: flex;
            height: 100vh;
            width: 100%;
            overflow: hidden;
        }

        .hrm-sidebar {
            width: 244px;
            background: linear-gradient(180deg, var(--hrm-sidebar-from) 0%, var(--hrm-sidebar-to) 100%);
            flex-shrink: 0;
            height: 100%;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 1.45rem 1rem 1.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: width 0.25s cubic-bezier(0.22, 1, 0.36, 1), transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), padding 0.25s ease;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.22) transparent;
            position: relative;
            z-index: 1035;
        }

        .hrm-sidebar-toggle {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            cursor: pointer;
            transition: var(--hrm-transition);
            flex-shrink: 0;
        }

        .hrm-sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.24);
        }

        @media (min-width: 992px) {
            body.sidebar-collapsed .hrm-sidebar {
                width: 78px;
                padding: 1.25rem 0.65rem;
            }
            body.sidebar-collapsed .hrm-brand-text,
            body.sidebar-collapsed .hrm-workspace-switch,
            body.sidebar-collapsed .sidebar-section-title,
            body.sidebar-collapsed .hrm-nav-link span,
            body.sidebar-collapsed .hrm-sidebar-badge,
            body.sidebar-collapsed .hrm-sidebar-footer-text {
                display: none !important;
            }
            body.sidebar-collapsed .hrm-sidebar-brand-row {
                flex-direction: column;
                gap: 0.6rem;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            body.sidebar-collapsed .hrm-nav-link {
                justify-content: center;
                padding: 0.65rem 0.5rem;
            }
            body.sidebar-collapsed .hrm-sidebar-footer-card {
                justify-content: center;
                padding: 0.45rem;
            }
        }

        .hrm-sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .hrm-sidebar::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.24);
            border-radius: 999px;
        }

        .hrm-brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            box-shadow: 0 6px 14px -4px rgba(245, 158, 11, 0.55);
        }

        .hrm-workspace-switch {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
            padding: 4px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.13);
            margin-bottom: 1rem;
        }

        .hrm-workspace-tab {
            text-align: center;
            text-decoration: none;
            padding: 0.36rem 0.5rem;
            border-radius: 9px;
            font-size: 0.74rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.8);
            transition: var(--hrm-transition);
        }

        .hrm-workspace-tab:hover {
            color: #ffffff;
        }

        .hrm-workspace-tab.active {
            background: #ffffff;
            color: var(--hrm-primary);
            box-shadow: 0 4px 12px -4px rgba(30, 27, 75, 0.25);
        }

        .sidebar-section-title {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.48);
            font-weight: 700;
            padding: 0.9rem 0.85rem 0.3rem;
        }

        .hrm-nav-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.58rem 0.9rem;
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
            border-radius: 12px;
            font-size: 0.83rem;
            font-weight: 500;
            transition: var(--hrm-transition);
            margin-bottom: 0.2rem;
        }

        .hrm-nav-link i {
            font-size: 0.96rem;
            opacity: 0.82;
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        .hrm-nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.12);
        }

        .hrm-nav-link.active {
            background: #ffffff;
            color: var(--hrm-primary);
            font-weight: 700;
            box-shadow: 0 8px 20px -6px rgba(24, 24, 96, 0.28);
        }

        .hrm-nav-link.active i {
            color: var(--hrm-primary);
            opacity: 1;
        }

        .hrm-sidebar-badge {
            margin-left: auto;
            font-size: 0.68rem;
            padding: 0.15rem 0.48rem;
            border-radius: 999px;
            background: #fbbf24;
            color: #1e2140;
            font-weight: 700;
            line-height: 1.25;
        }

        .hrm-sidebar-footer-card {
            margin-top: 1.25rem;
            padding: 0.85rem;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            backdrop-filter: blur(6px);
        }

        .hrm-content-shell {
            flex: 1;
            min-width: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            background-color: var(--hrm-body-bg);
            overflow: hidden;
        }

        .hrm-topbar {
            background-color: transparent;
            height: 68px;
            flex-shrink: 0;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 1020;
        }

        .hrm-main {
            flex: 1;
            min-width: 0;
            padding: 0.25rem 2rem 2rem;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(91, 92, 230, 0.18) transparent;
        }

        .hrm-main::-webkit-scrollbar {
            width: 6px;
        }

        .hrm-main::-webkit-scrollbar-thumb {
            background-color: rgba(91, 92, 230, 0.18);
            border-radius: 999px;
        }

        @media (max-width: 991.98px) {
            .hrm-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                transform: translateX(-100%);
                box-shadow: 12px 0 36px rgba(30, 33, 64, 0.25);
            }

            .hrm-sidebar.show-mobile {
                transform: translateX(0);
            }

            .hrm-topbar {
                padding: 0 1.1rem;
                height: 60px;
            }

            .hrm-main {
                padding: 0.25rem 1.1rem 1.5rem;
            }
        }

        @keyframes hrmFadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: none; }
        }

        .hrm-main > *:not(.modal) {
            animation: hrmFadeIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @media (prefers-reduced-motion: reduce) {
            .hrm-main > *:not(.modal) { animation: none !important; }
            * { transition-duration: 0.01ms !important; }
        }

        .tabular-nums { font-variant-numeric: tabular-nums; }

        /* Signature Hero Banner with seamless editorial illustration */
        .hrm-hero-banner {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            background: linear-gradient(115deg, #5658e4 0%, #5e61eb 52%, #5d60e8 100%);
            color: #ffffff;
            padding: 1.65rem 2rem;
            box-shadow: 0 18px 40px -14px rgba(91, 92, 230, 0.45);
        }

        .hrm-hero-banner::before {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            left: -70px;
            bottom: -120px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.14) 0%, transparent 70%);
            pointer-events: none;
        }

        .hrm-hero-banner > * {
            position: relative;
            z-index: 1;
        }

        .hrm-hero-art {
            width: 100%;
            max-width: 280px;
            height: 168px;
            object-fit: cover;
            object-position: center;
            border-radius: 18px;
            -webkit-mask-image: radial-gradient(ellipse 84% 84% at 50% 50%, #000 66%, transparent 100%);
            mask-image: radial-gradient(ellipse 84% 84% at 50% 50%, #000 66%, transparent 100%);
            display: block;
            margin-left: auto;
        }

        /* Borderless tactile elevated cards */
        .card {
            border: none !important;
            border-radius: var(--hrm-radius) !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.9), var(--hrm-shadow-card) !important;
            background: linear-gradient(180deg, #ffffff 0%, #fdfdff 100%);
            transition: var(--hrm-transition);
        }

        .card-header {
            background-color: transparent !important;
            border-bottom: 1px solid rgba(91, 92, 230, 0.07) !important;
            padding: 1.1rem 1.4rem;
            font-weight: 700;
            font-size: 0.94rem;
            color: var(--hrm-ink);
        }

        .card-body {
            padding: 1.3rem 1.4rem;
        }

        .card-footer {
            background-color: transparent !important;
            border-top: 1px solid rgba(91, 92, 230, 0.07) !important;
        }

        /* Soften legacy Bootstrap borders & nested gray blocks globally */
        .hrm-main .border,
        .hrm-main .border-top,
        .hrm-main .border-bottom {
            border-color: rgba(91, 92, 230, 0.085) !important;
        }

        .hrm-main .bg-light.border,
        .hrm-main .bg-light.rounded,
        .hrm-main .bg-light.rounded-3 {
            background-color: #f6f7fe !important;
            border-color: transparent !important;
            border-radius: 14px !important;
        }

        /* Tactile elevated metrics deck with soft gradient fades (no hard gray lines) */
        .hrm-metrics-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            background: linear-gradient(180deg, #ffffff 0%, #fbfcff 100%);
            border: none;
            border-radius: 22px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 1), var(--hrm-shadow-card);
            overflow: hidden;
        }

        .hrm-metric-item {
            position: relative;
            padding: 1.25rem 1.45rem;
            text-decoration: none;
            color: inherit;
            display: block;
            transition: var(--hrm-transition);
        }

        .hrm-metric-item + .hrm-metric-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 18%;
            bottom: 18%;
            width: 1px;
            background: linear-gradient(180deg, transparent, rgba(91, 92, 230, 0.14), transparent);
        }

        a.hrm-metric-item:hover {
            background-color: #f7f8ff;
        }

        @media (max-width: 767.98px) {
            .hrm-metrics-bar { grid-template-columns: repeat(2, 1fr); }
            .hrm-metric-item:nth-child(odd)::before { display: none; }
            .hrm-metric-item:nth-child(n+3) { border-top: 1px solid rgba(91, 92, 230, 0.08); }
        }

        .stat-card {
            border-radius: var(--hrm-radius);
            border: none;
            box-shadow: var(--hrm-shadow-card);
            padding: 1.15rem 1.3rem;
            background: #ffffff;
            transition: var(--hrm-transition);
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--hrm-shadow-hover);
        }

        /* Floating-row table style (TwitHR signature airy list) */
        .hrm-float-table {
            border-collapse: separate !important;
            border-spacing: 0 10px !important;
            margin-bottom: 0;
        }

        .hrm-float-table thead th {
            border: none !important;
            background: transparent !important;
            color: var(--hrm-muted);
            font-size: 0.74rem;
            font-weight: 600;
            padding: 0 1rem 0.25rem;
            white-space: nowrap;
        }

        .hrm-float-table tbody tr {
            background: #ffffff;
            box-shadow: var(--hrm-shadow-soft);
            transition: var(--hrm-transition);
        }

        .hrm-float-table tbody tr:hover {
            transform: translateY(-1px);
            box-shadow: var(--hrm-shadow-hover);
        }

        .hrm-float-table tbody td {
            border: none !important;
            padding: 0.85rem 1rem;
            vertical-align: middle;
            background: #ffffff;
        }

        .hrm-float-table tbody td:first-child {
            border-top-left-radius: 14px;
            border-bottom-left-radius: 14px;
        }

        .hrm-float-table tbody td:last-child {
            border-top-right-radius: 14px;
            border-bottom-right-radius: 14px;
        }

        /* Standard smooth data tables */
        .table-custom th {
            background-color: #fafbff;
            color: var(--hrm-muted);
            font-size: 0.71rem;
            text-transform: uppercase;
            letter-spacing: 0.045em;
            font-weight: 600;
            border-bottom: 1px solid var(--hrm-divider);
            padding: 0.82rem 1.05rem;
            white-space: nowrap;
        }

        .table-custom td {
            padding: 0.85rem 1.05rem;
            vertical-align: middle;
            font-size: 0.84rem;
            color: var(--hrm-ink);
            border-bottom: 1px solid #f4f5fb;
            transition: background-color 0.15s ease;
        }

        .table-custom tbody tr:last-child td { border-bottom: none; }
        .table-custom tr:hover td { background-color: #fafaff; }

        /* Mini Calendar Widget */
        .hrm-mini-cal {
            width: 100%;
            text-align: center;
            border-collapse: separate;
            border-spacing: 2px 4px;
        }

        .hrm-mini-cal th {
            font-size: 0.68rem;
            font-weight: 700;
            color: var(--hrm-muted);
            padding-bottom: 0.45rem;
            text-transform: uppercase;
        }

        .hrm-mini-cal td {
            padding: 0.15rem;
        }

        .hrm-cal-day {
            width: 30px;
            height: 30px;
            margin: 0 auto;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--hrm-ink);
            transition: var(--hrm-transition);
        }

        .hrm-cal-day.muted { color: #c7cbe0; }
        .hrm-cal-day.today {
            background: var(--hrm-primary);
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 4px 12px -2px rgba(91, 92, 230, 0.48);
        }

        .hrm-cal-day.mark-amber {
            background: var(--hrm-amber);
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 4px 10px -2px rgba(245, 158, 11, 0.45);
        }

        .hrm-cal-day.mark-soft {
            background: var(--hrm-primary-soft);
            color: var(--hrm-primary);
            font-weight: 600;
        }

        /* Editorial dot-status labels */
        .hrm-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 999px;
            flex-shrink: 0;
        }

        .hrm-status {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.81rem;
            font-weight: 500;
            color: var(--hrm-ink);
            white-space: nowrap;
        }

        .hrm-status-success .hrm-dot { background-color: #10b981; }
        .hrm-status-warning .hrm-dot { background-color: #f59e0b; }
        .hrm-status-danger .hrm-dot { background-color: #ef4444; }
        .hrm-status-info .hrm-dot { background-color: #38bdf8; }
        .hrm-status-primary .hrm-dot { background-color: var(--hrm-primary); }
        .hrm-status-muted .hrm-dot { background-color: #a1a7c4; }

        /* Soft borderless pastel chips (unified calm palette) */
        .hrm-chip {
            display: inline-block;
            padding: 0.22rem 0.62rem;
            border-radius: 8px;
            font-size: 0.74rem;
            font-weight: 600;
            line-height: 1.3;
        }

        .hrm-chip-indigo { background: #eef0fd; color: #4f50d6; }
        .hrm-chip-coral  { background: #fdf0ee; color: #b94a3e; }
        .hrm-chip-amber  { background: #fcf4e4; color: #a86414; }
        .hrm-chip-mint   { background: #eaf7f0; color: #167a4b; }
        .hrm-chip-sky    { background: #edf4fc; color: #246bb2; }

        /* Calm, cohesive color restraint across management pages */
        .hrm-main .text-primary { color: var(--hrm-primary) !important; }
        .hrm-main .text-success { color: #15803d !important; }
        .hrm-main .text-danger { color: #dc2626 !important; }
        .hrm-main .text-warning { color: #b45309 !important; }
        .hrm-main .bg-primary-subtle { background-color: #eef0fd !important; color: #4f50d6 !important; }
        .hrm-main .bg-success-subtle { background-color: #eaf7f0 !important; color: #167a4b !important; }
        .hrm-main .bg-warning-subtle { background-color: #fcf4e4 !important; color: #a86414 !important; }
        .hrm-main .bg-danger-subtle  { background-color: #fdf0ee !important; color: #b94a3e !important; }
        .hrm-main .bg-info-subtle    { background-color: #edf4fc !important; color: #246bb2 !important; }

        /* Buttons */
        .btn {
            font-size: 0.825rem;
            font-weight: 600;
            border-radius: 11px;
            padding: 0.48rem 1.05rem;
            transition: var(--hrm-transition);
        }

        .btn.btn-sm {
            font-size: 0.79rem;
            padding: 0.36rem 0.82rem;
            border-radius: 9px;
        }

        .btn-pill {
            border-radius: 999px !important;
            padding-left: 1.2rem;
            padding-right: 1.2rem;
        }

        .btn-primary {
            background-color: var(--hrm-primary);
            border-color: var(--hrm-primary);
            color: #ffffff;
            box-shadow: 0 6px 16px -6px rgba(91, 92, 230, 0.5);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--hrm-primary-hover);
            border-color: var(--hrm-primary-hover);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -6px rgba(91, 92, 230, 0.55);
        }

        .btn-amber {
            background-color: var(--hrm-amber);
            border: none;
            color: #ffffff;
            box-shadow: 0 6px 16px -4px rgba(245, 158, 11, 0.5);
        }

        .btn-amber:hover {
            background-color: var(--hrm-amber-hover);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-soft-indigo {
            background-color: var(--hrm-primary-soft);
            border: none;
            color: var(--hrm-primary);
        }

        .btn-soft-indigo:hover {
            background-color: #e1e4fb;
            color: var(--hrm-primary-hover);
        }

        .btn-outline-primary {
            background-color: var(--hrm-primary-soft);
            border-color: transparent;
            color: var(--hrm-primary);
        }

        .btn-outline-primary:hover {
            background-color: var(--hrm-primary);
            border-color: var(--hrm-primary);
            color: #ffffff;
        }

        .btn-outline-secondary {
            background-color: #ffffff;
            border: 1px solid #e6e8f4;
            color: var(--hrm-ink);
        }

        .btn-outline-secondary:hover {
            background-color: var(--hrm-primary-soft);
            border-color: transparent;
            color: var(--hrm-primary);
        }

        /* Soft borderless forms */
        .form-control,
        .form-select {
            font-size: 0.84rem;
            background-color: #f8f9fe;
            border: 1px solid #e7e9f5;
            border-radius: 11px;
            padding: 0.5rem 0.85rem;
            color: var(--hrm-ink);
            transition: var(--hrm-transition);
        }

        .form-control.form-control-sm,
        .form-select.form-select-sm {
            font-size: 0.8125rem;
            padding: 0.38rem 0.75rem;
            border-radius: 9px;
        }

        .form-select { padding-right: 2.2rem; }
        .form-select.form-select-sm { padding-right: 2.1rem; }

        .form-control:focus,
        .form-select:focus {
            background-color: #ffffff;
            border-color: var(--hrm-primary);
            box-shadow: 0 0 0 3px rgba(91, 92, 230, 0.14);
        }

        .form-label {
            font-size: 0.79rem;
            font-weight: 600;
            color: var(--hrm-muted);
            margin-bottom: 0.35rem;
        }

        .avatar-sm { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; }
        .avatar-md { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; }
        .avatar-lg { width: 64px; height: 64px; border-radius: 18px; object-fit: cover; }

        .hrm-quick-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--hrm-primary-soft);
            color: var(--hrm-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: var(--hrm-transition);
        }

        .hrm-quick-circle:hover {
            background: var(--hrm-primary);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .dropdown-menu {
            border-radius: 14px;
            border: none !important;
            box-shadow: 0 16px 38px -10px rgba(30, 33, 64, 0.16) !important;
            padding: 0.45rem !important;
        }

        .dropdown-item {
            border-radius: 9px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .dropdown-item:hover { background-color: var(--hrm-primary-soft); color: var(--hrm-primary); }
        .dropdown-item.active, .dropdown-item:active { background-color: var(--hrm-primary); color: #ffffff; }

        .modal.fade .modal-dialog { transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1); }
        .modal-content {
            border-radius: 18px;
            border: none;
            box-shadow: 0 24px 52px -12px rgba(30, 33, 64, 0.22) !important;
        }

        /* Soft pastel badges, zero harsh borders */
        .badge {
            border-radius: 8px !important;
            border-color: transparent !important;
            font-weight: 600;
            padding: 0.34em 0.65em;
        }

        .table td .badge.bg-light,
        .card-header .badge.bg-light {
            background: var(--hrm-primary-soft) !important;
            color: var(--hrm-primary) !important;
            border: none !important;
        }

        .hrm-alert {
            border: none;
            border-radius: 14px;
            box-shadow: var(--hrm-shadow-soft);
        }

        @media print {
            html, body, .hrm-layout, .hrm-content-shell, .hrm-main {
                height: auto !important;
                overflow: visible !important;
            }
            .hrm-topbar, .hrm-sidebar, .no-print, .btn, .breadcrumb { display: none !important; }
            .hrm-main { padding: 0 !important; margin: 0 !important; }
            body { background: #ffffff !important; color: #000000 !important; }
            .card { box-shadow: none !important; }
        }
    </style>
    @yield('styles')
</head>

<body>
    @php
        $authUser = Auth::user();
        $authUser->loadMissing('employee.position', 'employee.department');
        $canManage = $authUser->canManageTeam();
        $isHrUser = $authUser->isHr();
        $hasEmployeeRecord = (bool) $authUser->employee;
        $isPersonalRoute = request()->routeIs('profile.*', 'attendance.my', 'adjustments.my', 'leaves.my', 'payrolls.my*');
        $activeWorkspace = ($canManage && !$isPersonalRoute && (session('workspace_mode', 'management') !== 'personal' || !$hasEmployeeRecord))
            ? 'management'
            : 'personal';
    @endphp

    <div class="hrm-layout">

        <aside class="hrm-sidebar no-print">
            <div>
                <div class="hrm-sidebar-brand-row d-flex align-items-center justify-content-between px-2 mb-4">
                    <a href="{{ route('dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
                        <div class="hrm-brand-mark d-flex align-items-center justify-content-center flex-shrink-0">HR</div>
                        <span class="hrm-brand-text fw-bold text-white fs-5 lh-1" style="letter-spacing: -0.02em;">HRPro</span>
                    </a>
                    <button type="button" id="sidebarCollapseBtn" class="hrm-sidebar-toggle d-none d-lg-inline-flex" title="Thu gọn / Mở rộng menu">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                </div>

                @if($canManage && $hasEmployeeRecord)
                    <div class="hrm-workspace-switch">
                        <a href="{{ route('workspace.switch', 'management') }}"
                            class="hrm-workspace-tab {{ $activeWorkspace === 'management' ? 'active' : '' }}">
                            {{ $isHrUser ? 'Quản trị' : 'Nhóm' }}
                        </a>
                        <a href="{{ route('workspace.switch', 'personal') }}"
                            class="hrm-workspace-tab {{ $activeWorkspace === 'personal' ? 'active' : '' }}">
                            Cá nhân
                        </a>
                    </div>
                @endif

                <nav>
                    <a href="{{ route('dashboard') }}"
                        class="hrm-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid"></i>
                        <span>{{ $activeWorkspace === 'management' ? ($isHrUser ? 'Tổng quan' : 'Tổng quan nhóm') : 'Tổng quan cá nhân' }}</span>
                    </a>

                    @if($activeWorkspace === 'management' && $isHrUser)
                        @php
                            $hrSidebarCounts = \Illuminate\Support\Facades\Cache::remember('hrm_sidebar_hr_counts', 30, function () {
                                return [
                                    'adj' => \App\Models\AttendanceAdjustment::where('status', 'pending')->count(),
                                    'leave' => \App\Models\LeaveRequest::where('status', 'pending')->count(),
                                ];
                            });
                            $pendingAdjCount = $hrSidebarCounts['adj'];
                            $pendingLeaveCount = $hrSidebarCounts['leave'];
                        @endphp

                        <div class="sidebar-section-title">Nhân sự</div>

                        <a href="{{ route('employees.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span>Nhân viên</span>
                        </a>

                        <a href="{{ route('orgchart.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('orgchart.index') ? 'active' : '' }}">
                            <i class="bi bi-diagram-3"></i>
                            <span>Sơ đồ tổ chức</span>
                        </a>

                        <a href="{{ route('contracts.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('contracts.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>Hợp đồng</span>
                        </a>

                        <a href="{{ route('announcements.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}">
                            <i class="bi bi-bell"></i>
                            <span>Thông báo</span>
                        </a>

                        <div class="sidebar-section-title">Chấm công &amp; Phép</div>

                        <a href="{{ route('attendance.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('attendance.index') ? 'active' : '' }}">
                            <i class="bi bi-clock"></i>
                            <span>Chấm công hôm nay</span>
                        </a>

                        <a href="{{ route('attendance.matrix') }}"
                            class="hrm-nav-link {{ request()->routeIs('attendance.matrix') ? 'active' : '' }}">
                            <i class="bi bi-calendar3"></i>
                            <span>Bảng công tháng</span>
                        </a>

                        <a href="{{ route('adjustments.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('adjustments.index') ? 'active' : '' }}">
                            <i class="bi bi-check2-square"></i>
                            <span>Giải trình công</span>
                            @if($pendingAdjCount > 0)
                                <span class="hrm-sidebar-badge tabular-nums">{{ $pendingAdjCount }}</span>
                            @endif
                        </a>

                        <a href="{{ route('leaves.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('leaves.index') ? 'active' : '' }}">
                            <i class="bi bi-calendar-check"></i>
                            <span>Duyệt đơn nghỉ</span>
                            @if($pendingLeaveCount > 0)
                                <span class="hrm-sidebar-badge tabular-nums">{{ $pendingLeaveCount }}</span>
                            @endif
                        </a>

                        <a href="{{ route('calendar.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('calendar.index') ? 'active' : '' }}">
                            <i class="bi bi-calendar-week"></i>
                            <span>Lịch làm việc</span>
                        </a>

                        <div class="sidebar-section-title">Lương &amp; Hệ thống</div>

                        <a href="{{ route('payrolls.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('payrolls.index*') || request()->routeIs('payrolls.show*') ? 'active' : '' }}">
                            <i class="bi bi-wallet2"></i>
                            <span>Bảng lương</span>
                        </a>

                        <a href="{{ route('reports.attendance') }}"
                            class="hrm-nav-link {{ request()->routeIs('reports.attendance*') ? 'active' : '' }}">
                            <i class="bi bi-bar-chart"></i>
                            <span>Báo cáo</span>
                        </a>

                        <a href="{{ route('audit_logs.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('audit_logs.index') ? 'active' : '' }}">
                            <i class="bi bi-shield-check"></i>
                            <span>Nhật ký</span>
                        </a>

                        <a href="{{ route('settings.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <i class="bi bi-sliders"></i>
                            <span>Cấu hình</span>
                        </a>

                    @elseif($activeWorkspace === 'management')
                        @php
                            $mgrSubIds = $authUser->subordinateEmployeeIds();
                            $mgrPendingAdj = \App\Models\AttendanceAdjustment::whereIn('employee_id', $mgrSubIds)->where('status', 'pending')->count();
                            $mgrPendingLeaves = \App\Models\LeaveRequest::whereIn('employee_id', $mgrSubIds)->where('status', 'pending')->count();
                        @endphp

                        <div class="sidebar-section-title">Quản lý nhóm</div>

                        <a href="{{ route('attendance.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('attendance.index') ? 'active' : '' }}">
                            <i class="bi bi-clock"></i>
                            <span>Bảng công hôm nay</span>
                        </a>

                        <a href="{{ route('attendance.matrix') }}"
                            class="hrm-nav-link {{ request()->routeIs('attendance.matrix') ? 'active' : '' }}">
                            <i class="bi bi-calendar3"></i>
                            <span>Bảng công tháng</span>
                        </a>

                        <a href="{{ route('adjustments.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('adjustments.index') ? 'active' : '' }}">
                            <i class="bi bi-check2-square"></i>
                            <span>Giải trình nhóm</span>
                            @if($mgrPendingAdj > 0)
                                <span class="hrm-sidebar-badge tabular-nums">{{ $mgrPendingAdj }}</span>
                            @endif
                        </a>

                        <a href="{{ route('leaves.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('leaves.index') ? 'active' : '' }}">
                            <i class="bi bi-calendar-check"></i>
                            <span>Đơn nghỉ nhóm</span>
                            @if($mgrPendingLeaves > 0)
                                <span class="hrm-sidebar-badge tabular-nums">{{ $mgrPendingLeaves }}</span>
                            @endif
                        </a>

                        <div class="sidebar-section-title">Nội bộ</div>

                        <a href="{{ route('calendar.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('calendar.index') ? 'active' : '' }}">
                            <i class="bi bi-calendar-week"></i>
                            <span>Lịch làm việc</span>
                        </a>

                        <a href="{{ route('orgchart.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('orgchart.index') ? 'active' : '' }}">
                            <i class="bi bi-diagram-3"></i>
                            <span>Sơ đồ tổ chức</span>
                        </a>

                        <a href="{{ route('announcements.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}">
                            <i class="bi bi-bell"></i>
                            <span>Thông báo</span>
                        </a>

                    @else
                        <div class="sidebar-section-title">Công việc</div>

                        <a href="{{ route('attendance.my') }}"
                            class="hrm-nav-link {{ request()->routeIs('attendance.my') ? 'active' : '' }}">
                            <i class="bi bi-clock"></i>
                            <span>Chấm công</span>
                        </a>

                        <a href="{{ route('adjustments.my') }}"
                            class="hrm-nav-link {{ request()->routeIs('adjustments.my') ? 'active' : '' }}">
                            <i class="bi bi-check2-square"></i>
                            <span>Giải trình công</span>
                        </a>

                        <a href="{{ route('calendar.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('calendar.index') ? 'active' : '' }}">
                            <i class="bi bi-calendar-week"></i>
                            <span>Lịch làm việc</span>
                        </a>

                        <a href="{{ route('leaves.my') }}"
                            class="hrm-nav-link {{ request()->routeIs('leaves.my') ? 'active' : '' }}">
                            <i class="bi bi-calendar-plus"></i>
                            <span>Xin nghỉ phép</span>
                        </a>

                        <a href="{{ route('announcements.index') }}"
                            class="hrm-nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}">
                            <i class="bi bi-bell"></i>
                            <span>Thông báo</span>
                        </a>

                        <div class="sidebar-section-title">Cá nhân</div>

                        <a href="{{ route('payrolls.my') }}"
                            class="hrm-nav-link {{ request()->routeIs('payrolls.my*') ? 'active' : '' }}">
                            <i class="bi bi-wallet2"></i>
                            <span>Phiếu lương</span>
                        </a>

                        <a href="{{ route('profile.show') }}"
                            class="hrm-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <i class="bi bi-person"></i>
                            <span>Hồ sơ cá nhân</span>
                        </a>
                    @endif
                </nav>
            </div>

            <div class="hrm-sidebar-footer-card d-flex align-items-center gap-2">
                <img src="{{ $authUser->avatar_url }}" alt="{{ $authUser->name }}"
                    class="avatar-sm flex-shrink-0" style="border: 2px solid rgba(255, 255, 255, 0.35);">
                <div class="overflow-hidden hrm-sidebar-footer-text">
                    <div class="text-truncate fw-semibold" style="font-size: 0.79rem;">{{ $authUser->name }}</div>
                    <div class="text-truncate" style="font-size: 0.7rem; color: rgba(255, 255, 255, 0.7);">
                        {{ $authUser->employee->position->title ?? ($isHrUser ? 'Trưởng phòng Nhân sự' : 'Nhân viên') }}
                    </div>
                </div>
            </div>
        </aside>

        <div class="hrm-content-shell">
            <header class="hrm-topbar no-print">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm btn-outline-secondary d-lg-none px-2" id="mobileSidebarToggle" type="button" title="Menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="d-none d-md-flex align-items-center gap-2 text-muted" style="font-size: 0.8rem;">
                        <span id="humanGreeting" class="fw-semibold text-dark">Xin chào</span>
                        <span>&middot;</span>
                        <span id="headerWeatherText">TP.HCM 31°C</span>
                        <span>&middot;</span>
                        <span id="headerLiveClock" class="font-monospace fw-medium text-dark tabular-nums">--:--:--</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary btn-pill dropdown-toggle d-flex align-items-center gap-2"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.78rem; box-shadow: var(--hrm-shadow-soft);">
                            <span class="d-none d-sm-inline text-muted">Vai trò:</span>
                            <strong class="text-dark">{{ $authUser->role_display_name }}</strong>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end mt-2" style="font-size: 0.8125rem; min-width: 245px;">
                            <li class="px-2 py-1 text-muted text-uppercase fw-semibold" style="font-size: 0.66rem; letter-spacing: 0.06em;">Ban Giám đốc &amp; HR</li>
                            <li>
                                <a class="dropdown-item py-2 px-2 {{ $authUser->id == 1 ? 'active' : '' }}" href="{{ route('switch.user', 1) }}">
                                    <div class="fw-semibold">Nguyễn Hoàng Nam</div>
                                    <div class="small opacity-75" style="font-size: 0.71rem;">Tổng Giám đốc (CEO)</div>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 px-2 {{ $authUser->id == 7 ? 'active' : '' }}" href="{{ route('switch.user', 7) }}">
                                    <div class="fw-semibold">Trần Thị Mai Phương</div>
                                    <div class="small opacity-75" style="font-size: 0.71rem;">Trưởng phòng Nhân sự (HR)</div>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li class="px-2 py-1 text-muted text-uppercase fw-semibold" style="font-size: 0.66rem; letter-spacing: 0.06em;">Quản lý Phòng ban</li>
                            <li>
                                <a class="dropdown-item py-2 px-2 {{ $authUser->id == 4 ? 'active' : '' }}" href="{{ route('switch.user', 4) }}">
                                    <div class="fw-semibold">Vũ Quốc Đạt</div>
                                    <div class="small opacity-75" style="font-size: 0.71rem;">Trưởng phòng Kỹ thuật (IT)</div>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li class="px-2 py-1 text-muted text-uppercase fw-semibold" style="font-size: 0.66rem; letter-spacing: 0.06em;">Nhân viên</li>
                            <li>
                                <a class="dropdown-item py-2 px-2 {{ $authUser->id == 3 ? 'active' : '' }}" href="{{ route('switch.user', 3) }}">
                                    <div class="fw-semibold">Bùi Tấn Thông</div>
                                    <div class="small opacity-75" style="font-size: 0.71rem;">Kỹ sư Trưởng / Lead Developer</div>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 px-2 {{ $authUser->id == 5 ? 'active' : '' }}" href="{{ route('switch.user', 5) }}">
                                    <div class="fw-semibold">Nguyễn Văn An</div>
                                    <div class="small opacity-75" style="font-size: 0.71rem;">Frontend Developer</div>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="dropdown">
                        <button class="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="fw-semibold text-dark d-none d-sm-inline" style="font-size: 0.83rem;">{{ $authUser->name }}</span>
                            <div class="position-relative">
                                <img src="{{ $authUser->avatar_url }}" alt="{{ $authUser->name }}" class="avatar-sm"
                                    style="box-shadow: 0 3px 10px rgba(79, 70, 229, 0.18);">
                                <span class="position-absolute top-0 end-0 rounded-circle border border-2 border-white"
                                    style="width: 10px; height: 10px; background: #f59e0b;"></span>
                            </div>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end mt-2" style="min-width: 210px; font-size: 0.82rem;">
                            <li>
                                <div class="px-2 py-2 border-bottom mb-1">
                                    <div class="fw-semibold text-dark">{{ $authUser->name }}</div>
                                    <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ $authUser->email }}</div>
                                </div>
                            </li>
                            @if($hasEmployeeRecord)
                                <li><a class="dropdown-item py-2 px-2" href="{{ route('profile.show') }}">Hồ sơ cá nhân</a></li>
                                <li><a class="dropdown-item py-2 px-2" href="{{ route('attendance.my') }}">Chấm công của tôi</a></li>
                                <li><a class="dropdown-item py-2 px-2" href="{{ route('adjustments.my') }}">Giải trình giờ công</a></li>
                                <li><a class="dropdown-item py-2 px-2" href="{{ route('payrolls.my') }}">Phiếu lương của tôi</a></li>
                                <li><a class="dropdown-item py-2 px-2" href="{{ route('leaves.my') }}">Đơn xin nghỉ phép</a></li>
                                <li><hr class="dropdown-divider my-1"></li>
                            @endif
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 px-2 text-danger fw-semibold">
                                        Đăng xuất
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="hrm-main">
                @if(session('success'))
                    <div class="alert alert-success hrm-alert alert-dismissible fade show py-2 px-3 mb-3 small" role="alert">
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger hrm-alert alert-dismissible fade show py-2 px-3 mb-3 small" role="alert">
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning hrm-alert alert-dismissible fade show py-2 px-3 mb-3 small" role="alert">
                        <div>{{ session('warning') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger hrm-alert alert-dismissible fade show py-2 px-3 mb-3 small" role="alert">
                        <div class="fw-semibold mb-1">Vui lòng kiểm tra lại thông tin:</div>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Đảm bảo mọi Bootstrap modal nằm trực tiếp dưới <body> để không bị kẹt dưới .modal-backdrop
        document.addEventListener('show.bs.modal', function (e) {
            if (e.target && e.target.parentElement !== document.body) {
                document.body.appendChild(e.target);
            }
        });
    </script>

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

        fetch('https://api.open-meteo.com/v1/forecast?latitude=10.8231&longitude=106.6297&current_weather=true')
            .then(res => res.json())
            .then(data => {
                if (data && data.current_weather) {
                    const temp = Math.round(data.current_weather.temperature);
                    const txtEl = document.getElementById('headerWeatherText');
                    if (txtEl) txtEl.textContent = `TP.HCM ${temp}°C`;
                }
            })
            .catch(() => { });

        const mobileToggle = document.getElementById('mobileSidebarToggle');
        const sidebarEl = document.querySelector('.hrm-sidebar');
        if (mobileToggle && sidebarEl) {
            mobileToggle.addEventListener('click', function (e) {
                e.stopPropagation();
                sidebarEl.classList.toggle('show-mobile');
            });

            document.addEventListener('click', function (e) {
                if (sidebarEl.classList.contains('show-mobile') && !sidebarEl.contains(e.target) && e.target !== mobileToggle) {
                    sidebarEl.classList.remove('show-mobile');
                }
            });
        }

        // Desktop sidebar collapse toggle (persisted in localStorage)
        const collapseBtn = document.getElementById('sidebarCollapseBtn');
        function applySidebarCollapsed(collapsed) {
            document.body.classList.toggle('sidebar-collapsed', collapsed);
            if (collapseBtn) {
                const icon = collapseBtn.querySelector('i');
                if (icon) {
                    icon.className = collapsed ? 'bi bi-chevron-right' : 'bi bi-chevron-left';
                }
            }
        }
        if (localStorage.getItem('hrm_sidebar_collapsed') === '1') {
            applySidebarCollapsed(true);
        }
        if (collapseBtn) {
            collapseBtn.addEventListener('click', function () {
                const next = !document.body.classList.contains('sidebar-collapsed');
                applySidebarCollapsed(next);
                localStorage.setItem('hrm_sidebar_collapsed', next ? '1' : '0');
            });
        }
        document.querySelectorAll('.hrm-sidebar .hrm-nav-link').forEach(function (link) {
            const label = link.querySelector('span');
            if (label && !link.getAttribute('title')) {
                link.setAttribute('title', label.textContent.trim());
            }
        });

        function formatViCurrency(raw) {
            const digits = String(raw || '').replace(/[^\d]/g, '');
            if (!digits) return '';
            return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        document.querySelectorAll('[data-currency-input]').forEach(function (el) {
            if (el.value) {
                el.value = formatViCurrency(el.value);
            }
            el.addEventListener('input', function () {
                const start = el.selectionStart || 0;
                const prevLen = el.value.length;
                el.value = formatViCurrency(el.value);
                const diff = el.value.length - prevLen;
                if (typeof el.setSelectionRange === 'function') {
                    const nextPos = Math.max(0, start + diff);
                    el.setSelectionRange(nextPos, nextPos);
                }
            });
        });
    </script>

    <datalist id="vn-provinces-list">
        @foreach(\App\Support\HrmValidation::vietnamProvinces() as $provinceName)
            <option value="{{ $provinceName }}"></option>
        @endforeach
    </datalist>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @yield('scripts')
</body>

</html>
