@extends('layouts.hrm')

@section('title', 'Tổng quan Quản trị - HRPro')

@section('content')
<!-- Header Summary -->
<div class="card mb-4">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="text-muted small mb-1">{{ \Carbon\Carbon::now()->translatedFormat('l, d/m/Y') }}</div>
                <h4 class="fw-bold text-dark mb-1">
                    Xin chào, {{ Auth::user()->name }}
                </h4>
                <p class="text-secondary small mb-0">
                    Hôm nay có <strong>{{ $checkedInCount }}</strong> / {{ $totalEmployees }} nhân sự đã chấm công. Tỷ lệ chuyên cần đạt <strong class="text-success">{{ $totalEmployees > 0 ? round(($checkedInCount / $totalEmployees) * 100) : 0 }}%</strong>.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('employees.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Thêm nhân viên
                </a>
                <a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary bg-white">
                    Xem bảng công
                </a>
            </div>
        </div>
    </div>
</div>

<!-- 4 Key Stat Cards (Clean Minimalist) -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium">Tổng nhân sự</div>
                    <div class="fs-4 fw-bold text-dark my-1">{{ $totalEmployees }}</div>
                    <div class="text-muted small" style="font-size: 0.75rem;">
                        {{ $activeEmployees }} chính thức, {{ $probationEmployees }} thử việc
                    </div>
                </div>
                <div class="stat-icon bg-light text-primary">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium">Đã chấm công hôm nay</div>
                    <div class="fs-4 fw-bold text-dark my-1">
                        {{ $checkedInCount }} <span class="fs-6 fw-normal text-muted">/ {{ $totalEmployees }}</span>
                    </div>
                    <div class="text-success small" style="font-size: 0.75rem;">
                        {{ $presentToday }} đúng giờ
                    </div>
                </div>
                <div class="stat-icon bg-light text-success">
                    <i class="bi bi-check2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium">Đi muộn / Vắng</div>
                    <div class="fs-4 fw-bold text-dark my-1">{{ $lateToday }}</div>
                    <div class="text-muted small" style="font-size: 0.75rem;">
                        {{ $earlyToday }} về sớm, {{ $leaveToday }} nghỉ phép
                    </div>
                </div>
                <div class="stat-icon bg-light text-warning">
                    <i class="bi bi-clock"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-medium">Đơn nghỉ chờ duyệt</div>
                    <div class="fs-4 fw-bold text-dark my-1">{{ $pendingLeaves->count() }}</div>
                    <div class="small" style="font-size: 0.75rem;">
                        <a href="{{ route('leaves.index') }}" class="text-danger text-decoration-none fw-semibold">
                            Xử lý ngay &rarr;
                        </a>
                    </div>
                </div>
                <div class="stat-icon bg-light text-danger">
                    <i class="bi bi-envelope"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-3 mb-4">
    <!-- Chart 1: Phân bố nhân sự theo phòng ban -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-dark">Cơ cấu phòng ban</span>
                <span class="badge bg-light text-secondary border">{{ $totalDepartments }} phòng ban</span>
            </div>
            <div class="card-body d-flex flex-column justify-content-center align-items-center p-3">
                <div style="width: 100%; max-width: 260px; height: 220px;">
                    <canvas id="deptDistributionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart 2: Tình hình chuyên cần 7 ngày gần nhất -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-dark">Chuyên cần 7 ngày gần nhất</span>
                <span class="text-muted small">Tháng {{ \Carbon\Carbon::now()->format('m/Y') }}</span>
            </div>
            <div class="card-body p-3">
                <div style="width: 100%; height: 220px;">
                    <canvas id="attendanceTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tables Section: Live Check-ins & Pending Leaves -->
<div class="row g-3 mb-4">
    <!-- Live Check-Ins Today -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-dark">Lượt Check-in Camera mới nhất</span>
                <a href="{{ route('attendance.index') }}" class="small text-primary text-decoration-none">
                    Xem tất cả ({{ $checkedInCount }}) &rarr;
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th>Nhân viên</th>
                            <th>Ảnh</th>
                            <th>Phòng</th>
                            <th>Giờ vào</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCheckIns as $att)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $att->employee->avatar_url }}" alt="" class="avatar-sm rounded-circle border">
                                        <div>
                                            <a href="{{ route('employees.show', $att->employee->id) }}" class="fw-semibold text-dark text-decoration-none">
                                                {{ $att->employee->full_name }}
                                            </a>
                                            <div class="text-muted" style="font-size: 0.72rem;">{{ $att->employee->employee_code }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($att->photo_in)
                                        <img src="{{ $att->photo_in_url }}" alt="Snapshot" class="rounded border" style="width: 32px; height: 32px; object-fit: cover; cursor: pointer;" onclick="viewAttendancePhoto('{{ $att->photo_in_url }}', '{{ $att->employee->full_name }}', '{{ substr($att->check_in, 0, 5) }}', '{{ $att->date->format('d/m/Y') }}', '{{ $att->location }}', '{{ $att->device }}', '{{ $att->ip_address }}', '')" title="Bấm xem ảnh">
                                    @else
                                        <span class="text-muted small">--</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border">{{ $att->employee->department->code ?? 'N/A' }}</span>
                                </td>
                                <td class="fw-medium text-dark font-monospace">
                                    {{ substr($att->check_in, 0, 5) }}
                                </td>
                                <td>
                                    {!! $att->status_badge !!}
                                    @if($att->late_minutes > 0)
                                        <span class="text-danger small ms-1">(+{{ $att->late_minutes }}p)</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted small">
                                    Chưa có lượt check-in nào trong hôm nay.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pending Leave Requests -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-dark">Đơn nghỉ phép chờ duyệt</span>
                <a href="{{ route('leaves.index') }}" class="small text-primary text-decoration-none">
                    Xem tất cả &rarr;
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th>Nhân sự</th>
                            <th>Loại phép</th>
                            <th>Thời gian</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingLeaves as $leave)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $leave->employee->avatar_url }}" alt="" class="avatar-sm rounded-circle border">
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $leave->employee->full_name }}</div>
                                            <div class="text-muted" style="font-size: 0.72rem;">{{ $leave->employee->department->name ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary">{{ $leave->type_label }}</span>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $leave->total_days }} ngày</div>
                                </td>
                                <td>
                                    <div class="small fw-medium">{{ $leave->start_date->format('d/m/Y') }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">đến {{ $leave->end_date->format('d/m/Y') }}</div>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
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

                                    <!-- Modal Từ Chối -->
                                    <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="{{ route('leaves.reject', $leave->id) }}" method="POST" class="modal-content border-0 shadow">
                                                @csrf
                                                <div class="modal-header border-bottom py-2">
                                                    <h6 class="modal-title fw-bold">Từ chối đơn nghỉ phép</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="small text-muted mb-1">Nhân viên: <strong>{{ $leave->employee->full_name }}</strong></p>
                                                    <p class="small text-muted mb-3">Lý do: <em>"{{ $leave->reason }}"</em></p>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Lý do từ chối:</label>
                                                        <textarea name="approval_note" class="form-control" rows="3" required placeholder="Nhập lý do gửi đến nhân viên..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer py-2">
                                                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Đóng</button>
                                                    <button type="submit" class="btn btn-sm btn-danger">Xác nhận</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted small">
                                    Không có đơn nghỉ phép nào đang chờ duyệt.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Announcements -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold text-dark">Thông báo nội bộ</span>
    </div>
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            @foreach($announcements as $ann)
                <div class="list-group-item p-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            @if($ann->is_pinned)
                                <span class="badge bg-danger-subtle text-danger" style="font-size: 0.68rem;">Ghim</span>
                            @endif
                            <span class="badge bg-light text-secondary border" style="font-size: 0.68rem;">{{ $ann->category }}</span>
                            <span class="fw-semibold text-dark">{{ $ann->title }}</span>
                        </div>
                        <p class="text-muted small mb-0">{{ Str::limit($ann->content, 180) }}</p>
                    </div>
                    <div class="text-muted small text-nowrap">
                        {{ $ann->created_at->format('d/m/Y') }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Modal xem ảnh chấm công phóng to -->
@include('attendance.partials.photo_viewer_modal')
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Dept Distribution Chart (Donut)
        const deptCtx = document.getElementById('deptDistributionChart');
        if (deptCtx) {
            new Chart(deptCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($deptLabels) !!},
                    datasets: [{
                        data: {!! json_encode($deptCounts) !!},
                        backgroundColor: [
                            '#2563eb', '#3b82f6', '#60a5fa', '#06b6d4', '#10b981', '#f59e0b', '#8b5cf6'
                        ],
                        borderWidth: 1,
                        borderColor: '#ffffff',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 10,
                                font: { size: 11, family: "'Inter', sans-serif" },
                                padding: 8
                            }
                        }
                    },
                    cutout: '70%'
                }
            });
        }

        // 2. Attendance Trend Chart (Stacked Bar)
        const trendCtx = document.getElementById('attendanceTrendChart');
        if (trendCtx) {
            new Chart(trendCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($trendLabels) !!},
                    datasets: [
                        {
                            label: 'Đúng giờ',
                            data: {!! json_encode($trendPresent) !!},
                            backgroundColor: '#10b981',
                            borderRadius: 4
                        },
                        {
                            label: 'Đi muộn',
                            data: {!! json_encode($trendLate) !!},
                            backgroundColor: '#f59e0b',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: "'Inter', sans-serif", size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, font: { family: "'Inter', sans-serif", size: 11 } },
                            grid: { color: '#f1f5f9' }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { boxWidth: 10, font: { size: 11, family: "'Inter', sans-serif" } }
                        }
                    }
                }
            });
        }
    });
</script>
@endsection
