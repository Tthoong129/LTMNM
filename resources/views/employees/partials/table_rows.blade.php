@php
    $empDeptChips = ['hrm-chip-indigo', 'hrm-chip-coral', 'hrm-chip-amber', 'hrm-chip-mint', 'hrm-chip-sky'];
@endphp
@forelse($employees as $emp)
    @php
        $chipClass = $empDeptChips[($emp->department_id ?? 0) % count($empDeptChips)];
        $shortContract = str_replace(
            ['Hợp đồng xác định thời hạn ', 'Hợp đồng không xác định thời hạn', 'Hợp đồng thử việc ', 'Hợp đồng '],
            ['HĐ ', 'Không thời hạn', 'Thử việc ', ''],
            (string) $emp->contract_type
        );
    @endphp
    <tr>
        <td style="min-width: 215px;">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $emp->avatar_url }}" alt="{{ $emp->full_name }}" class="avatar-md flex-shrink-0">
                <div>
                    <a href="{{ route('employees.show', $emp->id) }}" class="fw-semibold text-dark text-decoration-none d-block text-nowrap">
                        {{ $emp->full_name }}
                    </a>
                    <div class="text-muted text-nowrap" style="font-size: 0.75rem;">{{ $emp->employee_code }} &middot; {{ $emp->gender }}</div>
                </div>
            </div>
        </td>
        <td style="min-width: 190px;">
            <span class="hrm-chip {{ $chipClass }} text-nowrap mb-1">{{ $emp->department->name ?? 'N/A' }}</span>
            <div class="text-dark fw-medium" style="font-size: 0.8rem;">{{ $emp->position->title ?? 'N/A' }}</div>
        </td>
        <td>
            <div class="text-dark" style="font-size: 0.82rem;">{{ $emp->email }}</div>
            <div class="text-muted tabular-nums" style="font-size: 0.74rem;">{{ $emp->phone ?? '---' }}</div>
        </td>
        <td style="font-size: 0.82rem;">
            <div class="fw-medium text-dark text-nowrap">{{ $shortContract }}</div>
            <div class="text-muted tabular-nums text-nowrap" style="font-size: 0.74rem;">Vào: {{ $emp->join_date ? $emp->join_date->format('d/m/Y') : '' }}</div>
        </td>
        <td class="text-end fw-semibold text-dark tabular-nums text-nowrap" style="font-size: 0.88rem;">
            {{ $emp->formatted_salary }}
        </td>
        <td class="text-nowrap">
            {!! $emp->status_badge !!}
        </td>
        <td class="text-end text-nowrap">
            @php
                $canEdit = Auth::user()->canEditEmployee($emp);
                $canDelete = Auth::user()->canDeleteEmployee($emp);
                $isSelfRow = Auth::user()->employee && (int) Auth::user()->employee->id === (int) $emp->id;
                $lockReason = $isSelfRow
                    ? 'Không thể tự sửa hoặc xóa hồ sơ quản trị của chính mình'
                    : 'Hồ sơ cấp Ban Giám đốc được bảo vệ (chỉ xem)';
            @endphp
            <div class="d-inline-flex gap-1 align-items-center">
                <a href="{{ route('employees.show', $emp->id) }}" class="btn btn-sm btn-soft-indigo py-1 px-2" title="Xem hồ sơ">
                    <i class="bi bi-eye"></i>
                </a>
                @if($canEdit)
                    <a href="{{ route('employees.edit', $emp->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Chỉnh sửa">
                        <i class="bi bi-pencil"></i>
                    </a>
                @else
                    <span class="btn btn-sm btn-light py-1 px-2 text-muted" style="cursor: not-allowed;" title="{{ $lockReason }}">
                        <i class="bi bi-shield-lock"></i>
                    </span>
                @endif
                @if($canDelete)
                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $emp->id }}" title="Xóa/Thôi việc">
                        <i class="bi bi-trash"></i>
                    </button>
                @endif
            </div>

            @if($canDelete)
                <div class="modal fade" id="deleteModal{{ $emp->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" class="modal-content text-start">
                            @csrf
                            @method('DELETE')
                            <div class="modal-header border-0 pb-1">
                                <h5 class="modal-title fw-bold text-danger">Xác Nhận Xóa / Thôi Việc</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p>Bạn có chắc chắn muốn xóa hồ sơ nhân viên <strong>{{ $emp->full_name }}</strong> (Mã: {{ $emp->employee_code }})?</p>
                                <div class="alert alert-warning py-2 small mb-0">
                                    Nếu nhân viên đã có dữ liệu chấm công lịch sử, hệ thống sẽ tự động chuyển trạng thái sang <strong>"Đã thôi việc"</strong> và khóa quyền truy cập để bảo tồn dữ liệu báo cáo kế toán.
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy bỏ</button>
                                <button type="submit" class="btn btn-danger">Đồng Ý Thực Hiện</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center py-5 text-muted">
            Không tìm thấy nhân viên nào phù hợp với từ khóa.
        </td>
    </tr>
@endforelse
