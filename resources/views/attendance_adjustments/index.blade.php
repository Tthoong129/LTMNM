@extends('layouts.hrm')

@section('title', 'Phê duyệt đơn giải trình chấm công')

@section('content')
    <div class="container-fluid px-0">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h4 class="fw-bold mb-1">Duyệt Đơn Giải Trình &amp; Điều Chỉnh Chấm Công</h4>
                @if(!empty($isManagerScope))
                    <small class="text-muted">Phạm vi quản lý: Chỉ hiển thị đơn giải trình của nhân sự trực thuộc nhóm bạn quản lý.</small>
                @endif
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fs-6 px-3 py-2 rounded-pill tabular-nums">
                    Chờ duyệt: {{ $pendingCount }}
                </span>
            </div>
        </div>

        <ul class="nav nav-pills mb-3 border-bottom pb-3">
            <li class="nav-item">
                <a class="nav-link {{ $status === 'pending' ? 'active' : '' }}"
                    href="{{ route('adjustments.index', ['status' => 'pending']) }}">
                    Chờ phê duyệt ({{ $pendingCount }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status === 'approved' ? 'active' : '' }}"
                    href="{{ route('adjustments.index', ['status' => 'approved']) }}">
                    Đã phê duyệt
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status === 'rejected' ? 'active' : '' }}"
                    href="{{ route('adjustments.index', ['status' => 'rejected']) }}">
                    Đã từ chối
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status === 'all' ? 'active' : '' }}"
                    href="{{ route('adjustments.index', ['status' => 'all']) }}">
                    Tất cả
                </a>
            </li>
        </ul>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                @if ($adjustments->isEmpty())
                    <div class="text-center py-5">
                        <h6 class="fw-semibold text-dark">Không có đơn giải trình nào</h6>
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
                                                    <div class="text-muted small">{{ $adj->employee->employee_code }} •
                                                        {{ $adj->employee->department->code }}</div>
                                                    <div class="text-muted" style="font-size: 0.72rem;">
                                                        {{ $adj->created_at->diffForHumans() }}</div>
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
                                                    <span
                                                        class="text-danger text-decoration-line-through me-1">{{ $adj->original_check_in ? substr($adj->original_check_in, 0, 5) : '(Chưa có)' }}</span>
                                                    &rarr;
                                                    <span
                                                        class="text-success fw-bold ms-1">{{ $adj->proposed_check_in ? substr($adj->proposed_check_in, 0, 5) : '--:--' }}</span>
                                                </div>
                                                <div>
                                                    <span class="text-muted">Ra (Check-out):</span>
                                                    <span
                                                        class="text-danger text-decoration-line-through me-1">{{ $adj->original_check_out ? substr($adj->original_check_out, 0, 5) : '(Chưa có)' }}</span>
                                                    &rarr;
                                                    <span
                                                        class="text-success fw-bold ms-1">{{ $adj->proposed_check_out ? substr($adj->proposed_check_out, 0, 5) : '--:--' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small text-dark fw-medium mb-1">"{{ $adj->reason }}"</div>
                                            @if ($adj->evidence_image)
                                                <a href="{{ asset($adj->evidence_image) }}" target="_blank"
                                                    class="badge bg-info-subtle text-info-emphasis border border-info-subtle text-decoration-none">
                                                    Xem ảnh minh chứng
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
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle d-inline-flex align-items-center gap-1 px-2 py-1"><span class="hrm-dot bg-warning" style="width:6px;height:6px;"></span>Chờ duyệt</span>
                                            @elseif ($adj->isApproved())
                                                <span class="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1 px-2 py-1"><span class="hrm-dot bg-success" style="width:6px;height:6px;"></span>Đã duyệt</span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center gap-1 px-2 py-1"><span class="hrm-dot bg-danger" style="width:6px;height:6px;"></span>Từ chối</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if ($adj->isPending())
                                                @if (Auth::user()->canReviewEmployeeRequest((int) $adj->employee_id))
                                                    <div class="d-flex justify-content-end gap-1">
                                                        <form action="{{ route('adjustments.approve', $adj->id) }}" method="POST"
                                                            onsubmit="return confirm('Xác nhận phê duyệt điều chỉnh công cho nhân viên này?');">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success" title="Duyệt giải trình">
                                                                Duyệt
                                                            </button>
                                                        </form>

                                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                                            data-bs-target="#rejectAdjModal{{ $adj->id }}" title="Từ chối">
                                                            <i class="bi bi-x-lg"></i>
                                                        </button>
                                                    </div>

                                                    <div class="modal fade" id="rejectAdjModal{{ $adj->id }}" tabindex="-1"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content text-start">
                                                                <form action="{{ route('adjustments.reject', $adj->id) }}" method="POST">
                                                                    @csrf
                                                                    <div class="modal-header">
                                                                        <h6 class="modal-title fw-bold">Từ chối đơn giải trình chấm công
                                                                        </h6>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <p class="small text-muted mb-2">Nhập lý do từ chối để nhân viên
                                                                            biết nguyên nhân:</p>
                                                                        <textarea name="review_note" class="form-control" rows="3"
                                                                            placeholder="Ví dụ: Thiếu bằng chứng xác thực hoặc thời gian không khớp lịch công tác..."
                                                                            required></textarea>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-sm btn-light"
                                                                            data-bs-dismiss="modal">Hủy</button>
                                                                        <button type="submit" class="btn btn-sm btn-danger">Xác nhận từ
                                                                            chối</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="badge bg-light text-secondary border" title="Bạn không thể tự duyệt đơn giải trình của chính mình">
                                                        Đơn của bạn
                                                    </span>
                                                @endif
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
