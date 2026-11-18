@extends('layouts.hrm')

@section('title', 'Không Gian Làm Việc Nhân Viên - HRPro')

@section('content')
@php
    $hour = (int) date('H');
    if ($hour < 12) {
        $greeting = 'Chào buổi sáng';
    } elseif ($hour < 18) {
        $greeting = 'Chào buổi chiều';
    } else {
        $greeting = 'Chào buổi tối';
    }
@endphp

<!-- 1. HERO PROFILE & CORPORATE SMART CHECK-IN WIDGET -->
<div class="card mb-4 border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
    <div class="card-body p-3.5 p-md-4">
        <div class="row align-items-center g-3">
            <!-- Left: Profile Info -->
            <div class="col-lg-7">
                <div class="d-flex align-items-start gap-3">
                    <div class="position-relative">
                        <img src="{{ $employee->avatar_url }}" alt="{{ $employee->full_name }}" class="rounded-circle border" style="width: 56px; height: 56px; object-fit: cover; border-width: 2px !important;">
                        <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle" style="width: 12px; height: 12px;" title="Tài khoản đang hoạt động"></span>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge bg-light text-dark border px-2 py-0.5 font-monospace fw-semibold" style="font-size: 0.72rem;">{{ $employee->employee_code }}</span>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5" style="font-size: 0.72rem;">{{ $employee->department->name ?? 'Phòng ban' }}</span>
                            {!! $employee->status_badge !!}
                        </div>
                        <h4 class="fw-bold text-dark mb-1">
                            {{ $greeting }}, {{ $employee->full_name }}
                        </h4>
                        <div class="text-secondary small">
                            <span>{{ $employee->position->title ?? 'Chuyên viên' }}</span>
                            <span class="text-muted mx-1.5">&bull;</span>
                            <span>Quản lý: <strong class="text-dark">{{ $employee->manager->full_name ?? 'Ban Giám Đốc' }}</strong></span>
                            <span class="text-muted mx-1.5">&bull;</span>
                            <span>{{ $employee->contract_type }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Action Links -->
                <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
                    <a href="{{ route('leaves.my') }}" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1.5 shadow-sm px-3">
                        <i class="bi bi-calendar-plus"></i>
                        <span>Đơn nghỉ phép</span>
                    </a>
                    <a href="{{ route('adjustments.my') }}" class="btn btn-sm btn-outline-secondary bg-white d-flex align-items-center gap-1.5 shadow-sm px-3">
                        <i class="bi bi-clock-history"></i>
                        <span>Bổ sung công</span>
                    </a>
                    <a href="{{ route('payrolls.my') }}" class="btn btn-sm btn-outline-secondary bg-white d-flex align-items-center gap-1.5 shadow-sm px-3">
                        <i class="bi bi-receipt"></i>
                        <span>Phiếu lương</span>
                    </a>
                    <a href="{{ route('profile.show') }}" class="btn btn-sm btn-outline-secondary bg-white d-flex align-items-center gap-1.5 shadow-sm px-3">
                        <i class="bi bi-person"></i>
                        <span>Hồ sơ</span>
                    </a>
                </div>
            </div>

            <!-- Right: Corporate Smart Check-in Widget (Chuẩn Base.vn / Workday) -->
            <div class="col-lg-5">
                <div class="p-3.5 rounded-3 border" style="background-color: #f8fafc; border-color: #e2e8f0 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="text-secondary small fw-medium">
                            {{ \Carbon\Carbon::now()->translatedFormat('l, d/m/Y') }}
                        </div>
                        <div class="font-monospace fw-bold text-dark fs-6" id="empLiveClock">
                            --:--:--
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between py-1.5 border-top border-bottom border-light-subtle mb-3">
                        <span class="small text-muted">Ca làm việc:</span>
                        <span class="small fw-semibold text-dark">08:00 - 17:30 (Chuẩn 8h)</span>
                    </div>

                    <!-- Attendance Action State -->
                    @if(!$todayAttendance || !$todayAttendance->check_in)
                        <!-- State 1: Chưa vào ca -->
                        <div class="d-flex flex-column gap-2">
                            <button type="button" class="btn btn-primary w-100 py-2.5 fw-semibold d-flex align-items-center justify-content-center gap-2 shadow-sm" id="btnEmpCheckIn" onclick="openAttendanceModal('checkin')">
                                <i class="bi bi-box-arrow-in-right fs-5"></i>
                                <span>Vào ca làm việc</span>
                            </button>
                            <div class="text-center text-muted small" style="font-size: 0.73rem;">
                                Chụp ảnh camera &bull; Tải ảnh minh chứng &bull; Điểm danh nhanh
                            </div>
                        </div>
                    @elseif($todayAttendance->check_in && !$todayAttendance->check_out)
                        <!-- State 2: Đang trong ca làm việc -->
                        <div class="d-flex flex-column gap-2">
                            <div class="p-2.5 rounded bg-success-subtle border border-success-subtle d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="spinner-grow spinner-grow-sm text-success" role="status" style="width: 8px; height: 8px;"></span>
                                    <span class="small fw-semibold text-success">Đang trong ca làm việc</span>
                                </div>
                                <span class="badge bg-success text-white font-monospace">Vào lúc {{ substr($todayAttendance->check_in, 0, 5) }}</span>
                            </div>

                            <button type="button" class="btn btn-warning w-100 py-2.5 fw-semibold text-dark d-flex align-items-center justify-content-center gap-2 shadow-sm" id="btnEmpCheckOut" onclick="openAttendanceModal('checkout')">
                                <i class="bi bi-box-arrow-right fs-5"></i>
                                <span>Tan ca (Check-out)</span>
                            </button>
                            <div class="text-center text-muted small" style="font-size: 0.73rem;">
                                Quy định tan ca: 17:30 &bull; Bấm xác nhận khi kết thúc giờ làm
                            </div>
                        </div>
                    @else
                        <!-- State 3: Đã hoàn tất ca hôm nay -->
                        <div class="p-3 rounded bg-success-subtle border border-success-subtle text-center">
                            <div class="text-success fw-bold d-flex align-items-center justify-content-center gap-1.5 mb-1">
                                <i class="bi bi-check-circle-fill fs-5"></i>
                                <span>Đã hoàn thành ca hôm nay</span>
                            </div>
                            <div class="text-secondary small mb-2" style="font-size: 0.78rem;">
                                Vào ca: <strong class="text-dark">{{ substr($todayAttendance->check_in, 0, 5) }}</strong> &bull; 
                                Tan ca: <strong class="text-dark">{{ substr($todayAttendance->check_out, 0, 5) }}</strong> &bull; 
                                Tổng: <strong class="text-primary">{{ $todayAttendance->work_hours }}h</strong>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary bg-white px-3" onclick="openAttendanceModal('checkout')">
                                <i class="bi bi-arrow-repeat me-1"></i>Cập nhật lại giờ ra
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. FOUR CORE PERSONAL METRICS -->
<div class="row g-3 mb-4">
    <!-- Metric 1: Công tháng -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
            <div class="card-body p-3.5">
                <div class="d-flex align-items-center justify-content-between text-muted small mb-1">
                    <span>Công tháng thực tế</span>
                    <span class="badge bg-primary-subtle text-primary p-1.5 rounded-circle"><i class="bi bi-calendar-check"></i></span>
                </div>
                <div class="fs-4 fw-bold text-dark">{{ $workDaysCount }} <span class="fs-6 fw-normal text-muted">/ 22 ngày</span></div>
                <div class="progress mt-2" style="height: 5px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ min(100, round(($workDaysCount / 22) * 100)) }}%"></div>
                </div>
                <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Đạt {{ min(100, round(($workDaysCount / 22) * 100)) }}% định mức</small>
            </div>
        </div>
    </div>

    <!-- Metric 2: Phép năm -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
            <div class="card-body p-3.5">
                <div class="d-flex align-items-center justify-content-between text-muted small mb-1">
                    <span>Phép năm còn lại</span>
                    <span class="badge bg-success-subtle text-success p-1.5 rounded-circle"><i class="bi bi-umbrella"></i></span>
                </div>
                <div class="fs-4 fw-bold text-success">{{ $employee->remaining_annual_leave_days }} <span class="fs-6 fw-normal text-muted">/ {{ $employee->annual_leave_total }} ngày</span></div>
                <div class="text-muted small mt-2" style="font-size: 0.72rem;">Nghỉ phép hưởng 100% lương</div>
            </div>
        </div>
    </div>

    <!-- Metric 3: Kỷ luật chuyên cần -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
            <div class="card-body p-3.5">
                <div class="d-flex align-items-center justify-content-between text-muted small mb-1">
                    <span>Kỷ luật chuyên cần</span>
                    <span class="badge bg-warning-subtle text-warning-emphasis p-1.5 rounded-circle"><i class="bi bi-alarm"></i></span>
                </div>
                @if($lateDaysCount == 0)
                    <div class="fs-4 fw-bold text-success">100% Đúng giờ</div>
                    <small class="text-success d-block mt-2" style="font-size: 0.72rem;">Không đi muộn trong tháng này</small>
                @else
                    <div class="fs-4 fw-bold text-warning-emphasis">{{ $lateDaysCount }} <span class="fs-6 fw-normal text-muted">lần muộn</span></div>
                    <small class="text-danger d-block mt-2" style="font-size: 0.72rem;">Tổng {{ $totalLateMinutes }} phút cần giải trình</small>
                @endif
            </div>
        </div>
    </div>

    <!-- Metric 4: Lương cơ sở -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
            <div class="card-body p-3.5">
                <div class="d-flex align-items-center justify-content-between text-muted small mb-1">
                    <span>Lương cơ sở HĐLĐ</span>
                    <span class="badge bg-info-subtle text-info p-1.5 rounded-circle"><i class="bi bi-cash"></i></span>
                </div>
                <div class="fs-5 fw-bold text-dark mt-1">{{ $employee->formatted_salary }}</div>
                <a href="{{ route('payrolls.my') }}" class="small text-primary text-decoration-none d-inline-block mt-2" style="font-size: 0.75rem;">
                    Bảng lương chi tiết &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<!-- 3. WEEKLY WORK SCHEDULE STRIP (Thứ 2 đến Thứ 6) -->
<div class="card mb-4 border-0 shadow-sm" style="border-radius: 14px;">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <div class="fw-bold text-dark">Tiến Độ Tuần Này</div>
        <span class="text-muted small">Định mức 8.0 giờ / ngày</span>
    </div>
    <div class="card-body p-3">
        <div class="row g-2 text-center">
            @foreach($weeklyDays as $wDay)
                @php
                    $isToday = $wDay['is_today'];
                    $att = $wDay['attendance'];
                @endphp
                <div class="col">
                    <div class="p-2.5 rounded-3 border h-100 {{ $isToday ? 'bg-primary-subtle bg-opacity-25 border-primary' : ($att ? 'bg-white' : 'bg-light bg-opacity-50') }}">
                        <div class="small fw-bold {{ $isToday ? 'text-primary' : 'text-dark' }} mb-0.5">
                            {{ $wDay['date']->locale('vi')->isoFormat('dddd') }}
                        </div>
                        <div class="text-muted small mb-2" style="font-size: 0.72rem;">
                            {{ $wDay['date']->format('d/m') }}
                        </div>

                        @if($att && $att->check_in)
                            <span class="badge bg-success-subtle text-success border border-success-subtle py-1 px-2 d-block text-truncate" style="font-size: 0.7rem;">
                                {{ substr($att->check_in, 0, 5) }} ({{ $att->work_hours }}h)
                            </span>
                        @elseif($isToday)
                            <span class="badge bg-primary text-white py-1 px-2 d-block" style="font-size: 0.7rem;">
                                Hôm nay
                            </span>
                        @elseif($wDay['is_past'])
                            <span class="badge bg-secondary-subtle text-secondary py-1 px-2 d-block" style="font-size: 0.7rem;">
                                Nghỉ
                            </span>
                        @else
                            <span class="text-muted small d-block py-0.5" style="font-size: 0.7rem;">
                                08:00 - 17:30
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- 4. TWO MAIN BUSINESS COLUMNS -->
<div class="row g-3 mb-4">
    <!-- LEFT: RECENT ATTENDANCE HISTORY (5 NGÀY GẦN NHẤT) -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <div class="fw-bold text-dark">Lịch Sử Điểm Danh Gần Đây</div>
                <a href="{{ route('attendance.my') }}" class="small text-primary text-decoration-none">
                    Xem tất cả &rarr;
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Ngày</th>
                                <th>Minh chứng</th>
                                <th>Giờ vào</th>
                                <th>Giờ ra</th>
                                <th>Giờ công</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttendances as $rAtt)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $rAtt->date->format('d/m/Y') }}</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">{{ $rAtt->date->locale('vi')->isoFormat('dddd') }}</div>
                                    </td>
                                    <td>
                                        @if($rAtt->photo_in)
                                            <img src="{{ $rAtt->photo_in_url }}" alt="Snapshot" class="rounded-circle border shadow-sm" style="width: 28px; height: 28px; object-fit: cover; cursor: pointer;" onclick="viewAttendancePhoto('{{ $rAtt->photo_in_url }}', '{{ $employee->full_name }}', '{{ substr($rAtt->check_in, 0, 5) }}', '{{ $rAtt->date->format('d/m/Y') }}', '{{ $rAtt->location }}', '{{ $rAtt->device }}', '{{ $rAtt->ip_address }}', '')" title="Bấm xem ảnh minh chứng">
                                        @else
                                            <span class="badge bg-light text-muted border px-1.5 py-0.5" style="font-size: 0.68rem;">1-Chạm</span>
                                        @endif
                                    </td>
                                    <td class="font-monospace fw-medium">{{ $rAtt->check_in ? substr($rAtt->check_in, 0, 5) : '--:--' }}</td>
                                    <td class="font-monospace fw-medium">{{ $rAtt->check_out ? substr($rAtt->check_out, 0, 5) : '--:--' }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $rAtt->work_hours }}h</span>
                                    </td>
                                    <td>{!! $rAtt->status_badge !!}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted small">
                                        Chưa có bản ghi điểm danh nào.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-top p-2.5 text-center">
                <a href="{{ route('adjustments.my') }}" class="small text-decoration-none text-secondary">
                    Quên điểm danh hoặc cần sửa công? <strong class="text-primary">Gửi giải trình tại đây</strong>
                </a>
            </div>
        </div>
    </div>

    <!-- RIGHT: LEAVE REQUESTS & TEAM MEMBERS -->
    <div class="col-lg-5">
        <!-- Card: Recent Leave Requests -->
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 14px;">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <div class="fw-bold text-dark">Đơn Nghỉ Phép Gần Đây</div>
                <a href="{{ route('leaves.my') }}" class="small text-primary text-decoration-none">
                    Xem tất cả &rarr;
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Loại phép</th>
                                <th>Thời gian</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myLeaves->take(3) as $lv)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $lv->type_label }}</div>
                                        <div class="text-muted" style="font-size: 0.7rem;">{{ $lv->total_days }} ngày</div>
                                    </td>
                                    <td class="small fw-medium">
                                        {{ $lv->start_date->format('d/m') }} - {{ $lv->end_date->format('d/m/Y') }}
                                    </td>
                                    <td>{!! $lv->status_badge !!}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted small">
                                        Chưa có đơn nghỉ phép nào.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Card: Team Members (Đồng nghiệp cùng phòng ban) -->
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <div class="fw-bold text-dark">Đồng Nghiệp Trong Phòng</div>
                <span class="badge bg-light text-secondary border">{{ $teammates->count() }} thành viên</span>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-column gap-2.5">
                    @forelse($teammates as $mate)
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2.5">
                                <img src="{{ $mate->avatar_url }}" alt="{{ $mate->full_name }}" class="rounded-circle border" style="width: 34px; height: 34px; object-fit: cover;">
                                <div>
                                    <div class="fw-semibold text-dark small">{{ $mate->full_name }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $mate->position->title ?? 'Chuyên viên' }}</div>
                                </div>
                            </div>
                            <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.68rem;">{{ $mate->employee_code }}</span>
                        </div>
                    @empty
                        <div class="text-center text-muted small py-2">Chưa có thông tin đồng nghiệp.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 5. COMPANY BULLETIN / ANNOUNCEMENTS -->
