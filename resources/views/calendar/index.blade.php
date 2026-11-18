@extends('layouts.hrm')

@section('title', 'Lịch làm việc & Lịch nghỉ phép')

@section('content')
<div class="container-fluid px-0">

    <!-- Page Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Lịch Làm Việc & Lịch Nghỉ Phép</h4>
            <p class="text-muted small mb-0">Theo dõi kế hoạch làm việc, ngày nghỉ lễ, phép năm và phát hiện xung đột nhân sự theo phòng ban.</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('leaves.my') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-send me-1"></i> Gửi đơn xin nghỉ phép
            </a>
            <a href="{{ route('adjustments.my') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-clock-history me-1"></i> Giải trình công
            </a>
        </div>
    </div>

    <!-- Alert / Cảnh báo trùng lịch phòng ban -->
    @if (!empty($conflicts))
        <div class="alert alert-warning border-0 shadow-sm d-flex align-items-start gap-3 p-3 mb-4 rounded-3">
            <div class="fs-4 text-warning"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <div class="flex-grow-1">
                <h6 class="fw-bold text-dark mb-1">Cảnh Báo Thiếu Hụt Nhân Lực Do Nghỉ Trùng Lịch</h6>
                <div class="small text-muted">Hệ thống phát hiện có các ngày trong tháng có từ 2 nhân sự trở lên trong cùng một phòng ban cùng nghỉ phép:</div>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @foreach ($conflicts as $dateKey => $items)
                        @foreach ($items as $conf)
                            <span class="badge bg-white text-dark border border-warning shadow-sm px-2.5 py-1.5" style="font-size: 0.8rem;">
                                <i class="bi bi-calendar-x text-danger me-1"></i> Ngày <b>{{ $conf['date'] }}</b>: Phòng <b>{{ $conf['department'] }}</b> ({{ $conf['count'] }} người cùng nghỉ)
                            </span>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Cột Phải: Thống kê Quỹ Phép Năm Cá Nhân -->
        <div class="col-lg-3 col-md-4 order-md-2">
            <!-- Thẻ Quỹ Phép Năm -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-wallet2 text-primary"></i> Quỹ Phép Năm Của Tôi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Tiêu chuẩn cả năm:</span>
                        <span class="fw-bold text-dark">{{ $leaveBalance['total'] }} ngày</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Đã sử dụng:</span>
                        <span class="badge bg-danger-subtle text-danger">{{ $leaveBalance['used'] }} ngày</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted small">Còn lại:</span>
                        <span class="badge bg-success-subtle text-success fs-6 fw-bold px-2 py-1">{{ $leaveBalance['remaining'] }} ngày</span>
                    </div>

                    @php
                        $usedPercent = $leaveBalance['total'] > 0 ? min(100, round(($leaveBalance['used'] / $leaveBalance['total']) * 100)) : 0;
                    @endphp
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $usedPercent }}%;" aria-valuenow="{{ $usedPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="text-end small text-muted" style="font-size: 0.75rem;">Đã sử dụng {{ $usedPercent }}% quỹ phép</div>
                </div>
            </div>

            <!-- Chú thích Lịch (Legend) -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-palette text-secondary"></i> Chú Thích Ký Hiệu
                    </h6>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-danger p-2 rounded-circle" style="width: 12px; height: 12px;"></span>
                        <span class="small text-muted">Ngày nghỉ lễ quốc gia</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-secondary-subtle p-2 rounded-circle" style="width: 12px; height: 12px;"></span>
                        <span class="small text-muted">Ngày cuối tuần (T7, CN)</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-primary p-2 rounded-circle" style="width: 12px; height: 12px;"></span>
                        <span class="small text-muted">Nghỉ phép năm (Annual)</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-warning p-2 rounded-circle" style="width: 12px; height: 12px;"></span>
                        <span class="small text-muted">Nghỉ ốm hưởng BHXH (Sick)</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-info p-2 rounded-circle" style="width: 12px; height: 12px;"></span>
                        <span class="small text-muted">Đi công tác (Business Trip)</span>
                    </div>
                </div>
            </div>

            <!-- Ngày Lễ Trong Năm -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-flag text-danger"></i> Ngày Lễ Trong Năm
                    </h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush small">
                        @foreach ($holidays as $d => $hName)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                                <span class="text-dark fw-medium">{{ $hName }}</span>
                                <span class="badge bg-light text-muted border">{{ $d }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Cột Trái: Bảng Lưới Lịch Tháng (Calendar Grid) -->
        <div class="col-lg-9 col-md-8 order-md-1">
            <div class="card border-0 shadow-sm rounded-3">
                <!-- Bộ lọc Tháng/Năm & Phòng ban -->
                <div class="card-header bg-white border-bottom py-3">
                    <form method="GET" action="{{ route('calendar.index') }}" class="row g-2 align-items-center">
                        <div class="col-auto">
                            <h6 class="fw-bold text-dark mb-0">Tháng {{ $month }}/{{ $year }}</h6>
                        </div>

                        <div class="col-auto ms-auto d-flex gap-2">
                            <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                                @endfor
                            </select>

                            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="2026" {{ $year == 2026 ? 'selected' : '' }}>Năm 2026</option>
                                <option value="2025" {{ $year == 2025 ? 'selected' : '' }}>Năm 2025</option>
                            </select>

                            @if ($isHr)
                                <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="">Tất cả phòng ban</option>
                                    @foreach ($departments as $d)
                                        <option value="{{ $d->id }}" {{ $departmentId == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            @endif

                            <button type="submit" class="btn btn-sm btn-light border"><i class="bi bi-funnel"></i></button>
                        </div>
                    </form>
                </div>

                <div class="card-body p-2">
                    <style>
                        .calendar-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
                        .calendar-table th { text-align: center; padding: 10px 4px; font-size: 0.8rem; background: #f8fafc; border: 1px solid #e2e8f0; color: #475569; }
                        .calendar-table td { height: 110px; vertical-align: top; padding: 6px; border: 1px solid #e2e8f0; position: relative; }
                        .calendar-table td.weekend { background-color: #f8fafc; }
                        .calendar-table td.holiday { background-color: #fff1f2; }
                        .calendar-day-num { font-weight: 700; font-size: 0.85rem; color: #1e293b; margin-bottom: 4px; }
                        .leave-pill { font-size: 0.72rem; font-weight: 500; padding: 2px 6px; border-radius: 4px; display: block; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-decoration: none; }
                    </style>

                    <div class="table-responsive">
                        <table class="calendar-table">
                            <thead>
                                <tr>
                                    <th>Thứ Hai</th>
                                    <th>Thứ Ba</th>
                                    <th>Thứ Tư</th>
                                    <th>Thứ Năm</th>
                                    <th>Thứ Sáu</th>
                                    <th class="text-danger">Thứ Bảy</th>
                                    <th class="text-danger">Chủ Nhật</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $dayCounter = 1;
                                    $blankDays = $startDayOfWeek - 1; // Số ô trống trước ngày 1
                                    $totalCells = ceil(($daysInMonth + $blankDays) / 7) * 7;
                                @endphp

                                @for ($cell = 0; $cell < $totalCells; $cell++)
                                    @if ($cell % 7 == 0)
                                        <tr>
                                    @endif

                                    @if ($cell < $blankDays || $dayCounter > $daysInMonth)
                                        <td class="bg-light-subtle"></td>
                                    @else
                                        @php
                                            $colIdx = $cell % 7; // 5: Sat, 6: Sun
                                            $isWeekend = ($colIdx == 5 || $colIdx == 6);
                                            $currentDateStr = sprintf('%04d-%02d-%02d', $year, $month, $dayCounter);
                                            $dayMonthKey = sprintf('%02d-%02d', $dayCounter, $month);
                                            $isHoliday = isset($holidays[$dayMonthKey]);
                                            $leavesToday = $calendarLeaves[$currentDateStr] ?? [];
                                        @endphp

                                        <td class="{{ $isHoliday ? 'holiday' : ($isWeekend ? 'weekend' : '') }}">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="calendar-day-num {{ $isHoliday || $isWeekend ? 'text-danger' : '' }}">{{ $dayCounter }}</span>
                                                @if ($isHoliday)
                                                    <span class="badge bg-danger" style="font-size: 0.6rem;">Lễ</span>
                                                @endif
                                            </div>

                                            @if ($isHoliday)
                                                <div class="text-danger small fw-bold" style="font-size: 0.65rem;">{{ $holidays[$dayMonthKey] }}</div>
                                            @endif

                                            <!-- Danh sách nhân viên nghỉ trong ngày -->
                                            @foreach ($leavesToday as $lv)
                                                @php
                                                    $bgClass = match($lv->leave_type) {
                                                        'annual' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                                        'sick' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                                        'business' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                                                        default => 'bg-secondary-subtle text-secondary',
                                                    };
                                                @endphp
                                                <div class="leave-pill {{ $bgClass }}" title="{{ $lv->employee->full_name }} ({{ $lv->employee->department->name }}): {{ $lv->reason }}">
                                                    <i class="bi bi-person-fill"></i> {{ $lv->employee->first_name }} ({{ $lv->employee->department->code }})
                                                </div>
                                            @endforeach

                                            @php $dayCounter++; @endphp
                                        </td>
                                    @endif

                                    @if ($cell % 7 == 6)
                                        </tr>
                                    @endif
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
