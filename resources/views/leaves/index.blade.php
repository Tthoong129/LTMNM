@extends('layouts.hrm')

@section('title', 'Duyệt nghỉ phép - HRPro')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold text-dark mb-0">Duyệt đơn nghỉ phép</h4>
        @if(!empty($isManagerScope))
            <small class="text-muted">Phạm vi quản lý: Chỉ hiển thị đơn nghỉ của nhân sự trực thuộc nhóm bạn quản lý.</small>
        @endif
    </div>
</div>

<div class="hrm-metrics-bar mb-3">
    <a href="{{ route('leaves.index', ['status' => 'pending']) }}" class="hrm-metric-item py-3">
        <div class="text-muted small mb-1">Chờ duyệt</div>
        <div class="fs-4 fw-semibold text-dark tabular-nums">{{ $pendingCount }}</div>
    </a>
    <a href="{{ route('leaves.index', ['status' => 'approved']) }}" class="hrm-metric-item py-3">
        <div class="text-muted small mb-1">Đã duyệt</div>
        <div class="fs-4 fw-semibold text-dark tabular-nums">{{ $approvedCount }}</div>
    </a>
    <a href="{{ route('leaves.index', ['status' => 'rejected']) }}" class="hrm-metric-item py-3">
        <div class="text-muted small mb-1">Đã từ chối</div>
        <div class="fs-4 fw-semibold text-dark tabular-nums">{{ $rejectedCount }}</div>
    </a>
</div>

<div class="card mb-3">
    <div class="card-body p-2 p-md-3">
        <form method="GET" action="{{ route('leaves.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Đã duyệt</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Từ chối</option>
                </select>
            </div>
            @if(empty($isManagerScope))
                <div class="col-md-4">
                    <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Tất cả phòng ban</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="col-md-4">
                @if(request()->hasAny(['status', 'department_id']))
                    <a href="{{ route('leaves.index') }}" class="btn btn-sm btn-outline-secondary w-100">
                        Đặt lại bộ lọc
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card mb-3">
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th>Nhân viên</th>
                    <th>Phòng ban</th>
                    <th>Loại nghỉ</th>
                    <th>Thời gian</th>
                    <th>Số ngày</th>
                    <th>Lý do</th>
                    <th>Trạng thái</th>
                    <th>Người duyệt</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaveRequests as $leave)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $leave->employee->avatar_url }}" alt="" class="avatar-sm">
                                <div>
                                    @if(Auth::user()->isHr())
                                        <a href="{{ route('employees.show', $leave->employee->id) }}" class="fw-semibold text-dark text-decoration-none">
                                            {{ $leave->employee->full_name }}
                                        </a>
                                    @else
                                        <span class="fw-semibold text-dark">{{ $leave->employee->full_name }}</span>
                                    @endif
                                    <div class="text-muted small">{{ $leave->employee->employee_code }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border">{{ $leave->employee->department->code ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <span class="fw-medium text-dark">{{ $leave->type_label }}</span>
                        </td>
                        <td class="small">
                            <div>{{ $leave->start_date->format('d/m/Y') }}</div>
                            <div class="text-muted">đến {{ $leave->end_date->format('d/m/Y') }}</div>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary">{{ $leave->total_days }} ngày</span>
                        </td>
                        <td style="max-width: 220px;">
                            <div class="text-dark small text-truncate" title="{{ $leave->reason }}">{{ $leave->reason }}</div>
                        </td>
                        <td>{!! $leave->status_badge !!}</td>
                        <td class="small">
                            @if($leave->approver)
                                <div>{{ $leave->approver->name }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ Str::limit($leave->approval_note, 25) }}</div>
                            @else
                                <span class="text-muted">---</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($leave->status === 'pending')
                                @if(Auth::user()->canReviewEmployeeRequest((int) $leave->employee_id))
                                    <div class="d-inline-flex gap-1">
                                        <form action="{{ route('leaves.approve', $leave->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success py-1 px-2" title="Duyệt">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}" title="Từ chối">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>

                                    <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="{{ route('leaves.reject', $leave->id) }}" method="POST" class="modal-content text-start">
                                                @csrf
                                                <div class="modal-header py-2">
                                                    <h6 class="modal-title fw-bold">Từ chối đơn nghỉ phép</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="p-2 bg-light rounded mb-2 small">
                                                        <div>Nhân viên: <strong>{{ $leave->employee->full_name }}</strong></div>
                                                        <div>Lý do nghỉ: <em>"{{ $leave->reason }}"</em></div>
                                                    </div>
                                                    <div>
                                                        <label class="form-label small">Lý do từ chối:</label>
                                                        <textarea name="approval_note" class="form-control" rows="3" required placeholder="Nhập lý do từ chối..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer py-2">
                                                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Hủy</button>
                                                    <button type="submit" class="btn btn-sm btn-danger">Xác nhận</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <span class="badge bg-light text-secondary border" title="Theo quy tắc kiểm soát nội bộ, bạn không thể tự duyệt đơn của chính mình">
                                        Đơn của bạn
                                    </span>
                                @endif
                            @else
                                <span class="text-muted small">Đã xử lý</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted small">Không tìm thấy đơn nghỉ phép nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-end">
    {{ $leaveRequests->links('pagination::bootstrap-5') }}
</div>
@endsection
