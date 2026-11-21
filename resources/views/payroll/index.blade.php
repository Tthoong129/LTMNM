@extends('layouts.hrm')

@section('title', 'Quản lý Bảng lương - HRPro')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold text-dark mb-0">Bảng tổng hợp tiền lương</h4>
        <small class="text-muted">Tính lương tự động từ dữ liệu chấm công camera, ngày công thực tế, phụ cấp và bảo hiểm</small>
    </div>
    <div class="d-flex gap-2">
        <!-- Form Tính Lương Tự Động -->
        <form action="{{ route('payrolls.generate') }}" method="POST" onsubmit="return confirm('Hệ thống sẽ đồng bộ toàn bộ dữ liệu chấm công và tính toán lại bảng lương Tháng {{ $month }}/{{ $year }}. Bạn có chắc chắn?')">
            @csrf
            <input type="hidden" name="month" value="{{ $month }}">
            <input type="hidden" name="year" value="{{ $year }}">
            <button type="submit" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-cpu-fill"></i>
                <span>Tự động tính lương tháng</span>
            </button>
        </form>

        <button type="button" class="btn btn-outline-secondary d-flex align-items-center gap-1 bg-white shadow-sm" data-bs-toggle="modal" data-bs-target="#payrollConfigModal">
            <i class="bi bi-sliders"></i>
            <span>Cấu hình tham số</span>
        </button>

        <a href="{{ route('payrolls.export.csv', ['month' => $month, 'year' => $year]) }}" class="btn btn-outline-success d-flex align-items-center gap-1 bg-white shadow-sm">
            <i class="bi bi-file-earmark-excel"></i>
            <span>Xuất Excel/CSV</span>
        </a>
    </div>
</div>

<!-- Bộ lọc Tháng, Năm, Phòng ban & Tìm kiếm -->
<div class="card mb-3 border-0 shadow-sm">
    <div class="card-body p-2 p-md-3">
        <form method="GET" action="{{ route('payrolls.index') }}" class="row g-2 align-items-center">
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Tháng lương:</label>
                <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Năm:</label>
                <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="2026" {{ $year == 2026 ? 'selected' : '' }}>2026</option>
                    <option value="2025" {{ $year == 2025 ? 'selected' : '' }}>2025</option>
                </select>
            </div>
            <div class="col-md-3">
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
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1">Tìm kiếm nhân viên:</label>
                <div class="input-group input-group-sm">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Tên hoặc mã nhân viên...">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                </div>
            </div>
            <div class="col-md-1 pt-md-4">
                @if(request()->hasAny(['department_id', 'search']))
                    <a href="{{ route('payrolls.index', ['month' => $month, 'year' => $year]) }}" class="btn btn-sm btn-outline-secondary w-100" title="Đặt lại bộ lọc">
                        <i class="bi bi-x-circle"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Thẻ Tổng Hợp Quỹ Lương Công Ty -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-2">
        <div class="p-3 bg-white rounded-3 border-0 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small">Thực Lĩnh (Net)</span>
                <span class="badge bg-success-subtle text-success p-2 rounded-circle"><i class="bi bi-cash-stack fs-6"></i></span>
            </div>
            <div class="fs-5 fw-bold text-success">{{ number_format($totalNetSalary, 0, ',', '.') }} ₫</div>
            <small class="text-muted">{{ $totalEmployees }} nhân sự</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-2">
        <div class="p-3 bg-white rounded-3 border-0 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small">Lương Cơ Bản</span>
                <span class="badge bg-primary-subtle text-primary p-2 rounded-circle"><i class="bi bi-wallet2 fs-6"></i></span>
            </div>
            <div class="fs-5 fw-bold text-primary">{{ number_format($totalBaseSalary, 0, ',', '.') }} ₫</div>
            <small class="text-muted">Theo hợp đồng</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-2">
        <div class="p-3 bg-white rounded-3 border-0 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small">Khen Thưởng (+)</span>
                <span class="badge bg-success-subtle text-success p-2 rounded-circle"><i class="bi bi-trophy fs-6"></i></span>
            </div>
            <div class="fs-5 fw-bold text-success">{{ number_format($totalBonus, 0, ',', '.') }} ₫</div>
            <small class="text-muted">KPI & Thưởng dự án</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-2">
        <div class="p-3 bg-white rounded-3 border-0 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small">Khấu Trừ / Phạt (-)</span>
                <span class="badge bg-danger-subtle text-danger p-2 rounded-circle"><i class="bi bi-exclamation-octagon fs-6"></i></span>
            </div>
            <div class="fs-5 fw-bold text-danger">{{ number_format($totalDeduction, 0, ',', '.') }} ₫</div>
            <small class="text-muted">Vi phạm nội quy / Trừ</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-2">
        <div class="p-3 bg-white rounded-3 border-0 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small">Đóng BHXH</span>
                <span class="badge bg-info-subtle text-info p-2 rounded-circle"><i class="bi bi-shield-check fs-6"></i></span>
            </div>
            <div class="fs-5 fw-bold text-info">{{ number_format($totalInsurance, 0, ',', '.') }} ₫</div>
            <small class="text-muted">10.5% lương BH</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-2">
        <div class="p-3 bg-white rounded-3 border-0 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="text-muted small">Làm Thêm (OT)</span>
                <span class="badge bg-warning-subtle text-warning-emphasis p-2 rounded-circle"><i class="bi bi-clock-history fs-6"></i></span>
            </div>
            <div class="fs-5 fw-bold text-warning-emphasis">{{ number_format($totalOvertimePay, 0, ',', '.') }} ₫</div>
            <small class="text-muted">Hệ số 150% ngoài giờ</small>
        </div>
    </div>
