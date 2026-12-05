@extends('layouts.hrm')

@section('title', 'Sơ đồ tổ chức công ty - HRPro')

@section('content')
    <div class="container-fluid px-0">

        <div class="card mb-3 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h4 class="fw-bold text-dark mb-0">Sơ Đồ Cơ Cấu Tổ Chức Doanh Nghiệp</h4>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">

                        <div class="input-group input-group-sm" style="width: 260px;">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i
                                    class="bi bi-search"></i></span>
                            <input type="text" id="orgSearchInput" class="form-control border-start-0 ps-0"
                                placeholder="Tìm tên, chức danh, phòng ban..." onkeyup="filterOrgTree(this.value)">
                            <button class="btn btn-outline-secondary" type="button" onclick="clearOrgSearch()"
                                title="Xóa tìm kiếm"><i class="bi bi-x-lg"></i></button>
                        </div>

                        <div class="btn-group btn-group-sm d-none d-md-inline-flex" role="group">
                            <button type="button" class="btn btn-outline-secondary active"
                                onclick="filterDept('all', this)">Tất cả
                                ({{ $departments->sum('members_count') + 2 }})</button>
                            @foreach($departments as $dept)
                                @if($dept->code === 'BGD') @continue @endif
                                <button type="button" class="btn btn-outline-secondary"
                                    onclick="filterDept('{{ $dept->code }}', this)">
                                    <span class="d-inline-block rounded-circle me-1"
                                        style="width: 8px; height: 8px; background-color: {{ $dept->theme_color }};"></span>
                                    {{ $dept->code }} ({{ $dept->members_count }})
                                </button>
                            @endforeach
                        </div>

                        <button class="btn btn-sm btn-outline-secondary bg-white" onclick="window.print()">
                            In sơ đồ
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <style>

            :root {
                --org-line-dark: #334155;
                --org-line-light: #cbd5e1;
                --org-col-w: 320px;
                --org-col-gap: 36px;
                --org-head-w: 290px;
                --org-sub-w: 252px;
            }

            .org-canvas-viewport {
                position: relative;
                background-color: #f8fafc;
                background-image: radial-gradient(#cbd5e1 1.2px, transparent 1.2px);
                background-size: 22px 22px;
                border-radius: 16px;
                border: 1px solid #e2e8f0;
                padding: 2.5rem 1rem 4rem;
                overflow-x: auto;
                overflow-y: hidden;
                min-height: 760px;
                cursor: grab;
                user-select: none;
                box-shadow: inset 0 2px 6px rgba(15, 23, 42, 0.02);
                text-align: center;
            }

            .org-canvas-viewport:active {
                cursor: grabbing;
            }

            .org-chart-wrapper {
                display: inline-block;
                text-align: left;
                transform-origin: top center;
                transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
                width: 1744px;
                margin: 0 auto;
                padding: 10px 0 40px;
            }

            .org-card {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05), 0 2px 6px -1px rgba(15, 23, 42, 0.03);
                display: flex;
                align-items: center;
                gap: 12px;
                cursor: pointer;
                text-align: left;
                position: relative;
                z-index: 2;
                transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
                background-clip: padding-box;
            }

            .org-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 12px 24px -4px rgba(15, 23, 42, 0.12), 0 4px 10px -2px rgba(15, 23, 42, 0.06);
                border-color: #94a3b8;
            }

            .org-dept-col[data-dept-code="IT"] .org-card:hover {
                border-color: #2563eb;
                box-shadow: 0 8px 20px rgba(37, 99, 235, 0.15);
            }

            .org-dept-col[data-dept-code="HR"] .org-card:hover {
                border-color: #7c3aed;
                box-shadow: 0 8px 20px rgba(124, 58, 237, 0.15);
            }

            .org-dept-col[data-dept-code="KT"] .org-card:hover {
                border-color: #059669;
                box-shadow: 0 8px 20px rgba(5, 150, 105, 0.15);
            }

            .org-dept-col[data-dept-code="KD"] .org-card:hover {
                border-color: #d97706;
                box-shadow: 0 8px 20px rgba(217, 119, 6, 0.15);
            }

            .org-dept-col[data-dept-code="MKT"] .org-card:hover {
                border-color: #e11d48;
                box-shadow: 0 8px 20px rgba(225, 29, 72, 0.15);
            }

            .org-exec-wrapper {
                display: flex;
                flex-direction: column;
                align-items: center;
                position: relative;
                width: 1744px;
            }

            .org-exec-row {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 28px;
                position: relative;
            }

            .org-card.executive {
                width: 320px;
                padding: 12px 18px;
                border-radius: 16px;
                border: 1.5px solid #e2e8f0;
                position: relative;
            }

            .org-card.executive.ceo {
                border-color: #3b82f6;
                box-shadow: 0 8px 24px -4px rgba(59, 130, 246, 0.15), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
            }

            .org-card.executive.ceo::after,
            .org-card.executive.coo::after {
                content: '';
                position: absolute;
                bottom: -16px;
                left: 50%;
                margin-left: -1px;
                width: 2px;
                height: 16px;
                background-color: var(--org-line-dark);
            }

            .org-card.executive .org-avatar {
                width: 48px;
                height: 48px;
                border: 2px solid #ffffff;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
            }

            .org-card.executive .org-name {
                font-size: 0.95rem;
                font-weight: 700;
                color: #0f172a;
            }

            .org-card.executive .org-role {
                font-size: 0.775rem;
                color: #475569;
                font-weight: 500;
            }

            .org-exec-bracket {
                position: relative;
                display: flex;
                flex-direction: column;
                align-items: center;
                width: 100%;
            }

            .org-exec-h-bar {
                width: 348px;
                height: 2px;
                background-color: var(--org-line-dark);
                margin: 16px auto 0;
            }

            .org-exec-trunk {
                width: 2px;
                height: 28px;
                background-color: var(--org-line-dark);
                margin: 0 auto;
            }

            .org-dept-row {
                display: flex;
                justify-content: center;
                gap: var(--org-col-gap);
                position: relative;
                width: 1744px;
            }

            .org-dept-col {
                position: relative;
                width: var(--org-col-w);
                flex: 0 0 var(--org-col-w);
                display: flex;
                flex-direction: column;
                align-items: center;
                transition: opacity 0.2s ease;
            }

            .org-dept-col::before {
                content: '';
                position: absolute;
                top: 0;
                left: calc(-1 * var(--org-col-gap) / 2);
                right: calc(-1 * var(--org-col-gap) / 2);
                height: 2px;
                background-color: var(--org-line-dark);
            }

            .org-dept-col:first-child::before {
                left: 50%;
            }

            .org-dept-col:last-child::before {
                right: 50%;
            }

            .org-dept-tick {
                width: 2px;
                height: 22px;
                background-color: var(--org-line-dark);
                margin: 0 auto;
            }

            .org-dept-pill {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                padding: 5px 18px;
                border-radius: 9999px;
                font-weight: 700;
                font-size: 0.8125rem;
                letter-spacing: 0.02em;
                color: #ffffff;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
                white-space: nowrap;
                margin: 0 auto;
                z-index: 3;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .org-dept-pill:hover {
                transform: scale(1.04);
            }

            .org-pill-stem {
                width: 2px;
                height: 16px;
                background-color: #64748b;
                margin: 0 auto;
            }

            .org-card.head {
                width: var(--org-head-w);
                height: 66px;
                padding: 10px 16px;
                border-radius: 14px;
                border: 1.5px solid #e2e8f0;
            }

            .org-card.head .org-avatar {
                width: 44px;
                height: 44px;
                border: 2px solid #ffffff;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .org-card.head .org-name {
                font-size: 0.925rem;
                font-weight: 700;
                color: #0f172a;
            }

            .org-card.head .org-role {
                font-size: 0.775rem;
                color: #64748b;
                font-weight: 500;
            }

            .org-head-to-sub {
                width: 2px;
                height: 16px;
                background-color: var(--org-line-light);
                align-self: flex-start;
                margin-left: 52px;

            }

            .org-sub-tree {
                position: relative;
                width: 100%;
                display: flex;
                flex-direction: column;
            }

            .org-sub-branch {
                position: relative;
                padding-left: 68px;

                padding-bottom: 11px;

            }

            .org-sub-branch:last-child {
                padding-bottom: 0;
            }

            .org-sub-branch::before {
                content: '';
                position: absolute;
                left: 52px;
                top: 0;
                bottom: -11px;
                width: 2px;
                background-color: var(--org-line-light);
            }

            .org-sub-branch:last-child::before {
                bottom: 50%;
            }

            .org-sub-branch:only-child::before {
                bottom: 50%;
            }

            .org-sub-branch::after {
                content: '';
                position: absolute;
                left: 52px;
                top: 50%;
                width: 16px;
                height: 2px;
                background-color: var(--org-line-light);
                transform: translateY(-50%);
            }

            .org-card.sub {
                width: var(--org-sub-w);
                height: 60px;
                padding: 8px 13px;
                border-radius: 12px;
                border: 1px solid #e2e8f0;
            }

            .org-card.sub .org-avatar {
                width: 36px;
                height: 36px;
                border: 1.5px solid #ffffff;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            }

            .org-card.sub .org-name {
                font-size: 0.85rem;
                font-weight: 600;
                color: #1e293b;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .org-card.sub .org-role {
                font-size: 0.72rem;
                color: #64748b;
                font-weight: 400;
                line-height: 1.25;
                margin-top: 1px;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .org-avatar {
                border-radius: 50%;
                object-fit: cover;
                flex-shrink: 0;
            }

            .org-zoom-controls {
                position: absolute;
                bottom: 24px;
                right: 24px;
                display: flex;
                flex-direction: column;
                gap: 6px;
                z-index: 20;
                background: #ffffff;
                padding: 6px;
                border-radius: 12px;
                box-shadow: 0 6px 20px rgba(15, 23, 42, 0.12);
                border: 1px solid #e2e8f0;
            }

            .org-zoom-btn {
                width: 36px;
                height: 36px;
                border-radius: 8px;
                background-color: #ffffff;
                color: #334155;
                border: 1px solid #e2e8f0;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 0.95rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.15s ease;
            }

            .org-zoom-btn:hover {
                background-color: #f1f5f9;
                color: #0f172a;
                border-color: #cbd5e1;
            }

            .org-card.search-match {
                border-color: #2563eb !important;
                box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25), 0 8px 20px rgba(37, 99, 235, 0.15) !important;
                transform: translateY(-2px);
            }

            .org-card.search-dim {
                opacity: 0.28 !important;
            }
        </style>

        <div id="orgCanvasViewport" class="org-canvas-viewport">

            <div id="orgChartCanvas" class="org-chart-wrapper" style="transform: scale(0.85);">

                <div class="org-exec-wrapper">
                    <div class="org-exec-row">
                        @if($ceo)
                            <div class="org-card executive ceo" onclick="showEmployeeModal({{ $ceo->id }})"
                                title="Bấm xem thông tin">
                                <img src="{{ $ceo->avatar_url }}" alt="{{ $ceo->full_name }}" class="org-avatar">
                                <div class="overflow-hidden flex-grow-1">
                                    <div class="org-name">{{ $ceo->full_name }}</div>
                                    <div class="org-role text-primary fw-semibold">Tổng Giám Đốc &bull; CEO</div>
                                </div>
                            </div>
                        @endif

                        @if($coo)
                            <div class="org-card executive coo" onclick="showEmployeeModal({{ $coo->id }})"
                                title="Bấm xem thông tin">
                                <img src="{{ $coo->avatar_url }}" alt="{{ $coo->full_name }}" class="org-avatar">
                                <div class="overflow-hidden flex-grow-1">
                                    <div class="org-name">{{ $coo->full_name }}</div>
                                    <div class="org-role">Phó Tổng Giám Đốc &bull; COO</div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="org-exec-bracket">
                        @if($ceo && $coo)
                            <div class="org-exec-h-bar"></div>
                        @endif
                        <div class="org-exec-trunk"></div>
                    </div>
                </div>

                <div class="org-dept-row">
                    @foreach($departments as $dept)
                        @if($dept->code === 'BGD') @continue @endif

                        <div class="org-dept-col" data-dept-code="{{ $dept->code }}"
                            data-dept-name="{{ mb_strtolower($dept->name) }}">

                            <div class="org-dept-tick"></div>

                            <div class="org-dept-pill" style="background-color: {{ $dept->theme_color }};">
                                <span>{{ $dept->display_title }}</span>
                                <span class="badge bg-white text-dark rounded-pill px-2 py-1 ms-1"
                                    style="font-size: 0.68rem; opacity: 0.9;">{{ $dept->members_count }}</span>
                            </div>

                            <div class="org-pill-stem"></div>

                            @if($dept->leader)
                                <div class="org-card head" onclick="showEmployeeModal({{ $dept->leader->id }})"
                                    title="Trưởng bộ phận: Bấm xem chi tiết"
                                    style="border-top: 3px solid {{ $dept->theme_color }};">
                                    <img src="{{ $dept->leader->avatar_url }}" alt="{{ $dept->leader->full_name }}"
                                        class="org-avatar">
                                    <div class="overflow-hidden flex-grow-1">
                                        <div class="org-name">{{ $dept->leader->full_name }}</div>
                                        <div class="org-role">{{ $dept->leader->position->title ?? 'Trưởng bộ phận' }}</div>
                                    </div>
                                </div>
                            @endif

                            @if($dept->subordinates->count() > 0)
                                <div class="org-head-to-sub"></div>

                                <div class="org-sub-tree">
                                    @foreach($dept->subordinates as $sub)
                                        <div class="org-sub-branch">
                                            <div class="org-card sub" onclick="showEmployeeModal({{ $sub->id }})"
                                                title="Bấm xem hồ sơ {{ $sub->full_name }}"
                                                data-name="{{ mb_strtolower($sub->full_name) }}"
                                                data-pos="{{ mb_strtolower($sub->position->title ?? '') }}">
                                                <img src="{{ $sub->avatar_url }}" alt="{{ $sub->full_name }}" class="org-avatar">
                                                <div class="overflow-hidden flex-grow-1">
                                                    <div class="org-name">{{ $sub->full_name }}</div>
                                                    <div class="org-role">{{ $sub->position->title ?? 'Chuyên viên' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

            </div>

            <div class="org-zoom-controls no-print">
                <button type="button" class="org-zoom-btn" onclick="zoomOrgChart(0.12)" title="Phóng to (+)">
                    <i class="bi bi-plus-lg"></i>
                </button>
                <button type="button" class="org-zoom-btn" onclick="zoomOrgChart(-0.12)" title="Thu nhỏ (-)">
                    <i class="bi bi-dash-lg"></i>
                </button>
                <button type="button" class="org-zoom-btn" onclick="fitOrgChartToScreen()" title="Vừa màn hình (Fit)">
                    <i class="bi bi-aspect-ratio"></i>
                </button>
                <button type="button" class="org-zoom-btn" onclick="resetOrgChartZoom()" title="Kích thước gốc (100%)">
                    <i class="bi bi-arrows-angle-expand"></i>
                </button>
            </div>

        </div>

    </div>

    <div class="modal fade" id="employeeQuickModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; overflow: hidden;">
                <div class="modal-header border-0 pb-0 pt-3 px-3">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center px-4 pt-1 pb-4">
                    <div class="position-relative d-inline-block mb-3">
                        <img id="modalEmpAvatar" src="" alt="Avatar" class="rounded-circle shadow-sm"
                            style="width: 88px; height: 88px; object-fit: cover; border: 3px solid #ffffff;">
                        <span id="modalEmpStatusBadge"
                            class="position-absolute bottom-0 end-0 badge rounded-pill bg-success border border-white"
                            style="font-size: 0.65rem;">Chính thức</span>
                    </div>
                    <h5 id="modalEmpName" class="fw-bold text-dark mb-1">...</h5>
                    <p id="modalEmpPosition" class="text-primary fw-medium small mb-2">...</p>
                    <span id="modalEmpDeptBadge"
                        class="badge bg-light text-secondary border px-3 py-1 rounded-pill mb-3">...</span>

                    <div class="card bg-light border-0 text-start p-3 mb-3" style="border-radius: 12px;">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Mã nhân viên:</span>
                            <span id="modalEmpCode" class="fw-semibold small text-dark">...</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Email:</span>
                            <span id="modalEmpEmail" class="small text-dark text-truncate"
                                style="max-width: 200px;">...</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Số điện thoại:</span>
                            <span id="modalEmpPhone" class="small text-dark">...</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Ngày vào làm:</span>
                            <span id="modalEmpJoinDate" class="small text-dark">...</span>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a id="modalEmpDetailLink" href="#" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold">
                            Xem Hồ Sơ Chi Tiết
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>

        const empData = {
            @if($ceo)
                            {{ $ceo->id }}: {
                    id: {{ $ceo->id }},
                    code: '{{ $ceo->employee_code }}',
                    name: '{{ addslashes($ceo->full_name) }}',
                    position: 'Tổng Giám Đốc (CEO)',
                    department: 'Ban Giám Đốc',
                    email: '{{ $ceo->email }}',
                    phone: '{{ $ceo->phone ?? '0901 234 567' }}',
                    join_date: '{{ $ceo->hire_date ? \Carbon\Carbon::parse($ceo->hire_date)->format('d/m/Y') : '01/01/2020' }}',
                    avatar: '{{ $ceo->avatar_url }}',
                    detail_url: '{{ route('employees.show', $ceo->id) }}'
                },
            @endif
        @if($coo)
                            {{ $coo->id }}: {
                id: {{ $coo->id }},
                    code: '{{ $coo->employee_code }}',
                        name: '{{ addslashes($coo->full_name) }}',
                            position: 'Phó Tổng Giám Đốc (COO)',
                                department: 'Ban Giám Đốc',
                                    email: '{{ $coo->email }}',
                                        phone: '{{ $coo->phone ?? '0902 345 678' }}',
                                            join_date: '{{ $coo->hire_date ? \Carbon\Carbon::parse($coo->hire_date)->format('d/m/Y') : '15/03/2021' }}',
                                                avatar: '{{ $coo->avatar_url }}',
                                                    detail_url: '{{ route('employees.show', $coo->id) }}'
            },
        @endif
        @foreach($departments as $dept)
            @if($dept->leader)
                                        {{ $dept->leader->id }}: {
                    id: {{ $dept->leader->id }},
                        code: '{{ $dept->leader->employee_code }}',
                            name: '{{ addslashes($dept->leader->full_name) }}',
                                position: '{{ addslashes($dept->leader->position->title ?? 'Trưởng phòng') }}',
                                    department: '{{ addslashes($dept->name) }}',
                                        email: '{{ $dept->leader->email }}',
                                            phone: '{{ $dept->leader->phone ?? '0903 456 789' }}',
                                                join_date: '{{ $dept->leader->hire_date ? \Carbon\Carbon::parse($dept->leader->hire_date)->format('d/m/Y') : '10/05/2021' }}',
                                                    avatar: '{{ $dept->leader->avatar_url }}',
                                                        detail_url: '{{ route('employees.show', $dept->leader->id) }}'
                },
            @endif
            @foreach($dept->subordinates as $sub)
                                        {{ $sub->id }}: {
                    id: {{ $sub->id }},
                        code: '{{ $sub->employee_code }}',
                            name: '{{ addslashes($sub->full_name) }}',
                                position: '{{ addslashes($sub->position->title ?? 'Chuyên viên') }}',
                                    department: '{{ addslashes($dept->name) }}',
                                        email: '{{ $sub->email }}',
                                            phone: '{{ $sub->phone ?? '0908 765 432' }}',
                                                join_date: '{{ $sub->hire_date ? \Carbon\Carbon::parse($sub->hire_date)->format('d/m/Y') : '01/08/2022' }}',
                                                    avatar: '{{ $sub->avatar_url }}',
                                                        detail_url: '{{ route('employees.show', $sub->id) }}'
                },
            @endforeach
        @endforeach
            };

        let currentZoom = 0.85;
        const canvas = document.getElementById('orgChartCanvas');
        const viewport = document.getElementById('orgCanvasViewport');

        let isDown = false;
        let startX, startY, scrollLeft, scrollTop;

        viewport.addEventListener('mousedown', (e) => {
            if (e.target.closest('.org-card') || e.target.closest('.org-zoom-controls') || e.target.closest('.btn')) return;
            isDown = true;
            startX = e.pageX - viewport.offsetLeft;
            startY = e.pageY - viewport.offsetTop;
            scrollLeft = viewport.scrollLeft;
            scrollTop = viewport.scrollTop;
        });

        viewport.addEventListener('mouseleave', () => { isDown = false; });
        viewport.addEventListener('mouseup', () => { isDown = false; });

        viewport.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - viewport.offsetLeft;
            const walkX = (x - startX) * 1.4;
            viewport.scrollLeft = scrollLeft - walkX;
        });

        function setZoom(val) {
            currentZoom = Math.min(Math.max(0.55, val), 1.35);
            if (canvas) {
                canvas.style.transform = `scale(${currentZoom})`;
            }
        }

        function zoomOrgChart(delta) {
            setZoom(currentZoom + delta);
        }

        function resetOrgChartZoom() {
            setZoom(1.0);
        }

        function fitOrgChartToScreen() {
            if (!viewport || !canvas) return;
            const viewportW = viewport.clientWidth - 40;
            const canvasW = 1750;
            const optimalZoom = Math.min(1.0, viewportW / canvasW);
            setZoom(Math.max(0.65, optimalZoom));
            viewport.scrollLeft = 0;
        }

        window.addEventListener('DOMContentLoaded', () => {
            fitOrgChartToScreen();
        });

        let quickModalInstance = null;
        function showEmployeeModal(empId) {
            const emp = empData[empId];
            if (!emp) return;

            document.getElementById('modalEmpAvatar').src = emp.avatar;
            document.getElementById('modalEmpName').textContent = emp.name;
            document.getElementById('modalEmpPosition').textContent = emp.position;
            document.getElementById('modalEmpDeptBadge').textContent = emp.department;
            document.getElementById('modalEmpCode').textContent = emp.code;
            document.getElementById('modalEmpEmail').textContent = emp.email;
            document.getElementById('modalEmpPhone').textContent = emp.phone;
            document.getElementById('modalEmpJoinDate').textContent = emp.join_date;
            document.getElementById('modalEmpDetailLink').href = emp.detail_url;

            const modalEl = document.getElementById('employeeQuickModal');
            if (!quickModalInstance) {
                quickModalInstance = new bootstrap.Modal(modalEl);
            }
            quickModalInstance.show();
        }

        function filterOrgTree(keyword) {
            keyword = keyword.toLowerCase().trim();
            const cards = document.querySelectorAll('.org-card');

            if (!keyword) {
                cards.forEach(c => {
                    c.classList.remove('search-match', 'search-dim');
                });
                return;
            }

            cards.forEach(c => {
                const text = c.innerText.toLowerCase();
                if (text.includes(keyword)) {
                    c.classList.add('search-match');
                    c.classList.remove('search-dim');
                } else {
                    c.classList.remove('search-match');
                    c.classList.add('search-dim');
                }
            });
        }

        function clearOrgSearch() {
            const input = document.getElementById('orgSearchInput');
            if (input) {
                input.value = '';
                filterOrgTree('');
            }
        }

        function filterDept(deptCode, btn) {
            const group = btn.closest('.btn-group');
            if (group) {
                group.querySelectorAll('.btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            }

            const cols = document.querySelectorAll('.org-dept-col');
            if (deptCode === 'all') {
                cols.forEach(c => c.style.opacity = '1');
                return;
            }

            cols.forEach(c => {
                if (c.getAttribute('data-dept-code') === deptCode) {
                    c.style.opacity = '1';
                } else {
                    c.style.opacity = '0.25';
                }
            });
        }
    </script>
@endsection