@if($announcements->count() > 0)
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <div class="fw-bold text-dark">Bảng Tin & Thông Báo Công Ty</div>
            <span class="badge bg-primary text-white" style="font-size: 0.7rem;">Mới</span>
        </div>
        <div class="card-body p-3 p-md-4">
            <div class="row g-3">
                @foreach($announcements->take(2) as $ann)
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border h-100 bg-light bg-opacity-50">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.7rem;">{{ $ann->category }}</span>
                                <span class="text-muted small" style="font-size: 0.72rem;">{{ $ann->created_at ? $ann->created_at->format('d/m/Y') : '18/11/2026' }}</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1.5">{{ $ann->title }}</h6>
                            <p class="text-secondary small mb-0" style="line-height: 1.5;">
                                {{ Str::limit($ann->content, 140) }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<!-- INCLUDED ATTENDANCE MODALS -->
@include('attendance.partials.camera_modal')
@include('attendance.partials.photo_viewer_modal')

@endsection

@section('scripts')
<script>
    // Live ticking clock
    function updateEmpLiveClock() {
        const el = document.getElementById('empLiveClock');
        if (!el) return;
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const s = String(now.getSeconds()).padStart(2, '0');
        el.textContent = `${h}:${m}:${s}`;
    }
    setInterval(updateEmpLiveClock, 1000);
    updateEmpLiveClock();
</script>
@endsection
