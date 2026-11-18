@extends('layouts.hrm')

@section('title', 'Tạo hợp đồng lao động mới')

@section('content')
<div class="container-fluid px-0" style="max-width: 900px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tạo Hợp Đồng Lao Động Mới</h4>
            <p class="text-muted small mb-0">Thiết lập hợp đồng chính thức, mức lương thỏa thuận và thời hạn cam kết.</p>
        </div>
        <a href="{{ route('contracts.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
        </a>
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
                                <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->full_name }} ({{ $emp->employee_code }} - {{ $emp->department->name }})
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
                        <select name="contract_type" class="form-select" required>
                            <option value="Hợp đồng không xác định thời hạn" {{ old('contract_type') == 'Hợp đồng không xác định thời hạn' ? 'selected' : '' }}>Hợp đồng không xác định thời hạn</option>
                            <option value="Hợp đồng xác định thời hạn (3 năm)" {{ old('contract_type') == 'Hợp đồng xác định thời hạn (3 năm)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (3 năm)</option>
                            <option value="Hợp đồng xác định thời hạn (1 năm)" {{ old('contract_type') == 'Hợp đồng xác định thời hạn (1 năm)' ? 'selected' : '' }}>Hợp đồng xác định thời hạn (1 năm)</option>
                            <option value="Hợp đồng thử việc (2 tháng)" {{ old('contract_type') == 'Hợp đồng thử việc (2 tháng)' ? 'selected' : '' }}>Hợp đồng thử việc (2 tháng)</option>
                            <option value="Hợp đồng thực tập sinh" {{ old('contract_type') == 'Hợp đồng thực tập sinh' ? 'selected' : '' }}>Hợp đồng thực tập sinh</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Mức lương hợp đồng (VNĐ) (*)</label>
                        <input type="number" name="salary" class="form-control @error('salary') is-invalid @enderror" value="{{ old('salary', 20000000) }}" min="0" step="100000" required>
                        @error('salary') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Ngày ký hợp đồng</label>
                        <input type="date" name="signed_date" class="form-control" value="{{ old('signed_date', date('Y-m-d')) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Ngày có hiệu lực (*)</label>
                        <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', date('Y-m-d')) }}" required>
                        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Ngày hết hạn (Nếu có)</label>
                        <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" placeholder="Để trống nếu vô thời hạn">
                        <div class="form-text small" style="font-size: 0.72rem;">Để trống đối với hợp đồng không xác định thời hạn.</div>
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
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Lưu hợp đồng</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
