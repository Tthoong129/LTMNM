@extends('layouts.hrm')

@section('title', 'Hồ sơ của tôi - HRPro')

@section('content')
<!-- Header & Actions -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0">Hồ sơ cá nhân</h4>
        <p class="text-muted small mb-0">Thông tin nhân sự chính thức, hợp đồng lao động và tài khoản ngân hàng chi trả lương.</p>
    </div>
    <div>
        <a href="{{ route('profile.edit') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm">
            <i class="bi bi-pencil-square"></i>
            <span>Chỉnh sửa & Đề xuất thay đổi</span>
        </a>
    </div>
</div>

<!-- Banner thông báo yêu cầu đang chờ HR duyệt (nếu có) -->
@if (isset($pendingRequest) && $pendingRequest)
    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-start gap-3 p-3 mb-4 rounded-3">
        <div class="fs-3 text-warning">
            <i class="bi bi-hourglass-split"></i>
        </div>
        <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <h6 class="fw-bold mb-0 text-dark">Bạn đang có 1 yêu cầu cập nhật hồ sơ chờ HR phê duyệt</h6>
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill small fw-semibold">
                    Đang chờ xử lý
                </span>
            </div>
            <div class="small text-muted mb-2">
                Gửi lúc <strong>{{ $pendingRequest->created_at->format('d/m/Y H:i') }}</strong> • Lý do: <em>"{{ $pendingRequest->reason }}"</em>
            </div>
            <div class="bg-white p-2 rounded border small">
                <strong class="text-secondary d-block mb-1">Các mục đề xuất thay đổi:</strong>
                @php
                    $fieldLabels = \App\Models\ProfileChangeRequest::fieldLabels();
                @endphp
                <div class="d-flex flex-wrap gap-3">
                    @foreach ($pendingRequest->requested_changes as $f => $val)
                        <div>
                            <span class="text-muted">{{ $fieldLabels[$f] ?? $f }}:</span>
                            <span class="text-danger text-decoration-line-through me-1">{{ $val['old'] ?: '(Trống)' }}</span>
                            &rarr;
                            <span class="text-success fw-bold">{{ $val['new'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endif

<div class="row g-3">
    <!-- Cột trái: Thẻ tóm tắt và đổi mật khẩu -->
    <div class="col-lg-4">
        <div class="card mb-3 text-center p-3 shadow-sm border-0 rounded-3">
            <div class="d-inline-block mx-auto mb-2">
                <img src="{{ $employee->avatar_url }}" alt="{{ $employee->full_name }}" class="avatar-lg rounded-circle border shadow-sm" style="width: 90px; height: 90px; object-fit: cover;">
            </div>
            <h6 class="fw-bold text-dark mb-0">{{ $employee->full_name }}</h6>
            <div class="text-primary small mb-1">{{ $employee->position->title ?? 'N/A' }}</div>
            <div class="text-muted small mb-2">{{ $employee->department->name ?? 'N/A' }}</div>

            <div class="d-flex justify-content-center gap-1 mb-2">
                <span class="badge bg-light text-dark border">{{ $employee->employee_code }}</span>
                {!! $employee->status_badge !!}
            </div>

            <div class="p-2 bg-light rounded text-start small text-muted">
                <div class="d-flex justify-content-between mb-1">
                    <span>Email:</span>
                    <strong class="text-dark">{{ $employee->email }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>SĐT:</span>
                    <strong class="text-dark">{{ $employee->phone ?? '---' }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Vào làm:</span>
                    <strong class="text-dark">{{ $employee->join_date ? $employee->join_date->format('d/m/Y') : '---' }}</strong>
                </div>
            </div>
        </div>

        <!-- Card Đổi Mật Khẩu -->
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white py-2 border-bottom">
                <span class="fw-semibold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-key text-primary"></i>
                    <span>Đổi mật khẩu tài khoản</span>
                </span>
            </div>
            <div class="card-body p-3">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small text-muted">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" class="form-control form-control-sm" required placeholder="••••••••">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small text-muted">Mật khẩu mới</label>
                        <input type="password" name="new_password" class="form-control form-control-sm" required placeholder="Tối thiểu 6 ký tự">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Nhập lại mật khẩu mới</label>
                        <input type="password" name="new_password_confirmation" class="form-control form-control-sm" required placeholder="Xác nhận mật khẩu">
                    </div>
                    <button type="submit" class="btn btn-outline-primary w-100 btn-sm fw-semibold">
                        Lưu mật khẩu mới
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Cột phải: Chi tiết thông tin nhân sự -->
    <div class="col-lg-8">
        <!-- Thông tin công việc -->
        <div class="card shadow-sm border-0 rounded-3 mb-3">
            <div class="card-header bg-white py-2 border-bottom">
                <span class="fw-semibold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-briefcase text-primary"></i>
                    <span>Công tác & Hợp đồng</span>
                </span>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-borderless mb-0">
                    <tbody>
                        <tr class="border-bottom"><td class="text-muted ps-3 py-2" style="width: 35%;">Phòng ban:</td><td class="fw-semibold py-2">{{ $employee->department->name ?? 'N/A' }}</td></tr>
                        <tr class="border-bottom"><td class="text-muted ps-3 py-2">Chức vụ:</td><td class="fw-semibold text-primary py-2">{{ $employee->position->title ?? 'N/A' }}</td></tr>
                        <tr class="border-bottom"><td class="text-muted ps-3 py-2">Quản lý trực tiếp:</td><td class="py-2 fw-medium">{{ $employee->manager ? $employee->manager->full_name : 'Ban Giám Đốc' }}</td></tr>
                        <tr class="border-bottom"><td class="text-muted ps-3 py-2">Hợp đồng:</td><td class="py-2">{{ $employee->contract_type }}</td></tr>
                        <tr class="border-bottom"><td class="text-muted ps-3 py-2">Lương cơ bản:</td><td class="py-2 fw-bold text-success">{{ $employee->formatted_salary }}</td></tr>
                        <tr><td class="text-muted ps-3 py-2">Địa điểm:</td><td class="py-2">{{ $employee->department->location ?? 'Trụ sở chính' }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Thông tin cá nhân & nơi ở -->
        <div class="card shadow-sm border-0 rounded-3 mb-3">
            <div class="card-header bg-white py-2 border-bottom">
                <span class="fw-semibold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge text-primary"></i>
                    <span>Thông tin cá nhân & Pháp lý</span>
                </span>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-borderless mb-0">
                    <tbody>
                        <tr class="border-bottom"><td class="text-muted ps-3 py-2" style="width: 35%;">Giới tính:</td><td class="py-2">{{ $employee->gender }}</td></tr>
                        <tr class="border-bottom"><td class="text-muted ps-3 py-2">Ngày sinh:</td><td class="py-2">{{ $employee->birth_date ? $employee->birth_date->format('d/m/Y') : 'Chưa cập nhật' }}</td></tr>
                        <tr class="border-bottom"><td class="text-muted ps-3 py-2">Số CCCD:</td><td class="py-2">{{ $employee->id_card ?? 'Chưa cập nhật' }}</td></tr>
                        <tr class="border-bottom"><td class="text-muted ps-3 py-2">Quê quán:</td><td class="py-2">{{ $employee->hometown ?? 'Chưa cập nhật' }}</td></tr>
                        <tr class="border-bottom"><td class="text-muted ps-3 py-2">Địa chỉ hiện tại:</td><td class="py-2">{{ $employee->address ?? 'Chưa cập nhật' }}</td></tr>
                        <tr><td class="text-muted ps-3 py-2">Học vấn:</td><td class="py-2">{{ $employee->education ?? 'Chưa cập nhật' }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Ngân hàng & SOS -->
        <div class="row g-2 mb-3">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-header bg-white py-2 border-bottom">
                        <span class="fw-semibold text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-credit-card text-primary"></i>
                            <span>Ngân hàng & Thuế</span>
                        </span>
                    </div>
                    <div class="card-body p-3 small">
                        <div class="mb-2 text-muted">Ngân hàng: <strong class="text-dark">{{ $employee->bank_name ?? 'Vietcombank' }}</strong></div>
                        <div class="mb-2 text-muted">Số tài khoản: <strong class="text-primary">{{ $employee->bank_account_number ?? '---' }}</strong></div>
                        <div class="text-muted">Mã số thuế: <strong class="text-dark">{{ $employee->tax_code ?? '---' }}</strong></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-header bg-white py-2 border-bottom">
                        <span class="fw-semibold text-dark d-flex align-items-center gap-2">
                            <i class="bi bi-telephone-plus text-danger"></i>
                            <span>Liên hệ khẩn cấp (SOS)</span>
                        </span>
                    </div>
                    <div class="card-body p-3 small">
                        <div class="mb-2 text-muted">Người thân: <strong class="text-dark">{{ $employee->emergency_contact_name ?? '---' }}</strong></div>
                        <div class="mb-2 text-muted">Quan hệ: <strong class="text-dark">{{ $employee->emergency_contact_relation ?? '---' }}</strong></div>
                        <div class="text-muted">Số điện thoại: <strong class="text-danger">{{ $employee->emergency_contact_phone ?? '---' }}</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lịch sử đề xuất cập nhật hồ sơ gần đây -->
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-primary"></i>
                    <span>Lịch sử đề xuất cập nhật hồ sơ</span>
                </span>
                <span class="badge bg-light text-muted small border">Self-Service Logs</span>
            </div>
            <div class="card-body p-0">
                @if (isset($recentRequests) && $recentRequests->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th>Thời gian gửi</th>
                                    <th>Nội dung thay đổi</th>
                                    <th>Lý do</th>
                                    <th>Trạng thái</th>
                                    <th>Phản hồi HR</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentRequests as $req)
                                    <tr>
                                        <td class="text-nowrap text-muted">
                                            {{ $req->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td>
                                            @php
                                                $labels = \App\Models\ProfileChangeRequest::fieldLabels();
                                            @endphp
                                            @foreach ($req->requested_changes as $field => $val)
                                                <div class="mb-1" style="font-size: 0.78rem;">
                                                    <span class="text-muted">{{ $labels[$field] ?? $field }}:</span>
                                                    <span class="text-danger text-decoration-line-through">{{ $val['old'] ?: '(Trống)' }}</span>
                                                    &rarr;
                                                    <span class="text-success fw-bold">{{ $val['new'] }}</span>
                                                </div>
                                            @endforeach
                                        </td>
                                        <td style="max-width: 180px;">
                                            <span class="text-dark fst-italic">"{{ $req->reason }}"</span>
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
                                        <td>
                                            @if ($req->review_note)
                                                <span class="text-muted">{{ $req->review_note }}</span>
                                            @else
                                                <span class="text-muted fst-italic">---</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-3 text-center text-muted small">
                        <i class="bi bi-check2-circle text-success me-1"></i> Chưa có đề xuất thay đổi nào trước đây. Hồ sơ của bạn đang đồng bộ với dữ liệu chính thức.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
