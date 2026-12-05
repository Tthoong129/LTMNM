@extends('layouts.hrm')

@section('title', 'Đơn nghỉ phép - HRPro')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0">Đơn xin nghỉ phép của tôi</h4>
        </div>
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#createLeaveModal">
                Tạo đơn nghỉ
            </button>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="stat-card h-100">
                <div class="text-muted small mb-1">Hạn mức phép năm</div>
                <div class="fs-4 fw-bold text-dark tabular-nums">{{ $annualQuota }} <span class="fs-6 fw-normal text-muted">ngày/năm</span></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card h-100">
                <div class="text-muted small mb-1">Phép đã dùng</div>
                <div class="fs-4 fw-bold text-warning-emphasis tabular-nums">{{ $totalDaysUsed }} <span class="fs-6 fw-normal text-muted">ngày</span></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card h-100">
                <div class="text-muted small mb-1">Phép còn lại</div>
                <div class="fs-4 fw-bold text-success tabular-nums">{{ $remainingQuota }} <span class="fs-6 fw-normal text-muted">ngày</span></div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
            <span class="fw-semibold text-dark">Lịch sử gửi đơn</span>
            <span class="text-muted small">{{ $leaves->count() }} đơn</span>
        </div>
        <div class="table-responsive">
            <table class="table table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>Loại nghỉ</th>
                        <th>Từ ngày</th>
                        <th>Đến ngày</th>
                        <th>Số ngày</th>
                        <th>Lý do</th>
                        <th>Trạng thái</th>
                        <th>Phản hồi</th>
                        <th class="text-end">Hủy</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $lv)
                        <tr>
                            <td class="fw-medium text-dark">{{ $lv->type_label }}</td>
                            <td>{{ $lv->start_date->format('d/m/Y') }}</td>
                            <td>{{ $lv->end_date->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary">{{ $lv->total_days }} ngày</span>
                            </td>
                            <td class="small text-muted" style="max-width: 200px;">{{ $lv->reason }}</td>
                            <td>{!! $lv->status_badge !!}</td>
                            <td class="small">
                                @if($lv->approval_note)
                                    <div>{{ $lv->approval_note }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">Duyệt bởi: {{ $lv->approver->name ?? 'HR' }}
                                    </div>
                                @else
                                    <span class="text-muted">Đang chờ...</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($lv->status === 'pending')
                                    <form action="{{ route('leaves.destroy', $lv->id) }}" method="POST"
                                        onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2">
                                            Hủy
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">---</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted small">
                                Chưa có đơn xin nghỉ phép nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="createLeaveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('leaves.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header py-2">
                    <h6 class="modal-title fw-bold">Tạo đơn xin nghỉ</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if($employee->isTopExecutive())
                        <div class="alert alert-info border-info-subtle small py-2 mb-3">
                            Với chức danh Lãnh đạo cao nhất (Ban Giám đốc), lịch vắng mặt sau khi gửi sẽ <strong>tự động ghi nhận</strong> và đồng bộ lên Lịch làm việc công ty để nhân sự tiện theo dõi.
                        </div>
                    @endif
                    <div class="mb-2">
                        <label class="form-label small">Loại nghỉ phép <span class="text-danger">*</span></label>
                        <select name="leave_type" class="form-select" required>
                            <option value="annual" selected>Nghỉ phép năm (hưởng lương)</option>
                            <option value="sick">Nghỉ ốm / Khám bệnh</option>
                            <option value="business">Đi công tác</option>
                            <option value="unpaid">Nghỉ không lương (việc riêng)</option>
                            <option value="maternity">Nghỉ thai sản</option>
                            <option value="other">Khác</option>
                        </select>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small">Từ ngày <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" value="{{ date('Y-m-d') }}" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Đến ngày <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" value="{{ date('Y-m-d') }}" class="form-control" required>
                        </div>
                    </div>

                    <div>
                        <label class="form-label small">Lý do xin nghỉ <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control" rows="3" required
                            placeholder="Ghi rõ lý do..."></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-primary">Gửi đơn</button>
                </div>
            </form>
        </div>
    </div>
@endsection
