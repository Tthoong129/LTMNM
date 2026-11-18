@extends('layouts.hrm')

@section('title', 'Sửa nhân viên: ' . $employee->full_name . ' - HRPro')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('employees.index') }}" class="text-decoration-none">Nhân viên</a></li>
                <li class="breadcrumb-item"><a href="{{ route('employees.show', $employee->id) }}" class="text-decoration-none">{{ $employee->full_name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Chỉnh sửa</li>
            </ol>
        </nav>
        <h4 class="fw-bold text-dark mb-0">Chỉnh sửa nhân viên: {{ $employee->full_name }}</h4>
    </div>
</div>

<form action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <!-- Cột trái: Thông tin chính -->
        <div class="col-lg-8">
            <!-- Card 1: Thông tin nhân thân -->
            <div class="card mb-3">
                <div class="card-header py-2">
                    <span class="fw-semibold text-dark">Thông tin cá nhân</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Mã nhân viên <span class="text-danger">*</span></label>
                            <input type="text" name="employee_code" value="{{ old('employee_code', $employee->employee_code) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Họ & đệm <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" value="{{ old('last_name', $employee->last_name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tên <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" value="{{ old('first_name', $employee->first_name) }}" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Giới tính <span class="text-danger">*</span></label>
                            <select name="gender" class="form-select" required>
                                <option value="Nam" {{ old('gender', $employee->gender) == 'Nam' ? 'selected' : '' }}>Nam</option>
                                <option value="Nữ" {{ old('gender', $employee->gender) == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                                <option value="Khác" {{ old('gender', $employee->gender) == 'Khác' ? 'selected' : '' }}>Khác</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Ngày sinh</label>
                            <input type="date" name="birth_date" value="{{ old('birth_date', $employee->birth_date ? $employee->birth_date->format('Y-m-d') : '') }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Số CCCD</label>
                            <input type="text" name="id_card" value="{{ old('id_card', $employee->id_card) }}" class="form-control">
                        </div>

                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $employee->avatar_url }}" alt="{{ $employee->full_name }}" class="avatar-lg border">
                                <div class="flex-grow-1">
                                    <label class="form-label">Tải file ảnh đại diện mới</label>
                                    <input type="file" name="avatar_file" class="form-control" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Hoặc URL ảnh</label>
                            <input type="text" name="avatar" value="{{ old('avatar', $employee->avatar) }}" class="form-control" placeholder="https://... hoặc uploads/avatars/...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Vị trí & Hợp đồng -->
            <div class="card mb-3">
                <div class="card-header py-2">
                    <span class="fw-semibold text-dark">Công việc & Hợp đồng</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Phòng ban <span class="text-danger">*</span></label>
                            <select name="department_id" class="form-select" required>
                                <option value="">-- Chọn phòng ban --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Chức danh <span class="text-danger">*</span></label>
                            <select name="position_id" class="form-select" required>
                                <option value="">-- Chọn chức danh --</option>
                                @foreach($positions as $pos)
                                    <option value="{{ $pos->id }}" {{ old('position_id', $employee->position_id) == $pos->id ? 'selected' : '' }}>
                                        {{ $pos->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Quản lý trực tiếp</label>
                            <select name="manager_id" class="form-select">
                                <option value="">-- Không có --</option>
                                @foreach($managers as $mgr)
                                    <option value="{{ $mgr->id }}" {{ old('manager_id', $employee->manager_id) == $mgr->id ? 'selected' : '' }}>
                                        {{ $mgr->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Ngày vào làm <span class="text-danger">*</span></label>
                            <input type="date" name="join_date" value="{{ old('join_date', $employee->join_date ? $employee->join_date->format('Y-m-d') : '') }}" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Loại hợp đồng <span class="text-danger">*</span></label>
                            <select name="contract_type" class="form-select" required>
                                <option value="Hợp đồng thử việc (2 tháng)" {{ old('contract_type', $employee->contract_type) == 'Hợp đồng thử việc (2 tháng)' ? 'selected' : '' }}>Hợp đồng thử việc (2 tháng)</option>
                                <option value="Hợp đồng xác định thời hạn (1 năm)" {{ old('contract_type', $employee->contract_type) == 'Hợp đồng xác định thời hạn (1 năm)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (1 năm)</option>
                                <option value="Hợp đồng xác định thời hạn (3 năm)" {{ old('contract_type', $employee->contract_type) == 'Hợp đồng xác định thời hạn (3 năm)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (3 năm)</option>
                                <option value="Hợp đồng không xác định thời hạn" {{ old('contract_type', $employee->contract_type) == 'Hợp đồng không xác định thời hạn' ? 'selected' : '' }}>Hợp đồng không xác định thời hạn</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Lương cơ bản (VNĐ) <span class="text-danger">*</span></label>
                            <input type="number" name="salary" value="{{ old('salary', (int)$employee->salary) }}" step="500000" min="0" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Trạng thái <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>Chính thức</option>
                                <option value="probation" {{ old('status', $employee->status) == 'probation' ? 'selected' : '' }}>Thử việc</option>
                                <option value="on_leave" {{ old('status', $employee->status) == 'on_leave' ? 'selected' : '' }}>Tạm nghỉ</option>
                                <option value="resigned" {{ old('status', $employee->status) == 'resigned' ? 'selected' : '' }}>Đã thôi việc</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Học vấn</label>
                            <input type="text" name="education" value="{{ old('education', $employee->education) }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Liên hệ & Quê quán -->
            <div class="card mb-3">
                <div class="card-header py-2">
                    <span class="fw-semibold text-dark">Liên hệ & Địa chỉ</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Email công vụ <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Quê quán</label>
                            <input type="text" name="hometown" value="{{ old('hometown', $employee->hometown) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Địa chỉ</label>
                            <input type="text" name="address" value="{{ old('address', $employee->address) }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cột phải: Ngân hàng & SOS -->
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header py-2">
                    <span class="fw-semibold text-dark">Ngân hàng & Thuế</span>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="form-label">Ngân hàng</label>
                        <input type="text" name="bank_name" value="{{ old('bank_name', $employee->bank_name) }}" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Số tài khoản</label>
                        <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $employee->bank_account_number) }}" class="form-control">
                    </div>
                    <div>
                        <label class="form-label">Mã số thuế</label>
                        <input type="text" name="tax_code" value="{{ old('tax_code', $employee->tax_code) }}" class="form-control">
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header py-2">
                    <span class="fw-semibold text-dark">Liên hệ khẩn cấp</span>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="form-label">Họ tên người thân</label>
                        <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $employee->emergency_contact_name) }}" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $employee->emergency_contact_phone) }}" class="form-control">
                    </div>
                    <div>
                        <label class="form-label">Mối quan hệ</label>
                        <input type="text" name="emergency_contact_relation" value="{{ old('emergency_contact_relation', $employee->emergency_contact_relation) }}" class="form-control">
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary py-2 fw-semibold">
                    Lưu thay đổi
                </button>
                <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-outline-secondary">
                    Hủy
                </a>
            </div>
        </div>
    </div>
</form>
@endsection
