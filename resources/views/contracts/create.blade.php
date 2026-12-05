@extends('layouts.hrm')

@section('title', 'Tạo hợp đồng lao động mới')

@section('content')
<div class="container-fluid px-0" style="max-width: 900px;">

    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('contracts.index') }}" class="text-decoration-none">Hợp đồng lao động</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tạo mới</li>
            </ol>
        </nav>
        <div>
            <h4 class="fw-bold mb-1">Tạo Hợp Đồng Lao Động Mới</h4>
            <p class="text-muted small mb-0">Thiết lập hợp đồng chính thức, mức lương thỏa thuận và thời hạn cam kết.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="{{ route('contracts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nhân viên thụ hưởng (*)</label>
                        <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                            <option value="">-- Chọn nhân viên --</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}" data-salary="{{ (int) $emp->salary }}" {{ old('employee_id', $selectedEmployeeId ?? 0) == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->full_name }} ({{ $emp->employee_code }} - {{ $emp->department->name ?? 'Chưa phân phòng' }}){{ $emp->isResigned() ? ' [Đã thôi việc]' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Số hợp đồng (*)</label>
                        <input type="text" name="contract_number" class="form-control @error('contract_number') is-invalid @enderror" value="{{ old('contract_number', 'HĐLĐ-' . date('Y') . '/' . rand(100, 999)) }}" required>
                        @error('contract_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Loại hợp đồng (*)</label>
                        <select name="contract_type" id="contractTypeSelect" class="form-select" required>
                            <option value="Hợp đồng không xác định thời hạn" data-months="0" {{ old('contract_type') == 'Hợp đồng không xác định thời hạn' ? 'selected' : '' }}>Hợp đồng không xác định thời hạn</option>
                            <option value="Hợp đồng xác định thời hạn (3 năm)" data-months="36" {{ old('contract_type') == 'Hợp đồng xác định thời hạn (3 năm)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (3 năm)</option>
                            <option value="Hợp đồng xác định thời hạn (1 năm)" data-months="12" {{ old('contract_type', 'Hợp đồng xác định thời hạn (1 năm)') == 'Hợp đồng xác định thời hạn (1 năm)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (1 năm)</option>
                            <option value="Hợp đồng xác định thời hạn (6 tháng)" data-months="6" {{ old('contract_type') == 'Hợp đồng xác định thời hạn (6 tháng)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (6 tháng)</option>
                            <option value="Hợp đồng xác định thời hạn (3 tháng)" data-months="3" {{ old('contract_type') == 'Hợp đồng xác định thời hạn (3 tháng)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (3 tháng)</option>
                            <option value="Hợp đồng xác định thời hạn (1 tháng)" data-months="1" {{ old('contract_type') == 'Hợp đồng xác định thời hạn (1 tháng)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (1 tháng)</option>
                            <option value="Hợp đồng thử việc (2 tháng)" data-months="2" {{ old('contract_type') == 'Hợp đồng thử việc (2 tháng)' ? 'selected' : '' }}>Hợp đồng thử việc (2 tháng)</option>
                            <option value="Hợp đồng thử việc (1 tháng)" data-months="1" {{ old('contract_type') == 'Hợp đồng thử việc (1 tháng)' ? 'selected' : '' }}>Hợp đồng thử việc (1 tháng)</option>
                            <option value="Hợp đồng thực tập sinh" data-months="3" {{ old('contract_type') == 'Hợp đồng thực tập sinh' ? 'selected' : '' }}>Hợp đồng thực tập sinh (3 tháng)</option>
                            <option value="Hợp đồng cộng tác viên / Thời vụ" data-months="" {{ old('contract_type') == 'Hợp đồng cộng tác viên / Thời vụ' ? 'selected' : '' }}>Hợp đồng cộng tác viên / Thời vụ (Tự chỉnh)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Mức lương hợp đồng (VNĐ) (*)</label>
                        @php $oldContractSalary = preg_replace('/[^\d]/', '', (string) old('salary', $defaultSalary ?? 20000000)); @endphp
                        <input type="text" name="salary" inputmode="numeric" data-currency-input class="form-control @error('salary') is-invalid @enderror" value="{{ $oldContractSalary !== '' ? number_format((int) $oldContractSalary, 0, ',', '.') : '' }}" placeholder="Ví dụ: 20.000.000" required>
                        @error('salary') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Ngày ký hợp đồng</label>
                        <input type="date" name="signed_date" class="form-control" value="{{ old('signed_date', date('Y-m-d')) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Ngày có hiệu lực (*)</label>
                        <input type="date" name="start_date" id="contractStartDate" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', date('Y-m-d')) }}" required>
                        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Ngày hết hạn (Tự tính / Tự chỉnh)</label>
                        <input type="date" name="end_date" id="contractEndDate" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}" placeholder="Để trống nếu vô thời hạn">
                        @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text small" style="font-size: 0.72rem;">Tự động cộng theo loại hợp đồng; bạn có thể sửa tay hoặc xóa trống nếu vô thời hạn.</div>
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="reactivate_employee" value="1" id="reactivateEmployeeCheck" {{ old('reactivate_employee', '1') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="reactivateEmployeeCheck">
                                Nếu nhân sự đang ở trạng thái <em>Đã thôi việc</em>, tự động chuyển lại trạng thái làm việc &amp; mở khóa tài khoản khi ký hợp đồng mới
                            </label>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Đính kèm file PDF hợp đồng scan</label>
                        <input type="file" name="contract_file" class="form-control" accept=".pdf,.doc,.docx">
                        <div class="form-text small">Chấp nhận file .PDF, .DOC, .DOCX dung lượng tối đa 5MB.</div>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Ghi chú hoặc điều khoản bổ sung</label>
                        <textarea name="note" class="form-control" rows="3" placeholder="Ví dụ: Phụ cấp trách nhiệm kèm theo theo quyết định số...">{{ old('note') }}</textarea>
                    </div>

                    <div class="col-12 text-end pt-3 border-top">
                        <a href="{{ route('contracts.index') }}" class="btn btn-light me-2">Hủy</a>
                        <button type="submit" class="btn btn-primary px-4">Lưu hợp đồng</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    (function () {
        const typeEl = document.getElementById('contractTypeSelect');
        const startEl = document.getElementById('contractStartDate');
        const endEl = document.getElementById('contractEndDate');
        if (!typeEl || !startEl || !endEl) return;

        function recalcEndDate(forceOverwrite) {
            const opt = typeEl.options[typeEl.selectedIndex];
            const monthsAttr = opt ? opt.getAttribute('data-months') : '';
            if (monthsAttr === '0') {
                endEl.value = '';
                return;
            }
            if (!monthsAttr || !startEl.value) return;
            if (!forceOverwrite && endEl.value) return;

            const months = parseInt(monthsAttr, 10);
            const parts = startEl.value.split('-').map(Number);
            if (parts.length !== 3) return;
            const d = new Date(parts[0], parts[1] - 1, parts[2]);
            d.setMonth(d.getMonth() + months);
            const yyyy = d.getFullYear();
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const dd = String(d.getDate()).padStart(2, '0');
            endEl.value = `${yyyy}-${mm}-${dd}`;
        }

        typeEl.addEventListener('change', () => recalcEndDate(true));
        startEl.addEventListener('change', () => recalcEndDate(true));
        recalcEndDate(false);
    })();
</script>
@endsection
