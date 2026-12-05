@extends('layouts.hrm')

@section('title', !empty($isManagerScope) ? 'Tổng quan Quản lý Nhóm - HRPro' : 'Tổng quan Quản trị - HRPro')

@section('content')
@php
    $authUser = Auth::user();
    $deptChipClasses = ['hrm-chip-indigo', 'hrm-chip-coral', 'hrm-chip-amber', 'hrm-chip-mint', 'hrm-chip-sky'];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="fw-bold mb-0">{{ !empty($isManagerScope) ? 'Tổng quan nhóm' : 'Tổng quan' }}</h4>
    <span class="text-muted small">{{ \Carbon\Carbon::now()->translatedFormat('l, d/m/Y') }}</span>
</div>

<div class="row g-4 align-items-start">
    {{-- Main Left Column --}}
    <div class="col-xl-8">

        {{-- Signature Indigo Hero Banner with Editorial Illustration --}}
        <div class="hrm-hero-banner mb-4">
            <div class="row align-items-center g-3">
                <div class="col-md-7">
                    <h4 class="fw-bold text-white mb-2">Xin chào, {{ $authUser->name }}!</h4>
                    <p class="mb-3" style="color: rgba(255, 255, 255, 0.9); font-size: 0.88rem; line-height: 1.65;">
                        @if(!empty($isManagerScope))
                            Hôm nay nhóm có <strong class="text-white">{{ $checkedInCount }}/{{ $totalEmployees }}</strong> nhân sự đã chấm công ({{ $attendancePercent }}% chuyên cần) và <strong class="text-white">{{ $pendingLeaves->count() }}</strong> đơn nghỉ chờ duyệt.
                        @else
                            Hôm nay có <strong class="text-white">{{ $checkedInCount }}/{{ $totalEmployees }}</strong> nhân sự đã chấm công ({{ $attendancePercent }}% chuyên cần) và <strong class="text-white">{{ $pendingLeaves->count() }}</strong> đơn nghỉ chờ duyệt.
                            @if(!empty($exemptEmployeesCount))
                                <span style="opacity: 0.85;">({{ $exemptEmployeesCount }} lãnh đạo miễn chấm công)</span>
                            @endif
                        @endif
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        @if($authUser->isHr())
                            <a href="{{ route('employees.create') }}" class="btn btn-amber btn-pill btn-sm py-2 px-3">
                                Thêm nhân viên
                            </a>
                        @endif
                        <a href="{{ route('attendance.index') }}" class="btn btn-sm btn-pill py-2 px-3"
                            style="background: rgba(255, 255, 255, 0.2); color: #ffffff; border: none;">
                            Xem bảng công
                        </a>
                    </div>
                </div>
                <div class="col-md-5 d-none d-md-block">
                    <img src="{{ asset('images/hero-hr-team.jpg') }}" alt="HR Team" class="hrm-hero-art">
                </div>
            </div>
        </div>

        {{-- Unified Seamless Metrics Strip --}}
        <div class="hrm-metrics-bar mb-4">
            <div class="hrm-metric-item">
                <div class="text-muted small mb-1">{{ !empty($isManagerScope) ? 'Nhân sự nhóm' : 'Tổng nhân sự' }}</div>
                <div class="fs-3 fw-bold text-dark tabular-nums">{{ $totalEmployees }}</div>
                <div class="text-muted mt-1" style="font-size: 0.74rem;">
                    {{ $activeEmployees }} chính thức &middot; {{ $probationEmployees }} thử việc
                </div>
            </div>

            <div class="hrm-metric-item">
                <div class="text-muted small mb-1">Đã chấm công</div>
                <div class="fs-3 fw-bold tabular-nums" style="color: var(--hrm-primary);">
                    {{ $checkedInCount }}<span class="fs-6 fw-normal text-muted"> / {{ $totalEmployees }}</span>
                </div>
                <div class="text-muted mt-1" style="font-size: 0.74rem;">{{ $presentToday }} đúng giờ hôm nay</div>
            </div>

            <div class="hrm-metric-item">
                <div class="text-muted small mb-1">Đi muộn / Nghỉ</div>
                <div class="fs-3 fw-bold text-dark tabular-nums">{{ $lateToday }}</div>
                <div class="text-muted mt-1" style="font-size: 0.74rem;">{{ $earlyToday }} về sớm &middot; {{ $leaveToday }} nghỉ phép</div>
            </div>

            <a href="{{ route('leaves.index') }}" class="hrm-metric-item">
                <div class="text-muted small mb-1">Đơn chờ duyệt</div>
                <div class="fs-3 fw-bold tabular-nums" style="color: #f59e0b;">{{ $pendingLeaves->count() }}</div>
                <div class="mt-1 fw-semibold" style="font-size: 0.74rem; color: var(--hrm-primary);">Xử lý ngay &rarr;</div>
            </a>
        </div>

        {{-- Smooth Charts Row (placed right under KPI strip for clean visual hierarchy) --}}
        <div class="row g-4 mb-4">
            <div class="col-md-5">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Cơ cấu phòng ban</span>
                        <span class="text-muted small fw-normal">{{ $totalDepartments }} phòng</span>
                    </div>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <div style="width: 100%; max-width: 230px; height: 210px;">
                            <canvas id="deptDistributionChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Chuyên cần 7 ngày gần nhất</span>
                        <span class="text-muted small fw-normal">Tháng {{ \Carbon\Carbon::now()->format('m/Y') }}</span>
                    </div>
                    <div class="card-body">
                        <div style="width: 100%; height: 210px;">
                            <canvas id="attendanceTrendChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Floating-Row Check-ins (TwitHR signature table style) --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                <h6 class="fw-bold mb-0">Lượt chấm công mới nhất</h6>
                <a href="{{ route('attendance.index') }}" class="btn btn-primary btn-sm btn-pill">
                    Xem tất cả
                </a>
            </div>
            <div class="table-responsive px-1">
                <table class="table hrm-float-table align-middle">
                    <thead>
                        <tr>
                            <th>Nhân viên</th>
                            <th>Phòng ban</th>
                            <th>Giờ vào</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Ảnh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCheckIns->take(5) as $att)
                            @php
                                $chipClass = $deptChipClasses[($att->employee->department_id ?? 0) % count($deptChipClasses)];
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $att->employee->avatar_url }}" alt="" class="avatar-sm">
                                        <div>
                                            @if($authUser->isHr())
                                                <a href="{{ route('employees.show', $att->employee->id) }}" class="fw-semibold text-dark text-decoration-none">
                                                    {{ $att->employee->full_name }}
                                                </a>
                                            @else
                                                <span class="fw-semibold text-dark">{{ $att->employee->full_name }}</span>
                                            @endif
                                            <div class="text-muted" style="font-size: 0.72rem;">{{ $att->employee->position->title ?? $att->employee->employee_code }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="hrm-chip {{ $chipClass }}">{{ $att->employee->department->name ?? 'N/A' }}</span>
                                </td>
                                <td class="fw-semibold text-dark tabular-nums">
                                    {{ substr($att->check_in, 0, 5) }}
                                </td>
                                <td>
                                    {!! $att->status_badge !!}
                                    @if($att->late_minutes > 0)
                                        <span class="text-danger small ms-1">(+{{ $att->late_minutes }}p)</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if($att->photo_in)
                                        <img src="{{ $att->photo_in_url }}" alt="Snapshot" class="rounded-3"
                                            style="width: 34px; height: 34px; object-fit: cover; cursor: pointer;"
                                            onclick="viewAttendancePhoto('{{ $att->photo_in_url }}', '{{ $att->employee->full_name }}', '{{ substr($att->check_in, 0, 5) }}', '{{ $att->date->format('d/m/Y') }}', '{{ $att->location }}', '{{ $att->device }}', '{{ $att->ip_address }}', '')"
                                            title="Bấm xem ảnh">
                                    @else
                                        <span class="text-muted small">--</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted small">
                                    Chưa có lượt chấm công nào trong hôm nay.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pending Leaves Floating List --}}
        @if($pendingLeaves->isNotEmpty())
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                    <h6 class="fw-bold mb-0">Đơn nghỉ phép chờ duyệt</h6>
                    <a href="{{ route('leaves.index') }}" class="btn btn-soft-indigo btn-sm btn-pill">
                        Xem tất cả
                    </a>
                </div>
                <div class="table-responsive px-1">
                    <table class="table hrm-float-table align-middle">
                        <thead>
                            <tr>
                                <th>Nhân sự</th>
                                <th>Loại phép</th>
                                <th>Thời gian</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingLeaves->take(4) as $leave)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $leave->employee->avatar_url }}" alt="" class="avatar-sm">
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $leave->employee->full_name }}</div>
                                                <div class="text-muted" style="font-size: 0.72rem;">{{ $leave->employee->department->name ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="hrm-chip hrm-chip-amber">{{ $leave->type_label }} &middot; {{ $leave->total_days }}d</span>
                                    </td>
                                    <td class="small text-muted tabular-nums">
                                        {{ $leave->start_date->format('d/m') }} &ndash; {{ $leave->end_date->format('d/m/Y') }}
                                    </td>
                                    <td class="text-end">
                                        @if($authUser->canReviewEmployeeRequest((int) $leave->employee_id))
                                            <div class="d-inline-flex gap-1">
                                                <form action="{{ route('leaves.approve', $leave->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-soft-indigo py-1 px-2" title="Duyệt">
                                                        Duyệt
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2"
                                                    data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}" title="Từ chối">
                                                    Từ chối
                                                </button>
                                            </div>

                                            <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('leaves.reject', $leave->id) }}" method="POST" class="modal-content text-start">
                                                        @csrf
                                                        <div class="modal-header border-bottom py-3">
                                                            <h6 class="modal-title fw-bold">Từ chối đơn nghỉ phép</h6>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p class="small text-muted mb-1">Nhân viên: <strong class="text-dark">{{ $leave->employee->full_name }}</strong></p>
                                                            <p class="small text-muted mb-3">Lý do: <em>"{{ $leave->reason }}"</em></p>
                                                            <div>
                                                                <label class="form-label small fw-semibold">Lý do từ chối</label>
                                                                <textarea name="approval_note" class="form-control" rows="3" required placeholder="Nhập lý do gửi đến nhân viên..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer py-2">
                                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                                                            <button type="submit" class="btn btn-sm btn-danger">Xác nhận</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted small">Đơn của bạn</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    {{-- Right Contextual Rail (Calendar + Profile Summary + Announcements) --}}
    <div class="col-xl-4">

        {{-- Interactive Mini Calendar Widget --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" id="hrCalMonthLabel">Tháng {{ \Carbon\Carbon::now()->format('m, Y') }}</h6>
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-sm btn-soft-indigo px-2 py-1" id="hrCalPrev" title="Tháng trước">&lsaquo;</button>
                        <button type="button" class="btn btn-sm btn-soft-indigo px-2 py-1" id="hrCalNext" title="Tháng sau">&rsaquo;</button>
                    </div>
                </div>
                <table class="hrm-mini-cal">
                    <thead>
                        <tr>
                            <th>CN</th><th>T2</th><th>T3</th><th>T4</th><th>T5</th><th>T6</th><th>T7</th>
                        </tr>
                    </thead>
                    <tbody id="hrCalBody"></tbody>
                </table>
            </div>
        </div>

        {{-- Refined Profile & Quick Actions Card (TwitHR right-rail vibe) --}}
        <div class="card mb-4">
            <div class="card-body p-4 text-center">
                <img src="{{ $authUser->avatar_url }}" alt="{{ $authUser->name }}" class="avatar-lg mb-3"
                    style="box-shadow: 0 10px 24px -8px rgba(91, 92, 230, 0.3);">
                <h6 class="fw-bold mb-0">{{ $authUser->name }}</h6>
                <div class="text-muted small mb-3">
                    {{ $authUser->employee->position->title ?? $authUser->role_display_name }}
                </div>

                <div class="d-flex justify-content-center gap-2 mb-4">
                    @if($authUser->isHr())
                        <a href="{{ route('employees.index') }}" class="hrm-quick-circle" title="Danh sách nhân viên"><i class="bi bi-people"></i></a>
                        <a href="{{ route('payrolls.index') }}" class="hrm-quick-circle" title="Bảng lương"><i class="bi bi-wallet2"></i></a>
                    @endif
                    <a href="{{ route('calendar.index') }}" class="hrm-quick-circle" title="Lịch làm việc"><i class="bi bi-calendar-week"></i></a>
                    <a href="{{ route('announcements.index') }}" class="hrm-quick-circle" title="Thông báo"><i class="bi bi-bell"></i></a>
                </div>

                <div class="text-start pt-3" style="border-top: 1px solid var(--hrm-divider); font-size: 0.81rem;">
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Phòng ban</span>
                        <span class="fw-semibold text-dark">{{ $authUser->employee?->department?->name ?? 'Điều hành' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Phạm vi quản lý</span>
                        <span class="fw-semibold text-dark tabular-nums">{{ $totalEmployees }} nhân sự</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Giải trình chờ duyệt</span>
                        <span class="fw-semibold tabular-nums" style="color: var(--hrm-primary);">{{ $pendingAdjCount }} đơn</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Internal Announcements --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Thông báo nội bộ</span>
                <a href="{{ route('announcements.index') }}" class="small text-decoration-none fw-semibold" style="color: var(--hrm-primary);">
                    Tất cả &rarr;
                </a>
            </div>
            <div class="card-body py-2">
                @forelse($announcements->take(3) as $ann)
                    <a href="{{ route('announcements.show', $ann->id) }}"
                        class="d-block text-decoration-none py-2" style="{{ !$loop->last ? 'border-bottom: 1px solid var(--hrm-divider);' : '' }}">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                            <span class="hrm-chip {{ $ann->is_pinned ? 'hrm-chip-coral' : 'hrm-chip-indigo' }}">{{ $ann->category }}</span>
                            <span class="text-muted tabular-nums" style="font-size: 0.72rem;">{{ ($ann->published_at ?? $ann->created_at)?->format('d/m/Y') }}</span>
                        </div>
                        <div class="fw-semibold text-dark small">{{ Str::limit($ann->title, 65) }}</div>
                    </a>
                @empty
                    <div class="py-3 text-center text-muted small">Chưa có thông báo mới.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@include('attendance.partials.photo_viewer_modal')
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Interactive Mini Calendar
        const calBody = document.getElementById('hrCalBody');
        const calLabel = document.getElementById('hrCalMonthLabel');
        const now = new Date();
        let viewYear = now.getFullYear();
        let viewMonth = now.getMonth();

        function renderMiniCalendar(year, month) {
            if (!calBody || !calLabel) return;
            calLabel.textContent = `Tháng ${month + 1}, ${year}`;
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const prevMonthDays = new Date(year, month, 0).getDate();
            let html = '<tr>';
            let cell = 0;

            for (let i = firstDay - 1; i >= 0; i--) {
                html += `<td><span class="hrm-cal-day muted">${prevMonthDays - i}</span></td>`;
                cell++;
            }
            for (let d = 1; d <= daysInMonth; d++) {
                if (cell > 0 && cell % 7 === 0) html += '</tr><tr>';
                const isToday = (d === now.getDate() && month === now.getMonth() && year === now.getFullYear());
                const cls = isToday ? 'hrm-cal-day today' : 'hrm-cal-day';
                html += `<td><span class="${cls}">${d}</span></td>`;
                cell++;
            }
            let nextDay = 1;
            while (cell % 7 !== 0) {
                html += `<td><span class="hrm-cal-day muted">${nextDay++}</span></td>`;
                cell++;
            }
            html += '</tr>';
            calBody.innerHTML = html;
        }

        renderMiniCalendar(viewYear, viewMonth);
        document.getElementById('hrCalPrev')?.addEventListener('click', () => {
            viewMonth--;
            if (viewMonth < 0) { viewMonth = 11; viewYear--; }
            renderMiniCalendar(viewYear, viewMonth);
        });
        document.getElementById('hrCalNext')?.addEventListener('click', () => {
            viewMonth++;
            if (viewMonth > 11) { viewMonth = 0; viewYear++; }
            renderMiniCalendar(viewYear, viewMonth);
        });

        // Charts in soft indigo-lavender-amber-mint harmony
        const deptCtx = document.getElementById('deptDistributionChart');
        if (deptCtx) {
            new Chart(deptCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($deptLabels) !!},
                    datasets: [{
                        data: {!! json_encode($deptCounts) !!},
                        backgroundColor: ['#5b5ce6', '#8b8df8', '#f59e0b', '#34d399', '#fb7185', '#38bdf8', '#a78bfa'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 7,
                                boxHeight: 7,
                                color: '#7b809a',
                                font: { size: 11, family: "'Be Vietnam Pro', sans-serif" },
                                padding: 10
                            }
                        },
                        tooltip: { backgroundColor: '#1e2140', padding: 10, cornerRadius: 10 }
                    },
                    cutout: '72%'
                }
            });
        }

        const trendCtx = document.getElementById('attendanceTrendChart');
        if (trendCtx) {
            new Chart(trendCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($trendLabels) !!},
                    datasets: [
                        {
                            label: 'Đúng giờ',
                            data: {!! json_encode($trendPresent) !!},
                            backgroundColor: '#5b5ce6',
                            borderRadius: 8,
                            barPercentage: 0.55
                        },
                        {
                            label: 'Đi muộn',
                            data: {!! json_encode($trendLate) !!},
                            backgroundColor: '#fbbf24',
                            borderRadius: 8,
                            barPercentage: 0.55
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: { color: '#5e6685', font: { family: "'Be Vietnam Pro', sans-serif", size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            border: { display: false },
                            ticks: { precision: 0, color: '#5e6685', font: { family: "'Be Vietnam Pro', sans-serif", size: 11 } },
                            grid: { color: '#eef0f9' }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 7,
                                boxHeight: 7,
                                color: '#5e6685',
                                font: { size: 11, family: "'Be Vietnam Pro', sans-serif" }
                            }
                        },
                        tooltip: { backgroundColor: '#1e2140', padding: 10, cornerRadius: 10 }
                    }
                }
            });
        }
    });
</script>
@endsection
