@extends('layouts.hrm')

@section('title', 'Thêm nhân viên - HRPro')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}" class="text-decoration-none">Nhân
                            viên</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Thêm mới</li>
                </ol>
            </nav>
            <h4 class="fw-bold text-dark mb-0">Thêm nhân viên mới</h4>
        </div>
    </div>

    <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">

            <div class="col-lg-8">

                <div class="card mb-3">
                    <div class="card-header py-2">
                        <span class="fw-semibold text-dark">Thông tin cá nhân</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Mã nhân viên <span class="text-danger">*</span></label>
                                <input type="text" name="employee_code" value="{{ old('employee_code', $suggestedCode) }}"
                                    pattern="EMP-[0-9]{3,5}" title="Định dạng chuẩn công ty: EMP-XXX (ví dụ: EMP-025)"
                                    class="form-control @error('employee_code') is-invalid @enderror" required
                                    placeholder="EMP-025">
                                @error('employee_code')
                                <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Họ & đệm <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}"
                                    class="form-control @error('last_name') is-invalid @enderror" required
                                    placeholder="Nguyễn Văn">
                                @error('last_name')
                                <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tên <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}"
                                    class="form-control @error('first_name') is-invalid @enderror" required
                                    placeholder="Nam">
                                @error('first_name')
                                <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Giới tính <span class="text-danger">*</span></label>
                                <select name="gender" class="form-select" required>
                                    <option value="Nam" {{ old('gender') == 'Nam' ? 'selected' : '' }}>Nam</option>
                                    <option value="Nữ" {{ old('gender') == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                                    <option value="Khác" {{ old('gender') == 'Khác' ? 'selected' : '' }}>Khác</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Ngày sinh</label>
                                <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                                    min="{{ now()->subYears(70)->toDateString() }}"
                                    max="{{ now()->subYears(18)->toDateString() }}"
                                    class="form-control @error('birth_date') is-invalid @enderror">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Số CCCD</label>
                                <input type="text" name="id_card" value="{{ old('id_card') }}"
                                    pattern="([0-9]{9}|[0-9]{12})" title="CMND 9 số hoặc CCCD 12 số"
                                    class="form-control @error('id_card') is-invalid @enderror"
                                    placeholder="9 hoặc 12 chữ số">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Ảnh đại diện (File ảnh)</label>
                                <input type="file" name="avatar_file" class="form-control" accept="image/*">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hoặc URL ảnh</label>
                                <input type="text" name="avatar" value="{{ old('avatar') }}" class="form-control"
                                    placeholder="https://... hoặc uploads/avatars/...">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header py-2">
                        <span class="fw-semibold text-dark">Công việc</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Phòng ban <span class="text-danger">*</span></label>
                                <select name="department_id" class="form-select" required>
                                    <option value="">-- Chọn phòng ban --</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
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
                                        <option value="{{ $pos->id }}" {{ old('position_id') == $pos->id ? 'selected' : '' }}>
                                            {{ $pos->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Quản lý trực tiếp</label>
                                <select name="manager_id" class="form-select">
                                    <option value="">-- Thuộc Ban Giám đốc --</option>
                                    @foreach($managers as $mgr)
                                        <option value="{{ $mgr->id }}" {{ old('manager_id') == $mgr->id ? 'selected' : '' }}>
                                            {{ $mgr->full_name }} ({{ $mgr->position->title ?? '' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ngày vào làm <span class="text-danger">*</span></label>
                                <input type="date" name="join_date" value="{{ old('join_date', date('Y-m-d')) }}"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Loại hợp đồng <span class="text-danger">*</span></label>
                                <select name="contract_type" class="form-select" required>
                                    <option value="Hợp đồng thử việc (1 tháng)" {{ old('contract_type') == 'Hợp đồng thử việc (1 tháng)' ? 'selected' : '' }}>Hợp đồng thử việc (1 tháng)</option>
                                    <option value="Hợp đồng thử việc (2 tháng)" {{ old('contract_type') == 'Hợp đồng thử việc (2 tháng)' ? 'selected' : '' }}>Hợp đồng thử việc (2 tháng)</option>
                                    <option value="Hợp đồng thực tập sinh" {{ old('contract_type') == 'Hợp đồng thực tập sinh' ? 'selected' : '' }}>Hợp đồng thực tập sinh (3 tháng)</option>
                                    <option value="Hợp đồng xác định thời hạn (1 tháng)" {{ old('contract_type') == 'Hợp đồng xác định thời hạn (1 tháng)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (1 tháng)</option>
                                    <option value="Hợp đồng xác định thời hạn (3 tháng)" {{ old('contract_type') == 'Hợp đồng xác định thời hạn (3 tháng)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (3 tháng)</option>
                                    <option value="Hợp đồng xác định thời hạn (6 tháng)" {{ old('contract_type') == 'Hợp đồng xác định thời hạn (6 tháng)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (6 tháng)</option>
                                    <option value="Hợp đồng xác định thời hạn (1 năm)" {{ old('contract_type', 'Hợp đồng xác định thời hạn (1 năm)') == 'Hợp đồng xác định thời hạn (1 năm)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (1 năm)</option>
                                    <option value="Hợp đồng xác định thời hạn (3 năm)" {{ old('contract_type') == 'Hợp đồng xác định thời hạn (3 năm)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (3 năm)</option>
                                    <option value="Hợp đồng không xác định thời hạn" {{ old('contract_type') == 'Hợp đồng không xác định thời hạn' ? 'selected' : '' }}>Hợp đồng không xác định thời hạn</option>
                                    <option value="Hợp đồng cộng tác viên / Thời vụ" {{ old('contract_type') == 'Hợp đồng cộng tác viên / Thời vụ' ? 'selected' : '' }}>Hợp đồng cộng tác viên / Thời vụ</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Lương cơ bản (VNĐ) <span class="text-danger">*</span></label>
                                @php $oldCreateSalary = preg_replace('/[^\d]/', '', (string) old('salary', '15000000')); @endphp
                                <input type="text" name="salary" inputmode="numeric" data-currency-input
                                    value="{{ $oldCreateSalary !== '' ? number_format((int) $oldCreateSalary, 0, ',', '.') : '' }}"
                                    class="form-control @error('salary') is-invalid @enderror"
                                    placeholder="Ví dụ: 15.000.000" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Trạng thái <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Chính thức
                                    </option>
                                    <option value="probation" {{ old('status') == 'probation' ? 'selected' : '' }}>Thử việc
                                    </option>
                                    <option value="on_leave" {{ old('status') == 'on_leave' ? 'selected' : '' }}>Tạm nghỉ
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Học vấn</label>
                                <input type="text" name="education" value="{{ old('education') }}" class="form-control"
                                    placeholder="Ví dụ: Đại học Bách Khoa">
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch p-3 bg-light rounded border">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" role="switch"
                                        id="is_attendance_exempt" name="is_attendance_exempt" value="1"
                                        {{ old('is_attendance_exempt') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-dark" for="is_attendance_exempt">
                                        Miễn chấm công (Áp dụng cho Ban Giám đốc / Lãnh đạo cấp cao)
                                    </label>
                                    <div class="text-muted small mt-1">
                                        Khi bật, nhân sự này tự động được tính đủ ngày công chuẩn và không bị khấu trừ đi muộn khi tính lương.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header py-2">
                        <span class="fw-semibold text-dark">Liên hệ & Địa chỉ</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Email công vụ <span class="text-danger">*</span></label>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror" required
                                    placeholder="name@company.com">
                                @error('email')
                                <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Số điện thoại</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control"
                                    placeholder="09xx xxx xxx">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Quê quán</label>
                                <input type="text" name="hometown" value="{{ old('hometown') }}"
                                    list="vn-provinces-list" class="form-control"
                                    placeholder="Chọn hoặc nhập Tỉnh / Thành phố">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Địa chỉ hiện tại</label>
                                <input type="text" name="address" value="{{ old('address') }}" class="form-control"
                                    placeholder="Số nhà, đường, quận/huyện...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">

                <div class="card mb-3">
                    <div class="card-header py-2">
                        <span class="fw-semibold text-dark">Ngân hàng & Thuế</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="form-label">Ngân hàng</label>
                            <input type="text" name="bank_name" value="{{ old('bank_name', 'Vietcombank') }}"
                                class="form-control">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Số tài khoản</label>
                            <input type="text" name="bank_account_number" value="{{ old('bank_account_number') }}"
                                class="form-control">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Mã số thuế cá nhân</label>
                            <input type="text" name="tax_code" value="{{ old('tax_code') }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label">Số người phụ thuộc (giảm trừ TNCN)</label>
                            <input type="number" name="dependents_count" value="{{ old('dependents_count', 0) }}" min="0" max="20" class="form-control">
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
                            <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name') }}"
                                class="form-control">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Số điện thoại</label>
                            <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}"
                                class="form-control">
                        </div>
                        <div>
                            <label class="form-label">Quan hệ</label>
                            <input type="text" name="emergency_contact_relation"
                                value="{{ old('emergency_contact_relation', 'Gia đình') }}" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header py-2">
                        <span class="fw-semibold text-dark">Tài khoản đăng nhập</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="form-label">Phân quyền (Role) <span class="text-danger">*</span></label>
                            <select name="user_role" class="form-select" required>
                                <option value="employee" selected>Employee (Nhân viên)</option>
                                <option value="hr">HR (Quản lý)</option>
                            </select>
                            <div class="text-muted small mt-1">Mật khẩu mặc định: <code>password123</code></div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2 fw-semibold">
                        Lưu nhân viên
                    </button>
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
                        Hủy
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection
