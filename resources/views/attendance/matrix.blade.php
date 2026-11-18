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
    .matrix-cell-present {
        background-color: #dcfce7;
        color: #166534;
        font-weight: 600;
    }
    .matrix-cell-late {
        background-color: #fef3c7;
        color: #92400e;
        font-weight: 600;
    }
    .matrix-cell-early {
        background-color: #e0f2fe;
        color: #0369a1;
        font-weight: 600;
    }
    .matrix-cell-leave {
        background-color: #ede9fe;
        color: #6b21a8;
        font-weight: 600;
    }
    .matrix-cell-absent {
        background-color: #fee2e2;
        color: #991b1b;
        font-weight: 600;
    }
    .matrix-cell-weekend {
        background-color: #f8fafc;
        color: #cbd5e1;
    }
</style>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold text-dark mb-0">Bảng công tháng {{ $month }}/{{ $year }}</h4>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.attendance', ['month' => $month, 'year' => $year]) }}" class="btn btn-outline-secondary d-flex align-items-center gap-1 bg-white">
            <i class="bi bi-file-earmark-spreadsheet"></i>
            <span>Báo cáo tháng</span>
        </a>
    </div>
</div>

<!-- Selector Form -->
<div class="card mb-3">
    <div class="card-body p-2 p-md-3">
        <form method="GET" action="{{ route('attendance.matrix') }}" class="row g-2 align-items-center">
            <div class="col-md-2">
                <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="2026" {{ $year == 2026 ? 'selected' : '' }}>2026</option>
                    <option value="2025" {{ $year == 2025 ? 'selected' : '' }}>2025</option>
                </select>
            </div>
            <div class="col-md-4">
                <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Tất cả phòng ban</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <!-- Legend -->
                <div class="d-flex gap-1 flex-wrap small">
                    <span class="badge matrix-cell-present">✓ Đúng giờ</span>
                    <span class="badge matrix-cell-late">M Đi muộn</span>
                    <span class="badge matrix-cell-early">S Về sớm</span>
                    <span class="badge matrix-cell-leave">P Nghỉ phép</span>
                    <span class="badge matrix-cell-absent">V Vắng</span>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Matrix Table -->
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
                                    <a href="{{ route('employees.show', $emp->id) }}" class="fw-semibold text-dark text-decoration-none text-truncate d-block small">
                                        {{ $emp->full_name }}
                                    </a>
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
                                    <td class="matrix-cell-early" title="Về sớm">S</td>
                                @elseif($att->status === 'leave')
                                    <td class="matrix-cell-leave" title="Nghỉ phép">P</td>
                                @elseif($att->status === 'absent')
                                    <td class="matrix-cell-absent" title="Vắng">V</td>
                                @else
                                    <td class="bg-light text-muted">?</td>
                                @endif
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
