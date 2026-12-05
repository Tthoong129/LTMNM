@extends('layouts.hrm')

@section('title', 'Quản lý hợp đồng lao động')

@section('content')
    <div class="container-fluid px-0">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h4 class="fw-bold mb-1">Quản Lý Hợp Đồng Lao Động</h4>
            </div>

            <a href="{{ route('contracts.create') }}" class="btn btn-primary">
                Tạo hợp đồng mới
            </a>
        </div>

        @if ($expiringCount > 0)
            <div class="alert alert-warning hrm-alert d-flex align-items-center gap-3 p-3 mb-4">
                <div class="flex-grow-1">
                    <h6 class="fw-bold text-dark mb-1">Cảnh Báo Tái Ký Hợp Đồng Lao Động</h6>
                    <div class="small text-muted">Có <b>{{ $expiringCount }}</b> hợp đồng lao động sẽ hết hạn trong vòng 30 ngày
                        tới. Phòng Nhân sự cần kiểm tra đánh giá hiệu quả công việc và chuẩn bị phụ lục hoặc tái ký hợp đồng
                        mới.</div>
                </div>
                <a href="{{ route('contracts.index', ['status' => 'expiring']) }}"
                    class="btn btn-warning btn-sm text-dark fw-bold text-nowrap">
                    Xem danh sách sắp hết hạn
                </a>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Đang Có Hiệu Lực</div>
                            <h4 class="fw-bold text-dark mb-0">{{ $activeCount }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Sắp Hết Hạn (30 Ngày)</div>
                            <h4 class="fw-bold text-warning-emphasis mb-0">{{ $expiringCount }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-3 p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold">Đã Hết Hạn</div>
                            <h4 class="fw-bold text-danger mb-0">{{ $expiredCount }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <ul class="nav nav-pills mb-3 border-bottom pb-3">
            <li class="nav-item">
                <a class="nav-link {{ $status === 'all' ? 'active' : '' }}"
                    href="{{ route('contracts.index', ['status' => 'all']) }}">
                    Tất cả hợp đồng
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status === 'expiring' ? 'active' : '' }}"
                    href="{{ route('contracts.index', ['status' => 'expiring']) }}">
                    Sắp hết hạn ({{ $expiringCount }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status === 'active' ? 'active' : '' }}"
                    href="{{ route('contracts.index', ['status' => 'active']) }}">
                    Còn hiệu lực
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status === 'expired' ? 'active' : '' }}"
                    href="{{ route('contracts.index', ['status' => 'expired']) }}">
                    Đã hết hạn ({{ $expiredCount }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status === 'terminated' ? 'active' : '' }}"
                    href="{{ route('contracts.index', ['status' => 'terminated']) }}">
                    Đã hủy / Chấm dứt ({{ $terminatedCount ?? 0 }})
                </a>
            </li>
        </ul>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                @if ($contracts->isEmpty())
                    <div class="text-center py-5">
                        <h6 class="fw-semibold text-dark">Chưa có hợp đồng nào</h6>
                        <p class="text-muted small mb-0">Hệ thống chưa ghi nhận hợp đồng theo tiêu chí lọc này.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-uppercase small text-muted">
                                <tr>
                                    <th>Số Hợp Đồng</th>
                                    <th>Nhân Sự</th>
                                    <th>Loại Hợp Đồng</th>
                                    <th>Thời Hạn (Từ &rarr; Đến)</th>
                                    <th>Mức Lương</th>
                                    <th>Trạng Thái</th>
                                    <th class="text-end">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($contracts as $c)
                                    <tr>
                                        <td>
                                            <span class="badge bg-light text-dark border fw-bold">{{ $c->contract_number }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ $c->employee->avatar_url }}" alt="" class="avatar-sm rounded-circle">
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $c->employee->full_name }}</div>
                                                    <div class="text-muted small">{{ $c->employee->employee_code }} •
                                                        {{ $c->employee->department->name }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small fw-medium text-dark">{{ $c->contract_type }}</div>
                                        </td>
                                        <td>
                                            <div class="small">
                                                <span class="text-muted">Từ:</span> <strong
                                                    class="text-dark">{{ $c->start_date->format('d/m/Y') }}</strong><br>
                                                <span class="text-muted">Đến:</span>
                                                @if ($c->end_date)
                                                    <strong
                                                        class="{{ $c->isExpiringSoon() ? 'text-danger' : 'text-dark' }}">{{ $c->end_date->format('d/m/Y') }}</strong>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary">Vô thời hạn</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <strong class="text-primary">{{ number_format($c->salary, 0, ',', '.') }} ₫</strong>
                                        </td>
                                        <td>
                                            {!! $c->status_badge !!}
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                @if($c->employee && ($c->employee->isResigned() || $c->isTerminated()))
                                                    <a href="{{ route('contracts.create', ['employee_id' => $c->employee_id]) }}"
                                                        class="btn btn-sm btn-soft-indigo" title="Ký hợp đồng lại cho nhân sự">
                                                        Ký lại
                                                    </a>
                                                @elseif($c->isExpired() || $c->isExpiringSoon())
                                                    <a href="{{ route('contracts.create', ['employee_id' => $c->employee_id]) }}"
                                                        class="btn btn-sm btn-soft-indigo" title="Gia hạn / Tái ký hợp đồng">
                                                        Gia hạn
                                                    </a>
                                                @endif
                                                <a href="{{ route('contracts.show', $c->id) }}" class="btn btn-sm btn-outline-primary"
                                                    title="Xem chi tiết hợp đồng">
                                                    Chi tiết
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3 border-top">
                        {{ $contracts->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>
@endsection
