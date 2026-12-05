@extends('layouts.hrm')

@section('title', 'Phiếu Lương Của Tôi - HRPro')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0">Phiếu Lương Của Tôi</h4>
        </div>
        @if($payroll)
            <a href="{{ route('payrolls.print', $payroll->id) }}" target="_blank"
                class="btn btn-outline-primary bg-white">
                In Phiếu Lương
            </a>
        @endif
    </div>

    <div class="card mb-3">
        <div class="card-body p-2 p-md-3">
            <form method="GET" action="{{ route('payrolls.my') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Chọn tháng:</label>
                    <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Chọn năm:</label>
                    <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                        @for($y = now()->year; $y >= now()->year - 2; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </form>
        </div>
    </div>

    @if($payroll)

        <div class="card p-4 bg-white mb-4">

            <div
                class="p-3 bg-success-subtle text-success-emphasis rounded-3 border border-success-subtle d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
                <div>
                    <span class="badge bg-success mb-1">Tháng {{ $payroll->month }}/{{ $payroll->year }}</span>
                    <h5 class="fw-bold mb-0 text-success">LƯƠNG THỰC LĨNH CHUYỂN KHOẢN</h5>
                    <small class="text-muted">Tài khoản: {{ $employee->bank_account_number ?? '---' }}
                        ({{ $employee->bank_name ?? 'Ngân hàng' }})</small>
                </div>
                <div class="fs-2 fw-bold text-success font-monospace tabular-nums mt-2 mt-md-0">
                    {{ $payroll->formatted_net_salary }}
                </div>
            </div>

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="p-3 border rounded-3 h-100">
                        <h6 class="fw-bold text-success border-bottom pb-2 mb-3">
                            I. CÁC KHOẢN THU NHẬP
                        </h6>
                        <table class="table table-borderless table-sm mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted">Lương cơ bản theo hợp đồng:</td>
                                    <td class="text-end fw-semibold text-dark">{{ $payroll->formatted_base_salary }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Ngày công chuẩn trong tháng:</td>
                                    <td class="text-end text-dark">{{ $payroll->standard_days }} ngày</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Ngày công hưởng lương:</td>
                                    <td class="text-end text-primary fw-semibold">{{ $payroll->actual_days }} ngày</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Lương theo công thực tế:</td>
                                    <td class="text-end fw-semibold text-dark">{{ $payroll->formatted_actual_base_salary }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Phụ cấp (Ăn trưa, xăng xe, chức vụ):</td>
                                    <td class="text-end text-success fw-semibold">+{{ $payroll->formatted_allowance }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Làm thêm giờ (OT {{ $payroll->overtime_hours }}h):</td>
                                    <td class="text-end text-success fw-semibold">+{{ $payroll->formatted_overtime_pay }}</td>
                                </tr>
                                @if($payroll->bonus > 0)
                                    <tr>
                                        <td class="text-muted">Khen thưởng / Thưởng dự án:</td>
                                        <td class="text-end text-success fw-semibold">
                                            +{{ $payroll->formatted_bonus }}
                                            @if($payroll->bonus_note)
                                                <div class="text-muted small fw-normal">({{ $payroll->bonus_note }})</div>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-md-6">
                    @php
                        $ins = $payroll->insurance_breakdown;
                    @endphp
                    <div class="p-3 border rounded-3 h-100">
                        <h6 class="fw-bold text-danger border-bottom pb-2 mb-3">
                            II. CÁC KHOẢN KHẤU TRỪ
                        </h6>
                        <table class="table table-borderless table-sm mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted">Bảo hiểm Xã hội (8%):</td>
                                    <td class="text-end text-muted">
                                        {{ $ins['bhxh'] > 0 ? '-' . number_format($ins['bhxh'], 0, ',', '.') . ' ₫' : '0 ₫' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Bảo hiểm Y tế (1.5%):</td>
                                    <td class="text-end text-muted">
                                        {{ $ins['bhyt'] > 0 ? '-' . number_format($ins['bhyt'], 0, ',', '.') . ' ₫' : '0 ₫' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Bảo hiểm Thất nghiệp (1%):</td>
                                    <td class="text-end text-muted">
                                        {{ $ins['bhtn'] > 0 ? '-' . number_format($ins['bhtn'], 0, ',', '.') . ' ₫' : '0 ₫' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Khấu trừ kỷ luật đi muộn:</td>
                                    <td class="text-end text-danger fw-semibold">
                                        {{ $payroll->late_penalty > 0 ? '-' . $payroll->formatted_late_penalty : '0 ₫' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Thuế thu nhập cá nhân (TNCN):</td>
                                    <td class="text-end text-danger fw-semibold">
                                        {{ $payroll->tax > 0 ? '-' . $payroll->formatted_tax : '0 ₫' }}
                                    </td>
                                </tr>
                                @if($payroll->deduction > 0)
                                    <tr>
                                        <td class="text-muted">Khấu trừ vi phạm / Trừ khác:</td>
                                        <td class="text-end text-danger fw-semibold">
                                            -{{ $payroll->formatted_deduction }}
                                            @if($payroll->deduction_note)
                                                <div class="text-muted small fw-normal">({{ $payroll->deduction_note }})</div>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card p-5 text-center bg-white mb-4">
            <h6 class="text-dark fw-bold mb-2">Chưa có phiếu lương Tháng {{ $month }}/{{ $year }}</h6>
            <p class="text-muted small mb-0">Phòng Kế toán & Nhân sự đang trong quá trình tổng hợp ngày công và chốt bảng lương.
            </p>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark">Lịch sử nhận lương các kỳ</span>
            <span class="badge bg-light text-secondary border">{{ $payrollHistory->count() }} kỳ lương</span>
        </div>
        <div class="table-responsive">
            <table class="table table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kỳ lương</th>
                        <th>Lương cơ bản</th>
                        <th>Công đi làm</th>
                        <th>Làm thêm (OT)</th>
                        <th>Phụ cấp</th>
                        <th>BHXH & Thuế</th>
                        <th>Thực lĩnh (Net)</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrollHistory as $ph)
                        <tr>
                            <td class="fw-bold text-dark">Tháng {{ $ph->month }}/{{ $ph->year }}</td>
                            <td>{{ $ph->formatted_base_salary }}</td>
                            <td><span
                                    class="badge bg-light text-dark border">{{ $ph->actual_days }}/{{ $ph->standard_days }}</span>
                            </td>
                            <td>{{ $ph->overtime_pay > 0 ? '+' . $ph->formatted_overtime_pay : '--' }}</td>
                            <td class="text-success">+{{ $ph->formatted_allowance }}</td>
                            <td class="text-muted">-{{ number_format($ph->insurance + $ph->tax, 0, ',', '.') }} ₫</td>
                            <td class="fw-bold text-success fs-6">{{ $ph->formatted_net_salary }}</td>
                            <td>{!! $ph->status_badge !!}</td>
                            <td class="text-end">
                                <a href="{{ route('payrolls.print', $ph->id) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary py-1 px-2" title="In phiếu lương">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted small">Chưa có lịch sử nhận lương.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