</div>

<!-- Khối So Sánh Quỹ Lương Giữa Các Tháng (Month-over-Month Payroll Comparison) -->
<div class="card mb-3 border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-graph-up-arrow text-success fs-5"></i>
            <span class="fw-bold text-dark">So Sánh Quỹ Lương Giữa Các Kỳ Chi Trả</span>
        </div>
        <span class="badge bg-success-subtle text-success border border-success-subtle">Đối soát & Phân tích chi phí</span>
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
                        <tr class="{{ ($mc->month == $month && $mc->year == $year) ? 'table-primary-subtle fw-bold' : '' }}">
                            <td class="font-sans-serif">
                                <a href="{{ route('payrolls.index', ['month' => $mc->month, 'year' => $mc->year]) }}" class="text-decoration-none fw-bold {{ ($mc->month == $month && $mc->year == $year) ? 'text-primary' : 'text-dark' }}">
                                    <i class="bi bi-calendar-check me-1"></i> Tháng {{ $mc->month }}/{{ $mc->year }}
                                    @if($mc->month == $month && $mc->year == $year)
                                        <span class="badge bg-primary text-white ms-1" style="font-size: 0.65rem;">Đang chọn</span>
                                    @endif
                                </a>
                            </td>
                            <td>{{ $mc->emp_count }} nhân sự</td>
                            <td class="text-success fw-bold">{{ number_format($mc->total_net, 0, ',', '.') }} ₫</td>
                            <td class="text-warning-emphasis">{{ number_format($mc->total_ot, 0, ',', '.') }} ₫</td>
                            <td class="text-info-emphasis">{{ number_format($mc->total_insurance, 0, ',', '.') }} ₫</td>
                            <td class="text-secondary">{{ number_format($mc->total_tax, 0, ',', '.') }} ₫</td>
                            <td><span class="badge bg-success">Đã chi trả</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bảng Chi Tiết Tiền Lương Toàn Công Ty -->
