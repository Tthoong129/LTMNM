@extends('layouts.hrm')

@section('title', 'Quản lý Bảng lương - HRPro')

@section('styles')
    <style>
        .payroll-table th {
            font-size: 0.68rem !important;
            padding: 0.55rem 0.4rem !important;
            white-space: nowrap;
            letter-spacing: 0.01em;
        }

        .payroll-table td {
            font-size: 0.78rem !important;
            padding: 0.5rem 0.4rem !important;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .payroll-table .payroll-emp-col {
            min-width: 145px;
            max-width: 185px;
        }

        .payroll-table .payroll-actions-col {
            position: sticky;
            right: 0;
            background-color: #ffffff;
            z-index: 2;
            box-shadow: -4px 0 6px -4px rgba(15, 23, 42, 0.08);
        }

        .payroll-table thead th.payroll-actions-col {
            background-color: #fafbff;
            z-index: 3;
        }

        .payroll-table tbody tr:hover td.payroll-actions-col {
            background-color: #fafaff;
        }

        .payroll-table .payroll-action-btn {
            padding: 0.2rem 0.42rem !important;
            font-size: 0.75rem !important;
            line-height: 1.25;
        }
    </style>
@endsection

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0">Bảng tổng hợp tiền lương</h4>
            <small class="text-muted">Công chuẩn Tháng {{ $month }}/{{ $year }}: <strong
                    class="text-dark">{{ $standardDaysPreview }} ngày</strong> &bull; Biểu thuế TNCN lũy tiến 7 bậc &bull;
                Trần BHXH {{ number_format($payrollConfig['social_insurance_ceiling'], 0, ',', '.') }} ₫</small>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            @if($isPeriodLocked)
                <span
                    class="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-2 px-3 py-2">
                    <span class="hrm-dot bg-success"></span>
                    <span>Kỳ lương đã chi trả &amp; khóa sổ</span>
                </span>
            @else
                <form action="{{ route('payrolls.generate') }}" method="POST"
                    onsubmit="return confirm('Hệ thống sẽ đồng bộ dữ liệu chấm công thực tế, phép năm hưởng lương và tính toán lại bảng lương Tháng {{ $month }}/{{ $year }} (giữ nguyên các phiếu đã chuyển khoản). Bạn có chắc chắn?')">
                    @csrf
                    <input type="hidden" name="month" value="{{ $month }}">
                    <input type="hidden" name="year" value="{{ $year }}">
                    <button type="submit" class="btn btn-primary">
                        {{ $periodTotalCount > 0 ? 'Tính lại bảng lương' : 'Khởi tạo bảng lương nháp' }}
                    </button>
                </form>

                @if($periodDraftCount > 0)
                    <form action="{{ route('payrolls.confirmPeriod') }}" method="POST"
                        onsubmit="return confirm('Chốt toàn bộ {{ $periodDraftCount }} phiếu lương nháp Tháng {{ $month }}/{{ $year }}? Sau khi chốt, nhân viên sẽ xem được phiếu lương của mình.')">
                        @csrf
                        <input type="hidden" name="month" value="{{ $month }}">
                        <input type="hidden" name="year" value="{{ $year }}">
                        <button type="submit" class="btn btn-outline-primary bg-white">
                            Chốt kỳ lương ({{ $periodDraftCount }})
                        </button>
                    </form>
                @elseif($periodConfirmedCount > 0)
                    <form action="{{ route('payrolls.markPaidPeriod') }}" method="POST"
                        onsubmit="return confirm('Xác nhận đã chuyển khoản toàn bộ {{ $periodConfirmedCount }} phiếu lương Tháng {{ $month }}/{{ $year }}? Kỳ lương sẽ được khóa sổ sau khi xác nhận.')">
                        @csrf
                        <input type="hidden" name="month" value="{{ $month }}">
                        <input type="hidden" name="year" value="{{ $year }}">
                        <button type="submit" class="btn btn-success">
                            Xác nhận chi trả ({{ $periodConfirmedCount }})
                        </button>
                    </form>
                @endif
            @endif

            <button type="button" class="btn btn-outline-secondary bg-white"
                data-bs-toggle="modal" data-bs-target="#payrollConfigModal">
                Cấu hình tham số
            </button>

            @if($periodTotalCount > 0)
                <a href="{{ route('payrolls.export.csv', ['month' => $month, 'year' => $year]) }}"
                    class="btn btn-outline-success bg-white">
                    Xuất Excel/CSV
                </a>
            @endif
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body p-2 p-md-3">
            <form method="GET" action="{{ route('payrolls.index') }}" class="row g-2 align-items-end">
                <div class="col-6 col-md-2 col-xl-1">
                    <label class="form-label small fw-semibold text-muted mb-1">Tháng:</label>
                    <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>T{{ $m }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-6 col-md-2 col-xl-1">
                    <label class="form-label small fw-semibold text-muted mb-1">Năm:</label>
                    <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                        @for($y = now()->year; $y >= now()->year - 2; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3 col-xl-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Phòng ban:</label>
                    <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Tất cả phòng ban</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-xl-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Trạng thái:</label>
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Bản nháp</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Đã chốt lương
                        </option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Đã chuyển khoản</option>
                    </select>
                </div>
                <div class="col-md-3 col-xl-4">
                    <label class="form-label small fw-semibold text-muted mb-1">Tìm kiếm nhân viên:</label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Tên hoặc mã nhân viên...">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                    </div>
                </div>
                <div class="col-md-12 col-xl-1">
                    @if(request()->hasAny(['department_id', 'status', 'search']))
                        <a href="{{ route('payrolls.index', ['month' => $month, 'year' => $year]) }}"
                            class="btn btn-sm btn-outline-secondary w-100" title="Đặt lại bộ lọc">
                            Đặt lại
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="hrm-metrics-bar mb-4">
        <div class="hrm-metric-item">
            <div class="text-muted small mb-1">Thực lĩnh (Net)</div>
            <div class="fs-5 fw-semibold text-dark tabular-nums">{{ number_format($totalNetSalary, 0, ',', '.') }} ₫</div>
            <small class="text-muted">{{ $totalEmployees }} nhân sự</small>
        </div>

        <div class="hrm-metric-item">
            <div class="text-muted small mb-1">Lương cơ bản</div>
            <div class="fs-5 fw-semibold text-dark tabular-nums">{{ number_format($totalBaseSalary, 0, ',', '.') }} ₫</div>
            <small class="text-muted">Theo hợp đồng</small>
        </div>

        <div class="hrm-metric-item">
            <div class="text-muted small mb-1">Khen thưởng (+)</div>
            <div class="fs-5 fw-semibold text-dark tabular-nums">{{ number_format($totalBonus, 0, ',', '.') }} ₫</div>
            <small class="text-muted">KPI &amp; dự án</small>
        </div>

        <div class="hrm-metric-item">
            <div class="text-muted small mb-1">Khấu trừ / Phạt (-)</div>
            <div class="fs-5 fw-semibold text-dark tabular-nums">{{ number_format($totalDeduction, 0, ',', '.') }} ₫</div>
            <small class="text-muted">Vi phạm / Trừ</small>
        </div>

        <div class="hrm-metric-item">
            <div class="text-muted small mb-1">Đóng BHXH</div>
            <div class="fs-5 fw-semibold text-dark tabular-nums">{{ number_format($totalInsurance, 0, ',', '.') }} ₫</div>
            <small class="text-muted">10.5% lương BH</small>
        </div>

        <div class="hrm-metric-item">
            <div class="text-muted small mb-1">Làm thêm (OT)</div>
            <div class="fs-5 fw-semibold text-dark tabular-nums">{{ number_format($totalOvertimePay, 0, ',', '.') }} ₫</div>
            <small class="text-muted">Hệ số 150%</small>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark">So Sánh Quỹ Lương Giữa Các Kỳ Chi Trả</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 font-monospace" style="font-size: 0.8125rem;">
                    <thead class="table-light text-uppercase small text-muted font-sans-serif">
                        <tr>
                            <th>Kỳ Lương</th>
                            <th>Số Nhân Sự</th>
                            <th>Tổng Thực Lĩnh (Net)</th>
                            <th>Tổng Tiền Làm Thêm (OT)</th>
                            <th>Trích Đóng BHXH (10.5%)</th>
                            <th>Thuế TNCN Đã Thu</th>
                            <th>Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monthComparisons as $mc)
                            <tr
                                class="{{ ($mc->month == $month && $mc->year == $year) ? 'table-primary-subtle fw-bold' : '' }}">
                                <td class="font-sans-serif">
                                    <a href="{{ route('payrolls.index', ['month' => $mc->month, 'year' => $mc->year]) }}"
                                        class="text-decoration-none fw-bold {{ ($mc->month == $month && $mc->year == $year) ? 'text-primary' : 'text-dark' }}">
                                        Tháng {{ $mc->month }}/{{ $mc->year }}
                                        @if($mc->month == $month && $mc->year == $year)
                                            <span class="badge bg-primary text-white ms-1" style="font-size: 0.65rem;">Đang
                                                chọn</span>
                                        @endif
                                    </a>
                                </td>
                                <td>{{ $mc->emp_count }} nhân sự</td>
                                <td class="text-success fw-bold">{{ number_format($mc->total_net, 0, ',', '.') }} ₫</td>
                                <td class="text-warning-emphasis">{{ number_format($mc->total_ot, 0, ',', '.') }} ₫</td>
                                <td class="text-info-emphasis">{{ number_format($mc->total_insurance, 0, ',', '.') }} ₫</td>
                                <td class="text-secondary">{{ number_format($mc->total_tax, 0, ',', '.') }} ₫</td>
                                <td>
                                    @if((int) $mc->paid_count === (int) $mc->emp_count && (int) $mc->emp_count > 0)
                                        <span class="badge bg-success">Đã chi trả</span>
                                    @elseif((int) $mc->draft_count === (int) $mc->emp_count)
                                        <span class="badge bg-secondary-subtle text-secondary border">Bản nháp</span>
                                    @elseif((int) $mc->draft_count > 0)
                                        <span
                                            class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Đang
                                            xử lý ({{ $mc->draft_count }} nháp)</span>
                                    @else
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Đã chốt
                                            lương</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card mb-3 border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark">Bảng Lương Tháng {{ $month }}/{{ $year }}</span>
            <span class="badge bg-light text-secondary border">Tổng {{ $payrolls->count() }} bản ghi</span>
        </div>
        <div class="table-responsive">
            <table class="table table-custom payroll-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="payroll-emp-col">Nhân viên</th>
                        <th class="text-end">Lương CB</th>
                        <th class="text-center">Công</th>
                        <th class="text-end">OT</th>
                        <th class="text-end">Phụ cấp</th>
                        <th class="text-end">Thưởng</th>
                        <th class="text-end">Khấu trừ</th>
                        <th class="text-end">Muộn</th>
                        <th class="text-end">BHXH</th>
                        <th class="text-end">Thuế TNCN</th>
                        <th class="text-end">Thực lĩnh</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-end payroll-actions-col">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $p)
                        @php
                            $actualDaysLabel = rtrim(rtrim(number_format((float) $p->actual_days, 2, '.', ''), '0'), '.');
                        @endphp
                        <tr>
                            <td class="payroll-emp-col">
                                <a href="{{ route('employees.show', $p->employee->id) }}"
                                    class="fw-semibold text-dark text-decoration-none d-block text-truncate">
                                    {{ $p->employee->full_name }}
                                </a>
                                <div class="text-muted text-truncate" style="font-size: 0.69rem;">
                                    <span class="fw-medium">{{ $p->employee->department->code ?? 'N/A' }}</span>
                                    &bull; {{ $p->employee->position->title ?? 'NV' }}
                                </div>
                            </td>
                            <td class="text-end fw-medium text-dark">{{ $p->formatted_base_salary }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border"
                                    style="font-size: 0.7rem;">{{ $actualDaysLabel }}/{{ $p->standard_days }}</span>
                                @if($p->employee->is_attendance_exempt)
                                    <div class="text-info-emphasis" style="font-size: 0.65rem;">Miễn công</div>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($p->overtime_pay > 0)
                                    <span class="text-success fw-semibold">+{{ $p->formatted_overtime_pay }}</span>
                                    <div class="text-muted" style="font-size: 0.65rem;">{{ $p->overtime_hours }}h</div>
                                @else
                                    <span class="text-muted">--</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($p->allowance > 0)
                                    <span class="text-primary fw-medium">+{{ $p->formatted_allowance }}</span>
                                @else
                                    <span class="text-muted">--</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($p->bonus > 0)
                                    <span class="text-success fw-medium"
                                        title="{{ $p->bonus_note ?? '' }}">+{{ $p->formatted_bonus }}</span>
                                @else
                                    <span class="text-muted">--</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($p->deduction > 0)
                                    <span class="text-danger fw-medium"
                                        title="{{ $p->deduction_note ?? '' }}">-{{ $p->formatted_deduction }}</span>
                                @else
                                    <span class="text-muted">--</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($p->late_penalty > 0)
                                    <span class="text-danger fw-medium">-{{ $p->formatted_late_penalty }}</span>
                                @else
                                    <span class="text-muted">--</span>
                                @endif
                            </td>
                            <td class="text-end text-muted">
                                @if($p->insurance > 0)
                                    -{{ $p->formatted_insurance }}
                                @else
                                    0 ₫
                                @endif
                            </td>
                            <td class="text-end text-danger">
                                @if($p->tax > 0)
                                    -{{ $p->formatted_tax }}
                                @else
                                    <span class="text-muted">0 ₫</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold text-success" style="font-size: 0.8125rem !important;">
                                {{ $p->formatted_net_salary }}
                            </td>
                            <td class="text-center">{!! $p->status_badge !!}</td>
                            <td class="text-end payroll-actions-col">
                                <div class="d-inline-flex gap-1 justify-content-end">
                                    @if(!$p->isPaid() && Auth::user()->canAdjustPayroll($p->employee))
                                        <button type="button" class="btn btn-sm btn-outline-warning payroll-action-btn"
                                            data-bs-toggle="modal" data-bs-target="#adjustModal{{ $p->id }}"
                                            title="Điều chỉnh thưởng & phạt">
                                            <i class="bi bi-award"></i>
                                        </button>
                                    @else
                                        <span class="btn btn-sm btn-light border text-muted payroll-action-btn"
                                            style="cursor: not-allowed;"
                                            title="{{ $p->isPaid() ? 'Phiếu lương đã chuyển khoản và khóa sổ' : 'Không thể điều chỉnh thưởng/phạt phiếu lương Ban Giám đốc hoặc của chính mình' }}">
                                            <i class="bi bi-shield-lock"></i>
                                        </span>
                                    @endif
                                    <a href="{{ route('payrolls.show', $p->id) }}"
                                        class="btn btn-sm btn-light border payroll-action-btn" title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('payrolls.print', $p->id) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary payroll-action-btn" title="In phiếu lương A4">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="text-center py-5 text-muted small">
                                <div class="mb-2">Chưa có bảng lương phù hợp cho Tháng {{ $month }}/{{ $year }}.</div>
                                @if(!request()->hasAny(['department_id', 'status', 'search']))
                                    <form action="{{ route('payrolls.generate') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="month" value="{{ $month }}">
                                        <input type="hidden" name="year" value="{{ $year }}">
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            Khởi tạo bảng lương nháp Tháng {{ $month }}/{{ $year }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach($payrolls as $p)
        @if(!$p->isPaid() && Auth::user()->canAdjustPayroll($p->employee))
            <div class="modal fade" id="adjustModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content text-start border-0 shadow">
                        <form action="{{ route('payrolls.updateRecord', $p->id) }}" method="POST">
                            @csrf
                            <div class="modal-header bg-light">
                                <h6 class="modal-title fw-bold text-dark">
                                    Điều chỉnh Thưởng & Phạt: {{ $p->employee->full_name }}
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-3">
                                <div class="p-2 mb-3 bg-light rounded small border">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Mã NV / Chức danh:</span>
                                        <span class="fw-semibold text-dark">{{ $p->employee->employee_code }} •
                                            {{ $p->employee->position->title ?? 'N/A' }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Lương cơ bản / Ngày công:</span>
                                        <span class="fw-semibold text-dark">{{ $p->formatted_base_salary }}
                                            ({{ $p->actual_days }}/{{ $p->standard_days }} công)</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Thực lĩnh hiện tại:</span>
                                        <span class="fw-bold text-success">{{ $p->formatted_net_salary }}</span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-success">
                                        Tiền khen thưởng / Thưởng KPI / Dự án (VNĐ)
                                    </label>
                                    <input type="number" name="bonus" value="{{ old('bonus', (int) $p->bonus) }}"
                                        class="form-control form-control-sm" placeholder="0" min="0" step="50000">
                                    <input type="text" name="bonus_note" value="{{ old('bonus_note', $p->bonus_note) }}"
                                        class="form-control form-control-sm mt-1"
                                        placeholder="Lý do thưởng (ví dụ: Vượt KPI, Thưởng nóng dự án...)">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-danger">
                                        Khấu trừ kỷ luật / Phạt vi phạm quy định (VNĐ)
                                    </label>
                                    <input type="number" name="deduction" value="{{ old('deduction', (int) $p->deduction) }}"
                                        class="form-control form-control-sm" placeholder="0" min="0" step="50000">
                                    <input type="text" name="deduction_note" value="{{ old('deduction_note', $p->deduction_note) }}"
                                        class="form-control form-control-sm mt-1"
                                        placeholder="Lý do phạt (ví dụ: Vi phạm quy định an toàn, làm hỏng tài sản...)">
                                </div>

                                <div class="row g-2 mb-2">
                                    <div class="col-sm-6">
                                        <label class="form-label small fw-semibold text-muted">Trạng thái phiếu:</label>
                                        <select name="status" class="form-select form-select-sm">
                                            <option value="confirmed" {{ $p->status == 'confirmed' ? 'selected' : '' }}>Đã chốt lương
                                            </option>
                                            <option value="paid" {{ $p->status == 'paid' ? 'selected' : '' }}>Đã chuyển khoản</option>
                                            <option value="draft" {{ $p->status == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label small fw-semibold text-muted">Ghi chú phiếu lương:</label>
                                        <input type="text" name="note" value="{{ old('note', $p->note) }}"
                                            class="form-control form-control-sm" placeholder="Ghi chú thêm...">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer py-2 bg-light">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                                <button type="submit" class="btn btn-sm btn-primary px-3 fw-semibold">
                                    Lưu & Cập nhật Thực Lĩnh
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    <div class="modal fade" id="payrollConfigModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content text-start">
                <form action="{{ route('payrolls.updateSettings') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Cấu hình tham số tiền lương</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-light border small text-muted mb-3">
                            Cho phép HR điều chỉnh định mức phụ cấp, tiền phạt đi muộn, mức giảm trừ gia cảnh và trần đóng bảo hiểm để áp dụng cho các kỳ tính lương.
                        </div>

                        @php
                            $settingsMap = $payrollSettings->pluck('value', 'key');
                        @endphp

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Mức phụ cấp ăn trưa hàng tháng (VNĐ)</label>
                            <input type="number" name="lunch_allowance" class="form-control"
                                value="{{ $settingsMap['lunch_allowance'] ?? 730000 }}" required step="10000">
                            <div class="form-text small">Mức tiêu chuẩn hiện hành: 730.000 VNĐ / tháng.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Mức khấu trừ mỗi lần đi muộn (VNĐ / lần)</label>
                            <input type="number" name="late_penalty_rate" class="form-control"
                                value="{{ $settingsMap['late_penalty_rate'] ?? 100000 }}" required step="10000">
                            <div class="form-text small">Khấu trừ vào lương đối với các trường hợp đi muộn quá thời gian du
                                di.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Mức giảm trừ gia cảnh bản thân thuế TNCN
                                (VNĐ)</label>
                            <input type="number" name="personal_tax_deduction" class="form-control"
                                value="{{ $settingsMap['personal_tax_deduction'] ?? 11000000 }}" required step="500000">
                            <div class="form-text small">Mức giảm trừ bản thân theo Luật Thuế TNCN (11.000.000 VNĐ).</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Mức giảm trừ mỗi người phụ thuộc (VNĐ /
                                người)</label>
                            <input type="number" name="dependent_tax_deduction" class="form-control"
                                value="{{ $settingsMap['dependent_tax_deduction'] ?? 4400000 }}" required step="100000">
                            <div class="form-text small">Mức giảm trừ người phụ thuộc hiện hành (4.400.000 VNĐ / người /
                                tháng).</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Mức lương trần đóng BHXH (VNĐ)</label>
                            <input type="number" name="social_insurance_ceiling" class="form-control"
                                value="{{ $settingsMap['social_insurance_ceiling'] ?? 46800000 }}" required step="100000">
                            <div class="form-text small">Tối đa 20 lần mức lương cơ sở (46.800.000 VNĐ).</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary px-4">Lưu cấu hình</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection