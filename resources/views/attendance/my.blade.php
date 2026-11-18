@extends('layouts.hrm')

@section('title', 'Bảng Chấm Công Cá Nhân - HRPro')

@section('content')
<!-- Header & Thao tác nhanh trong ngày -->
<div class="card mb-3 border-0 shadow-sm" style="border-radius: 14px;">
    <div class="card-body p-3.5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-light text-secondary border font-monospace">{{ $employee->employee_code }}</span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $employee->department->name ?? 'Phòng ban' }}</span>
                </div>
                <h4 class="fw-bold text-dark mb-1">Bảng Chấm Công Cá Nhân</h4>
                <div class="text-secondary small">
                    Theo dõi chi tiết thời gian vào/ra, số giờ làm việc thực tế và đối soát công
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('adjustments.my') }}" class="btn btn-outline-secondary bg-white btn-sm d-flex align-items-center gap-1.5 shadow-sm px-3">
                    <i class="bi bi-clock-history"></i>
                    <span>Bổ sung giờ công</span>
                </a>

                @if(!$todayAttendance || !$todayAttendance->check_in)
                    <button type="button" class="btn btn-primary btn-sm d-flex align-items-center gap-1.5 shadow-sm px-3 fw-semibold" id="btnMyCheckIn" onclick="openAttendanceModal('checkin')">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Vào ca</span>
                    </button>
                @elseif($todayAttendance->check_in && !$todayAttendance->check_out)
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 font-monospace">
                        Vào ca: {{ substr($todayAttendance->check_in, 0, 5) }}
                    </span>
                    <button type="button" class="btn btn-warning btn-sm d-flex align-items-center gap-1.5 shadow-sm text-dark px-3 fw-semibold" id="btnMyCheckOut" onclick="openAttendanceModal('checkout')">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Tan ca</span>
                    </button>
                @else
                    <span class="badge bg-success text-white px-3 py-2 shadow-sm font-monospace">
                        Đã xong ca ({{ $todayAttendance->work_hours }}h)
                    </span>
                    <button type="button" class="btn btn-outline-secondary bg-white btn-sm px-2.5 shadow-sm" onclick="openAttendanceModal('checkout')" title="Cập nhật lại giờ ra">
                        <i class="bi bi-arrow-repeat"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Selector Form & Bộ lọc tháng -->
<div class="card mb-3 border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('attendance.my') }}" class="row g-2.5 align-items-center">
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
                    <option value="2026" {{ $year == 2026 ? 'selected' : '' }}>2026</option>
                    <option value="2025" {{ $year == 2025 ? 'selected' : '' }}>2025</option>
                </select>
            </div>
            <div class="col-sm-4 col-md-6 text-sm-end pt-sm-3">
                <span class="badge bg-light text-secondary border px-3 py-2">
                    Nhân viên: <strong class="text-dark">{{ $employee->full_name }}</strong> ({{ $employee->employee_code }})
                </span>
            </div>
        </form>
    </div>
</div>

<!-- 4 Personal Monthly Stat Cards -->
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="p-3 bg-white rounded-3 border-0 shadow-sm h-100">
            <div class="text-muted small">Ngày công thực tế</div>
            <div class="fs-4 fw-bold text-dark mt-1">{{ $attendances->whereIn('status', ['present', 'late', 'early_leave'])->count() }} <span class="fs-6 fw-normal text-muted">ngày</span></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-3 bg-white rounded-3 border-0 shadow-sm h-100">
            <div class="text-muted small">Đi muộn</div>
            <div class="fs-4 fw-bold text-warning-emphasis mt-1">{{ $attendances->where('status', 'late')->count() }} <span class="fs-6 fw-normal text-muted">lần</span></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-3 bg-white rounded-3 border-0 shadow-sm h-100">
            <div class="text-muted small">Tổng phút muộn</div>
            <div class="fs-4 fw-bold text-danger mt-1">{{ $attendances->sum('late_minutes') }} <span class="fs-6 fw-normal text-muted">phút</span></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-3 bg-white rounded-3 border-0 shadow-sm h-100">
            <div class="text-muted small">Tổng giờ công</div>
            <div class="fs-4 fw-bold text-primary mt-1">{{ $attendances->sum('work_hours') }} <span class="fs-6 fw-normal text-muted">giờ</span></div>
        </div>
    </div>
</div>

<!-- Bảng dữ liệu chấm công chi tiết -->
<div class="card border-0 shadow-sm" style="border-radius: 14px;">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <span class="fw-bold text-dark">Bảng Nhật Ký Chấm Công Chi Tiết (Tháng {{ $month }}/{{ $year }})</span>
        <button class="btn btn-sm btn-outline-secondary bg-white" onclick="window.print()">
            <i class="bi bi-printer me-1"></i>In bảng công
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
                                    <img src="{{ $att->photo_in_url }}" alt="Minh chứng" class="rounded-circle border shadow-sm" style="width: 28px; height: 28px; object-fit: cover; cursor: pointer;" onclick="viewAttendancePhoto('{{ $att->photo_in_url }}', '{{ $employee->full_name }}', '{{ substr($att->check_in, 0, 5) }}', '{{ $att->date->format('d/m/Y') }}', '{{ $att->location }}', '{{ $att->device }}', '{{ $att->ip_address }}', '')" title="Bấm xem ảnh minh chứng">
                                @else
                                    <span class="badge bg-light text-muted border px-1.5 py-0.5" style="font-size: 0.68rem;">1-Chạm</span>
                                @endif
                            </td>
                            <td class="small text-muted">08:00 - 17:30</td>
                            <td class="font-monospace fw-medium text-dark">{{ $att->check_in ? substr($att->check_in, 0, 5) : '--:--' }}</td>
                            <td class="font-monospace fw-medium text-dark">{{ $att->check_out ? substr($att->check_out, 0, 5) : '--:--' }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $att->work_hours }}h</span>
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
                                    <a href="{{ route('adjustments.my') }}" class="btn btn-sm btn-outline-secondary py-0.5 px-2" style="font-size: 0.72rem;" title="Giải trình bù giờ công">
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

<!-- INCLUDED ATTENDANCE MODALS -->
@include('attendance.partials.camera_modal')
@include('attendance.partials.photo_viewer_modal')

@endsection
