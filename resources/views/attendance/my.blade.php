@extends('layouts.hrm')

@section('title', 'Bảng Chấm Công Cá Nhân - HRPro')

@section('content')

    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h4 class="fw-bold text-dark mb-0">Bảng Chấm Công Cá Nhân</h4>
                        @if($employee->is_attendance_exempt)
                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                Miễn chấm công
                            </span>
                        @endif
                    </div>
                    @if($employee->is_attendance_exempt)
                        <div class="text-muted small mt-1">
                            Tài khoản thuộc diện Ban Giám đốc miễn chấm công — hệ thống tự động tính đủ công chuẩn khi phát hành bảng lương.
                        </div>
                    @endif
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('adjustments.my') }}"
                        class="btn btn-outline-secondary bg-white btn-sm px-3">
                        Bổ sung giờ công
                    </a>

                    @if(!$todayAttendance || !$todayAttendance->check_in)
                        <button type="button"
                            class="btn btn-primary btn-sm px-3 fw-semibold"
                            id="btnMyCheckIn" onclick="openAttendanceModal('checkin')">
                            Vào ca
                        </button>
                    @elseif($todayAttendance->check_in && !$todayAttendance->check_out)
                        <span
                            class="btn btn-sm btn-success bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-2 font-monospace pe-none tabular-nums">
                            <span class="hrm-dot bg-success"></span>
                            <span>Vào ca: {{ substr($todayAttendance->check_in, 0, 5) }}</span>
                        </span>
                        <button type="button"
                            class="btn btn-warning btn-sm text-dark px-3 fw-semibold"
                            id="btnMyCheckOut" onclick="openAttendanceModal('checkout')">
                            Tan ca
                        </button>
                    @else
                        <span
                            class="btn btn-sm btn-success text-white d-inline-flex align-items-center gap-2 font-monospace pe-none px-3 tabular-nums">
                            <span class="hrm-dot bg-white"></span>
                            <span>Đã xong ca ({{ $todayAttendance->work_duration_label }})</span>
                        </span>
                        <button type="button"
                            class="btn btn-outline-secondary bg-white btn-sm px-3"
                            onclick="openAttendanceModal('checkout')" title="Cập nhật lại giờ ra">
                            Cập nhật giờ ra
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('attendance.my') }}" class="row g-3 align-items-center">
                <div class="col-sm-4 col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Tháng làm việc:</label>
                    <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-sm-4 col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Năm:</label>
                    <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                        @for($y = now()->year; $y >= now()->year - 2; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-sm-4 col-md-6 text-sm-end pt-sm-3">
                    <span class="badge bg-light text-secondary border px-3 py-2">
                        Nhân viên: <strong class="text-dark">{{ $employee->full_name }}</strong>
                        ({{ $employee->employee_code }})
                    </span>
                </div>
            </form>
        </div>
    </div>

    <div class="hrm-metrics-bar mb-3">
        <div class="hrm-metric-item py-3">
            <div class="text-muted small">Ngày công thực tế</div>
            <div class="fs-4 fw-semibold text-dark tabular-nums mt-1">
                {{ $attendances->whereIn('status', ['present', 'late', 'early_leave'])->count() }} <span
                    class="fs-6 fw-normal text-muted">ngày</span></div>
        </div>
        <div class="hrm-metric-item py-3">
            <div class="text-muted small">Đi muộn</div>
            <div class="fs-4 fw-semibold text-dark tabular-nums mt-1">{{ $attendances->where('status', 'late')->count() }}
                <span class="fs-6 fw-normal text-muted">lần</span></div>
        </div>
        <div class="hrm-metric-item py-3">
            <div class="text-muted small">Tổng phút muộn</div>
            <div class="fs-4 fw-semibold text-dark tabular-nums mt-1">{{ $attendances->sum('late_minutes') }} <span
                    class="fs-6 fw-normal text-muted">phút</span></div>
        </div>
        <div class="hrm-metric-item py-3">
            @php
                $sumWorkHours = (float) $attendances->sum('work_hours');
            @endphp
            <div class="text-muted small">Tổng giờ công</div>
            @if($sumWorkHours < 1.0)
                <div class="fs-4 fw-semibold text-dark tabular-nums mt-1">{{ (int) round($sumWorkHours * 60) }} <span
                        class="fs-6 fw-normal text-muted">phút</span></div>
            @else
                <div class="fs-4 fw-semibold text-dark tabular-nums mt-1">
                    {{ rtrim(rtrim(number_format($sumWorkHours, 2, '.', ''), '0'), '.') }} <span
                        class="fs-6 fw-normal text-muted">giờ</span></div>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark">Bảng Nhật Ký Chấm Công Chi Tiết (Tháng {{ $month }}/{{ $year }})</span>
            <button class="btn btn-sm btn-outline-secondary bg-white" onclick="window.print()">
                In bảng công
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Ngày</th>
                            <th>Thứ</th>
                            <th>Minh chứng</th>
                            <th>Ca chuẩn</th>
                            <th>Giờ vào</th>
                            <th>Giờ ra</th>
                            <th>Giờ làm</th>
                            <th>Đi muộn</th>
                            <th>Về sớm</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $att)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $att->date->format('d/m/Y') }}</td>
                                <td class="text-muted small">{{ $att->date->locale('vi')->isoFormat('dddd') }}</td>
                                <td>
                                    @if($att->photo_in)
                                        <img src="{{ $att->photo_in_url }}" alt="Minh chứng" class="rounded-circle border shadow-sm"
                                            style="width: 28px; height: 28px; object-fit: cover; cursor: pointer;"
                                            onclick="viewAttendancePhoto('{{ $att->photo_in_url }}', '{{ $employee->full_name }}', '{{ substr($att->check_in, 0, 5) }}', '{{ $att->date->format('d/m/Y') }}', '{{ $att->location }}', '{{ $att->device }}', '{{ $att->ip_address }}', '')"
                                            title="Bấm xem ảnh minh chứng">
                                    @else
                                        <span class="badge bg-light text-muted border px-2 py-1"
                                            style="font-size: 0.68rem;">1-Chạm</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $shiftConfig['start'] }} - {{ $shiftConfig['end'] }}</td>
                                <td class="font-monospace fw-medium text-dark">
                                    {{ $att->check_in ? substr($att->check_in, 0, 5) : '--:--' }}</td>
                                <td class="font-monospace fw-medium text-dark">
                                    {{ $att->check_out ? substr($att->check_out, 0, 5) : '--:--' }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $att->work_duration_label }}</span>
                                </td>
                                <td>
                                    @if($att->late_minutes > 0)
                                        <span class="text-danger small fw-semibold">+{{ $att->late_minutes }}p</span>
                                    @else
                                        <span class="text-muted small">0p</span>
                                    @endif
                                </td>
                                <td>
                                    @if($att->early_minutes > 0)
                                        <span class="text-warning-emphasis small fw-semibold">-{{ $att->early_minutes }}p</span>
                                    @else
                                        <span class="text-muted small">0p</span>
                                    @endif
                                </td>
                                <td>{!! $att->status_badge !!}</td>
                                <td>
                                    @if($att->late_minutes > 0 || !$att->check_out)
                                        <a href="{{ route('adjustments.my') }}" class="btn btn-sm btn-outline-secondary py-1 px-2"
                                            style="font-size: 0.72rem;" title="Giải trình bù giờ công">
                                            Giải trình
                                        </a>
                                    @else
                                        <span class="text-muted small">&bull;</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-4 text-muted">
                                    Chưa có dữ liệu chấm công nào trong tháng {{ $month }}/{{ $year }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('attendance.partials.camera_modal')
    @include('attendance.partials.photo_viewer_modal')

@endsection
