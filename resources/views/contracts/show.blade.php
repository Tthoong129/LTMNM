@extends('layouts.hrm')

@section('title', 'Chi tiết hợp đồng - ' . $contract->contract_number)

@section('content')
<div class="container-fluid px-0" style="max-width: 850px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Chi Tiết Hợp Đồng Lao Động</h4>
            <div class="text-muted small">Số: <span class="fw-bold text-dark">{{ $contract->contract_number }}</span></div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('contracts.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Quay lại
            </a>
            <button onclick="window.print()" class="btn btn-light btn-sm border">
                <i class="bi bi-printer me-1"></i> In hợp đồng
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <!-- Header Thông tin -->
            <div class="d-flex align-items-center justify-content-between border-bottom pb-4 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ $contract->employee->avatar_url }}" alt="" class="avatar-md rounded-circle border">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">{{ $contract->employee->full_name }}</h5>
                        <div class="text-muted small">{{ $contract->employee->employee_code }} • {{ $contract->employee->department->name }} • {{ $contract->employee->position->title }}</div>
                    </div>
                </div>
                <div>
                    {!! $contract->status_badge !!}
                </div>
            </div>

            <!-- Grid nội dung chi tiết -->
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="text-muted small text-uppercase fw-semibold d-block">Loại hợp đồng</label>
                    <div class="fw-bold text-dark fs-6">{{ $contract->contract_type }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small text-uppercase fw-semibold d-block">Mức lương cam kết</label>
                    <div class="fw-bold text-primary fs-5">{{ number_format($contract->salary, 0, ',', '.') }} VNĐ / tháng</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small text-uppercase fw-semibold d-block">Ngày ký kết</label>
                    <div class="text-dark">{{ $contract->signed_date ? $contract->signed_date->format('d/m/Y') : '---' }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small text-uppercase fw-semibold d-block">Ngày có hiệu lực</label>
                    <div class="text-dark fw-bold">{{ $contract->start_date->format('d/m/Y') }}</div>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small text-uppercase fw-semibold d-block">Ngày hết hạn</label>
                    <div class="text-dark fw-bold">
                        @if ($contract->end_date)
                            {{ $contract->end_date->format('d/m/Y') }}
                            @if ($contract->isExpiringSoon())
                                <span class="badge bg-warning-subtle text-warning-emphasis ms-1">Sắp hết hạn</span>
                            @endif
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">Không xác định thời hạn</span>
                        @endif
                    </div>
                </div>

                @if ($contract->file_path)
                    <div class="col-12">
                        <label class="text-muted small text-uppercase fw-semibold d-block mb-1">Tài liệu đính kèm</label>
                        <a href="{{ asset($contract->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Tải bản scan hợp đồng PDF
                        </a>
                    </div>
                @endif

                @if ($contract->note)
                    <div class="col-12">
                        <label class="text-muted small text-uppercase fw-semibold d-block mb-1">Ghi chú điều khoản</label>
                        <div class="p-3 bg-light rounded-2 text-dark small">{{ $contract->note }}</div>
                    </div>
                @endif
            </div>

            <!-- Footer Chữ ký đại diện -->
            <div class="row text-center mt-5 pt-4 border-top">
                <div class="col-6">
                    <div class="text-uppercase small fw-bold text-muted mb-5">Đại diện người lao động</div>
                    <div class="fw-bold text-dark">{{ $contract->employee->full_name }}</div>
                </div>
                <div class="col-6">
                    <div class="text-uppercase small fw-bold text-muted mb-5">Đại diện người sử dụng lao động</div>
                    <div class="fw-bold text-dark">Nguyễn Hoàng Nam (CEO)</div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
