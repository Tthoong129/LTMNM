@extends('layouts.hrm')

@section('title', 'Quản lý Chấm công - HRPro')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold text-dark mb-0">Quản lý Chấm công Hàng ngày</h4>
        <small class="text-muted">Theo dõi lượt điểm danh trực tiếp, ảnh camera đối soát, tọa độ GPS và điều chỉnh công</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('attendance.matrix') }}" class="btn btn-outline-secondary d-flex align-items-center gap-1 bg-white shadow-sm">
            <i class="bi bi-calendar3"></i>
            <span>Bảng công tháng</span>
        </a>
        <a href="{{ route('reports.attendance') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm">
            <i class="bi bi-file-earmark-spreadsheet"></i>
            <span>Báo cáo tháng</span>
        </a>
    </div>
</div>

<!-- Bộ lọc Ngày, Phòng ban, Ảnh & Tìm kiếm -->
<div class="card mb-3 border-0 shadow-sm">
    <div class="card-body p-2 p-md-3">
        <form method="GET" action="{{ route('attendance.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Chọn ngày:</label>
                <input type="date" name="date" value="{{ $selectedDate }}" class="form-control form-control-sm" onchange="this.form.submit()">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Phòng ban:</label>
                <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Tất cả phòng ban</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted mb-1">Ảnh Camera:</label>
                <select name="has_photo" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Tất cả</option>
                    <option value="yes" {{ request('has_photo') == 'yes' ? 'selected' : '' }}>Có ảnh camera</option>
                    <option value="no" {{ request('has_photo') == 'no' ? 'selected' : '' }}>Chưa có ảnh</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Tìm kiếm:</label>
                <div class="input-group input-group-sm">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Tên hoặc mã NV...">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                </div>
            </div>
            <div class="col-md-1 pt-md-4">
                @if(request()->hasAny(['department_id', 'search', 'has_photo', 'status']))
                    <a href="{{ route('attendance.index', ['date' => $selectedDate]) }}" class="btn btn-sm btn-outline-secondary w-100" title="Đặt lại bộ lọc">
                        <i class="bi bi-x-circle"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Thống kê tổng quan chấm công theo ngày -->
<div class="row g-2 mb-3">
    <div class="col-6 col-md">
        <div class="p-2 bg-white rounded-3 border-0 shadow-sm text-center">
            <div class="text-muted small">Đúng giờ</div>
            <div class="fs-5 fw-bold text-success">{{ $totalPresent }}</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="p-2 bg-white rounded-3 border-0 shadow-sm text-center">
            <div class="text-muted small">Đi muộn</div>
            <div class="fs-5 fw-bold text-warning-emphasis">{{ $totalLate }}</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="p-2 bg-white rounded-3 border-0 shadow-sm text-center">
            <div class="text-muted small">Về sớm</div>
            <div class="fs-5 fw-bold text-info">{{ $totalEarly }}</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="p-2 bg-white rounded-3 border-0 shadow-sm text-center">
            <div class="text-muted small">Nghỉ phép</div>
            <div class="fs-5 fw-bold text-primary">{{ $totalLeave }}</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="p-2 bg-white rounded-3 border-0 shadow-sm text-center">
            <div class="text-muted small">Vắng mặt</div>
            <div class="fs-5 fw-bold text-danger">{{ $totalAbsent }}</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="p-2 bg-white rounded-3 border-0 shadow-sm text-center">
            <div class="text-muted small">Ảnh Camera</div>
            <div class="fs-5 fw-bold text-primary">{{ $totalWithPhoto }}</div>
        </div>
    </div>
</div>

