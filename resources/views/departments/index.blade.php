@extends('layouts.hrm')

@section('title', 'Phòng ban - HRPro')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold text-dark mb-0">Phòng ban</h4>
    </div>
    <div>
        <button type="button" class="btn btn-primary d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#createDeptModal">
            <i class="bi bi-plus-lg"></i>
            <span>Thêm phòng ban</span>
        </button>
    </div>
</div>

<!-- Summary Stats -->
<div class="row g-2 mb-3">
    <div class="col-md-4">
        <div class="p-2 bg-white rounded border d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Số phòng ban</div>
                <div class="fs-5 fw-bold text-dark">{{ $departments->count() }}</div>
            </div>
            <i class="bi bi-building text-muted fs-4"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-2 bg-white rounded border d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Tổng nhân sự</div>
                <div class="fs-5 fw-bold text-success">{{ $totalEmployees }}</div>
            </div>
            <i class="bi bi-people text-success fs-4"></i>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-2 bg-white rounded border d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Tổng ngân sách</div>
                <div class="fs-5 fw-bold text-primary">{{ number_format($totalBudget, 0, ',', '.') }} ₫</div>
            </div>
            <i class="bi bi-wallet2 text-primary fs-4"></i>
        </div>
    </div>
</div>

<!-- Department Cards Grid -->
<div class="row g-3">
    @foreach($departments as $dept)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-light text-secondary border">{{ $dept->code }}</span>
                        <h6 class="fw-semibold mb-0 text-dark">{{ $dept->name }}</h6>
                    </div>
                    <span class="badge {{ $dept->status == 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                        {{ $dept->status == 'active' ? 'Hoạt động' : 'Tạm dừng' }}
                    </span>
                </div>
                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div>
                        <div class="p-2 bg-light rounded small text-muted mb-2">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Trưởng phòng:</span>
                                <strong class="text-dark">{{ $dept->manager_name ?? 'Ban Giám Đốc' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>Nhân sự:</span>
                                <span class="badge bg-primary-subtle text-primary">{{ $dept->employees_count }} người</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Ngân sách:</span>
                                <span class="text-success fw-semibold">{{ number_format($dept->budget, 0, ',', '.') }} ₫</span>
                            </div>
                        </div>

                        <div class="text-muted small mb-3">
                            <div>Địa điểm: {{ $dept->location ?? 'Trụ sở chính' }}</div>
                            <div>Điện thoại: {{ $dept->phone ?? '024 3988 xxxx' }}</div>
                        </div>
                    </div>

                    <a href="{{ route('departments.show', $dept->id) }}" class="btn btn-outline-primary btn-sm w-100">
                        Xem chi tiết & nhân sự
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Modal Tạo Phòng Ban Mới -->
<div class="modal fade" id="createDeptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('departments.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header py-2">
                <h6 class="modal-title fw-bold">Thêm phòng ban mới</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label">Mã phòng ban <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" required placeholder="IT, HR, MKT...">
                </div>
                <div class="mb-2">
                    <label class="form-label">Tên phòng ban <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Phòng Kỹ thuật...">
                </div>
                <div class="mb-2">
                    <label class="form-label">Trưởng bộ phận</label>
                    <input type="text" name="manager_name" class="form-control" placeholder="Họ và tên">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Địa điểm làm việc</label>
                    <input type="text" name="location" class="form-control" placeholder="Tầng 5...">
                </div>
                <div class="mb-2">
                    <label class="form-label">Ngân sách (VNĐ)</label>
                    <input type="number" name="budget" value="1000000000" class="form-control" step="100000000">
                </div>
                <div>
                    <label class="form-label">Mô tả</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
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
