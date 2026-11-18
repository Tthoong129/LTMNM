@extends('layouts.hrm')

@section('title', 'Cập nhật hồ sơ - HRPro')

@section('content')
<div class="mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1 small">
            <li class="breadcrumb-item"><a href="{{ route('profile.show') }}" class="text-decoration-none">Hồ sơ cá nhân</a></li>
            <li class="breadcrumb-item active" aria-current="page">Chỉnh sửa & Đề xuất thay đổi</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold text-dark mb-0">Cập nhật hồ sơ cá nhân</h4>
            <p class="text-muted small mb-0">Thay đổi ảnh đại diện cá nhân hoặc gửi đề xuất cập nhật thông tin để phòng Nhân sự (HR) phê duyệt.</p>
        </div>
        <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i>
            <span>Quay lại hồ sơ</span>
        </a>
    </div>
</div>

@if ($pendingRequest)
    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-start gap-3 p-3 mb-4 rounded-3">
        <i class="bi bi-exclamation-triangle-fill fs-4 text-warning mt-1"></i>
        <div>
            <h6 class="fw-bold mb-1 text-dark">Bạn đang có 1 yêu cầu cập nhật hồ sơ đang chờ duyệt</h6>
            <div class="small text-muted mb-2">
                Đã gửi vào lúc <strong>{{ $pendingRequest->created_at->format('d/m/Y H:i') }}</strong>. Lý do: <em>"{{ $pendingRequest->reason }}"</em>
            </div>
            <div class="small text-muted">
                Phòng Nhân sự đang trong quá trình xác minh thông tin. Bạn có thể cập nhật ảnh đại diện cá nhân trực tiếp, nhưng vui lòng chờ HR xử lý yêu cầu hiện tại trước khi gửi thêm đề xuất mới.
            </div>
        </div>
    </div>
@endif

<div class="row g-3">
    <!-- CỘT TRÁI: Cập nhật Ảnh đại diện (Trực tiếp) -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-3 mb-3">
            <div class="card-header bg-white py-3 border-bottom">
                <span class="fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-camera text-primary"></i>
                    <span>Ảnh đại diện</span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle ms-auto small" style="font-size: 0.7rem;">Cập nhật ngay</span>
                </span>
            </div>
            <div class="card-body p-3 text-center">
                <form action="{{ route('profile.update_avatar') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="d-inline-block mx-auto mb-3 position-relative">
                        <img src="{{ $employee->avatar_url }}" alt="{{ $employee->full_name }}" class="avatar-xl rounded-circle border shadow-sm" style="width: 110px; height: 110px; object-fit: cover;">
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label small fw-semibold text-muted">Tải ảnh mới từ máy tính</label>
                        <input type="file" name="avatar_file" class="form-control form-control-sm" accept="image/*">
                        <div class="form-text small" style="font-size: 0.72rem;">Định dạng: JPG, PNG, WEBP. Tối đa 2MB.</div>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label small fw-semibold text-muted">Hoặc dán URL ảnh</label>
                        <input type="text" name="avatar" value="{{ old('avatar', $employee->avatar) }}" class="form-control form-control-sm" placeholder="https://...">
                    </div>

                    <button type="submit" class="btn btn-outline-primary btn-sm w-100 fw-semibold">
                        <i class="bi bi-cloud-upload me-1"></i> Lưu ảnh đại diện
                    </button>
                </form>
            </div>
        </div>

        <!-- Mẹo quy chuẩn doanh nghiệp -->
        <div class="card border-0 bg-light p-3 rounded-3">
            <h6 class="fw-bold small text-dark mb-2 d-flex align-items-center gap-1">
                <i class="bi bi-shield-check text-success"></i> Quy chuẩn an toàn HRPro
            </h6>
            <p class="small text-muted mb-0" style="line-height: 1.5; font-size: 0.78rem;">
                Các thông tin về <strong>Tài khoản ngân hàng</strong>, <strong>Địa chỉ pháp lý</strong> và <strong>Số điện thoại</strong> liên quan trực tiếp đến công tác chi trả lương hàng tháng và báo cáo thuế/BHXH. Vì vậy, mọi thay đổi cần được HR phê duyệt để đảm bảo an toàn & đúng chủ tài khoản.
            </p>
        </div>
    </div>

    <!-- CỘT PHẢI: Đề xuất thay đổi thông tin (Chờ HR duyệt) -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-person text-primary"></i>
                    <span>Đề xuất cập nhật thông tin hồ sơ</span>
                </span>
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle small" style="font-size: 0.7rem;">
                    <i class="bi bi-hourglass-split me-1"></i>Cần HR phê duyệt
                </span>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('profile.request_change') }}" method="POST">
                    @csrf

                    <!-- 1. Thông tin liên hệ -->
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 small text-uppercase">1. Thông tin liên lạc & Địa chỉ</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" class="form-control" placeholder="09xx xxx xxx" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Quê quán</label>
                            <input type="text" name="hometown" value="{{ old('hometown', $employee->hometown) }}" class="form-control" placeholder="Tỉnh / Thành phố">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-muted">Địa chỉ thường trú / Chỗ ở hiện tại</label>
                            <input type="text" name="address" value="{{ old('address', $employee->address) }}" class="form-control" placeholder="Số nhà, đường, phường/xã, quận/huyện...">
                        </div>
                    </div>

                    <!-- 2. Tài khoản ngân hàng nhận lương -->
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 small text-uppercase">2. Tài khoản ngân hàng nhận lương</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Tên ngân hàng</label>
                            <input type="text" name="bank_name" value="{{ old('bank_name', $employee->bank_name) }}" class="form-control" placeholder="Ví dụ: Vietcombank, Techcombank, MB Bank...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Số tài khoản ngân hàng</label>
                            <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $employee->bank_account_number) }}" class="form-control" placeholder="Ví dụ: 097711223399">
                        </div>
                    </div>

                    <!-- 3. Liên hệ khẩn cấp -->
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 small text-uppercase">3. Người liên hệ khẩn cấp (SOS)</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold text-muted">Họ tên người thân</label>
                            <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $employee->emergency_contact_name) }}" class="form-control" placeholder="Họ và tên người thân">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-muted">Số điện thoại người thân</label>
                            <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $employee->emergency_contact_phone) }}" class="form-control" placeholder="09xx xxx xxx">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-muted">Mối quan hệ</label>
                            <input type="text" name="emergency_contact_relation" value="{{ old('emergency_contact_relation', $employee->emergency_contact_relation) }}" class="form-control" placeholder="Bố, Mẹ, Vợ/Chồng...">
                        </div>
                    </div>

                    <!-- 4. Lý do thay đổi (Bắt buộc) -->
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 small text-uppercase">4. Lý do đề xuất thay đổi <span class="text-danger">*</span></h6>
                    <div class="mb-4">
                        <textarea name="reason" class="form-control" rows="3" placeholder="Nhập lý do thay đổi để bộ phận Nhân sự kiểm tra (Ví dụ: Chuyển sang dùng tài khoản Techcombank để nhận lương, thay đổi chỗ ở mới...)" required>{{ old('reason') }}</textarea>
                        <div class="form-text small">Thông tin này sẽ được gửi kèm đến phòng Nhân sự trong danh sách phê duyệt.</div>
                    </div>

                    <!-- Nút thao tác -->
                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary px-3">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold" {{ $pendingRequest ? 'disabled' : '' }}>
                            <i class="bi bi-send-check me-1"></i>
                            {{ $pendingRequest ? 'Đang có yêu cầu chờ duyệt' : 'Gửi yêu cầu để HR phê duyệt' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
