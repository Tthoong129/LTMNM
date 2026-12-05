@extends('layouts.hrm')

@section('title', 'Bảng công tháng ' . $month . '/' . $year . ' - HRPro')

@section('styles')
<style>
    .matrix-table th, .matrix-table td {
        padding: 0.35rem 0.25rem;
        text-align: center;
        font-size: 0.75rem;
        min-width: 28px;
        border: 1px solid #e2e8f0;
    }
    .matrix-sticky-col {
        position: sticky;
        left: 0;
        background-color: #ffffff;
        z-index: 5;
        text-align: left !important;
        min-width: 170px !important;
        box-shadow: 2px 0 4px rgba(0,0,0,0.03);
    }
    .matrix-table td.matrix-cell-present,
    .matrix-legend-present {
        background-color: #dcfce7 !important;
        color: #166534 !important;
        font-weight: 600;
    }
    .matrix-table td.matrix-cell-late,
    .matrix-legend-late {
        background-color: #fef3c7 !important;
        color: #92400e !important;
        font-weight: 600;
    }
    .matrix-table td.matrix-cell-early,
    .matrix-legend-early {
        background-color: #e0f2fe !important;
        color: #0369a1 !important;
        font-weight: 600;
    }
    .matrix-table td.matrix-cell-late-early {
        background-color: #ffedd5 !important;
        color: #c2410c !important;
        font-weight: 600;
    }
    .matrix-table td.matrix-cell-leave,
    .matrix-legend-leave {
        background-color: #ede9fe !important;
        color: #6b21a8 !important;
        font-weight: 600;
    }
    .matrix-table td.matrix-cell-absent,
    .matrix-legend-absent {
        background-color: #fee2e2 !important;
        color: #991b1b !important;
        font-weight: 600;
    }
    .matrix-table td.matrix-cell-exempt,
    .matrix-legend-exempt {
        background-color: #e0e7ff !important;
        color: #3730a3 !important;
        font-weight: 600;
    }
    .matrix-table td.matrix-cell-weekend {
        background-color: #f8fafc !important;
        color: #cbd5e1 !important;
    }
    .matrix-legend-badge {
        font-size: 0.8125rem;
        padding: 0.35rem 0.65rem;
        border-radius: 6px;
        line-height: 1.4;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
</style>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <h4 class="fw-bold text-dark mb-0">Bảng công tháng {{ $month }}/{{ $year }}</h4>
    </div>
    @if(Auth::user()->isHr())
        <div class="d-flex gap-2">
            <a href="{{ route('reports.attendance', ['month' => $month, 'year' => $year]) }}" class="btn btn-outline-secondary bg-white">
                Báo cáo tháng
            </a>
        </div>
    @endif
</div>

<div class="card mb-3">
    <div class="card-body p-2 p-md-3">
        <form method="GET" action="{{ route('attendance.matrix') }}" class="row g-2 align-items-center">
            <div class="col-6 col-md-2 col-xl-auto">
                <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-6 col-md-2 col-xl-auto">
                <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                    @for($y = now()->year; $y >= now()->year - 2; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            @if(empty($isManagerScope))
                <div class="col-md-4 col-xl-3">
                    <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Tất cả phòng ban</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="col-md-12 col-xl ms-xl-auto">

                <div class="d-flex gap-2 flex-wrap justify-content-xl-end">
                    <span class="matrix-legend-badge matrix-legend-present border border-success-subtle">✓ Đúng giờ</span>
                    <span class="matrix-legend-badge matrix-legend-late border border-warning-subtle">M Đi muộn</span>
                    <span class="matrix-legend-badge matrix-legend-early border border-info-subtle">S Về sớm</span>
                    <span class="matrix-legend-badge matrix-legend-leave border" style="border-color: #ddd6fe !important;">P Nghỉ phép</span>
                    <span class="matrix-legend-badge matrix-legend-absent border border-danger-subtle">V Vắng</span>
                    <span class="matrix-legend-badge matrix-legend-exempt border" style="border-color: #c7d2fe !important;">MC Miễn công</span>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
        <span class="fw-semibold text-dark">Tháng {{ $month }}/{{ $year }}</span>
        <span class="text-muted small">Tổng {{ $employees->count() }} nhân sự</span>
    </div>
    <div class="table-responsive" style="max-height: 600px;">
        <table class="table matrix-table mb-0 align-middle">
            <thead class="table-light sticky-top" style="z-index: 10;">
                <tr>
                    <th class="matrix-sticky-col">Nhân viên</th>
                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $dt = \Carbon\Carbon::create($year, $month, $day);
                            $isWeekend = $dt->isWeekend();
@endphp
                        <th class="{{ $isWeekend ? 'bg-secondary bg-opacity-10 text-muted' : 'text-dark' }}">
                            <div>{{ $day }}</div>
                        </th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                    <tr>
                        <td class="matrix-sticky-col">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $emp->avatar_url }}" alt="" class="avatar-sm">
                                <div class="overflow-hidden">
                                    @if(Auth::user()->isHr())
                                        <a href="{{ route('employees.show', $emp->id) }}" class="fw-semibold text-dark text-decoration-none text-truncate d-block small">
                                            {{ $emp->full_name }}
                                        </a>
                                    @else
                                        <span class="fw-semibold text-dark text-truncate d-block small">{{ $emp->full_name }}</span>
                                    @endif
                                    <div class="text-muted" style="font-size: 0.7rem;">{{ $emp->employee_code }}</div>
                                </div>
                            </div>
                        </td>

                        @for($day = 1; $day <= $daysInMonth; $day++)
                            @php
                                $dt = \Carbon\Carbon::create($year, $month, $day);
                                $isWeekend = $dt->isWeekend();
                                $att = isset($attendances[$emp->id][$day]) ? $attendances[$emp->id][$day]->first() : null;
@endphp

                            @if($isWeekend)
                                <td class="matrix-cell-weekend">-</td>
                            @elseif($att)
                                @if($att->status === 'present')
                                    <td class="matrix-cell-present" title="Đúng giờ">✓</td>
                                @elseif($att->status === 'late')
                                    <td class="matrix-cell-late" title="Đi muộn {{ $att->late_minutes }}p">M</td>
                                @elseif($att->status === 'early_leave')
                                    <td class="matrix-cell-early" title="Về sớm {{ $att->early_minutes }}p">S</td>
                                @elseif($att->status === 'late_and_early')
                                    <td class="matrix-cell-late-early" title="Đi muộn {{ $att->late_minutes }}p &amp; Về sớm {{ $att->early_minutes }}p">MS</td>
                                @elseif($att->status === 'leave')
                                    <td class="matrix-cell-leave" title="Nghỉ phép">P</td>
                                @elseif($att->status === 'absent')
                                    <td class="matrix-cell-absent" title="Vắng">V</td>
                                @else
                                    <td class="bg-light text-muted">?</td>
                                @endif
                            @elseif($emp->is_attendance_exempt)
                                <td class="matrix-cell-exempt" title="Miễn chấm công (Tự động tính đủ công chuẩn)">MC</td>
                            @else
                                <td class="text-muted" style="background-color: #fafafa;">·</td>
                            @endif
                        @endfor
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $daysInMonth + 1 }}" class="text-center py-4 text-muted small">Không có nhân viên nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
