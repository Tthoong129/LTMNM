@extends('layouts.hrm')

@section('title', 'Chi tiết Phiếu Lương - HRPro')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold text-dark mb-0">Phiếu Lương Điện Tử (Payslip)</h4>
        <small class="text-muted">Mã phiếu: <strong>PAY-{{ sprintf('%04d', $payroll->id) }}</strong> • Tháng {{ $payroll->month }}/{{ $payroll->year }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('payrolls.index', ['month' => $payroll->month, 'year' => $payroll->year]) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Quay lại bảng lương
        </a>
        <button type="button" class="btn btn-warning btn-sm d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#adjustModalShow">
            <i class="bi bi-award me-1"></i>Điều chỉnh Thưởng / Phạt
        </button>
        <a href="{{ route('payrolls.print', $payroll->id) }}" target="_blank" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-printer me-1"></i>In Phiếu Lương A4
        </a>
    </div>
</div>

<div class="row g-3 justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
            <!-- Header Phiếu Lương -->
            <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary text-white p-2 rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-building fs-4"></i>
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

            <!-- Thông tin nhân viên -->
            <div class="p-3 bg-light rounded-3 mb-4 border">
                <div class="row g-2">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Họ và tên nhân viên:</small>
                        <strong class="text-dark fs-6">{{ $payroll->employee->full_name }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Mã nhân viên / Chức vụ:</small>
                        <strong class="text-dark">{{ $payroll->employee->employee_code }} • {{ $payroll->employee->position->title ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-sm-6 mt-2">
                        <small class="text-muted d-block">Phòng ban:</small>
                        <strong class="text-dark">{{ $payroll->employee->department->name ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-sm-6 mt-2">
                        <small class="text-muted d-block">Tài khoản nhận lương:</small>
                        <strong class="text-dark">{{ $payroll->employee->bank_account_number ?? 'Chưa cập nhật' }} ({{ $payroll->employee->bank_name ?? 'Ngân hàng' }})</strong>
                    </div>
                </div>
            </div>

            <!-- Bảng chi tiết Thu Nhập & Các Khoản Khấu Trừ -->
            <div class="row g-4 mb-4">
                <!-- Cột Thu Nhập (Earnings) -->
                <div class="col-md-6">
                    <div class="p-3 border rounded-3 h-100">
                        <h6 class="fw-bold text-success border-bottom pb-2 mb-3">
                            <i class="bi bi-plus-circle me-1"></i>I. CÁC KHOẢN THU NHẬP
                        </h6>
                        <table class="table table-borderless table-sm mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted">1. Lương cơ bản hợp đồng:</td>
                                    <td class="text-end fw-semibold text-dark">{{ $payroll->formatted_base_salary }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">2. Ngày công chuẩn:</td>
                                    <td class="text-end text-dark">{{ $payroll->standard_days }} ngày</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">3. Ngày công thực tế:</td>
                                    <td class="text-end text-primary fw-semibold">{{ $payroll->actual_days }} ngày</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">4. Phụ cấp công việc:</td>
                                    <td class="text-end text-success fw-semibold">+{{ $payroll->formatted_allowance }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">5. Làm thêm ngoài giờ (OT):</td>
                                    <td class="text-end text-success fw-semibold">+{{ $payroll->formatted_overtime_pay }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">6. Khen thưởng / KPI / Dự án:</td>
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

                <!-- Cột Khấu Trừ (Deductions) -->
                <div class="col-md-6">
                    <div class="p-3 border rounded-3 h-100">
                        <h6 class="fw-bold text-danger border-bottom pb-2 mb-3">
                            <i class="bi bi-dash-circle me-1"></i>II. CÁC KHOẢN KHẤU TRỪ
                        </h6>
                        <table class="table table-borderless table-sm mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted">1. Bảo hiểm XH (8%):</td>
                                    <td class="text-end text-muted">-{{ number_format($payroll->base_salary * 0.08, 0, ',', '.') }} ₫</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">2. Bảo hiểm Y tế (1.5%):</td>
                                    <td class="text-end text-muted">-{{ number_format($payroll->base_salary * 0.015, 0, ',', '.') }} ₫</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">3. Bảo hiểm Thất nghiệp (1%):</td>
                                    <td class="text-end text-muted">-{{ number_format($payroll->base_salary * 0.01, 0, ',', '.') }} ₫</td>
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

            <!-- Tổng kết Thực Lĩnh (Net Salary Banner) -->
            <div class="p-3 bg-success-subtle text-success-emphasis rounded-3 border border-success-subtle d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
                <div>
                    <h6 class="fw-bold mb-0 text-success">LƯƠNG THỰC LĨNH CHUYỂN KHOẢN (NET)</h6>
                    <small class="text-muted">Đã bao gồm phụ cấp và trừ toàn bộ bảo hiểm, thuế, kỷ luật</small>
                </div>
                <div class="fs-2 fw-bold text-success mt-2 mt-md-0 font-monospace">
                    {{ $payroll->formatted_net_salary }}
                </div>
            </div>

            <!-- Chữ ký & Phê duyệt -->
            <div class="row text-center text-muted small mt-2">
                <div class="col-4">
                    <p class="fw-semibold text-dark mb-5">Người Lập Bảng</p>
                    <p class="mb-0 text-dark fw-bold">Phòng Kế Toán</p>
                </div>
                <div class="col-4">
                    <p class="fw-semibold text-dark mb-5">Giám Đốc Nhân Sự</p>
                    <p class="mb-0 text-dark fw-bold">Nguyễn Hoàng Nam</p>
                </div>
                <div class="col-4">
                    <p class="fw-semibold text-dark mb-5">Người Nhận Tiền</p>
                    <p class="mb-0 text-dark fw-bold">{{ $payroll->employee->full_name }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Điều chỉnh Thưởng & Phạt Vi Phạm -->
<div class="modal fade" id="adjustModalShow" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-start border-0 shadow">
            <form action="{{ route('payrolls.updateRecord', $payroll->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-light">
                    <h6 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-award text-warning"></i>
                        <span>Điều chỉnh Thưởng & Phạt: {{ $payroll->employee->full_name }}</span>
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="p-2 mb-3 bg-light rounded small border">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Mã NV / Chức danh:</span>
                            <span class="fw-semibold text-dark">{{ $payroll->employee->employee_code }} • {{ $payroll->employee->position->title ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Lương cơ bản / Ngày công:</span>
                            <span class="fw-semibold text-dark">{{ $payroll->formatted_base_salary }} ({{ $payroll->actual_days }}/{{ $payroll->standard_days }} công)</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Thực lĩnh hiện tại:</span>
                            <span class="fw-bold text-success">{{ $payroll->formatted_net_salary }}</span>
                        </div>
                    </div>

                    <!-- Khen thưởng -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-success d-flex align-items-center gap-1">
                            <i class="bi bi-plus-circle"></i> Tiền khen thưởng / Thưởng KPI / Dự án (VNĐ)
                        </label>
                        <input type="number" name="bonus" value="{{ old('bonus', (int)$payroll->bonus) }}" class="form-control form-control-sm" placeholder="0" min="0" step="50000">
                        <input type="text" name="bonus_note" value="{{ old('bonus_note', $payroll->bonus_note) }}" class="form-control form-control-sm mt-1" placeholder="Lý do thưởng (ví dụ: Vượt KPI, Thưởng nóng dự án...)">
                    </div>

                    <!-- Khấu trừ vi phạm -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-danger d-flex align-items-center gap-1">
                            <i class="bi bi-dash-circle"></i> Khấu trừ kỷ luật / Phạt vi phạm quy định (VNĐ)
                        </label>
                        <input type="number" name="deduction" value="{{ old('deduction', (int)$payroll->deduction) }}" class="form-control form-control-sm" placeholder="0" min="0" step="50000">
                        <input type="text" name="deduction_note" value="{{ old('deduction_note', $payroll->deduction_note) }}" class="form-control form-control-sm mt-1" placeholder="Lý do phạt (ví dụ: Vi phạm quy định an toàn, làm hỏng tài sản...)">
                    </div>

                    <!-- Trạng thái chi trả -->
                    <div class="row g-2 mb-2">
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold text-muted">Trạng thái phiếu:</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="confirmed" {{ $payroll->status == 'confirmed' ? 'selected' : '' }}>Đã chốt lương</option>
                                <option value="paid" {{ $payroll->status == 'paid' ? 'selected' : '' }}>Đã chuyển khoản</option>
                                <option value="draft" {{ $payroll->status == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-semibold text-muted">Ghi chú phiếu lương:</label>
                            <input type="text" name="note" value="{{ old('note', $payroll->note) }}" class="form-control form-control-sm" placeholder="Ghi chú thêm...">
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
@endsection
