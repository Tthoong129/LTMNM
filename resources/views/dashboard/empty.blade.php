@extends('layouts.hrm')

@section('title', 'Bảng Điều Khiển - HRPro')

@section('content')
<div class="card p-5 text-center">
    <div class="mb-3">
        <i class="bi bi-person-exclamation fs-1 text-warning"></i>
    </div>
    <h4 class="fw-bold text-dark">Tài Khoản Chưa Được Gán Hồ Sơ Nhân Sự</h4>
    <p class="text-muted small mb-4">Tài khoản <strong>{{ $user->email }}</strong> hiện chưa được liên kết với một bản ghi nhân viên nào trong cơ sở dữ liệu. Vui lòng liên hệ quản trị viên HR để được phân bổ phòng ban và chức danh.</p>
    <div>
        <a href="{{ route('switch.user', 3) }}" class="btn btn-primary">
            <i class="bi bi-arrow-left-right me-1"></i>Chuyển Sang Tài Khoản HR Quản Trị
        </a>
    </div>
</div>
@endsection

