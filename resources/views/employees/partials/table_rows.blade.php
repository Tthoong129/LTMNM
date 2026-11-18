@forelse($employees as $emp)
    <tr>
        <td>
            <div class="d-flex align-items-center gap-2">
                <img src="{{ $emp->avatar_url }}" alt="{{ $emp->full_name }}" class="avatar-sm">
                <div>
                    <a href="{{ route('employees.show', $emp->id) }}" class="fw-semibold text-dark text-decoration-none">
                        {{ $emp->full_name }}
                    </a>
                    <div class="text-muted" style="font-size: 0.72rem;">{{ $emp->employee_code }} • {{ $emp->gender }}</div>
                </div>
            </div>
        </td>
        <td>
            <span class="badge bg-light text-secondary border">{{ $emp->department->name ?? 'N/A' }}</span>
        </td>
        <td class="text-dark">
            {{ $emp->position->title ?? 'N/A' }}
        </td>
        <td>
            <div style="font-size: 0.8125rem;">{{ $emp->email }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">{{ $emp->phone ?? '---' }}</div>
        </td>
        <td style="font-size: 0.8125rem;">
            <div>{{ Str::limit($emp->contract_type, 22) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Vào: {{ $emp->join_date ? $emp->join_date->format('d/m/Y') : '' }}</div>
        </td>
        <td class="fw-semibold text-success" style="font-size: 0.875rem;">
            {{ $emp->formatted_salary }}
        </td>
        <td>
            {!! $emp->status_badge !!}
        </td>
        <td class="text-end">
            <div class="d-inline-flex gap-1">
                <a href="{{ route('employees.show', $emp->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="Xem hồ sơ">
                    <i class="bi bi-eye"></i>
                </a>
                <a href="{{ route('employees.edit', $emp->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Chỉnh sửa">
                    <i class="bi bi-pencil"></i>
                </a>
                <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $emp->id }}" title="Xóa/Thôi việc">
                    <i class="bi bi-trash"></i>
                </button>
            </div>

            <!-- Modal Xác Nhận Xóa -->
            <div class="modal fade" id="deleteModal{{ $emp->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" class="modal-content text-start">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold text-danger">Xác Nhận Xóa Nhân Sự</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Bạn có chắc chắn muốn xóa hồ sơ nhân viên <strong>{{ $emp->full_name }}</strong> (Mã: {{ $emp->employee_code }})?</p>
                            <div class="alert alert-warning py-2 small mb-0">
                                Nếu nhân viên đã có dữ liệu chấm công lịch sử, hệ thống sẽ tự động chuyển trạng thái sang <strong>"Đã thôi việc"</strong> và khóa quyền truy cập để bảo tồn dữ liệu báo cáo kế toán.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy bỏ</button>
                            <button type="submit" class="btn btn-danger">Đồng Ý Thực Hiện</button>
                        </div>
                    </form>
                </div>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="text-center py-5 text-muted">
            <i class="bi bi-search fs-3 d-block mb-2 text-secondary opacity-50"></i>
            Không tìm thấy nhân viên nào phù hợp với từ khóa.
        </td>
    </tr>
@endforelse

