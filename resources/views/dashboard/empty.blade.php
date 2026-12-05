@extends('layouts.hrm')

@section('title', 'Bảng Điều Khiển - HRPro')

@section('content')
<div class="card p-5 text-center">
    <h4 class="fw-bold text-dark">Tài Khoản Chưa Được Gán Hồ Sơ Nhân Sự</h4>
    <p class="text-muted small mb-4">Tài khoản <strong>{{ $user->email }}</strong> hiện chưa được liên kết với một bản ghi nhân viên nào trong cơ sở dữ liệu. Vui lòng liên hệ quản trị viên HR để được phân bổ phòng ban và chức danh.</p>
    <div>
        <a href="{{ route('switch.user', 3) }}" class="btn btn-primary">
            Chuyển Sang Tài Khoản HR Quản Trị
        </a>
    </div>
</div>
@endsection
