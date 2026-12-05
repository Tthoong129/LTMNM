@extends('layouts.hrm')

@section('title', 'Hồ sơ: ' . $employee->full_name . ' - HRPro')

@section('content')
    <div class="mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('employees.index') }}" class="text-decoration-none">Nhân
                        viên</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $employee->full_name }}</li>
            </ol>
        </nav>
    </div>

    <div class="card mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ $employee->avatar_url }}" alt="{{ $employee->full_name }}" class="avatar-lg border">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="fw-bold mb-0 text-dark">{{ $employee->full_name }}</h5>
                            <span class="badge bg-light text-secondary border">{{ $employee->employee_code }}</span>
                            {!! $employee->status_badge !!}
                            @if($employee->is_attendance_exempt)
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                    Miễn chấm công
                                </span>
                            @endif
                        </div>
                        <div class="text-muted small mt-1">
                            {{ $employee->position->title ?? 'N/A' }} • {{ $employee->department->name ?? 'N/A' }}
                        </div>
                        <div class="d-flex gap-3 text-muted small mt-1 flex-wrap">
                            <span>Email: {{ $employee->email }}</span>
                            <span>SĐT: {{ $employee->phone ?? 'Chưa có' }}</span>
                            <span>Vào làm: {{ $employee->join_date ? $employee->join_date->format('d/m/Y') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 align-items-center">
                    @if(Auth::user()->canEditEmployee($employee))
                        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-outline-primary btn-sm">
                            Sửa hồ sơ
                        </a>
                    @else
                        <span class="badge bg-light text-secondary border px-3 py-2" title="Hồ sơ được bảo vệ theo phân cấp hoặc thuộc chính bạn">
                            Chỉ xem
                        </span>
                    @endif
                    <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm no-print">
                        In
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="p-2 bg-white rounded border">
                <div class="text-muted small">Lương cơ bản</div>
                <div class="fs-5 fw-bold text-success">{{ $employee->formatted_salary }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-2 bg-white rounded border">
                <div class="text-muted small">Ngày công tích lũy</div>
                <div class="fs-5 fw-bold text-dark">{{ $totalWorkDays }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-2 bg-white rounded border">
                <div class="text-muted small">Số lần đi muộn</div>
                <div class="fs-5 fw-bold text-warning-emphasis">{{ $totalLateDays }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-2 bg-white rounded border">
                <div class="text-muted small">Ngày nghỉ phép</div>
                <div class="fs-5 fw-bold text-primary">{{ $totalLeaveDays }}</div>
            </div>
        </div>
    </div>

    <ul class="nav nav-tabs mb-3" id="profileTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active small fw-medium" id="general-tab" data-bs-toggle="tab"
                data-bs-target="#general-tab-pane" type="button" role="tab">
                Thông tin cá nhân
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link small fw-medium" id="job-tab" data-bs-toggle="tab" data-bs-target="#job-tab-pane"
                type="button" role="tab">
                Công việc
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link small fw-medium" id="attendance-tab" data-bs-toggle="tab"
                data-bs-target="#attendance-tab-pane" type="button" role="tab">
                Chấm công ({{ $attendances->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link small fw-medium" id="leave-tab" data-bs-toggle="tab" data-bs-target="#leave-tab-pane"
                type="button" role="tab">
                Nghỉ phép ({{ $leaveRequests->count() }})
            </button>
        </li>
    </ul>

    <div class="tab-content" id="profileTabContent">

        <div class="tab-pane fade show active" id="general-tab-pane" role="tabpanel">
            <div class="row g-3">
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header py-2">
                            <span class="fw-semibold text-dark">Thông tin cá nhân</span>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2" style="width: 40%;">Mã nhân viên:</td>
                                        <td class="fw-semibold py-2">{{ $employee->employee_code }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Họ và tên:</td>
                                        <td class="fw-semibold py-2">{{ $employee->full_name }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Giới tính:</td>
                                        <td class="py-2">{{ $employee->gender }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Ngày sinh:</td>
                                        <td class="py-2">
                                            {{ $employee->birth_date ? $employee->birth_date->format('d/m/Y') : 'Chưa cập nhật' }}
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Số CCCD:</td>
                                        <td class="py-2">{{ $employee->id_card ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Quê quán:</td>
                                        <td class="py-2">{{ $employee->hometown ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Địa chỉ:</td>
                                        <td class="py-2">{{ $employee->address ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted ps-3 py-2">Học vấn:</td>
                                        <td class="py-2">{{ $employee->education ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">

                    <div class="card mb-3">
                        <div class="card-header py-2">
                            <span class="fw-semibold text-dark">Ngân hàng & Thuế</span>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2" style="width: 40%;">Ngân hàng:</td>
                                        <td class="fw-semibold py-2">{{ $employee->bank_name ?? 'Vietcombank' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Số tài khoản:</td>
                                        <td class="fw-semibold text-primary py-2">
                                            {{ $employee->bank_account_number ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Mã số thuế:</td>
                                        <td class="py-2">{{ $employee->tax_code ?? 'Chưa cập nhật' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted ps-3 py-2">Người phụ thuộc (TNCN):</td>
                                        <td class="py-2 fw-semibold">{{ (int) ($employee->dependents_count ?? 0) }} người</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header py-2">
                            <span class="fw-semibold text-dark">Liên hệ khẩn cấp</span>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2" style="width: 40%;">Người thân:</td>
                                        <td class="fw-semibold py-2">
                                            {{ $employee->emergency_contact_name ?? 'Chưa thiết lập' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Quan hệ:</td>
                                        <td class="py-2">{{ $employee->emergency_contact_relation ?? 'Gia đình' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted ps-3 py-2">Số điện thoại:</td>
                                        <td class="py-2 fw-semibold text-danger">
                                            {{ $employee->emergency_contact_phone ?? 'Chưa có' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="job-tab-pane" role="tabpanel">
            <div class="row g-3">
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header py-2">
                            <span class="fw-semibold text-dark">Vị trí</span>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2" style="width: 40%;">Phòng ban:</td>
                                        <td class="fw-semibold py-2">{{ $employee->department->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Chức vụ:</td>
                                        <td class="fw-semibold text-primary py-2">{{ $employee->position->title ?? 'N/A' }}
                                        </td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Cấp bậc:</td>
                                        <td class="py-2">{{ $employee->position->level ?? 'Nhân viên' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Địa điểm:</td>
                                        <td class="py-2">{{ $employee->department->location ?? 'Trụ sở chính' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Quản lý trực tiếp:</td>
                                        <td class="py-2 fw-semibold">
                                            {{ $employee->manager ? $employee->manager->full_name : 'Ban Giám Đốc' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted ps-3 py-2">Cấp dưới trực tiếp:</td>
                                        <td class="py-2">
                                            @forelse($employee->subordinates as $sub)
                                                <a href="{{ route('employees.show', $sub->id) }}"
                                                    class="badge bg-light text-dark border text-decoration-none me-1 mb-1">{{ $sub->full_name }}</a>
                                            @empty
                                                <span class="text-muted small">Không có</span>
                                            @endforelse
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header py-2">
                            <span class="fw-semibold text-dark">Hợp đồng lao động</span>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2" style="width: 40%;">Ngày gia nhập:</td>
                                        <td class="fw-semibold py-2">
                                            {{ $employee->join_date ? $employee->join_date->format('d/m/Y') : 'N/A' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Loại hợp đồng:</td>
                                        <td class="py-2">{{ $employee->contract_type }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Lương cơ bản:</td>
                                        <td class="fw-bold text-success py-2">{{ $employee->formatted_salary }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted ps-3 py-2">Trạng thái:</td>
                                        <td class="py-2">{!! $employee->status_badge !!}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted ps-3 py-2">Chế độ chấm công:</td>
                                        <td class="py-2">
                                            @if($employee->is_attendance_exempt)
                                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                                    Miễn chấm công (Tự động tính đủ công chuẩn)
                                                </span>
                                            @else
                                                <span class="text-dark">Chấm công tiêu chuẩn theo ca</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="attendance-tab-pane" role="tabpanel">
            <div class="card">
                <div class="card-header py-2">
                    <span class="fw-semibold text-dark">Lịch sử chấm công ({{ $attendances->count() }})</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Ngày</th>
                                <th>Giờ vào</th>
                                <th>Giờ ra</th>
                                <th>Số giờ</th>
                                <th>Đi muộn</th>
                                <th>Về sớm</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $att)
                                <tr>
                                    <td>{{ $att->date->format('d/m/Y') }}</td>
                                    <td>{{ $att->check_in ? substr($att->check_in, 0, 5) : '--:--' }}</td>
                                    <td>{{ $att->check_out ? substr($att->check_out, 0, 5) : '--:--' }}</td>
                                    <td>{{ $att->work_duration_label }}</td>
                                    <td>
                                        @if($att->late_minutes > 0)
                                            <span class="text-danger small">+{{ $att->late_minutes }}p</span>
                                        @else
                                            <span class="text-muted">--</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($att->early_minutes > 0)
                                            <span class="text-warning-emphasis small">{{ $att->early_minutes }}p</span>
                                        @else
                                            <span class="text-muted">--</span>
                                        @endif
                                    </td>
                                    <td>{!! $att->status_badge !!}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-3 text-muted small">Chưa có bản ghi chấm công nào.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="leave-tab-pane" role="tabpanel">
            <div class="card">
                <div class="card-header py-2">
                    <span class="fw-semibold text-dark">Đơn xin nghỉ phép ({{ $leaveRequests->count() }})</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Loại phép</th>
                                <th>Từ ngày</th>
                                <th>Đến ngày</th>
                                <th>Số ngày</th>
                                <th>Lý do</th>
                                <th>Trạng thái</th>
                                <th>Người duyệt</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leaveRequests as $lv)
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $lv->type_label }}</td>
                                    <td>{{ $lv->start_date->format('d/m/Y') }}</td>
                                    <td>{{ $lv->end_date->format('d/m/Y') }}</td>
                                    <td>{{ $lv->total_days }} ngày</td>
                                    <td class="small text-muted">{{ $lv->reason }}</td>
                                    <td>{!! $lv->status_badge !!}</td>
                                    <td class="small text-muted">
                                        {{ $lv->approver->name ?? 'Chưa duyệt' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-3 text-muted small">Không có đơn nghỉ phép nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
