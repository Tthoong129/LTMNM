@extends('layouts.hrm')

@section('title', 'Phòng ban: ' . $department->name . ' - HRPro')

@section('content')
<div class="mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1 small">
            <li class="breadcrumb-item"><a href="{{ route('departments.index') }}" class="text-decoration-none">Phòng ban</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $department->name }}</li>
        </ol>
    </nav>
</div>

<!-- Header Card -->
<div class="card mb-3">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-light text-secondary border">{{ $department->code }}</span>
                    <span class="badge {{ $department->status == 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                        {{ $department->status == 'active' ? 'Hoạt động' : 'Tạm dừng' }}
                    </span>
                </div>
                <h5 class="fw-bold mb-1 text-dark">{{ $department->name }}</h5>
                <div class="d-flex gap-3 text-muted small flex-wrap">
                    <span>Trưởng phòng: <strong>{{ $department->manager_name ?? 'Ban Giám Đốc' }}</strong></span>
                    <span>Địa điểm: {{ $department->location ?? 'Trụ sở chính' }}</span>
                    <span>SĐT: {{ $department->phone ?? '024 3988 xxxx' }}</span>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editDeptModal">
                    <i class="bi bi-pencil me-1"></i>Sửa phòng ban
                </button>
            </div>
        </div>
    </div>
</div>

<!-- 3 Stat Mini Cards -->
<div class="row g-2 mb-3">
    <div class="col-md-4">
        <div class="p-2 bg-white rounded border">
            <div class="text-muted small">Quy mô nhân sự</div>
            <div class="fs-5 fw-bold text-primary">{{ $department->employees_count }} người</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-2 bg-white rounded border">
            <div class="text-muted small">Số chức danh</div>
            <div class="fs-5 fw-bold text-dark">{{ $department->positions_count }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-2 bg-white rounded border">
            <div class="text-muted small">Ngân sách</div>
            <div class="fs-5 fw-bold text-success">{{ number_format($department->budget, 0, ',', '.') }} ₫</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Cột trái: Danh sách nhân viên trong phòng -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-dark">Nhân sự trực thuộc ({{ $department->employees_count }})</span>
                <a href="{{ route('employees.create') }}" class="small text-primary text-decoration-none">+ Thêm nhân viên</a>
            </div>
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nhân viên</th>
                            <th>Chức danh</th>
                            <th>Liên hệ</th>
                            <th>Lương cơ bản</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $emp)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $emp->avatar_url }}" alt="" class="avatar-sm">
                                        <div>
                                            <a href="{{ route('employees.show', $emp->id) }}" class="fw-semibold text-dark text-decoration-none">
                                                {{ $emp->full_name }}
                                            </a>
                                            <div class="text-muted small">{{ $emp->employee_code }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $emp->position->title ?? 'N/A' }}</td>
                                <td class="small">
                                    <div>{{ $emp->email }}</div>
                                    <div class="text-muted">{{ $emp->phone ?? '---' }}</div>
                                </td>
                                <td class="text-success fw-semibold">{{ $emp->formatted_salary }}</td>
                                <td>{!! $emp->status_badge !!}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted small">Chưa có nhân sự nào trong phòng này.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($employees->hasPages())
                <div class="card-footer bg-white py-2">
                    {{ $employees->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <!-- Cột phải: Danh mục các vị trí công tác -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white py-2">
                <span class="fw-semibold text-dark">Chức danh / Vị trí</span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($positions as $pos)
                        <div class="list-group-item p-2 px-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-medium text-dark small">{{ $pos->title }}</span>
                                <span class="badge bg-light text-secondary border">{{ $pos->level }}</span>
                            </div>
                            <div class="d-flex justify-content-between small text-muted">
                                <span>Khung lương:</span>
                                <span class="text-success">{{ number_format($pos->base_salary_min/1000000, 0) }}tr - {{ number_format($pos->base_salary_max/1000000, 0) }}tr</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-3 text-center text-muted small">Chưa định nghĩa chức danh.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Chỉnh Sửa Phòng Ban -->
<div class="modal fade" id="editDeptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('departments.update', $department->id) }}" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header py-2">
                <h6 class="modal-title fw-bold">Sửa phòng ban</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small">Mã phòng ban <span class="text-danger">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $department->code) }}" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Tên phòng ban <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $department->name) }}" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Trưởng bộ phận</label>
                    <input type="text" name="manager_name" value="{{ old('manager_name', $department->manager_name) }}" class="form-control">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small">Số điện thoại</label>
                        <input type="text" name="phone" value="{{ old('phone', $department->phone) }}" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Email</label>
                        <input type="email" name="email" value="{{ old('email', $department->email) }}" class="form-control">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Địa điểm</label>
                    <input type="text" name="location" value="{{ old('location', $department->location) }}" class="form-control">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Ngân sách</label>
                    <input type="number" name="budget" value="{{ old('budget', (int)$department->budget) }}" class="form-control" step="100000000">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="active" {{ $department->status == 'active' ? 'selected' : '' }}>Hoạt động</option>
                        <option value="inactive" {{ $department->status == 'inactive' ? 'selected' : '' }}>Tạm dừng</option>
                    </select>
                </div>
                <div>
                    <label class="form-label small">Mô tả</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $department->description) }}</textarea>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-sm btn-primary">Lưu</button>
            </div>
        </form>
    </div>
</div>
@endsection
