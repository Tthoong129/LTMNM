@extends('layouts.hrm')

@section('title', 'Chi tiết Phiếu Lương - HRPro')

@section('content')
    <div class="mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('payrolls.index', ['month' => $payroll->month, 'year' => $payroll->year]) }}"
                        class="text-decoration-none">Bảng lương công ty</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Phiếu lương PAY-{{ sprintf('%04d', $payroll->id) }}
                </li>
            </ol>
        </nav>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <h4 class="fw-bold text-dark mb-0">Phiếu Lương Điện Tử (Payslip)</h4>
                <small class="text-muted">Mã phiếu: <strong>PAY-{{ sprintf('%04d', $payroll->id) }}</strong> • Tháng
                    {{ $payroll->month }}/{{ $payroll->year }}</small>
            </div>
            <div class="d-flex gap-2 align-items-center">
                @if(!$payroll->isPaid() && Auth::user()->canAdjustPayroll($payroll->employee))
                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                        data-bs-target="#adjustModalShow">
                        Điều chỉnh Thưởng / Phạt
                    </button>
                @else
                    <span class="badge bg-light text-secondary border px-3 py-2" title="{{ $payroll->isPaid() ? 'Phiếu lương đã chuyển khoản và khóa sổ' : 'Không có quyền điều chỉnh thưởng/phạt phiếu lương này' }}">
                        {{ $payroll->isPaid() ? 'Đã khóa sổ' : 'Chỉ xem' }}
                    </span>
                @endif
                <a href="{{ route('payrolls.print', $payroll->id) }}" target="_blank"
                    class="btn btn-primary btn-sm">
                    In Phiếu Lương A4
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 bg-white">

                <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="hrm-brand-mark text-white d-flex align-items-center justify-content-center fw-bold"
                            style="width: 44px; height: 44px; font-size: 1rem;">
                            HR
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0">CÔNG TY CỔ PHẦN CÔNG NGHỆ HRPRO</h5>
                            <small class="text-muted">140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM</small>
                        </div>
                    </div>
                    <div class="text-end">
                        {!! $payroll->status_badge !!}
                        <div class="text-muted small mt-1">Ngày lập: {{ $payroll->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>

                <div class="p-3 bg-light rounded-3 mb-4 border">
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Họ và tên nhân viên:</small>
                            <strong class="text-dark fs-6">{{ $payroll->employee->full_name }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Mã nhân viên / Chức vụ:</small>
                            <strong class="text-dark">{{ $payroll->employee->employee_code }} •
                                {{ $payroll->employee->position->title ?? 'N/A' }}</strong>
                        </div>
                        <div class="col-sm-6 mt-2">
                            <small class="text-muted d-block">Phòng ban:</small>
                            <strong class="text-dark">{{ $payroll->employee->department->name ?? 'N/A' }}</strong>
                        </div>
                        <div class="col-sm-6 mt-2">
                            <small class="text-muted d-block">Tài khoản nhận lương:</small>
                            <strong class="text-dark">{{ $payroll->employee->bank_account_number ?? 'Chưa cập nhật' }}
                                ({{ $payroll->employee->bank_name ?? 'Ngân hàng' }})</strong>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mb-4">

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 h-100">
                            <h6 class="fw-bold text-success border-bottom pb-2 mb-3">
                                I. CÁC KHOẢN THU NHẬP
                            </h6>
                            <table class="table table-borderless table-sm mb-0">
                                <tbody>
                                    <tr>
                                        <td class="text-muted">1. Lương cơ bản hợp đồng:</td>
                                        <td class="text-end fw-semibold text-dark">{{ $payroll->formatted_base_salary }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">2. Ngày công chuẩn:</td>
                                        <td class="text-end text-dark">{{ $payroll->standard_days }} ngày</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">3. Ngày công hưởng lương:</td>
                                        <td class="text-end text-primary fw-semibold">{{ $payroll->actual_days }} ngày</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">4. Lương theo công thực tế:</td>
                                        <td class="text-end fw-semibold text-dark">{{ $payroll->formatted_actual_base_salary }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">5. Phụ cấp công việc:</td>
                                        <td class="text-end text-success fw-semibold">+{{ $payroll->formatted_allowance }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">6. Làm thêm ngoài giờ (OT):</td>
                                        <td class="text-end text-success fw-semibold">
                                            +{{ $payroll->formatted_overtime_pay }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">7. Khen thưởng / KPI / Dự án:</td>
                                        <td class="text-end text-success fw-semibold">
                                            @if($payroll->bonus > 0)
                                                +{{ $payroll->formatted_bonus }}
                                                @if($payroll->bonus_note)
                                                    <div class="text-muted small fw-normal">({{ $payroll->bonus_note }})</div>
                                                @endif
                                            @else
                                                <span class="text-muted">0 ₫</span>
                                            @endif
                                        </td>
                                    </tr>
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
                                        <td class="text-muted">1. Bảo hiểm XH (8%):</td>
                                        <td class="text-end text-muted">
                                            {{ $ins['bhxh'] > 0 ? '-' . number_format($ins['bhxh'], 0, ',', '.') . ' ₫' : '0 ₫' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">2. Bảo hiểm Y tế (1.5%):</td>
                                        <td class="text-end text-muted">
                                            {{ $ins['bhyt'] > 0 ? '-' . number_format($ins['bhyt'], 0, ',', '.') . ' ₫' : '0 ₫' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">3. Bảo hiểm Thất nghiệp (1%):</td>
                                        <td class="text-end text-muted">
                                            {{ $ins['bhtn'] > 0 ? '-' . number_format($ins['bhtn'], 0, ',', '.') . ' ₫' : '0 ₫' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">4. Khấu trừ đi muộn:</td>
                                        <td class="text-end text-danger fw-semibold">
                                            {{ $payroll->late_penalty > 0 ? '-' . $payroll->formatted_late_penalty : '0 ₫' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">5. Thuế thu nhập cá nhân:</td>
                                        <td class="text-end text-danger fw-semibold">
                                            {{ $payroll->tax > 0 ? '-' . $payroll->formatted_tax : '0 ₫' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">6. Khấu trừ vi phạm / Trừ khác:</td>
                                        <td class="text-end text-danger fw-semibold">
                                            @if($payroll->deduction > 0)
                                                -{{ $payroll->formatted_deduction }}
                                                @if($payroll->deduction_note)
                                                    <div class="text-muted small fw-normal">({{ $payroll->deduction_note }})</div>
                                                @endif
                                            @else
                                                <span class="text-muted">0 ₫</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div
                    class="p-3 bg-success-subtle text-success-emphasis rounded-3 border border-success-subtle d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
                    <div>
                        <h6 class="fw-bold mb-0 text-success">LƯƠNG THỰC LĨNH CHUYỂN KHOẢN</h6>
                        <small class="text-muted">Đã bao gồm phụ cấp và trừ toàn bộ bảo hiểm, thuế, kỷ luật</small>
                    </div>
                    <div class="fs-2 fw-bold text-success mt-2 mt-md-0 font-monospace">
                        {{ $payroll->formatted_net_salary }}
                    </div>
                </div>

                <div class="row text-center text-muted small mt-2">
                    <div class="col-4">
                        <p class="fw-semibold text-dark mb-5">Kế Toán Trưởng</p>
                        <p class="mb-0 text-dark fw-bold">{{ $signers['chief_accountant'] ?? 'Phòng Kế toán' }}</p>
                    </div>
                    <div class="col-4">
                        <p class="fw-semibold text-dark mb-5">Trưởng Phòng Nhân Sự</p>
                        <p class="mb-0 text-dark fw-bold">{{ $signers['hr_lead'] ?? 'Phòng Nhân sự' }}</p>
                    </div>
                    <div class="col-4">
                        <p class="fw-semibold text-dark mb-5">Người Nhận Tiền</p>
                        <p class="mb-0 text-dark fw-bold">{{ $payroll->employee->full_name }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!$payroll->isPaid() && Auth::user()->canAdjustPayroll($payroll->employee))
        <div class="modal fade" id="adjustModalShow" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-start border-0 shadow">
                <form action="{{ route('payrolls.updateRecord', $payroll->id) }}" method="POST">
                    @csrf
                    <div class="modal-header bg-light">
                        <h6 class="modal-title fw-bold text-dark">
                            Điều chỉnh Thưởng & Phạt: {{ $payroll->employee->full_name }}
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-3">
                        <div class="p-2 mb-3 bg-light rounded small border">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Mã NV / Chức danh:</span>
                                <span class="fw-semibold text-dark">{{ $payroll->employee->employee_code }} •
                                    {{ $payroll->employee->position->title ?? 'N/A' }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Lương cơ bản / Ngày công:</span>
                                <span class="fw-semibold text-dark">{{ $payroll->formatted_base_salary }}
                                    ({{ $payroll->actual_days }}/{{ $payroll->standard_days }} công)</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Thực lĩnh hiện tại:</span>
                                <span class="fw-bold text-success">{{ $payroll->formatted_net_salary }}</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-success">
                                Tiền khen thưởng / Thưởng KPI / Dự án (VNĐ)
                            </label>
                            <input type="number" name="bonus" value="{{ old('bonus', (int) $payroll->bonus) }}"
                                class="form-control form-control-sm" placeholder="0" min="0" step="50000">
                            <input type="text" name="bonus_note" value="{{ old('bonus_note', $payroll->bonus_note) }}"
                                class="form-control form-control-sm mt-1"
                                placeholder="Lý do thưởng (ví dụ: Vượt KPI, Thưởng nóng dự án...)">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-danger">
                                Khấu trừ kỷ luật / Phạt vi phạm quy định (VNĐ)
                            </label>
                            <input type="number" name="deduction" value="{{ old('deduction', (int) $payroll->deduction) }}"
                                class="form-control form-control-sm" placeholder="0" min="0" step="50000">
                            <input type="text" name="deduction_note"
                                value="{{ old('deduction_note', $payroll->deduction_note) }}"
                                class="form-control form-control-sm mt-1"
                                placeholder="Lý do phạt (ví dụ: Vi phạm quy định an toàn, làm hỏng tài sản...)">
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-sm-6">
                                <label class="form-label small fw-semibold text-muted">Trạng thái phiếu:</label>
                                <select name="status" class="form-select form-select-sm">
                                    <option value="confirmed" {{ $payroll->status == 'confirmed' ? 'selected' : '' }}>Đã chốt
                                        lương</option>
                                    <option value="paid" {{ $payroll->status == 'paid' ? 'selected' : '' }}>Đã chuyển khoản
                                    </option>
                                    <option value="draft" {{ $payroll->status == 'draft' ? 'selected' : '' }}>Bản nháp
                                    </option>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label small fw-semibold text-muted">Ghi chú phiếu lương:</label>
                                <input type="text" name="note" value="{{ old('note', $payroll->note) }}"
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
@endsection
