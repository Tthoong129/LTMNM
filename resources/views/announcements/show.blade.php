@extends('layouts.hrm')

@section('title', $announcement->title . ' - HRPro')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('announcements.index') }}" class="text-decoration-none">Bảng tin nội bộ</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Chi tiết thông báo</li>
            </ol>
        </nav>

        @if(Auth::user()->isHr())
            <div class="d-flex align-items-center gap-2">
                <form action="{{ route('announcements.togglePin', $announcement->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $announcement->is_pinned ? 'btn-danger' : 'btn-outline-secondary bg-white' }}">
                        {{ $announcement->is_pinned ? 'Bỏ ghim' : 'Ghim tin' }}
                    </button>
                </form>

                <button type="button" class="btn btn-sm btn-outline-primary bg-white"
                    data-bs-toggle="modal" data-bs-target="#editCurrentAnnouncementModal">
                    Chỉnh sửa
                </button>

                <form action="{{ route('announcements.destroy', $announcement->id) }}" method="POST"
                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa thông báo này không?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger bg-white">
                        Xóa
                    </button>
                </form>
            </div>
        @endif
    </div>

    <div class="row g-3">

        <div class="col-lg-8">
            <article class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        @if($announcement->is_pinned)
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                Thông báo ghim
                            </span>
                        @endif
                        <span class="badge border px-2 py-1 {{ $announcement->category_badge_class }}">
                            {{ $announcement->category }}
                        </span>
                        <span class="text-muted small ms-auto">
                            {{ $announcement->display_date }}
                        </span>
                    </div>

                    <h3 class="fw-bold text-dark mb-4" style="line-height: 1.35;">
                        {{ $announcement->title }}
                    </h3>

                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border mb-4">
                        <img src="{{ $announcement->author?->avatar_url ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80' }}"
                            alt="{{ $announcement->author?->name ?? 'HR' }}"
                            class="avatar-md rounded-circle border">
                        <div>
                            <div class="fw-bold text-dark">{{ $announcement->author?->name ?? 'Ban Quản trị Nhân sự' }}</div>
                            <div class="small text-muted">
                                {{ $announcement->author?->employee?->position?->title ?? 'Quản trị Nhân sự (HR)' }}
                                @if($announcement->author?->employee?->department)
                                    &bull; {{ $announcement->author->employee->department->name }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="text-dark" style="font-size: 0.95rem; line-height: 1.85; white-space: normal;">
                        {!! nl2br(e($announcement->content)) !!}
                    </div>

                    @if($announcement->updated_at && $announcement->created_at && $announcement->updated_at->gt($announcement->created_at->copy()->addMinute()))
                        <div class="mt-4 pt-3 border-top text-muted small">
                            Cập nhật lần cuối: {{ $announcement->updated_at->format('d/m/Y H:i') }}
                        </div>
                    @endif
                </div>
            </article>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark">Thông báo gần đây khác</span>
                    <a href="{{ route('announcements.index') }}" class="small text-primary text-decoration-none">Tất cả &rarr;</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($recentAnnouncements as $item)
                        <a href="{{ route('announcements.show', $item->id) }}"
                            class="list-group-item list-group-item-action p-3">
                            <div class="d-flex align-items-center gap-1 mb-1">
                                @if($item->is_pinned)
                                    <span class="badge bg-danger-subtle text-danger" style="font-size: 0.65rem;">Ghim</span>
                                @endif
                                <span class="badge border {{ $item->category_badge_class }}" style="font-size: 0.65rem;">
                                    {{ $item->category }}
                                </span>
                                <span class="text-muted ms-auto" style="font-size: 0.72rem;">
                                    {{ ($item->published_at ?? $item->created_at)?->format('d/m/Y') }}
                                </span>
                            </div>
                            <div class="fw-semibold text-dark small" style="line-height: 1.4;">
                                {{ $item->title }}
                            </div>
                        </a>
                    @empty
                        <div class="p-4 text-center text-muted small">
                            Chưa có thông báo nào khác.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @if(Auth::user()->isHr())

        <div class="modal fade" id="editCurrentAnnouncementModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content text-start border-0 shadow-lg">
                    <form action="{{ route('announcements.update', $announcement->id) }}" method="POST">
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
                                <input type="text" name="title" class="form-control" value="{{ old('title', $announcement->title) }}" maxlength="200" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Phân loại <span class="text-danger">*</span></label>
                                    <select name="category" class="form-select" required>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat }}" {{ old('category', $announcement->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 d-flex align-items-end">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="is_pinned" value="1"
                                            id="editCurrentPin" {{ old('is_pinned', $announcement->is_pinned) ? 'checked' : '' }}>
                                        <label class="form-check-label small fw-semibold" for="editCurrentPin">
                                            Ghim thông báo lên đầu bảng tin
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label small fw-semibold">Nội dung chi tiết <span class="text-danger">*</span></label>
                                <textarea name="content" class="form-control" rows="7" required>{{ old('content', $announcement->content) }}</textarea>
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
@endsection
