@extends('layouts.hrm')

@section('title', 'Nhật ký hoạt động hệ thống (Audit Log)')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Nhật Ký Hoạt Động Hệ Thống (Audit Log)</h4>
            <p class="text-muted small mb-0">Truy vết toàn diện lịch sử ai đã thêm, sửa, xóa, duyệt đơn, điều chỉnh công, thời gian và địa chỉ IP thực hiện.</p>
        </div>

        <div class="d-flex gap-2">
            <span class="badge bg-light text-dark border px-3 py-2 fs-6 rounded-pill">
                <i class="bi bi-shield-lock text-success me-1"></i> Tính năng tuân thủ bảo mật doanh nghiệp
            </span>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('audit_logs.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Người thực hiện</label>
                    <select name="user_id" class="form-select form-select-sm">
                        <option value="">Tất cả người dùng</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" {{ $userId == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Hành động</label>
                    <select name="action" class="form-select form-select-sm">
                        <option value="">Tất cả hành động</option>
                        @foreach ($actions as $act)
                            <option value="{{ $act }}" {{ $action == $act ? 'selected' : '' }}>{{ $act }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Phân hệ</label>
                    <select name="module" class="form-select form-select-sm">
                        <option value="">Tất cả phân hệ</option>
                        @foreach ($modules as $mod)
                            <option value="{{ $mod }}" {{ $module == $mod ? 'selected' : '' }}>{{ $mod }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                        <i class="bi bi-search me-1"></i> Lọc nhật ký
                    </button>
                    <a href="{{ route('audit_logs.index') }}" class="btn btn-light btn-sm border">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            @if ($logs->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-journal-x text-muted" style="font-size: 3rem;"></i>
                    <h6 class="fw-semibold text-dark mt-2">Chưa có bản ghi nhật ký nào</h6>
                    <p class="text-muted small mb-0">Hệ thống chưa ghi nhận thao tác tương ứng với bộ lọc này.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 font-monospace" style="font-size: 0.8125rem;">
                        <thead class="table-light text-uppercase small text-muted font-sans-serif">
                            <tr>
                                <th style="width: 170px;">Thời gian</th>
                                <th style="width: 200px;">Người thao tác</th>
                                <th style="width: 110px;">Hành động</th>
                                <th style="width: 120px;">Phân hệ</th>
                                <th>Nội dung mô tả</th>
                                <th style="width: 140px;">Địa chỉ IP</th>
                                <th style="width: 80px;" class="text-end">Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($logs as $log)
                                @php
                                    $actionBadge = match($log->action) {
                                        'CREATE' => 'bg-success-subtle text-success border border-success-subtle',
                                        'UPDATE' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                                        'DELETE' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                        'APPROVE' => 'bg-success text-white',
                                        'REJECT' => 'bg-danger text-white',
                                        'LOGIN' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                        'EXPORT' => 'bg-secondary-subtle text-secondary',
                                        default => 'bg-light text-dark border',
                                    };
                                @endphp
                                <tr>
                                    <td class="text-muted">
                                        {{ $log->created_at->format('d/m/Y H:i:s') }}
                                    </td>
                                    <td>
                                        @if ($log->user)
                                            <div class="d-flex align-items-center gap-2 font-sans-serif">
                                                <img src="{{ $log->user->avatar_url }}" alt="" class="avatar-sm rounded-circle" style="width: 24px; height: 24px;">
                                                <div class="text-truncate">
                                                    <div class="fw-semibold text-dark">{{ $log->user->name }}</div>
                                                    <div class="text-muted" style="font-size: 0.7rem;">{{ $log->user->email }}</div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="badge bg-light text-muted border font-sans-serif">Hệ thống tự động</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $actionBadge }} px-2 py-1">{{ $log->action }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border font-sans-serif">{{ $log->module }}</span>
                                    </td>
                                    <td class="font-sans-serif">
                                        <div class="text-dark">{{ $log->description }}</div>
                                    </td>
                                    <td class="text-muted small">
                                        <i class="bi bi-hdd-network me-1"></i>{{ $log->ip_address ?? '127.0.0.1' }}
                                    </td>
                                    <td class="text-end font-sans-serif">
                                        @if ($log->old_values || $log->new_values)
                                            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-bs-toggle="modal" data-bs-target="#diffModal{{ $log->id }}" title="Xem thay đổi">
                                                <i class="bi bi-code-slash"></i>
                                            </button>

                                            <!-- Modal Xem Diff JSON -->
                                            <div class="modal fade" id="diffModal{{ $log->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-lg text-start">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h6 class="modal-title fw-bold">Chi tiết thay đổi dữ liệu #{{ $log->id }}</h6>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body p-3">
                                                            <div class="row g-3">
                                                                <div class="col-md-6">
                                                                    <label class="small fw-bold text-muted text-uppercase d-block mb-1">Dữ liệu trước thay đổi (Old)</label>
                                                                    <pre class="bg-light p-2 rounded small mb-0" style="max-height: 250px; overflow-y: auto;"><code>{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '(Không có)' }}</code></pre>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label class="small fw-bold text-success text-uppercase d-block mb-1">Dữ liệu sau thay đổi (New)</label>
                                                                    <pre class="bg-light p-2 rounded small mb-0" style="max-height: 250px; overflow-y: auto;"><code>{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '(Không có)' }}</code></pre>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">---</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3 border-top">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
