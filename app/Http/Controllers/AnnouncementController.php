<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $search = trim((string) $request->query('search', ''));

        $query = Announcement::with(['author.employee.position'])
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if ($category) {
            $query->where('category', $category);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $announcements = $query->paginate(10)->withQueryString();
        $categories = Announcement::categories();
        $totalCount = Announcement::count();
        $pinnedCount = Announcement::where('is_pinned', true)->count();

        return view('announcements.index', compact(
            'announcements',
            'categories',
            'category',
            'search',
            'totalCount',
            'pinnedCount'
        ));
    }

    public function show($id)
    {
        $announcement = Announcement::with(['author.employee.department', 'author.employee.position'])
            ->findOrFail($id);

        $recentAnnouncements = Announcement::where('id', '!=', $announcement->id)
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $categories = Announcement::categories();

        return view('announcements.show', compact(
            'announcement',
            'recentAnnouncements',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:50',
            'content' => 'required|string|min:10',
            'is_pinned' => 'nullable|boolean',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề thông báo.',
            'title.max' => 'Tiêu đề tối đa 200 ký tự.',
            'category.required' => 'Vui lòng chọn phân loại thông báo.',
            'content.required' => 'Vui lòng nhập nội dung thông báo.',
            'content.min' => 'Nội dung thông báo quá ngắn (tối thiểu 10 ký tự).',
        ]);

        $announcement = Announcement::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'content' => $validated['content'],
            'author_id' => Auth::id(),
            'is_pinned' => $request->boolean('is_pinned'),
            'published_at' => now(),
        ]);

        AuditLog::record(
            'CREATE',
            'Announcement',
            'Quản lý ' . Auth::user()->name . " đã đăng thông báo nội bộ: \"{$announcement->title}\".",
            $announcement->id,
            null,
            [
                'title' => $announcement->title,
                'category' => $announcement->category,
                'is_pinned' => $announcement->is_pinned,
            ]
        );

        return redirect()->route('announcements.show', $announcement->id)
            ->with('success', 'Đăng thông báo nội bộ thành công!');
    }

    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:50',
            'content' => 'required|string|min:10',
            'is_pinned' => 'nullable|boolean',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề thông báo.',
            'title.max' => 'Tiêu đề tối đa 200 ký tự.',
            'category.required' => 'Vui lòng chọn phân loại thông báo.',
            'content.required' => 'Vui lòng nhập nội dung thông báo.',
            'content.min' => 'Nội dung thông báo quá ngắn (tối thiểu 10 ký tự).',
        ]);

        $oldValues = [
            'title' => $announcement->title,
            'category' => $announcement->category,
            'is_pinned' => $announcement->is_pinned,
        ];

        $announcement->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'content' => $validated['content'],
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        AuditLog::record(
            'UPDATE',
            'Announcement',
            'Quản lý ' . Auth::user()->name . " đã cập nhật thông báo nội bộ: \"{$announcement->title}\".",
            $announcement->id,
            $oldValues,
            [
                'title' => $announcement->title,
                'category' => $announcement->category,
                'is_pinned' => $announcement->is_pinned,
            ]
        );

        return back()->with('success', 'Đã cập nhật thông báo nội bộ thành công!');
    }

    public function togglePin($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->update([
            'is_pinned' => !$announcement->is_pinned,
        ]);

        $actionText = $announcement->is_pinned ? 'ghim lên đầu bảng tin' : 'bỏ ghim';

        AuditLog::record(
            'UPDATE',
            'Announcement',
            'Quản lý ' . Auth::user()->name . " đã {$actionText} thông báo: \"{$announcement->title}\".",
            $announcement->id,
            null,
            ['is_pinned' => $announcement->is_pinned]
        );

        return back()->with('success', "Đã {$actionText} thông báo thành công!");
    }

    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        $title = $announcement->title;
        $annId = $announcement->id;

        $announcement->delete();

        AuditLog::record(
            'DELETE',
            'Announcement',
            'Quản lý ' . Auth::user()->name . " đã xóa thông báo nội bộ: \"{$title}\".",
            $annId
        );

        return redirect()->route('announcements.index')
            ->with('success', "Đã xóa thông báo \"{$title}\" thành công.");
    }
}
