@extends('layouts.hrm')

@section('title', 'Phê duyệt yêu cầu thay đổi hồ sơ')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Yêu Cầu Cập Nhật Hồ Sơ (Self-Service)</h4>
            <p class="text-muted small mb-0">Xem xét và phê duyệt các đề xuất thay đổi số điện thoại, địa chỉ, tài khoản ngân hàng từ nhân viên.</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill">
                <i class="bi bi-clock-history me-1"></i> Chờ duyệt: {{ $pendingCount }}
            </span>
        </div>
    </div>

    <!-- Filter Status Tabs -->
    <ul class="nav nav-pills mb-3 border-bottom pb-3">
        <li class="nav-item">
            <a class="nav-link {{ $status === 'pending' ? 'active' : '' }}" href="{{ route('profile_requests.index', ['status' => 'pending']) }}">
                Chờ phê duyệt ({{ $pendingCount }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status === 'approved' ? 'active' : '' }}" href="{{ route('profile_requests.index', ['status' => 'approved']) }}">
                Đã phê duyệt
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status === 'rejected' ? 'active' : '' }}" href="{{ route('profile_requests.index', ['status' => 'rejected']) }}">
                Đã từ chối
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status === 'all' ? 'active' : '' }}" href="{{ route('profile_requests.index', ['status' => 'all']) }}">
                Tất cả
            </a>
        </li>
    </ul>

    <!-- Request Cards / Table -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            @if ($requests->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-person-check text-muted" style="font-size: 3rem;"></i>
                    <h6 class="fw-semibold text-dark mt-2">Không có yêu cầu thay đổi nào</h6>
                    <p class="text-muted small mb-0">Tất cả thông tin hồ sơ nhân sự hiện tại đều đã được cập nhật chính thức.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small text-muted">
                            <tr>
                                <th style="width: 220px;">Nhân sự gửi yêu cầu</th>
                                <th>Chi tiết thay đổi đề xuất (Cũ &rarr; Mới)</th>
                                <th style="width: 250px;">Lý do của nhân viên</th>
                                <th style="width: 140px;">Trạng thái</th>
                                <th style="width: 180px;" class="text-end">Hành động HR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($requests as $req)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $req->employee->avatar_url }}" alt="" class="avatar-sm rounded-circle">
                                            <div>
                                                <div class="fw-bold text-dark">{{ $req->employee->full_name }}</div>
                                                <div class="text-muted small">{{ $req->employee->employee_code }} • {{ $req->employee->department->name }}</div>
                                                <div class="text-muted" style="font-size: 0.72rem;">{{ $req->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="bg-light p-2 rounded-2 small">
                                            @php
                                                $labels = \App\Models\ProfileChangeRequest::fieldLabels();
                                            @endphp
                                            @foreach ($req->requested_changes as $field => $val)
                                                @php
                                                    $fieldLabel = $labels[$field] ?? $field;
                                                @endphp
                                                <div class="mb-1">
                                                    <span class="fw-semibold text-secondary">{{ $fieldLabel }}:</span>
                                                    <span class="text-danger text-decoration-line-through me-1">{{ $val['old'] ?: '(Trống)' }}</span>
                                                    <span class="text-muted">&rarr;</span>
                                                    <span class="text-success fw-bold ms-1">{{ $val['new'] }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-dark fst-italic">"{{ $req->reason }}"</div>
                                        @if ($req->review_note)
                                            <div class="small text-muted mt-1">
                                                <b>Phản hồi HR:</b> {{ $req->review_note }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($req->isPending())
                                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i> Chờ duyệt</span>
                                        @elseif ($req->isApproved())
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Đã duyệt</span>
                                        @else
                                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Từ chối</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($req->isPending())
                                            <div class="d-flex justify-content-end gap-1">
                                                <!-- Nút Duyệt -->
                                                <form action="{{ route('profile_requests.approve', $req->id) }}" method="POST" onsubmit="return confirm('Xác nhận phê duyệt và cập nhật thông tin này vào hồ sơ nhân viên?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" title="Duyệt yêu cầu">
                                                        <i class="bi bi-check-lg"></i> Duyệt
                                                    </button>
                                                </form>

                                                <!-- Nút Từ chối (Modal) -->
                                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $req->id }}" title="Từ chối">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </div>

                                            <!-- Modal Từ chối -->
                                            <div class="modal fade" id="rejectModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content text-start">
                                                        <form action="{{ route('profile_requests.reject', $req->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h6 class="modal-title fw-bold">Từ chối yêu cầu thay đổi hồ sơ</h6>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p class="small text-muted mb-2">Nhập lý do từ chối để nhân viên biết nguyên nhân:</p>
                                                                <textarea name="review_note" class="form-control" rows="3" placeholder="Ví dụ: Thiếu giấy tờ xác nhận địa chỉ mới..." required></textarea>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Hủy</button>
                                                                <button type="submit" class="btn btn-sm btn-danger">Xác nhận từ chối</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted small">
                                                Bởi {{ $req->reviewer?->name ?? 'HR' }}<br>
                                                {{ $req->reviewed_at?->format('d/m/Y H:i') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3 border-top">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
