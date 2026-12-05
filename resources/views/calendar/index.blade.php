@extends('layouts.hrm')

@section('title', 'Lịch làm việc')

@section('content')
    <div class="container-fluid px-0">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h4 class="fw-bold mb-1">Lịch Làm Việc</h4>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('leaves.my') }}" class="btn btn-outline-primary btn-sm">
                    Gửi đơn xin nghỉ phép
                </a>
                <a href="{{ route('adjustments.my') }}" class="btn btn-outline-secondary bg-white btn-sm">
                    Giải trình công
                </a>
            </div>
        </div>

        @if (!empty($conflicts))
            <div class="alert alert-warning hrm-alert p-3 mb-4">
                <div>
                    <h6 class="fw-bold text-dark mb-1">Cảnh Báo Thiếu Hụt Nhân Lực Do Nghỉ Trùng Lịch</h6>
                    <div class="small text-muted">Hệ thống phát hiện có các ngày trong tháng có từ 2 nhân sự trở lên trong cùng
                        một phòng ban cùng nghỉ phép:</div>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        @foreach ($conflicts as $dateKey => $items)
                            @foreach ($items as $conf)
                                <span class="badge bg-white text-dark border border-warning shadow-sm px-3 py-2"
                                    style="font-size: 0.8rem;">
                                    Ngày <b>{{ $conf['date'] }}</b>: Phòng
                                    <b>{{ $conf['department'] }}</b> ({{ $conf['count'] }} người cùng nghỉ)
                                </span>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="row g-4">

            <div class="col-lg-3 col-md-4 order-md-2">

                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="fw-bold text-dark mb-0">
                            Quỹ Phép Năm Của Tôi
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
                            <span
                                class="badge bg-success-subtle text-success fs-6 fw-bold px-2 py-1">{{ $leaveBalance['remaining'] }}
                                ngày</span>
                        </div>

                        @php
                            $usedPercent = $leaveBalance['total'] > 0 ? min(100, round(($leaveBalance['used'] / $leaveBalance['total']) * 100)) : 0;
