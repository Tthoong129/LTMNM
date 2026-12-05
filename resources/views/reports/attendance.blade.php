@extends('layouts.hrm')

@section('title', 'Báo cáo chấm công - HRPro')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold text-dark mb-0">Báo cáo chấm công tháng {{ $selectedMonth }}/{{ $selectedYear }}</h4>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.attendance.csv', ['month' => $selectedMonth, 'year' => $selectedYear, 'department_id' => $selectedDeptId]) }}" class="btn btn-success">
            Xuất CSV
        </a>
        <a href="{{ route('reports.attendance.print', ['month' => $selectedMonth, 'year' => $selectedYear, 'department_id' => $selectedDeptId]) }}" target="_blank" class="btn btn-outline-secondary bg-white">
            In A4
        </a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body p-2 p-md-3">
        <form method="GET" action="{{ route('reports.attendance') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                    @for($y = now()->year; $y >= now()->year - 2; $y--)
                        <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4">
                <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Tất cả phòng ban</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $selectedDeptId == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                    Lọc
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-2 mb-3">
    <div class="col-6 col-md-3">
        <div class="p-2 bg-white rounded border">
            <div class="text-muted small">Công tiêu chuẩn</div>
            <div class="fs-5 fw-bold text-dark">{{ $standardWorkDays }} ngày</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-2 bg-white rounded border">
            <div class="text-muted small">Tổng công hiện diện</div>
            <div class="fs-5 fw-bold text-success">{{ $totalCompanyPresent }} buổi</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-2 bg-white rounded border">
            <div class="text-muted small">Tổng lượt đi muộn</div>
            <div class="fs-5 fw-bold text-warning-emphasis">{{ $totalCompanyLate }} lượt</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-2 bg-white rounded border">
            <div class="text-muted small">Tổng giờ OT</div>
            <div class="fs-5 fw-bold text-primary">{{ $totalCompanyOvertime }}h</div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
        <span class="fw-semibold text-dark">Thống kê chi tiết tháng {{ $selectedMonth }}/{{ $selectedYear }}</span>
        <span class="text-muted small">Tổng {{ count($rows) }} nhân viên</span>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 45px;">STT</th>
                    <th>Mã NV</th>
                    <th>Nhân viên</th>
                    <th>Phòng ban</th>
                    <th class="text-center">Công chuẩn</th>
                    <th class="text-center">Thực tế</th>
                    <th class="text-center">Đi muộn</th>
                    <th class="text-center">Về sớm</th>
                    <th class="text-center">Nghỉ phép</th>
                    <th class="text-center">OT</th>
                    <th class="text-center">Chuyên cần</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $idx => $r)
                    <tr>
                        <td class="text-muted">{{ $idx + 1 }}</td>
                        <td class="fw-medium">{{ $r['employee']->employee_code }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $r['employee']->avatar_url }}" alt="" class="avatar-sm">
                                <div>
                                    <a href="{{ route('employees.show', $r['employee']->id) }}" class="fw-semibold text-dark text-decoration-none">
                                        {{ $r['employee']->full_name }}
                                    </a>
                                    @if($r['employee']->is_attendance_exempt)
                                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle ms-1" style="font-size: 0.68rem;">Miễn công</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border">{{ $r['employee']->department->code ?? 'N/A' }}</span>
                        </td>
                        <td class="text-center text-muted">{{ $r['standard_days'] }}</td>
                        <td class="text-center fw-bold text-success">{{ $r['present_days'] }}</td>
                        <td class="text-center">
                            @if($r['late_count'] > 0)
                                <span class="text-danger small">{{ $r['late_count'] }} lần ({{ $r['late_minutes'] }}p)</span>
                            @else
                                <span class="text-muted">0</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($r['early_count'] > 0)
                                <span class="text-info small">{{ $r['early_count'] }}</span>
                            @else
                                <span class="text-muted">0</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($r['leave_days'] > 0)
                                <span class="badge bg-primary-subtle text-primary">{{ $r['leave_days'] }}d</span>
                            @else
                                <span class="text-muted">0</span>
                            @endif
                        </td>
                        <td class="text-center">
                            {{ $r['overtime_hours'] > 0 ? $r['overtime_hours'] . 'h' : '0' }}
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $r['attendance_rate'] >= 90 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                                {{ $r['attendance_rate'] }}%
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center py-4 text-muted small">Không có dữ liệu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
