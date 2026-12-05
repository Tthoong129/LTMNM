@extends('layouts.hrm')

@section('title', 'Hồ sơ của tôi - HRPro')

@section('content')

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-0">Hồ sơ cá nhân</h4>
        </div>
        <div>
            <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                Cập nhật hồ sơ
            </a>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-lg-4">
            <div class="card mb-3 text-center p-3 shadow-sm border-0 rounded-3">
                <div class="d-inline-block mx-auto mb-2">
                    <img src="{{ $employee->avatar_url }}" alt="{{ $employee->full_name }}"
                        class="avatar-lg rounded-circle border shadow-sm"
                        style="width: 90px; height: 90px; object-fit: cover;">
                </div>
                <h6 class="fw-bold text-dark mb-0">{{ $employee->full_name }}</h6>
                <div class="text-primary small mb-1">{{ $employee->position->title ?? 'N/A' }}</div>
                <div class="text-muted small mb-2">{{ $employee->department->name ?? 'N/A' }}</div>

                <div class="d-flex justify-content-center gap-1 mb-2">
                    <span class="badge bg-light text-dark border">{{ $employee->employee_code }}</span>
                    {!! $employee->status_badge !!}
                </div>

                <div class="p-2 bg-light rounded text-start small text-muted">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Email:</span>
                        <strong class="text-dark">{{ $employee->email }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>SĐT:</span>
                        <strong class="text-dark">{{ $employee->phone ?? '---' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Vào làm:</span>
                        <strong
                            class="text-dark">{{ $employee->join_date ? $employee->join_date->format('d/m/Y') : '---' }}</strong>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header">
                    <span class="fw-semibold text-dark">Đổi mật khẩu tài khoản</span>
                </div>
                <div class="card-body p-3">
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small text-muted">Mật khẩu hiện tại</label>
                            <input type="password" name="current_password" class="form-control form-control-sm" required
                                placeholder="••••••••">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small text-muted">Mật khẩu mới</label>
                            <input type="password" name="new_password" class="form-control form-control-sm" required
                                placeholder="Tối thiểu 6 ký tự">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Nhập lại mật khẩu mới</label>
                            <input type="password" name="new_password_confirmation" class="form-control form-control-sm"
                                required placeholder="Xác nhận mật khẩu">
                        </div>
                        <button type="submit" class="btn btn-outline-primary w-100 btn-sm fw-semibold">
                            Lưu mật khẩu mới
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">

            <div class="card shadow-sm border-0 rounded-3 mb-3">
                <div class="card-header">
                    <span class="fw-semibold text-dark">Công tác &amp; Hợp đồng</span>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-borderless mb-0">
                        <tbody>
                            <tr class="border-bottom">
                                <td class="text-muted ps-3 py-2" style="width: 35%;">Phòng ban:</td>
                                <td class="fw-semibold py-2">{{ $employee->department->name ?? 'N/A' }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="text-muted ps-3 py-2">Chức vụ:</td>
                                <td class="fw-semibold text-primary py-2">{{ $employee->position->title ?? 'N/A' }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="text-muted ps-3 py-2">Quản lý trực tiếp:</td>
                                <td class="py-2 fw-medium">
                                    {{ $employee->manager ? $employee->manager->full_name : 'Ban Giám Đốc' }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="text-muted ps-3 py-2">Hợp đồng:</td>
                                <td class="py-2">{{ $employee->contract_type }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="text-muted ps-3 py-2">Lương cơ bản:</td>
                                <td class="py-2 fw-bold text-success">{{ $employee->formatted_salary }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-3 py-2">Địa điểm:</td>
                                <td class="py-2">{{ $employee->department->location ?? 'Trụ sở chính' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-3 mb-3">
                <div class="card-header">
                    <span class="fw-semibold text-dark">Thông tin cá nhân &amp; Pháp lý</span>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-borderless mb-0">
                        <tbody>
                            <tr class="border-bottom">
                                <td class="text-muted ps-3 py-2" style="width: 35%;">Giới tính:</td>
                                <td class="py-2">{{ $employee->gender }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="text-muted ps-3 py-2">Ngày sinh:</td>
                                <td class="py-2">
                                    {{ $employee->birth_date ? $employee->birth_date->format('d/m/Y') : 'Chưa cập nhật' }}
                                </td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="text-muted ps-3 py-2">Số CCCD:</td>
                                <td class="py-2">{{ $employee->id_card ?? 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="text-muted ps-3 py-2">Quê quán:</td>
                                <td class="py-2">{{ $employee->hometown ?? 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="text-muted ps-3 py-2">Địa chỉ hiện tại:</td>
                                <td class="py-2">{{ $employee->address ?? 'Chưa cập nhật' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-3 py-2">Học vấn:</td>
                                <td class="py-2">{{ $employee->education ?? 'Chưa cập nhật' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-3 h-100">
                        <div class="card-header">
                            <span class="fw-semibold text-dark">Ngân hàng &amp; Thuế</span>
                        </div>
                        <div class="card-body p-3 small">
                            <div class="mb-2 text-muted">Ngân hàng: <strong
                                    class="text-dark">{{ $employee->bank_name ?? 'Vietcombank' }}</strong></div>
                            <div class="mb-2 text-muted">Số tài khoản: <strong
                                    class="text-primary">{{ $employee->bank_account_number ?? '---' }}</strong></div>
                            <div class="text-muted">Mã số thuế: <strong
                                    class="text-dark">{{ $employee->tax_code ?? '---' }}</strong></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-3 h-100">
                        <div class="card-header">
                            <span class="fw-semibold text-dark">Liên hệ khẩn cấp (SOS)</span>
                        </div>
                        <div class="card-body p-3 small">
                            <div class="mb-2 text-muted">Người thân: <strong
                                    class="text-dark">{{ $employee->emergency_contact_name ?? '---' }}</strong></div>
                            <div class="mb-2 text-muted">Quan hệ: <strong
                                    class="text-dark">{{ $employee->emergency_contact_relation ?? '---' }}</strong></div>
                            <div class="text-muted">Số điện thoại: <strong
                                    class="text-danger">{{ $employee->emergency_contact_phone ?? '---' }}</strong></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-3">
                    <h6 class="fw-bold text-dark mb-1">Hồ sơ cá nhân tự quản lý (Self-Service)</h6>
                    <p class="text-muted small mb-0">
                        Bạn có thể bấm <strong>"Cập nhật hồ sơ"</strong> để trực tiếp thay đổi số điện thoại, số
                        CCCD, quê quán, nơi ở hiện tại, thông tin ngân hàng và người liên hệ khẩn cấp — hệ thống sẽ
                        lưu ngay lập tức.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