<div class="card mb-3 border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-table text-primary fs-5"></i>
            <span class="fw-bold text-dark">Bảng Lương Tháng {{ $month }}/{{ $year }}</span>
        </div>
        <span class="badge bg-light text-secondary border">Tổng {{ $payrolls->count() }} bản ghi</span>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th>Nhân viên</th>
                    <th>Phòng ban</th>
                    <th>Lương cơ bản</th>
                    <th>Công TT</th>
                    <th>Làm thêm (OT)</th>
                    <th>Phụ cấp</th>
                    <th>Khen thưởng (+)</th>
                    <th>Khấu trừ/Phạt (-)</th>
                    <th>Phạt muộn</th>
                    <th>BHXH (10.5%)</th>
                    <th>Thực lĩnh (Net)</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrolls as $p)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $p->employee->avatar_url }}" alt="" class="avatar-sm rounded-circle border" style="width: 36px; height: 36px; object-fit: cover;">
                                <div>
                                    <a href="{{ route('employees.show', $p->employee->id) }}" class="fw-bold text-dark text-decoration-none">
                                        {{ $p->employee->full_name }}
                                    </a>
                                    <div class="text-muted small">{{ $p->employee->employee_code }} • {{ $p->employee->position->title ?? 'NV' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border">{{ $p->employee->department->code ?? 'N/A' }}</span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $p->formatted_base_salary }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $p->actual_days }}/{{ $p->standard_days }}</span>
                        </td>
                        <td>
                            @if($p->overtime_pay > 0)
                                <span class="text-success small fw-semibold">+{{ $p->formatted_overtime_pay }}</span>
                                <div class="text-muted" style="font-size: 0.7rem;">({{ $p->overtime_hours }}h OT)</div>
                            @else
                                <span class="text-muted">--</span>
                            @endif
                        </td>
                        <td class="text-primary small fw-semibold">+{{ $p->formatted_allowance }}</td>
                        <td>
                            @if($p->bonus > 0)
                                <span class="text-success small fw-semibold">+{{ $p->formatted_bonus }}</span>
                                @if($p->bonus_note)
                                    <div class="text-muted" style="font-size: 0.7rem;" title="{{ $p->bonus_note }}">({{ \Illuminate\Support\Str::limit($p->bonus_note, 15) }})</div>
                                @endif
                            @else
                                <span class="text-muted">--</span>
                            @endif
                        </td>
                        <td>
                            @if($p->deduction > 0)
                                <span class="text-danger small fw-semibold">-{{ $p->formatted_deduction }}</span>
                                @if($p->deduction_note)
                                    <div class="text-muted" style="font-size: 0.7rem;" title="{{ $p->deduction_note }}">({{ \Illuminate\Support\Str::limit($p->deduction_note, 15) }})</div>
                                @endif
                            @else
                                <span class="text-muted">--</span>
                            @endif
                        </td>
                        <td>
                            @if($p->late_penalty > 0)
                                <span class="text-danger small fw-semibold">-{{ $p->formatted_late_penalty }}</span>
                            @else
                                <span class="text-muted">--</span>
                            @endif
                        </td>
                        <td class="text-muted small">-{{ $p->formatted_insurance }}</td>
                        <td class="fw-bold text-success fs-6">{{ $p->formatted_net_salary }}</td>
                        <td>{!! $p->status_badge !!}</td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <button type="button" class="btn btn-sm btn-outline-warning py-1 px-2" data-bs-toggle="modal" data-bs-target="#adjustModal{{ $p->id }}" title="Điều chỉnh thưởng & phạt vi phạm">
                                    <i class="bi bi-award"></i>
                                </button>
                                <a href="{{ route('payrolls.show', $p->id) }}" class="btn btn-sm btn-light border py-1 px-2" title="Xem chi tiết phiếu lương">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('payrolls.print', $p->id) }}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2" title="In phiếu lương A4">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="13" class="text-center py-4 text-muted small">Chưa có bảng lương cho tháng này. Hãy bấm "Tự động tính lương tháng" ở trên.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Điều chỉnh Thưởng / Phạt Vi Phạm cho từng nhân viên -->