<!-- Attendance Records Table with Live Camera Photos -->
<div class="card mb-3 border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-clock-history text-primary fs-5"></i>
            <span class="fw-bold text-dark">
                Ngày ghi nhận: {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}
            </span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-light text-secondary border">Tổng {{ $employees->count() }} nhân sự</span>
            <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-camera-fill me-1"></i>{{ $totalWithPhoto }} ảnh</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th>Nhân viên</th>
                    <th>Phòng ban</th>
                    <th>Ảnh Camera</th>
                    <th>Giờ vào</th>
                    <th>Giờ ra</th>
                    <th>Giờ công</th>
                    <th>Đi muộn</th>
                    <th>Trạng thái</th>
                    <th>Địa điểm / Ghi chú</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                    @php
                        $att = $emp->attendances->first();
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $emp->avatar_url }}" alt="" class="avatar-sm rounded-circle border" style="width: 36px; height: 36px; object-fit: cover;">
                                <div>
                                    <a href="{{ route('employees.show', $emp->id) }}" class="fw-bold text-dark text-decoration-none">
                                        {{ $emp->full_name }}
                                    </a>
                                    <div class="text-muted small">{{ $emp->employee_code }} • {{ $emp->position->title ?? 'NV' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border">{{ $emp->department->name ?? 'N/A' }}</span>
                        </td>
                        <td>
                            @if($att && $att->photo_in)
                                <div class="d-flex align-items-center gap-1">
                                    <img src="{{ $att->photo_in_url }}" alt="Snapshot" class="rounded border shadow-sm" style="width: 38px; height: 38px; object-fit: cover; cursor: pointer;" onclick="viewAttendancePhoto('{{ $att->photo_in_url }}', '{{ $emp->full_name }}', '{{ substr($att->check_in, 0, 5) }}', '{{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}', '{{ $att->location }}', '{{ $att->device }}', '{{ $att->ip_address }}', '')" title="Bấm để xem ảnh phóng to">
                                    <i class="bi bi-patch-check-fill text-success" title="Đã xác thực camera AI"></i>
                                </div>
                            @else
                                <span class="badge bg-light text-muted border" style="font-size: 0.72rem;">Chưa có ảnh</span>
                            @endif
                        </td>
                        <td class="font-monospace fw-semibold">
                            {{ $att && $att->check_in ? substr($att->check_in, 0, 5) : '--:--' }}
                        </td>
                        <td class="font-monospace fw-semibold">
                            {{ $att && $att->check_out ? substr($att->check_out, 0, 5) : '--:--' }}
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $att ? $att->work_hours . 'h' : '0h' }}</span>
                        </td>
                        <td>
                            @if($att && $att->late_minutes > 0)
                                <span class="badge bg-warning-subtle text-danger border border-warning-subtle">+{{ $att->late_minutes }}p</span>
                            @else
                                <span class="text-muted">--</span>
                            @endif
                        </td>
                        <td>
                            @if($att)
                                {!! $att->status_badge !!}
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Chưa điểm danh</span>
                            @endif
                        </td>
                        <td class="small text-muted" style="max-width: 200px;">
                            @if($att && $att->location)
                                <div class="text-truncate text-dark" title="{{ $att->location }}">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $att->location }}
                                </div>
                            @endif
                            <div class="text-truncate">{{ $att ? $att->note : '---' }}</div>
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-light border py-1 px-2 text-primary" data-bs-toggle="modal" data-bs-target="#editAttModal{{ $emp->id }}" title="Chỉnh sửa bản ghi chấm công">
                                <i class="bi bi-pencil-square"></i>
                            </button>

                            <!-- Modal Điều Chỉnh Chấm Công -->
                            <div class="modal fade" id="editAttModal{{ $emp->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form action="{{ route('attendance.updateRecord') }}" method="POST" class="modal-content text-start border-0 shadow-lg">
                                        @csrf
                                        <input type="hidden" name="employee_id" value="{{ $emp->id }}">
                                        <input type="hidden" name="date" value="{{ $selectedDate }}">

                                        <div class="modal-header bg-dark text-white py-2">
                                            <h6 class="modal-title fw-bold">Điều chỉnh chấm công</h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="p-3 bg-light rounded-3 mb-3 small border">
                                                <div>Nhân sự: <strong>{{ $emp->full_name }}</strong> ({{ $emp->employee_code }})</div>
                                                <div>Phòng ban: <strong>{{ $emp->department->name ?? 'N/A' }}</strong></div>
                                                <div>Ngày điều chỉnh: <strong>{{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}</strong></div>
                                            </div>

                                            <div class="row g-2 mb-3">
                                                <div class="col-6">
                                                    <label class="form-label small fw-semibold">Giờ vào</label>
                                                    <input type="time" name="check_in" value="{{ $att && $att->check_in ? substr($att->check_in, 0, 5) : '08:00' }}" class="form-control form-control-sm">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label small fw-semibold">Giờ ra</label>
                                                    <input type="time" name="check_out" value="{{ $att && $att->check_out ? substr($att->check_out, 0, 5) : '17:30' }}" class="form-control form-control-sm">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Trạng thái công</label>
                                                <select name="status" class="form-select form-select-sm" required>
                                                    <option value="present" {{ $att && $att->status == 'present' ? 'selected' : '' }}>Đúng giờ (Present)</option>
                                                    <option value="late" {{ $att && $att->status == 'late' ? 'selected' : '' }}>Đi muộn (Late)</option>
                                                    <option value="early_leave" {{ $att && $att->status == 'early_leave' ? 'selected' : '' }}>Về sớm (Early Leave)</option>
                                                    <option value="leave" {{ $att && $att->status == 'leave' ? 'selected' : '' }}>Nghỉ phép (Leave)</option>
                                                    <option value="absent" {{ $att && $att->status == 'absent' ? 'selected' : '' }}>Vắng mặt (Absent)</option>
                                                    <option value="holiday" {{ $att && $att->status == 'holiday' ? 'selected' : '' }}>Nghỉ lễ (Holiday)</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label class="form-label small fw-semibold">Ghi chú điều chỉnh</label>
                                                <textarea name="note" class="form-control form-control-sm" rows="2" placeholder="Lý do điều chỉnh...">{{ $att ? $att->note : '' }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer py-2 bg-light">
                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                            <button type="submit" class="btn btn-sm btn-primary">Lưu thay đổi</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted small">Không tìm thấy nhân viên phù hợp với bộ lọc.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal xem ảnh phóng to -->
@include('attendance.partials.photo_viewer_modal')

@endsection
