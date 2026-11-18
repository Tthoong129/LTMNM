@extends('layouts.hrm')

@section('title', 'Nhân viên - HRPro')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold text-dark mb-0">Danh sách nhân viên</h4>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('employees.export', request()->query()) }}" class="btn btn-outline-secondary d-flex align-items-center gap-1 bg-white">
            <i class="bi bi-download"></i>
            <span>Xuất CSV</span>
        </a>
        <a href="{{ route('employees.create') }}" class="btn btn-primary d-flex align-items-center gap-1">
            <i class="bi bi-plus-lg"></i>
            <span>Thêm nhân viên</span>
        </a>
    </div>
</div>

<!-- Quick Stats Bar -->
<div class="row g-2 mb-3">
    <div class="col-6 col-md-3">
        <div class="p-2 bg-white rounded border d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Tổng nhân sự</div>
                <div class="fs-5 fw-bold text-dark" id="statTotalDisplay">{{ $totalCount }}</div>
            </div>
            <i class="bi bi-people text-muted fs-4"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-2 bg-white rounded border d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Chính thức</div>
                <div class="fs-5 fw-bold text-success">{{ $activeCount }}</div>
            </div>
            <i class="bi bi-person-check text-success fs-4"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-2 bg-white rounded border d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Thử việc</div>
                <div class="fs-5 fw-bold text-warning-emphasis">{{ $probationCount }}</div>
            </div>
            <i class="bi bi-hourglass text-warning-emphasis fs-4"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-2 bg-white rounded border d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Đã thôi việc</div>
                <div class="fs-5 fw-bold text-secondary">{{ $resignedCount }}</div>
            </div>
            <i class="bi bi-person-x text-secondary fs-4"></i>
        </div>
    </div>
</div>

<!-- Filter and Search Bar -->
<div class="card mb-3">
    <div class="card-body p-2 p-md-3">
        <form id="employeeFilterForm" method="GET" action="{{ route('employees.index') }}" class="row g-2 align-items-center">
            <!-- Search Query (AJAX Live Search) -->
            <div class="col-md-4 position-relative">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" id="employeeSearchInput" name="search" value="{{ request('search') }}" class="form-control" placeholder="Tìm theo tên, mã, email, SĐT...">
                    <span id="searchSpinner" class="input-group-text bg-white d-none">
                        <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                    </span>
                </div>
            </div>

            <!-- Department Filter -->
            <div class="col-md-3">
                <select id="departmentFilter" name="department_id" class="form-select form-select-sm">
                    <option value="">Tất cả phòng ban</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div class="col-md-2">
                <select id="statusFilter" name="status" class="form-select form-select-sm">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Chính thức</option>
                    <option value="probation" {{ request('status') == 'probation' ? 'selected' : '' }}>Thử việc</option>
                    <option value="on_leave" {{ request('status') == 'on_leave' ? 'selected' : '' }}>Tạm nghỉ</option>
                    <option value="resigned" {{ request('status') == 'resigned' ? 'selected' : '' }}>Đã thôi việc</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    Lọc
                </button>
                <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-secondary" title="Đặt lại">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>

                <!-- Toggle Table / Grid -->
                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}" class="btn btn-outline-secondary {{ $viewMode == 'table' ? 'active' : '' }}" title="Dạng bảng">
                        <i class="bi bi-list-ul"></i>
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}" class="btn btn-outline-secondary {{ $viewMode == 'grid' ? 'active' : '' }}" title="Dạng lưới">
                        <i class="bi bi-grid"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@if($viewMode === 'grid')
    <!-- Grid Cards View -->
    <div class="row g-3 mb-4">
        @forelse($employees as $emp)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $emp->avatar_url }}" alt="{{ $emp->full_name }}" class="avatar-md">
                                <div>
                                    <div class="fw-semibold text-dark">
                                        <a href="{{ route('employees.show', $emp->id) }}" class="text-dark text-decoration-none">
                                            {{ $emp->full_name }}
                                        </a>
                                    </div>
                                    <span class="badge bg-light text-secondary border">{{ $emp->employee_code }}</span>
                                </div>
                            </div>
                            {!! $emp->status_badge !!}
                        </div>

                        <div class="mb-2 small">
                            <div class="text-primary fw-medium">{{ $emp->position->title ?? 'N/A' }}</div>
                            <div class="text-muted">{{ $emp->department->name ?? 'N/A' }}</div>
                        </div>

                        <div class="p-2 bg-light rounded small text-muted mb-2">
                            <div>Email: <span class="text-dark">{{ $emp->email }}</span></div>
                            <div>Lương: <span class="text-success fw-semibold">{{ $emp->formatted_salary }}</span></div>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('employees.show', $emp->id) }}" class="btn btn-sm btn-outline-primary flex-fill">
                                Chi tiết
                            </a>
                            <a href="{{ route('employees.edit', $emp->id) }}" class="btn btn-sm btn-light border" title="Sửa">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-4 text-muted small">
                Không tìm thấy nhân viên phù hợp.
            </div>
        @endforelse
    </div>
