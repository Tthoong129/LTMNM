@extends('layouts.hrm')

@section('title', 'Thống kê nhân sự - HRPro')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold text-dark mb-0">Thống kê cơ cấu nhân sự</h4>
    </div>
    <div>
        <a href="{{ route('employees.export') }}" class="btn btn-outline-secondary d-flex align-items-center gap-1 bg-white">
            <i class="bi bi-download"></i>
            <span>Xuất dữ liệu</span>
        </a>
    </div>
</div>

<!-- 4 Top Cards -->
<div class="row g-2 mb-3">
    <div class="col-6 col-md-3">
        <div class="p-2 bg-white rounded border">
            <div class="text-muted small">Tổng nhân viên</div>
            <div class="fs-5 fw-bold text-dark">{{ $totalEmployees }}</div>
            <div class="text-muted small">{{ $activeEmployees }} chính thức, {{ $probationEmployees }} thử việc</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-2 bg-white rounded border">
            <div class="text-muted small">Tỷ lệ giới tính</div>
            <div class="fs-5 fw-bold text-primary">{{ $maleCount }} Nam / {{ $femaleCount }} Nữ</div>
            <div class="text-muted small">{{ round(($femaleCount / max(1, $totalEmployees)) * 100) }}% Nữ</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-2 bg-white rounded border">
            <div class="text-muted small">Ước tính quỹ lương</div>
            <div class="fs-5 fw-bold text-success">{{ number_format($totalSalaryFund, 0, ',', '.') }} ₫</div>
            <div class="text-muted small">Bình quân {{ number_format($totalSalaryFund / max(1, $totalEmployees), 0, ',', '.') }} ₫/người</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-2 bg-white rounded border">
            <div class="text-muted small">Số phòng ban</div>
            <div class="fs-5 fw-bold text-dark">{{ $deptStats->count() }} phòng</div>
            <div class="text-muted small">Lớn nhất: {{ $deptStats->max('employees_count') }} người</div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-3 mb-3">
    <!-- Chart: Độ tuổi -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white py-2">
                <span class="fw-semibold text-dark">Cơ cấu độ tuổi</span>
            </div>
            <div class="card-body d-flex flex-column justify-content-center align-items-center p-3">
                <div style="width: 100%; max-width: 240px; height: 210px;">
                    <canvas id="ageChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart: Giới tính -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white py-2">
                <span class="fw-semibold text-dark">Tỷ lệ giới tính</span>
            </div>
            <div class="card-body d-flex flex-column justify-content-center align-items-center p-3">
                <div style="width: 100%; max-width: 240px; height: 210px;">
                    <canvas id="genderChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart: Loại hợp đồng -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white py-2">
                <span class="fw-semibold text-dark">Loại hợp đồng</span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($contractStats as $cs)
                        <div class="list-group-item p-2 px-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-medium text-dark small">{{ $cs->contract_type }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ round(($cs->total / max(1, $totalEmployees)) * 100, 1) }}%</div>
                            </div>
                            <span class="badge bg-light text-secondary border">{{ $cs->total }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Department Headcount Breakdown Table -->
<div class="card mb-3">
    <div class="card-header bg-white py-2">
        <span class="fw-semibold text-dark">Phân bổ nhân lực theo phòng ban</span>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th>Mã</th>
                    <th>Phòng ban</th>
                    <th>Trưởng bộ phận</th>
                    <th>Địa điểm</th>
                    <th class="text-center">Số nhân sự</th>
                    <th class="text-center">Tỷ trọng</th>
                    <th class="text-end">Ngân sách</th>
                </tr>
            </thead>
            <tbody>
                @foreach($deptStats as $dept)
                    <tr>
                        <td class="fw-medium">{{ $dept->code }}</td>
                        <td>
                            <a href="{{ route('departments.show', $dept->id) }}" class="fw-semibold text-dark text-decoration-none">
                                {{ $dept->name }}
                            </a>
                        </td>
                        <td>{{ $dept->manager_name ?? 'Ban Giám Đốc' }}</td>
                        <td class="text-muted small">{{ $dept->location ?? '---' }}</td>
                        <td class="text-center fw-semibold text-primary">{{ $dept->employees_count }}</td>
                        <td class="text-center">
                            <span class="badge bg-light text-secondary border">
                                {{ round(($dept->employees_count / max(1, $totalEmployees)) * 100, 1) }}%
                            </span>
                        </td>
                        <td class="text-end fw-semibold text-success">{{ number_format($dept->budget, 0, ',', '.') }} ₫</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Age Chart
        const ageCtx = document.getElementById('ageChart');
        if (ageCtx) {
            new Chart(ageCtx, {
                type: 'pie',
                data: {
                    labels: {!! json_encode(array_keys($ageGroups)) !!},
                    datasets: [{
                        data: {!! json_encode(array_values($ageGroups)) !!},
                        backgroundColor: ['#06b6d4', '#2563eb', '#f59e0b', '#8b5cf6'],
                        borderWidth: 1,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10, family: 'Inter, sans-serif' } } }
                    }
                }
            });
        }

        // 2. Gender Chart
        const genderCtx = document.getElementById('genderChart');
        if (genderCtx) {
            new Chart(genderCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Nam', 'Nữ'],
                    datasets: [{
                        data: [{{ $maleCount }}, {{ $femaleCount }}],
                        backgroundColor: ['#2563eb', '#ec4899'],
                        borderWidth: 1,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10, family: 'Inter, sans-serif' } } }
                    },
                    cutout: '65%'
                }
            });
        }
    });
</script>
@endsection
