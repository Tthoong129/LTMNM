@extends('layouts.hrm')

@section('title', 'Giải trình chấm công của tôi')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Giải Trình & Điều Chỉnh Chấm Công</h4>
            <p class="text-muted small mb-0"></p>
        </div>

        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newAdjModal">
            Gửi đơn giải trình mới
        </button>
    </div>

    <div class="card">
        <div class="card-header">
            <h6 class="fw-bold text-dark mb-0">
                Lịch Sử Đơn Giải Trình Của Tôi
            </h6>
        </div>
        <div class="card-body p-0">
            @if ($adjustments->isEmpty())
                <div class="text-center py-5">
                    <h6 class="fw-semibold text-dark">Chưa có đơn giải trình nào</h6>
                    <p class="text-muted small mb-0">Bạn chưa gửi đơn xin điều chỉnh hoặc bổ sung giờ công nào.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-uppercase small text-muted">
                            <tr>
                                <th>Ngày cần sửa</th>
                                <th>Giờ đề xuất</th>
                                <th>Lý do giải trình</th>
                                <th>Ảnh minh chứng</th>
                                <th>Trạng thái</th>
                                <th>Phản hồi HR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($adjustments as $adj)
                                <tr>
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1 fw-bold">
                                            {{ $adj->date->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div>Vào: <span class="text-success fw-bold">{{ $adj->proposed_check_in ? substr($adj->proposed_check_in, 0, 5) : '--:--' }}</span></div>
                                            <div>Ra: <span class="text-primary fw-bold">{{ $adj->proposed_check_out ? substr($adj->proposed_check_out, 0, 5) : '--:--' }}</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-dark">{{ $adj->reason }}</div>
                                    </td>
                                    <td>
                                        @if ($adj->evidence_image)
                                            <a href="{{ asset($adj->evidence_image) }}" target="_blank" class="badge bg-info-subtle text-info-emphasis border border-info-subtle text-decoration-none">
                                                Xem ảnh
                                            </a>
                                        @else
                                            <span class="text-muted small">Không có</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($adj->isPending())
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle d-inline-flex align-items-center gap-1 px-2 py-1"><span class="hrm-dot bg-warning" style="width:6px;height:6px;"></span>Chờ HR duyệt</span>
                                        @elseif ($adj->isApproved())
                                            <span class="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1 px-2 py-1"><span class="hrm-dot bg-success" style="width:6px;height:6px;"></span>Đã duyệt &amp; Cập nhật</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center gap-1 px-2 py-1"><span class="hrm-dot bg-danger" style="width:6px;height:6px;"></span>Bị từ chối</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small text-muted">
                                            @if ($adj->review_note)
                                                {{ $adj->review_note }}
                                            @else
                                                ---
                                            @endif
                                        </div>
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

<div class="modal fade" id="newAdjModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content text-start">
            <form action="{{ route('adjustments.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Gửi giải trình / Bổ sung giờ công</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ngày cần bổ sung / điều chỉnh (*)</label>
                        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Giờ vào đề xuất</label>
                            <input type="time" name="proposed_check_in" class="form-control" value="{{ $shiftConfig['start'] }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Giờ ra đề xuất</label>
                            <input type="time" name="proposed_check_out" class="form-control" value="{{ $shiftConfig['end'] }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-danger">Lý do giải trình (*) (Bắt buộc)</label>
                        <textarea name="reason" class="form-control" rows="3" placeholder="Ví dụ: Quên bấm nút check-out lúc tan làm / Đi gặp khách hàng buổi sáng chưa kịp bấm máy..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ảnh minh chứng đính kèm (Tùy chọn)</label>
                        <input type="file" name="evidence_file" class="form-control" accept="image/*">
                        <div class="form-text small">Hỗ trợ: Tin nhắn xác nhận, biên bản công tác, vé xe...</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary px-4">Gửi đơn cho HR</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
