@extends('layouts.hrm')

@section('title', 'Cập nhật hồ sơ cá nhân - HRPro')

@section('content')
<div class="mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1 small">
            <li class="breadcrumb-item"><a href="{{ route('profile.show') }}" class="text-decoration-none">Hồ sơ cá nhân</a></li>
            <li class="breadcrumb-item active" aria-current="page">Chỉnh sửa hồ sơ</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold text-dark mb-0">Cập nhật hồ sơ cá nhân</h4>
            <p class="text-muted small mb-0">Bạn có thể tự cập nhật thông tin liên lạc, tài khoản ngân hàng nhận lương và thông tin khẩn cấp.</p>
        </div>
        <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i>
            <span>Quay lại hồ sơ</span>
        </a>
    </div>
</div>

<form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <!-- CỘT TRÁI: Ảnh đại diện & Thông tin quy chuẩn -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-3 mb-3">
                <div class="card-header bg-white py-3 border-bottom">
                    <span class="fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-camera text-primary"></i>
                        <span>Ảnh đại diện</span>
                    </span>
                </div>
                <div class="card-body p-3 text-center">
                    <div class="d-inline-block mx-auto mb-3 position-relative">
                        <img src="{{ $employee->avatar_url }}" alt="{{ $employee->full_name }}" class="avatar-xl rounded-circle border shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label small fw-semibold text-muted">Tải ảnh mới từ máy tính</label>
                        <input type="file" name="avatar_file" class="form-control form-control-sm" accept="image/*">
                        <div class="form-text small" style="font-size: 0.72rem;">Định dạng: JPG, PNG, WEBP. Tối đa 2MB.</div>
                    </div>

                    <div class="mb-2 text-start">
                        <label class="form-label small fw-semibold text-muted">Hoặc dán URL ảnh</label>
                        <input type="text" name="avatar" value="{{ old('avatar', $employee->avatar) }}" class="form-control form-control-sm" placeholder="https://...">
                    </div>
                </div>
            </div>

            <!-- Thẻ ghi chú quyền riêng tư & bảo mật -->
            <div class="card border-0 bg-light p-3 rounded-3">
                <h6 class="fw-bold small text-dark mb-2 d-flex align-items-center gap-1">
                    <i class="bi bi-shield-check text-success"></i> Quyền tự chủ nhân sự
                </h6>
                <p class="small text-muted mb-0" style="line-height: 1.5; font-size: 0.8rem;">
                    Thông tin liên lạc và số tài khoản ngân hàng sẽ được lưu trực tiếp vào hệ thống để phục vụ công tác liên hệ và chi trả lương hàng tháng.
                </p>
            </div>
        </div>

        <!-- CỘT PHẢI: Thông tin cá nhân, Ngân hàng & Người thân -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-person-lines-fill text-primary"></i>
                        <span>Thông tin cá nhân & Tài khoản</span>
                    </span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle small" style="font-size: 0.7rem;">
                        <i class="bi bi-check-circle me-1"></i>Lưu trực tiếp
                    </span>
                </div>
                <div class="card-body p-4">
                    <!-- 1. Thông tin liên hệ -->
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3 small text-uppercase">1. Thông tin liên lạc & Nơi ở</h6>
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
                            <label class="form-label small fw-semibold text-muted">Địa chỉ thường trú / Nơi ở hiện tại</label>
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

                    <!-- Nút thao tác -->
                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary px-3">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                            <i class="bi bi-check-lg me-1"></i> Lưu thông tin hồ sơ
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
