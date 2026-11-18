@extends('layouts.hrm')

@section('title', 'Phê duyệt đơn giải trình chấm công')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Duyệt Đơn Giải Trình & Điều Chỉnh Chấm Công</h4>
            <p class="text-muted small mb-0">Xử lý các trường hợp nhân viên quên quẹt thẻ, máy tính hết pin, lỗi camera hoặc đi công tác đột xuất.</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-warning text-dark fs-6 px-3 py-2 rounded-pill">
                <i class="bi bi-clock-history me-1"></i> Chờ duyệt: {{ $pendingCount }}
            </span>
        </div>
    </div>

    <!-- Filter Status Tabs -->
    <ul class="nav nav-pills mb-3 border-bottom pb-3">
        <li class="nav-item">
            <a class="nav-link {{ $status === 'pending' ? 'active' : '' }}" href="{{ route('adjustments.index', ['status' => 'pending']) }}">
                Chờ phê duyệt ({{ $pendingCount }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status === 'approved' ? 'active' : '' }}" href="{{ route('adjustments.index', ['status' => 'approved']) }}">
                Đã phê duyệt
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status === 'rejected' ? 'active' : '' }}" href="{{ route('adjustments.index', ['status' => 'rejected']) }}">
                Đã từ chối
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status === 'all' ? 'active' : '' }}" href="{{ route('adjustments.index', ['status' => 'all']) }}">
                Tất cả
            </a>
        </li>
    </ul>

    <!-- Adjustments Table -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            @if ($adjustments->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-calendar-check text-muted" style="font-size: 3rem;"></i>
                    <h6 class="fw-semibold text-dark mt-2">Không có đơn giải trình nào</h6>
                    <p class="text-muted small mb-0">Hiện tại không có nhân viên nào gửi giải trình giờ công.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small text-muted">
                            <tr>
                                <th style="width: 220px;">Nhân sự</th>
                                <th style="width: 120px;">Ngày cần sửa</th>
                                <th>Thời gian (Gốc &rarr; Đề xuất)</th>
                                <th>Lý do & Minh chứng</th>
                                <th style="width: 130px;">Trạng thái</th>
                                <th style="width: 180px;" class="text-end">Hành động HR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($adjustments as $adj)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $adj->employee->avatar_url }}" alt="" class="avatar-sm rounded-circle">
                                            <div>
                                                <div class="fw-bold text-dark">{{ $adj->employee->full_name }}</div>
                                                <div class="text-muted small">{{ $adj->employee->employee_code }} • {{ $adj->employee->department->code }}</div>
                                                <div class="text-muted" style="font-size: 0.72rem;">{{ $adj->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1 fw-bold">
                                            {{ $adj->date->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div class="mb-1">
                                                <span class="text-muted">Vào (Check-in):</span>
                                                <span class="text-danger text-decoration-line-through me-1">{{ $adj->original_check_in ? substr($adj->original_check_in, 0, 5) : '(Chưa có)' }}</span>
                                                &rarr;
                                                <span class="text-success fw-bold ms-1">{{ $adj->proposed_check_in ? substr($adj->proposed_check_in, 0, 5) : '--:--' }}</span>
                                            </div>
                                            <div>
                                                <span class="text-muted">Ra (Check-out):</span>
                                                <span class="text-danger text-decoration-line-through me-1">{{ $adj->original_check_out ? substr($adj->original_check_out, 0, 5) : '(Chưa có)' }}</span>
                                                &rarr;
                                                <span class="text-success fw-bold ms-1">{{ $adj->proposed_check_out ? substr($adj->proposed_check_out, 0, 5) : '--:--' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-dark fw-medium mb-1">"{{ $adj->reason }}"</div>
                                        @if ($adj->evidence_image)
                                            <a href="{{ asset($adj->evidence_image) }}" target="_blank" class="badge bg-info-subtle text-info border text-decoration-none">
                                                <i class="bi bi-image me-1"></i> Xem ảnh minh chứng
                                            </a>
                                        @else
                                            <span class="text-muted small" style="font-size: 0.75rem;">(Không đính kèm ảnh)</span>
                                        @endif

                                        @if ($adj->review_note)
                                            <div class="small text-muted mt-1">
                                                <b>Ghi chú HR:</b> {{ $adj->review_note }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($adj->isPending())
                                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i> Chờ duyệt</span>
                                        @elseif ($adj->isApproved())
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Đã duyệt</span>
                                        @else
                                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Từ chối</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($adj->isPending())
                                            <div class="d-flex justify-content-end gap-1">
                                                <!-- Nút Duyệt -->
                                                <form action="{{ route('adjustments.approve', $adj->id) }}" method="POST" onsubmit="return confirm('Xác nhận phê duyệt điều chỉnh công cho nhân viên này?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" title="Duyệt giải trình">
                                                        <i class="bi bi-check-lg"></i> Duyệt
                                                    </button>
                                                </form>

                                                <!-- Nút Từ chối -->
                                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectAdjModal{{ $adj->id }}" title="Từ chối">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </div>

                                            <!-- Modal Từ chối -->
                                            <div class="modal fade" id="rejectAdjModal{{ $adj->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content text-start">
                                                        <form action="{{ route('adjustments.reject', $adj->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h6 class="modal-title fw-bold">Từ chối đơn giải trình chấm công</h6>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p class="small text-muted mb-2">Nhập lý do từ chối để nhân viên biết nguyên nhân:</p>
                                                                <textarea name="review_note" class="form-control" rows="3" placeholder="Ví dụ: Thiếu bằng chứng xác thực hoặc thời gian không khớp lịch công tác..." required></textarea>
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
                                                Bởi {{ $adj->reviewer?->name ?? 'HR' }}<br>
                                                {{ $adj->reviewed_at?->format('d/m/Y H:i') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3 border-top">
                    {{ $adjustments->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