@endphp
                        <div class="progress mb-2" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $usedPercent }}%;"
                                aria-valuenow="{{ $usedPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="fw-bold text-dark mb-0">
                            Chú Thích Ký Hiệu
                        </h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="legend-dot bg-danger"></span>
                            <span class="small text-muted">Ngày nghỉ lễ quốc gia</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="legend-dot" style="background-color: #cbd5e1; border: 1px solid #94a3b8;"></span>
                            <span class="small text-muted">Ngày cuối tuần (T7, CN)</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="legend-dot bg-primary"></span>
                            <span class="small text-muted">Nghỉ phép năm</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="legend-dot bg-warning"></span>
                            <span class="small text-muted">Nghỉ ốm hưởng BHXH</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="legend-dot bg-info"></span>
                            <span class="small text-muted">Đi công tác</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="legend-dot bg-secondary"></span>
                            <span class="small text-muted">Nghỉ không lương / Khác</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h6 class="fw-bold text-dark mb-0">
                            Ngày Lễ Trong Năm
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

            <div class="col-lg-9 col-md-8 order-md-1">
                <div class="card border-0 shadow-sm rounded-3">

                    <div class="card-header bg-white border-bottom py-3">
                        <form method="GET" action="{{ route('calendar.index') }}" class="row g-2 align-items-center">
                            <div class="col-auto">
                                <h6 class="fw-bold text-dark mb-0">Tháng {{ $month }}/{{ $year }}</h6>
                            </div>

                            <div class="col-auto ms-auto d-flex flex-wrap gap-2">
                                <select name="month" class="form-select form-select-sm w-auto"
                                    onchange="this.form.submit()">
                                    @for ($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                                    @endfor
                                </select>

                                <select name="year" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                                    @for ($y = now()->year + 1; $y >= now()->year - 2; $y--)
                                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                                    @endfor
                                </select>

                                @if ($isHr)
                                    <select name="department_id" class="form-select form-select-sm w-auto"
                                        onchange="this.form.submit()">
                                        <option value="">Tất cả phòng ban</option>
                                        @foreach ($departments as $d)
                                            <option value="{{ $d->id }}" {{ $departmentId == $d->id ? 'selected' : '' }}>
                                                {{ $d->name }}</option>
                                        @endforeach
                                    </select>
                                @endif

                                <button type="submit" class="btn btn-sm btn-light border"><i
                                        class="bi bi-funnel"></i></button>
                            </div>
                        </form>
                    </div>

                    <div class="card-body p-2">
                        <style>
                            .calendar-table {
                                width: 100%;
                                border-collapse: collapse;
                                table-layout: fixed;
                            }

                            .calendar-table th {
                                text-align: center;
                                padding: 10px 4px;
                                font-size: 0.8rem;
                                background: #f8fafc;
                                border: 1px solid #e2e8f0;
                                color: #475569;
                            }

                            .calendar-table td {
                                height: 110px;
                                vertical-align: top;
                                padding: 6px;
                                border: 1px solid #e2e8f0;
                                position: relative;
                            }

                            .calendar-table td.weekend {
                                background-color: #f8fafc;
                            }

                            .calendar-table td.holiday {
                                background-color: #fff1f2;
                            }

                            .calendar-day-num {
                                font-weight: 700;
                                font-size: 0.85rem;
                                color: #1e293b;
                                margin-bottom: 4px;
                            }

                            .legend-dot {
                                display: inline-block;
                                width: 12px;
                                height: 12px;
                                border-radius: 50%;
                                flex-shrink: 0;
                            }

                            .calendar-table td.today-cell {
                                background-color: #eff6ff;
                                box-shadow: inset 0 0 0 1.5px #3b82f6;
                            }

                            .leave-pill {
                                font-size: 0.72rem;
                                font-weight: 500;
                                padding: 2px 6px;
                                border-radius: 4px;
                                display: block;
                                width: 100%;
                                text-align: left;
                                margin-bottom: 3px;
                                white-space: nowrap;
                                overflow: hidden;
                                text-overflow: ellipsis;
                                text-decoration: none;
                                cursor: pointer;
                                transition: filter 0.15s ease, transform 0.1s ease;
                            }

                            .leave-pill:hover {
                                filter: brightness(0.95);
                                transform: translateY(-1px);
                            }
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
                                        $blankDays = $startDayOfWeek - 1;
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
                                                    $colIdx = $cell % 7;
                                                    $isWeekend = ($colIdx == 5 || $colIdx == 6);
                                                    $currentDateStr = sprintf('%04d-%02d-%02d', $year, $month, $dayCounter);
                                                    $isTodayCell = ($currentDateStr === date('Y-m-d'));
                                                    $dayMonthKey = sprintf('%02d-%02d', $dayCounter, $month);
                                                    $isHoliday = isset($holidays[$dayMonthKey]);
                                                    $leavesToday = $calendarLeaves[$currentDateStr] ?? [];
@endphp

                                                <td class="{{ $isHoliday ? 'holiday' : ($isTodayCell ? 'today-cell' : ($isWeekend ? 'weekend' : '')) }}">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span
                                                            class="calendar-day-num {{ $isHoliday || $isWeekend ? 'text-danger' : ($isTodayCell ? 'text-primary' : '') }}">{{ $dayCounter }}</span>
                                                        @if ($isHoliday)
                                                            <span class="badge bg-danger" style="font-size: 0.6rem;">Lễ</span>
                                                        @elseif ($isTodayCell)
                                                            <span class="badge bg-primary" style="font-size: 0.6rem;">Hôm nay</span>
                                                        @endif
                                                    </div>

                                                    @if ($isHoliday)
                                                        <div class="text-danger small fw-bold" style="font-size: 0.65rem;">
                                                            {{ $holidays[$dayMonthKey] }}</div>
                                                    @endif

                                                    @foreach ($leavesToday as $lv)
                                                        @php
                                                            $bgClass = match ($lv->leave_type) {
                                                                'annual' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                                                'sick' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                                                'business' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                                                                default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
                                                            };
@endphp
                                                        <button type="button" class="leave-pill {{ $bgClass }} js-leave-pill"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#leaveDetailModal"
                                                            data-name="{{ $lv->employee->full_name }}"
                                                            data-code="{{ $lv->employee->employee_code }}"
                                                            data-avatar="{{ $lv->employee->avatar_url }}"
                                                            data-dept="{{ $lv->employee->department?->name ?? 'N/A' }}"
                                                            data-position="{{ $lv->employee->position?->title ?? 'Nhân viên' }}"
                                                            data-type="{{ $lv->type_label }}"
                                                            data-type-class="{{ $bgClass }}"
                                                            data-start="{{ $lv->start_date->format('d/m/Y') }}"
                                                            data-end="{{ $lv->end_date->format('d/m/Y') }}"
                                                            data-days="{{ rtrim(rtrim((string) $lv->total_days, '0'), '.') }}"
                                                            data-reason="{{ $lv->reason }}"
                                                            data-approver="{{ $lv->approver?->name ?? 'Phòng Nhân sự (HR)' }}"
                                                            data-note="{{ $lv->approval_note ?? 'Đã phê duyệt' }}"
                                                            title="Bấm để xem chi tiết đơn nghỉ của {{ $lv->employee->full_name }}">
                                                            {{ $lv->employee->first_name }}
                                                            ({{ $lv->employee->department?->code ?? 'N/A' }})
                                                        </button>
                                                    @endforeach

                                                    @php
 $dayCounter++;
@endphp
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

    <div class="modal fade" id="leaveDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg text-start">
                <div class="modal-header border-bottom">
                    <h6 class="modal-title fw-bold">
                        Chi tiết lịch nghỉ phép
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border mb-3">
                        <img id="ldAvatar" src="" alt="" class="avatar-md rounded-circle border">
                        <div>
                            <div class="fw-bold text-dark" id="ldName">---</div>
                            <div class="small text-muted">
                                <span id="ldCode">---</span> &bull; <span id="ldPosition">---</span>
                            </div>
                            <div class="small text-primary fw-medium" id="ldDept">---</div>
                        </div>
                    </div>

                    <div class="row g-2 mb-3 small">
                        <div class="col-6">
                            <div class="text-muted mb-1">Loại nghỉ phép</div>
                            <span id="ldType" class="badge px-2 py-1">---</span>
                        </div>
                        <div class="col-6">
                            <div class="text-muted mb-1">Tổng thời gian</div>
                            <div class="fw-bold text-dark"><span id="ldDays">0</span> ngày làm việc</div>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="text-muted mb-1">Khoảng thời gian nghỉ</div>
                            <div class="fw-semibold text-dark tabular-nums">
                                <span id="ldStart">--/--/----</span> &rarr; <span id="ldEnd">--/--/----</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="small text-muted mb-1">Lý do xin nghỉ</div>
                        <div id="ldReason" class="p-3 rounded-3 bg-light border small text-dark" style="line-height: 1.55;">---</div>
                    </div>

                    <div class="pt-2 border-top small text-muted">
                        <div>Người phê duyệt: <strong class="text-dark" id="ldApprover">---</strong></div>
                        <div>Ghi chú duyệt: <span class="text-dark fst-italic" id="ldNote">---</span></div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.js-leave-pill').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('ldAvatar').src = this.dataset.avatar || '';
                document.getElementById('ldName').textContent = this.dataset.name || '---';
                document.getElementById('ldCode').textContent = this.dataset.code || '---';
                document.getElementById('ldPosition').textContent = this.dataset.position || '---';
                document.getElementById('ldDept').textContent = this.dataset.dept || '---';

                const typeBadge = document.getElementById('ldType');
                typeBadge.textContent = this.dataset.type || '---';
                typeBadge.className = 'badge px-2 py-1 ' + (this.dataset.typeClass || 'bg-secondary-subtle text-secondary');

                document.getElementById('ldDays').textContent = this.dataset.days || '0';
                document.getElementById('ldStart').textContent = this.dataset.start || '---';
                document.getElementById('ldEnd').textContent = this.dataset.end || '---';
                document.getElementById('ldReason').textContent = this.dataset.reason || '---';
                document.getElementById('ldApprover').textContent = this.dataset.approver || '---';
                document.getElementById('ldNote').textContent = this.dataset.note || '---';
            });
        });
    });
</script>
@endsection
