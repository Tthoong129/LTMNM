@extends('layouts.hrm')

@section('title', 'Thông báo nội bộ - HRPro')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0">Thông báo nội bộ</h4>
        </div>

        @if(Auth::user()->isHr())
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-primary"
                    data-bs-toggle="modal" data-bs-target="#createAnnouncementModal">
                    Đăng thông báo mới
                </button>
            </div>
        @endif
    </div>

    <div class="card mb-3 border-0 shadow-sm">
        <div class="card-body p-2 p-md-3">
            <form method="GET" action="{{ route('announcements.index') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Phân loại:</label>
                    <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-7">
                    <label class="form-label small fw-semibold text-muted mb-1">Tìm kiếm thông báo:</label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" value="{{ $search }}" class="form-control"
                            placeholder="Nhập tiêu đề hoặc nội dung cần tìm...">
                        <button type="submit" class="btn btn-primary">Tìm</button>
                    </div>
                </div>

                <div class="col-md-2 pt-md-4">
                    @if($category || $search !== '')
                        <a href="{{ route('announcements.index') }}" class="btn btn-sm btn-outline-secondary w-100">
                            Xóa lọc
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if($announcements->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <h6 class="fw-bold text-dark mb-1">Chưa có thông báo nào phù hợp</h6>
                <p class="text-muted small mb-0">Thử thay đổi bộ lọc hoặc quay lại sau khi phòng Nhân sự đăng tin mới.</p>
            </div>
        </div>
    @else
        <div class="d-flex flex-column gap-3">
            @foreach($announcements as $ann)
                <div class="card">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2 mb-2">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                @if($ann->is_pinned)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                        Ghim
                                    </span>
                                @endif
                                <span class="badge border {{ $ann->category_badge_class }}">{{ $ann->category }}</span>
                                <span class="text-muted small">
                                    {{ $ann->display_date }}
                                </span>
                                <span class="text-muted small">
                                    &bull; Đăng bởi <strong class="text-dark">{{ $ann->author?->name ?? 'Phòng Nhân sự' }}</strong>
                                </span>
                            </div>

                            @if(Auth::user()->isHr())
                                <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                    <form action="{{ route('announcements.togglePin', $ann->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-sm {{ $ann->is_pinned ? 'btn-danger' : 'btn-light border text-secondary' }} py-1 px-2"
                                            title="{{ $ann->is_pinned ? 'Bỏ ghim' : 'Ghim lên đầu' }}">
                                            <i class="bi bi-pin-angle{{ $ann->is_pinned ? '-fill' : '' }}"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-light border text-primary py-1 px-2"
                                        data-bs-toggle="modal" data-bs-target="#editAnnouncementModal{{ $ann->id }}"
                                        title="Chỉnh sửa thông báo">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('announcements.destroy', $ann->id) }}" method="POST"
                                        onsubmit="return confirm('Bạn có chắc chắn muốn xóa thông báo này không?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger py-1 px-2"
                                            title="Xóa thông báo">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        <h5 class="fw-bold mb-2">
                            <a href="{{ route('announcements.show', $ann->id) }}" class="text-dark text-decoration-none">
                                {{ $ann->title }}
                            </a>
                        </h5>

                        <p class="text-secondary small mb-3" style="line-height: 1.6;">
                            {{ Str::limit($ann->content, 240) }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <div class="d-flex align-items-center gap-2">
                                @if($ann->author)
                                    <img src="{{ $ann->author->avatar_url }}" alt="{{ $ann->author->name }}"
                                        class="rounded-circle border" style="width: 24px; height: 24px; object-fit: cover;">
                                    <span class="small text-muted">
                                        {{ $ann->author->employee?->position?->title ?? 'Quản trị Nhân sự (HR)' }}
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('announcements.show', $ann->id) }}"
                                class="btn btn-sm btn-outline-primary py-1 px-3 fw-semibold">
                                Xem chi tiết &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                @if(Auth::user()->isHr())

                    <div class="modal fade" id="editAnnouncementModal{{ $ann->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content text-start border-0 shadow-lg">
                                <form action="{{ route('announcements.update', $ann->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">
                                            Chỉnh sửa thông báo nội bộ
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Tiêu đề thông báo <span class="text-danger">*</span></label>
                                            <input type="text" name="title" class="form-control" value="{{ $ann->title }}" maxlength="200" required>
                                        </div>

                                        <div class="row g-3 mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label small fw-semibold">Phân loại <span class="text-danger">*</span></label>
                                                <select name="category" class="form-select" required>
                                                    @foreach($categories as $cat)
                                                        <option value="{{ $cat }}" {{ $ann->category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6 d-flex align-items-end">
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" name="is_pinned" value="1"
                                                        id="editPin{{ $ann->id }}" {{ $ann->is_pinned ? 'checked' : '' }}>
                                                    <label class="form-check-label small fw-semibold" for="editPin{{ $ann->id }}">
                                                        Ghim thông báo lên đầu bảng tin
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-0">
                                            <label class="form-label small fw-semibold">Nội dung chi tiết <span class="text-danger">*</span></label>
                                            <textarea name="content" class="form-control" rows="6" required>{{ $ann->content }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Hủy</button>
                                        <button type="submit" class="btn btn-primary px-4">
                                            Lưu thay đổi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        @if($announcements->hasPages())
            <div class="mt-3">
                {{ $announcements->links('pagination::bootstrap-5') }}
            </div>
        @endif
    @endif

    @if(Auth::user()->isHr())

        <div class="modal fade" id="createAnnouncementModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content text-start border-0 shadow-lg">
                    <form action="{{ route('announcements.store') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">
                                Đăng thông báo nội bộ mới
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Tiêu đề thông báo <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                                    maxlength="200" placeholder="Ví dụ: Thông báo lịch nghỉ lễ / Kế hoạch đánh giá định kỳ..." required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Phân loại <span class="text-danger">*</span></label>
                                    <select name="category" class="form-select" required>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 d-flex align-items-end">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="is_pinned" value="1"
                                            id="createPinCheck" {{ old('is_pinned') ? 'checked' : '' }}>
                                        <label class="form-check-label small fw-semibold" for="createPinCheck">
                                            Ghim thông báo quan trọng lên đầu
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label small fw-semibold">Nội dung chi tiết <span class="text-danger">*</span></label>
                                <textarea name="content" class="form-control" rows="6"
                                    placeholder="Nhập đầy đủ nội dung thông báo gửi tới toàn thể cán bộ nhân viên..." required>{{ old('content') }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Đóng</button>
                            <button type="submit" class="btn btn-primary px-4">
                                Phát hành thông báo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
