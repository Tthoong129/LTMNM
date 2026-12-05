@extends('layouts.hrm')

@section('title', 'Chỉnh sửa hợp đồng - ' . $contract->contract_number)

@section('content')
<div class="container-fluid px-0" style="max-width: 850px;">

    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="{{ route('contracts.index') }}" class="text-decoration-none">Hợp đồng lao động</a></li>
                <li class="breadcrumb-item"><a href="{{ route('contracts.show', $contract->id) }}" class="text-decoration-none">{{ $contract->contract_number }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Chỉnh sửa</li>
            </ol>
        </nav>
        <h4 class="fw-bold mb-1">Chỉnh Sửa Hợp Đồng Lao Động</h4>
        <div class="text-muted small">
            Nhân sự: <strong class="text-dark">{{ $contract->employee->full_name }} ({{ $contract->employee->employee_code }})</strong>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="{{ route('contracts.update', $contract->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Số hợp đồng (*)</label>
                        <input type="text" name="contract_number" class="form-control @error('contract_number') is-invalid @enderror"
                            value="{{ old('contract_number', $contract->contract_number) }}" required>
                        @error('contract_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Loại hợp đồng (*)</label>
                        <select name="contract_type" id="contractTypeSelect" class="form-select" required>
                            @foreach([
                                ['Hợp đồng không xác định thời hạn', '0', 'Hợp đồng không xác định thời hạn'],
                                ['Hợp đồng xác định thời hạn (3 năm)', '36', 'Hợp đồng xác định thời hạn (3 năm)'],
                                ['Hợp đồng xác định thời hạn (1 năm)', '12', 'Hợp đồng xác định thời hạn (1 năm)'],
                                ['Hợp đồng xác định thời hạn (6 tháng)', '6', 'Hợp đồng xác định thời hạn (6 tháng)'],
                                ['Hợp đồng xác định thời hạn (3 tháng)', '3', 'Hợp đồng xác định thời hạn (3 tháng)'],
                                ['Hợp đồng xác định thời hạn (1 tháng)', '1', 'Hợp đồng xác định thời hạn (1 tháng)'],
                                ['Hợp đồng thử việc (2 tháng)', '2', 'Hợp đồng thử việc (2 tháng)'],
                                ['Hợp đồng thử việc (1 tháng)', '1', 'Hợp đồng thử việc (1 tháng)'],
                                ['Hợp đồng thực tập sinh', '3', 'Hợp đồng thực tập sinh (3 tháng)'],
                                ['Hợp đồng cộng tác viên / Thời vụ', '', 'Hợp đồng cộng tác viên / Thời vụ (Tự chỉnh)'],
                            ] as [$val, $months, $label])
                                <option value="{{ $val }}" data-months="{{ $months }}" {{ old('contract_type', $contract->contract_type) == $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Mức lương hợp đồng (VNĐ) (*)</label>
                        @php $oldEditSalary = preg_replace('/[^\d]/', '', (string) old('salary', (int) $contract->salary)); @endphp
                        <input type="text" name="salary" inputmode="numeric" data-currency-input
                            class="form-control @error('salary') is-invalid @enderror"
                            value="{{ $oldEditSalary !== '' ? number_format((int) $oldEditSalary, 0, ',', '.') : '' }}" required>
                        @error('salary') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Ngày ký hợp đồng</label>
                        <input type="date" name="signed_date" class="form-control @error('signed_date') is-invalid @enderror"
                            value="{{ old('signed_date', $contract->signed_date ? $contract->signed_date->format('Y-m-d') : '') }}">
                        @error('signed_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Ngày có hiệu lực (*)</label>
                        <input type="date" name="start_date" id="contractStartDate"
                            class="form-control @error('start_date') is-invalid @enderror"
                            value="{{ old('start_date', $contract->start_date->format('Y-m-d')) }}" required>
                        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Ngày hết hạn (Tự tính / Tự chỉnh)</label>
                        <input type="date" name="end_date" id="contractEndDate"
                            class="form-control @error('end_date') is-invalid @enderror"
                            value="{{ old('end_date', $contract->end_date ? $contract->end_date->format('Y-m-d') : '') }}">
                        @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Cập nhật file đính kèm (PDF/DOC/DOCX)</label>
                        <input type="file" name="contract_file" class="form-control @error('contract_file') is-invalid @enderror" accept=".pdf,.doc,.docx">
                        @error('contract_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Ghi chú / Điều khoản bổ sung</label>
                        <textarea name="note" class="form-control" rows="3">{{ old('note', $contract->note) }}</textarea>
                    </div>

                    <div class="col-12 text-end pt-3 border-top">
                        <a href="{{ route('contracts.show', $contract->id) }}" class="btn btn-light me-2">Quay lại</a>
                        <button type="submit" class="btn btn-primary px-4">Lưu thay đổi</button>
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

        function recalcEndDate() {
            const opt = typeEl.options[typeEl.selectedIndex];
            const monthsAttr = opt ? opt.getAttribute('data-months') : '';
            if (monthsAttr === '0') {
                endEl.value = '';
                return;
            }
            if (!monthsAttr || !startEl.value) return;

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

        typeEl.addEventListener('change', recalcEndDate);
        startEl.addEventListener('change', recalcEndDate);
    })();
</script>
@endsection