@foreach($payrolls as $p)
<div class="modal fade" id="adjustModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-start border-0 shadow">
            <form action="{{ route('payrolls.updateRecord', $p->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-light">
                    <h6 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-award text-warning"></i>
                        <span>Điều chỉnh Thưởng & Phạt: {{ $p->employee->full_name }}</span>
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="p-2 mb-3 bg-light rounded small border">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Mã NV / Chức danh:</span>
                            <span class="fw-semibold text-dark">{{ $p->employee->employee_code }} • {{ $p->employee->position->title ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Lương cơ bản / Ngày công:</span>
                            <span class="fw-semibold text-dark">{{ $p->formatted_base_salary }} ({{ $p->actual_days }}/{{ $p->standard_days }} công)</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Thực lĩnh hiện tại:</span>
                            <span class="fw-bold text-success">{{ $p->formatted_net_salary }}</span>
                        </div>
                    </div>

                    <!-- Khen thưởng -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-success d-flex align-items-center gap-1">
                            <i class="bi bi-plus-circle"></i> Tiền khen thưởng / Thưởng KPI / Dự án (VNĐ)
                        </label>
                        <input type="number" name="bonus" value="{{ old('bonus', (int)$p->bonus) }}" class="form-control form-control-sm" placeholder="0" min="0" step="50000">
                        <input type="text" name="bonus_note" value="{{ old('bonus_note', $p->bonus_note) }}" class="form-control form-control-sm mt-1" placeholder="Lý do thưởng (ví dụ: Vượt KPI, Thưởng nóng dự án...)">
                    </div>

                    <!-- Khấu trừ vi phạm -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-danger d-flex align-items-center gap-1">
                            <i class="bi bi-dash-circle"></i> Khấu trừ kỷ luật / Phạt vi phạm quy định (VNĐ)
                        </label>
                        <input type="number" name="deduction" value="{{ old('deduction', (int)$p->deduction) }}" class="form-control form-control-sm" placeholder="0" min="0" step="50000">
                        <input type="text" name="deduction_note" value="{{ old('deduction_note', $p->deduction_note) }}" class="form-control form-control-sm mt-1" placeholder="Lý do phạt (ví dụ: Vi phạm quy định an toàn, làm hỏng tài sản...)">
                    </div>

                    <!-- Trạng thái chi trả -->
                    <div class="row g-2 mb-2">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold text-muted">Trạng thái phiếu:</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="confirmed" {{ $p->status == 'confirmed' ? 'selected' : '' }}>Đã chốt lương</option>
                                <option value="paid" {{ $p->status == 'paid' ? 'selected' : '' }}>Đã chuyển khoản</option>
                                <option value="draft" {{ $p->status == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold text-muted">Ghi chú phiếu lương:</label>
                            <input type="text" name="note" value="{{ old('note', $p->note) }}" class="form-control form-control-sm" placeholder="Ghi chú thêm...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-sm btn-primary px-3 fw-semibold">
                        <i class="bi bi-check-lg me-1"></i> Lưu & Cập nhật Thực Lĩnh
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Modal Cấu Hình Tham Số Tiền Lương Linh Hoạt (Payroll Settings) -->
<div class="modal fade" id="payrollConfigModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content text-start">
            <form action="{{ route('payrolls.updateSettings') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-sliders text-primary me-2"></i>Cấu hình tham số tiền lương</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-light border small text-muted mb-3">
                        <i class="bi bi-info-circle text-primary me-1"></i> Cho phép HR điều chỉnh định mức phụ cấp, tiền phạt đi muộn, mức giảm trừ gia cảnh và trần đóng bảo hiểm để áp dụng cho các kỳ tính lương.
                    </div>

                    @php
                        $settingsMap = $payrollSettings->pluck('value', 'key');
                    @endphp

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mức phụ cấp ăn trưa hàng tháng (VNĐ)</label>
                        <input type="number" name="lunch_allowance" class="form-control" value="{{ $settingsMap['lunch_allowance'] ?? 730000 }}" required step="10000">
                        <div class="form-text small">Mức tiêu chuẩn hiện hành: 730.000 VNĐ / tháng.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mức khấu trừ mỗi lần đi muộn (VNĐ / lần)</label>
                        <input type="number" name="late_penalty_rate" class="form-control" value="{{ $settingsMap['late_penalty_rate'] ?? 100000 }}" required step="10000">
                        <div class="form-text small">Khấu trừ vào lương đối với các trường hợp đi muộn quá thời gian du di.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mức giảm trừ gia cảnh thuế TNCN (VNĐ)</label>
                        <input type="number" name="personal_tax_deduction" class="form-control" value="{{ $settingsMap['personal_tax_deduction'] ?? 11000000 }}" required step="500000">
                        <div class="form-text small">Mức giảm trừ bản thân theo Luật Thuế TNCN (11.000.000 VNĐ).</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mức lương trần đóng BHXH (VNĐ)</label>
                        <input type="number" name="social_insurance_ceiling" class="form-control" value="{{ $settingsMap['social_insurance_ceiling'] ?? 36000000 }}" required step="1000000">
                        <div class="form-text small">Tối đa 20 lần mức lương cơ sở (36.000.000 VNĐ).</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Lưu cấu hình</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