@else
    <!-- Table View with AJAX Live Search Target -->
    <div class="card mb-3">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th>Nhân viên</th>
                        <th>Phòng ban</th>
                        <th>Chức danh</th>
                        <th>Liên hệ</th>
                        <th>Hợp đồng</th>
                        <th>Lương cơ bản</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody id="employeeTableBody">
                    @include('employees.partials.table_rows', ['employees' => $employees])
                </tbody>
            </table>
        </div>
    </div>
@endif

<!-- Pagination Container -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div id="paginationInfo" class="text-muted small">
        Hiển thị {{ $employees->firstItem() ?? 0 }}-{{ $employees->lastItem() ?? 0 }} trên tổng số <span id="totalItemsCount">{{ $employees->total() }}</span> nhân viên
    </div>
    <div id="paginationLinks">
        {{ $employees->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('employeeSearchInput');
        const deptSelect = document.getElementById('departmentFilter');
        const statusSelect = document.getElementById('statusFilter');
        const tableBody = document.getElementById('employeeTableBody');
        const spinner = document.getElementById('searchSpinner');
        const paginationLinks = document.getElementById('paginationLinks');
        const paginationInfo = document.getElementById('paginationInfo');
        const totalDisplay = document.getElementById('statTotalDisplay');
        const totalItemsCount = document.getElementById('totalItemsCount');

        let debounceTimer = null;

        function performLiveSearch() {
            if (!tableBody) return;

            const search = searchInput ? searchInput.value.trim() : '';
            const dept = deptSelect ? deptSelect.value : '';
            const status = statusSelect ? statusSelect.value : '';

            if (spinner) spinner.classList.remove('d-none');

            const params = new URLSearchParams({
                search: search,
                department_id: dept,
                status: status,
                view: 'table'
            });

            fetch(`{{ route('employees.index') }}?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (spinner) spinner.classList.add('d-none');
                tableBody.innerHTML = data.html;
                if (paginationLinks) paginationLinks.innerHTML = data.pagination;
                if (paginationInfo) {
                    paginationInfo.innerHTML = `Hiển thị ${data.firstItem}-${data.lastItem} trên tổng số <strong>${data.total}</strong> nhân viên`;
                }
                if (totalDisplay) totalDisplay.textContent = data.total;
                if (totalItemsCount) totalItemsCount.textContent = data.total;
            })
            .catch(err => {
                if (spinner) spinner.classList.add('d-none');
                console.error('Lỗi tìm kiếm:', err);
            });
        }

        if (searchInput && tableBody) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(performLiveSearch, 300);
            });
        }

        if (deptSelect && tableBody) {
            deptSelect.addEventListener('change', performLiveSearch);
        }

        if (statusSelect && tableBody) {
            statusSelect.addEventListener('change', performLiveSearch);
        }
    });
</script>
@endsection
