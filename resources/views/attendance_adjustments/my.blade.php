@extends('layouts.hrm')

@section('title', 'Giải trình chấm công của tôi')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Giải Trình & Điều Chỉnh Chấm Công</h4>
            <p class="text-muted small mb-0">Gửi yêu cầu bổ sung giờ vào/giờ ra khi quên bấm công, máy tính lỗi hoặc đi công tác đột xuất.</p>
        </div>

        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newAdjModal">
            <i class="bi bi-plus-circle me-1"></i> Gửi đơn giải trình mới
        </button>
    </div>

    <!-- Danh sách đơn của tôi -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-clock-history text-primary"></i> Lịch Sử Đơn Giải Trình Của Tôi
            </h6>
        </div>
        <div class="card-body p-0">
            @if ($adjustments->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-clipboard-check text-muted" style="font-size: 3rem;"></i>
                    <h6 class="fw-semibold text-dark mt-2">Chưa có đơn giải trình nào</h6>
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
                                            <a href="{{ asset($adj->evidence_image) }}" target="_blank" class="badge bg-info-subtle text-info text-decoration-none">
                                                <i class="bi bi-image me-1"></i> Xem ảnh
                                            </a>
                                        @else
                                            <span class="text-muted small">Không có</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($adj->isPending())
                                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i> Chờ HR duyệt</span>
                                        @elseif ($adj->isApproved())
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Đã duyệt & Cập nhật</span>
                                        @else
                                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Bị từ chối</span>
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

<!-- Modal Gửi Đơn Giải Trình Mới -->
<div class="modal fade" id="newAdjModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content text-start">
            <form action="{{ route('adjustments.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-clock-history text-primary me-2"></i>Gửi giải trình / Bổ sung giờ công</h5>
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
                            <input type="time" name="proposed_check_in" class="form-control" value="08:00">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Giờ ra đề xuất</label>
                            <input type="time" name="proposed_check_out" class="form-control" value="17:30">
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
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-send me-1"></i> Gửi đơn cho HR</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
