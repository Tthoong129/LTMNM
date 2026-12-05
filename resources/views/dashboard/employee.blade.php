@extends('layouts.hrm')

@section('title', 'Không Gian Làm Việc Nhân Viên - HRPro')

@section('content')
@php
    $hour = (int) date('H');
    $greeting = $hour < 12 ? 'Chào buổi sáng' : ($hour < 18 ? 'Chào buổi chiều' : 'Chào buổi tối');
    $attendedDays = $recentAttendances->map(fn ($a) => $a->date->format('Y-m-d'))->values()->all();
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="fw-bold mb-0">Không gian cá nhân</h4>
    <span class="text-muted small">{{ \Carbon\Carbon::now()->translatedFormat('l, d/m/Y') }}</span>
</div>

<div class="row g-4 align-items-start">
    {{-- Main Left Column --}}
    <div class="col-xl-8">

        {{-- Signature Indigo Welcome & Check-in Hero Banner --}}
        <div class="hrm-hero-banner mb-4">
            <div class="row align-items-center g-3">
                <div class="col-md-7">
                    <h4 class="fw-bold text-white mb-2">{{ $greeting }}, {{ $employee->full_name }}!</h4>
                    <p class="mb-3" style="color: rgba(255, 255, 255, 0.86); font-size: 0.86rem; line-height: 1.6;">
                        Ca làm việc hôm nay: <strong class="text-white tabular-nums">{{ $shiftConfig['start'] }} &ndash; {{ $shiftConfig['end'] }}</strong>.
                        @if($employee->is_attendance_exempt)
                            Tài khoản thuộc diện <strong>Miễn chấm công</strong> (tự động tính đủ công chuẩn).
                        @elseif($todayAttendance && $todayAttendance->check_in && !$todayAttendance->check_out)
                            Bạn đã vào ca lúc <strong class="text-white tabular-nums">{{ substr($todayAttendance->check_in, 0, 5) }}</strong>.
                        @elseif($todayAttendance && $todayAttendance->check_out)
                            Đã hoàn thành ca hôm nay ({{ substr($todayAttendance->check_in, 0, 5) }} &ndash; {{ substr($todayAttendance->check_out, 0, 5) }}).
                        @else
                            Chúc bạn một ngày làm việc thật nhiều năng lượng!
                        @endif
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if(!$todayAttendance || !$todayAttendance->check_in)
                            <button type="button" class="btn btn-amber btn-pill btn-sm py-2 px-4"
                                id="btnEmpCheckIn" onclick="openAttendanceModal('checkin')">
                                Vào ca ngay
                            </button>
                        @elseif($todayAttendance->check_in && !$todayAttendance->check_out)
                            <button type="button" class="btn btn-amber btn-pill btn-sm py-2 px-4"
                                id="btnEmpCheckOut" onclick="openAttendanceModal('checkout')">
                                Tan ca (Check-out)
                            </button>
                        @else
                            <button type="button" class="btn btn-sm btn-pill py-2 px-3"
                                style="background: rgba(255, 255, 255, 0.22); color: #ffffff; border: none;"
                                onclick="openAttendanceModal('checkout')">
                                Cập nhật giờ ra
                            </button>
                        @endif

                        <a href="{{ route('leaves.my') }}" class="btn btn-sm btn-pill py-2 px-3"
                            style="background: rgba(255, 255, 255, 0.16); color: #ffffff; border: none;">
                            Xin nghỉ phép
                        </a>
                        <a href="{{ route('adjustments.my') }}" class="btn btn-sm btn-pill py-2 px-3"
                            style="background: rgba(255, 255, 255, 0.16); color: #ffffff; border: none;">
                            Bổ sung công
                        </a>
                    </div>
                </div>

                <div class="col-md-5 d-none d-md-flex flex-column align-items-end justify-content-center">
                    <img src="{{ asset('images/hero-employee-work.jpg') }}" alt="Employee Workspace" class="hrm-hero-art" style="height: 145px;">
                    <div class="d-inline-flex align-items-center gap-2 mt-1 px-3 py-1"
                        style="background: rgba(255, 255, 255, 0.18); border-radius: 999px; font-size: 0.78rem;">
                        <span class="font-monospace fw-bold tabular-nums text-white" id="empLiveClock">--:--:--</span>
                        <span style="opacity: 0.6;">&middot;</span>
                        <span style="color: #fde68a;">
                            @if($todayAttendance && $todayAttendance->check_in && !$todayAttendance->check_out)
                                Đang trong ca
                            @elseif($todayAttendance && $todayAttendance->check_out)
                                {{ $todayAttendance->work_duration_label }}
                            @else
                                Sẵn sàng vào ca
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Unified Metrics Ribbon --}}
        <div class="hrm-metrics-bar mb-4">
            <div class="hrm-metric-item">
                <div class="text-muted small mb-1">Công tháng này</div>
                @if($employee->is_attendance_exempt)
                    <div class="fs-4 fw-bold text-dark tabular-nums">22<span class="fs-6 fw-normal text-muted"> / 22</span></div>
                    <div class="text-muted mt-1" style="font-size: 0.73rem;">Miễn chấm công</div>
                @else
                    <div class="fs-4 fw-bold tabular-nums" style="color: var(--hrm-primary);">{{ $workDaysCount }}<span class="fs-6 fw-normal text-muted"> / 22</span></div>
                    <div class="text-muted mt-1" style="font-size: 0.73rem;">Đạt {{ min(100, round(($workDaysCount / 22) * 100)) }}% định mức</div>
                @endif
            </div>

            <div class="hrm-metric-item">
                <div class="text-muted small mb-1">Phép năm còn</div>
                <div class="fs-4 fw-bold text-dark tabular-nums">{{ $employee->remaining_annual_leave_days }}<span class="fs-6 fw-normal text-muted"> / {{ $employee->annual_leave_total }}</span></div>
                <div class="text-muted mt-1" style="font-size: 0.73rem;">Hưởng 100% lương</div>
            </div>

            <div class="hrm-metric-item">
                <div class="text-muted small mb-1">Chuyên cần</div>
                @if($employee->is_attendance_exempt)
                    <div class="fs-5 fw-bold text-dark mt-1">Đủ công</div>
                    <div class="text-muted mt-1" style="font-size: 0.73rem;">Không tính đi muộn</div>
                @elseif($lateDaysCount == 0)
                    <div class="fs-4 fw-bold tabular-nums" style="color: #169c5b;">100%</div>
                    <div class="text-muted mt-1" style="font-size: 0.73rem;">Không đi muộn tháng này</div>
                @else
                    <div class="fs-4 fw-bold tabular-nums" style="color: #f59e0b;">{{ $lateDaysCount }} lần</div>
                    <div class="text-muted mt-1" style="font-size: 0.73rem;">Tổng {{ $totalLateMinutes }} phút</div>
                @endif
            </div>

            <a href="{{ route('payrolls.my') }}" class="hrm-metric-item">
                <div class="text-muted small mb-1">Lương cơ sở</div>
                <div class="fs-5 fw-bold text-dark tabular-nums mt-1">{{ $employee->formatted_salary }}</div>
                <div class="mt-1 fw-semibold" style="font-size: 0.74rem; color: var(--hrm-primary);">Phiếu lương &rarr;</div>
            </a>
        </div>

        {{-- Weekly Progress Seamless Card --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Tiến độ tuần này</span>
                <span class="text-muted small fw-normal">Định mức 8.0 giờ / ngày</span>
            </div>
            <div class="hrm-metrics-bar rounded-0" style="box-shadow: none;">
                @foreach($weeklyDays as $wDay)
                    @php
                        $isToday = $wDay['is_today'];
                        $att = $wDay['attendance'];
                    @endphp
                    <div class="hrm-metric-item py-3 text-center" style="{{ $isToday ? 'background-color: #f5f6fe;' : '' }}">
                        <div class="small fw-bold mb-0" style="text-transform: capitalize; color: {{ $isToday ? 'var(--hrm-primary)' : 'var(--hrm-ink)' }};">
                            {{ $wDay['date']->locale('vi')->isoFormat('dddd') }}
                        </div>
                        <div class="text-muted mb-2 tabular-nums" style="font-size: 0.72rem;">{{ $wDay['date']->format('d/m') }}</div>

                        @if($att && $att->check_in)
                            <span class="hrm-chip hrm-chip-mint tabular-nums">{{ substr($att->check_in, 0, 5) }}</span>
                        @elseif($isToday)
                            <span class="hrm-chip hrm-chip-indigo">Hôm nay</span>
                        @elseif($wDay['is_past'])
                            <span class="text-muted" style="font-size: 0.74rem;">Nghỉ</span>
                        @else
                            <span class="text-muted tabular-nums" style="font-size: 0.73rem;">{{ $shiftConfig['start'] }}&ndash;{{ $shiftConfig['end'] }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Attendance Floating Rows --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                <h6 class="fw-bold mb-0">Lịch sử điểm danh gần đây</h6>
                <a href="{{ route('attendance.my') }}" class="btn btn-primary btn-sm btn-pill">Xem tất cả</a>
            </div>
            <div class="table-responsive px-1">
                <table class="table hrm-float-table align-middle">
                    <thead>
                        <tr>
                            <th>Ngày</th>
                            <th>Giờ vào / ra</th>
                            <th>Giờ công</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Minh chứng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentAttendances as $rAtt)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark tabular-nums">{{ $rAtt->date->format('d/m/Y') }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem; text-transform: capitalize;">{{ $rAtt->date->locale('vi')->isoFormat('dddd') }}</div>
                                </td>
                                <td class="tabular-nums fw-medium text-dark">
                                    {{ $rAtt->check_in ? substr($rAtt->check_in, 0, 5) : '--:--' }}
                                    <span class="text-muted mx-1">&ndash;</span>
                                    {{ $rAtt->check_out ? substr($rAtt->check_out, 0, 5) : '--:--' }}
                                </td>
                                <td>
                                    <span class="hrm-chip hrm-chip-indigo tabular-nums">{{ $rAtt->work_duration_label }}</span>
                                </td>
                                <td>{!! $rAtt->status_badge !!}</td>
                                <td class="text-end">
                                    @if($rAtt->photo_in)
                                        <img src="{{ $rAtt->photo_in_url }}" alt="Snapshot" class="rounded-3"
                                            style="width: 32px; height: 32px; object-fit: cover; cursor: pointer;"
                                            onclick="viewAttendancePhoto('{{ $rAtt->photo_in_url }}', '{{ $employee->full_name }}', '{{ substr($rAtt->check_in, 0, 5) }}', '{{ $rAtt->date->format('d/m/Y') }}', '{{ $rAtt->location }}', '{{ $rAtt->device }}', '{{ $rAtt->ip_address }}', '')"
                                            title="Bấm xem ảnh minh chứng">
                                    @else
                                        <span class="text-muted small">1-Chạm</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted small">Chưa có bản ghi điểm danh nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Announcements --}}
        @if($announcements->count() > 0)
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Thông báo công ty</span>
                    <a href="{{ route('announcements.index') }}" class="small text-decoration-none fw-semibold" style="color: var(--hrm-primary);">
                        Xem tất cả &rarr;
                    </a>
                </div>
                <div class="card-body py-2">
                    @foreach($announcements->take(3) as $ann)
                        <a href="{{ route('announcements.show', $ann->id) }}"
                            class="d-block text-decoration-none py-3" style="{{ !$loop->last ? 'border-bottom: 1px solid var(--hrm-divider);' : '' }}">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                @if($ann->is_pinned)
                                    <span class="hrm-chip hrm-chip-coral">Ghim</span>
                                @endif
                                <span class="hrm-chip hrm-chip-indigo">{{ $ann->category }}</span>
                                <span class="text-muted small ms-auto tabular-nums">{{ ($ann->published_at ?? $ann->created_at)?->format('d/m/Y') }}</span>
                            </div>
                            <div class="fw-bold text-dark mb-1">{{ $ann->title }}</div>
                            <p class="text-muted small mb-0">{{ Str::limit($ann->content, 130) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Right Contextual Rail --}}
    <div class="col-xl-4">

        {{-- Mini Monthly Calendar --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" id="empCalMonthLabel">Tháng {{ \Carbon\Carbon::now()->format('m, Y') }}</h6>
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-sm btn-soft-indigo px-2 py-1" id="empCalPrev">&lsaquo;</button>
                        <button type="button" class="btn btn-sm btn-soft-indigo px-2 py-1" id="empCalNext">&rsaquo;</button>
                    </div>
                </div>
                <table class="hrm-mini-cal">
                    <thead>
                        <tr><th>CN</th><th>T2</th><th>T3</th><th>T4</th><th>T5</th><th>T6</th><th>T7</th></tr>
                    </thead>
                    <tbody id="empCalBody"></tbody>
                </table>
            </div>
        </div>

        {{-- Employee Profile Summary Card --}}
        <div class="card mb-4">
            <div class="card-body p-4 text-center">
                <img src="{{ $employee->avatar_url }}" alt="{{ $employee->full_name }}" class="avatar-lg mb-3"
                    style="box-shadow: 0 10px 24px -8px rgba(91, 92, 230, 0.3);">
                <h6 class="fw-bold mb-0">{{ $employee->full_name }}</h6>
                <div class="text-muted small mb-3">{{ $employee->position->title ?? 'Chuyên viên' }}</div>

                <div class="d-flex justify-content-center gap-2 mb-4">
                    <a href="{{ route('profile.show') }}" class="hrm-quick-circle" title="Hồ sơ cá nhân"><i class="bi bi-person"></i></a>
                    <a href="{{ route('payrolls.my') }}" class="hrm-quick-circle" title="Phiếu lương"><i class="bi bi-wallet2"></i></a>
                    <a href="{{ route('leaves.my') }}" class="hrm-quick-circle" title="Đơn nghỉ phép"><i class="bi bi-calendar-plus"></i></a>
                </div>

                <div class="text-start pt-3" style="border-top: 1px solid var(--hrm-divider); font-size: 0.81rem;">
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Mã nhân viên</span>
                        <span class="fw-semibold text-dark font-monospace">{{ $employee->employee_code }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Phòng ban</span>
                        <span class="fw-semibold text-dark">{{ $employee->department->name ?? '---' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Quản lý trực tiếp</span>
                        <span class="fw-semibold text-dark">{{ $employee->manager->full_name ?? 'Ban Giám Đốc' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Leaves --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Đơn nghỉ gần đây</span>
                <a href="{{ route('leaves.my') }}" class="small text-decoration-none fw-semibold" style="color: var(--hrm-primary);">Tất cả &rarr;</a>
            </div>
            <div class="card-body py-2">
                @forelse($myLeaves->take(3) as $lv)
                    <div class="d-flex justify-content-between align-items-center py-2" style="{{ !$loop->last ? 'border-bottom: 1px solid var(--hrm-divider);' : '' }}">
                        <div>
                            <div class="fw-semibold text-dark small">{{ $lv->type_label }} ({{ $lv->total_days }} ngày)</div>
                            <div class="text-muted tabular-nums" style="font-size: 0.72rem;">{{ $lv->start_date->format('d/m') }} &ndash; {{ $lv->end_date->format('d/m/Y') }}</div>
                        </div>
                        <div>{!! $lv->status_badge !!}</div>
                    </div>
                @empty
                    <div class="py-3 text-center text-muted small">Chưa có đơn nghỉ phép nào.</div>
                @endforelse
            </div>
        </div>

        {{-- Teammates --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Đồng nghiệp cùng phòng</span>
                <span class="text-muted small fw-normal">{{ $teammates->count() }} người</span>
            </div>
            <div class="card-body py-2">
                @forelse($teammates as $mate)
                    <div class="d-flex align-items-center justify-content-between py-2" style="{{ !$loop->last ? 'border-bottom: 1px solid var(--hrm-divider);' : '' }}">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $mate->avatar_url }}" alt="{{ $mate->full_name }}" class="avatar-sm">
                            <div>
                                <div class="fw-semibold text-dark small">{{ $mate->full_name }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ $mate->position->title ?? 'Chuyên viên' }}</div>
                            </div>
                        </div>
                        <span class="text-muted font-monospace" style="font-size: 0.72rem;">{{ $mate->employee_code }}</span>
                    </div>
                @empty
                    <div class="py-3 text-center text-muted small">Chưa có thông tin đồng nghiệp.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@include('attendance.partials.camera_modal')
@include('attendance.partials.photo_viewer_modal')
@endsection

@section('scripts')
<script>
    function updateEmpLiveClock() {
        const el = document.getElementById('empLiveClock');
        if (!el) return;
        const now = new Date();
        el.textContent = [now.getHours(), now.getMinutes(), now.getSeconds()]
            .map(v => String(v).padStart(2, '0')).join(':');
    }
    setInterval(updateEmpLiveClock, 1000);
    updateEmpLiveClock();

    document.addEventListener('DOMContentLoaded', function () {
        const attendedSet = new Set(@json($attendedDays));
        const calBody = document.getElementById('empCalBody');
        const calLabel = document.getElementById('empCalMonthLabel');
        const now = new Date();
        let viewYear = now.getFullYear();
        let viewMonth = now.getMonth();

        function renderCal(year, month) {
            if (!calBody || !calLabel) return;
            calLabel.textContent = `Tháng ${month + 1}, ${year}`;
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const prevDays = new Date(year, month, 0).getDate();
            let html = '<tr>';
            let cell = 0;

            for (let i = firstDay - 1; i >= 0; i--) {
                html += `<td><span class="hrm-cal-day muted">${prevDays - i}</span></td>`;
                cell++;
            }
            for (let d = 1; d <= daysInMonth; d++) {
                if (cell > 0 && cell % 7 === 0) html += '</tr><tr>';
                const iso = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                const isToday = (d === now.getDate() && month === now.getMonth() && year === now.getFullYear());
                let cls = 'hrm-cal-day';
                if (isToday) cls += ' today';
                else if (attendedSet.has(iso)) cls += ' mark-soft';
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

        renderCal(viewYear, viewMonth);
        document.getElementById('empCalPrev')?.addEventListener('click', () => {
            viewMonth--;
            if (viewMonth < 0) { viewMonth = 11; viewYear--; }
            renderCal(viewYear, viewMonth);
        });
        document.getElementById('empCalNext')?.addEventListener('click', () => {
            viewMonth++;
            if (viewMonth > 11) { viewMonth = 0; viewYear++; }
            renderCal(viewYear, viewMonth);
        });
    });
</script>
@endsection
