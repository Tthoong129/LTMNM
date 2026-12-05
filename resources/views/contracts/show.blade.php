@extends('layouts.hrm')

@section('title', 'Chi tiết hợp đồng - ' . $contract->contract_number)

@section('styles')
<style>
    .contract-print-header { display: none; }
    @media print {
        body, .hrm-main { background: #ffffff !important; padding: 0 !important; }
        .contract-print-header { display: block !important; }
        .contract-doc-card {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 0 !important;
            padding: 24px 28px !important;
        }
        @page { size: A4 portrait; margin: 1.4cm; }
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-0" style="max-width: 850px;">

    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('contracts.index') }}" class="text-decoration-none">Hợp đồng lao động</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $contract->contract_number }}</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-1">Chi Tiết Hợp Đồng Lao Động</h4>
                <div class="text-muted small">Số: <span class="fw-bold text-dark">{{ $contract->contract_number }}</span></div>
            </div>
            <div class="d-flex flex-wrap gap-2 no-print">
                @if($contract->employee)
                    @if($contract->employee->isResigned() || $contract->isTerminated())
                        <a href="{{ route('contracts.create', ['employee_id' => $contract->employee_id]) }}" class="btn btn-soft-indigo btn-sm">
                            {{ $contract->employee->isResigned() ? 'Ký hợp đồng lại (Nhận việc lại)' : 'Ký hợp đồng mới' }}
                        </a>
                    @else
                        <a href="{{ route('contracts.edit', $contract->id) }}" class="btn btn-outline-primary btn-sm">
                            Chỉnh sửa
                        </a>
                        <a href="{{ route('contracts.create', ['employee_id' => $contract->employee_id]) }}" class="btn btn-soft-indigo btn-sm">
                            Gia hạn / Tái ký
                        </a>
                        @if($contract->status === 'active')
                            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#terminateContractModal">
                                Hủy / Chấm dứt
                            </button>
                        @endif
                    @endif
                @endif
                <button onclick="window.print()" class="btn btn-outline-secondary btn-sm bg-white">
                    In hợp đồng
                </button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-4 contract-doc-card">
        <div class="card-body p-4">

            <div class="contract-print-header border-bottom pb-3 mb-4">
                <div class="row align-items-start">
                    <div class="col-6">
                        <div class="fw-bold text-uppercase text-primary" style="font-size: 0.85rem;">CÔNG TY CỔ PHẦN CÔNG NGHỆ HRPRO</div>
                        <div class="small text-muted">140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM</div>
                        <div class="small text-muted">Số hợp đồng: <strong class="text-dark">{{ $contract->contract_number }}</strong></div>
                    </div>
                    <div class="col-6 text-end">
                        <div class="fw-bold text-uppercase" style="font-size: 0.82rem;">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
                        <div class="fw-semibold small">Độc lập - Tự do - Hạnh phúc</div>
                        <div class="small fst-italic text-muted">TP.HCM, ngày {{ ($contract->signed_date ?? $contract->start_date)->format('d') }} tháng {{ ($contract->signed_date ?? $contract->start_date)->format('m') }} năm {{ ($contract->signed_date ?? $contract->start_date)->format('Y') }}</div>
                    </div>
                </div>
                <h5 class="fw-bold text-center text-uppercase mt-3 mb-0" style="letter-spacing: 0.04em;">HỢP ĐỒNG LAO ĐỘNG</h5>
            </div>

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
                            Tải bản scan hợp đồng PDF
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

    @if(!$contract->isTerminated() && $contract->status === 'active')
        @push('modals')
        <div class="modal fade" id="terminateContractModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('contracts.terminate', $contract->id) }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header border-0 pb-1">
                        <h6 class="modal-title fw-bold text-danger">Hủy / Chấm dứt hợp đồng {{ $contract->contract_number }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pt-2">
                        <div class="mb-3">
                            <label class="form-label">Ngày chấm dứt hiệu lực <span class="text-danger">*</span></label>
                            <input type="date" name="terminated_date" class="form-control"
                                value="{{ old('terminated_date', date('Y-m-d')) }}"
                                min="{{ $contract->start_date->format('Y-m-d') }}"
                                max="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lý do hủy / chấm dứt <span class="text-danger">*</span></label>
                            <textarea name="termination_reason" rows="3" class="form-control" required
                                placeholder="Ví dụ: Thỏa thuận chấm dứt trước hạn / Nghỉ việc ngang...">{{ old('termination_reason') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Khoản bồi thường / Đền bù vi phạm (VNĐ, nếu có)</label>
                            <input type="text" name="compensation_amount" inputmode="numeric" data-currency-input
                                class="form-control" value="{{ old('compensation_amount', '0') }}"
                                placeholder="Ví dụ: 5.000.000 (để 0 nếu không phát sinh)">
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="mark_resigned" value="1" id="markResignedCheck" checked>
                            <label class="form-check-label small" for="markResignedCheck">
                                Đồng thời chuyển nhân sự <strong>{{ $contract->employee->full_name }}</strong> sang trạng thái <em>Đã thôi việc</em> &amp; khóa tài khoản đăng nhập
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-danger btn-sm">Xác nhận chấm dứt</button>
                    </div>
                </form>
            </div>
        </div>
        @endpush
    @endif

</div>
@endsection
