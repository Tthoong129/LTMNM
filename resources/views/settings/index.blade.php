@extends('layouts.hrm')

@section('title', 'Cấu hình hệ thống - HRPro')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0">Cấu hình Hệ thống</h4>
        </div>

        @if($lastUpdated)
            <div>
                <span class="badge bg-light text-secondary border px-3 py-2">
                    Cập nhật gần nhất: <strong
                        class="text-dark">{{ \Carbon\Carbon::parse($lastUpdated)->format('d/m/Y H:i') }}</strong>
                </span>
            </div>
        @endif
    </div>

    <form action="{{ route('settings.update') }}" method="POST">
        @csrf

        <div class="row g-3">

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <span class="fw-bold text-dark">1. Ca làm việc &amp; Chấm công</span>
                    </div>

                    <div class="card-body p-4">
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold">Giờ bắt đầu ca <span
                                        class="text-danger">*</span></label>
                                <input type="time" name="shift_start_time" class="form-control"
                                    value="{{ old('shift_start_time', $settings['shift_start_time']) }}" required>
                            </div>

                            <div class="col-sm-6">
                                <label class="form-label fw-semibold">Giờ kết thúc ca <span
                                        class="text-danger">*</span></label>
                                <input type="time" name="shift_end_time" class="form-control"
                                    value="{{ old('shift_end_time', $settings['shift_end_time']) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Thời gian du di đi muộn (Phút) <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="grace_period_minutes" class="form-control"
                                    value="{{ old('grace_period_minutes', $settings['grace_period_minutes']) }}" min="0"
                                    max="120" required>
                                <span class="input-group-text bg-light text-muted">phút</span>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 bg-light border small text-secondary">
                            <div class="fw-semibold text-dark mb-1">
                                Quy tắc áp dụng hiện hành:
                            </div>
                            <div>
                                &bull; Ca tiêu chuẩn: <strong class="text-dark">{{ $settings['shift_start_time'] }} –
                                    {{ $settings['shift_end_time'] }}</strong><br>
                                &bull; Check-in sau <strong
                                    class="text-danger">{{ $settings['late_threshold_preview'] }}</strong> sẽ tính là
                                <strong>Đi muộn</strong> (số phút muộn tính từ {{ $settings['shift_start_time'] }}).<br>
                                &bull; Check-out trước <strong
                                    class="text-warning-emphasis">{{ $settings['shift_end_time'] }}</strong> sẽ tính là
                                <strong>Về sớm</strong>.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <span class="fw-bold text-dark">2. Tiền lương, Bảo hiểm &amp; Thuế TNCN</span>
                    </div>

                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phụ cấp ăn trưa hàng tháng <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="lunch_allowance" class="form-control"
                                        value="{{ old('lunch_allowance', $settings['lunch_allowance']) }}" min="0"
                                        step="10000" required>
                                    <span class="input-group-text bg-light text-muted">VNĐ</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Mức khấu trừ đi muộn <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="late_penalty_rate" class="form-control"
                                        value="{{ old('late_penalty_rate', $settings['late_penalty_rate']) }}" min="0"
                                        step="10000" required>
                                    <span class="input-group-text bg-light text-muted">VNĐ / lần</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Hệ số lương làm thêm giờ (OT) <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="overtime_rate_multiplier" class="form-control"
                                        value="{{ old('overtime_rate_multiplier', $settings['overtime_rate_multiplier']) }}"
                                        min="1" max="5" step="0.1" required>
                                    <span class="input-group-text bg-light text-muted">lần</span>
                                </div>
                                <div class="form-text small">Ví dụ: <code>1.5</code> = 150% lương giờ chuẩn</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tỷ lệ trích đóng Bảo hiểm NLĐ <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="social_insurance_percent" class="form-control"
                                        value="{{ old('social_insurance_percent', $settings['social_insurance_percent']) }}"
                                        min="0" max="50" step="0.1" required>
                                    <span class="input-group-text bg-light text-muted">%</span>
                                </div>
                                <div class="form-text small">BHXH + BHYT + BHTN hiện hành: <code>10.5%</code>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Mức lương trần đóng Bảo hiểm <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="social_insurance_ceiling" class="form-control"
                                        value="{{ old('social_insurance_ceiling', $settings['social_insurance_ceiling']) }}"
                                        min="0" step="500000" required>
                                    <span class="input-group-text bg-light text-muted">VNĐ</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Giảm trừ gia cảnh bản thân (TNCN) <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="personal_tax_deduction" class="form-control"
                                        value="{{ old('personal_tax_deduction', $settings['personal_tax_deduction']) }}"
                                        min="0" step="500000" required>
                                    <span class="input-group-text bg-light text-muted">VNĐ</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Giảm trừ mỗi người phụ thuộc (TNCN) <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="dependent_tax_deduction" class="form-control"
                                        value="{{ old('dependent_tax_deduction', $settings['dependent_tax_deduction']) }}"
                                        min="0" step="100000" required>
                                    <span class="input-group-text bg-light text-muted">VNĐ / người</span>
                                </div>
                                <div class="form-text small">Mức hiện hành: <code>4.400.000 VNĐ</code> / người / tháng</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body p-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <div class="d-flex gap-2">
                    <a href="{{ route('settings.index') }}" class="btn btn-light border px-3">Khôi phục hiển thị</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        Lưu toàn bộ cấu hình
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
