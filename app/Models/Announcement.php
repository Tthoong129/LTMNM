<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'category',
        'author_id',
        'is_pinned',
        'published_at',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'published_at' => 'datetime',
    ];

    public static function categories(): array
    {
        return [
            'Thông báo nội bộ',
            'Nội quy',
            'Khen thưởng',
            'Phúc lợi',
            'Hoạt động',
            'Tuyển dụng',
            'Sự kiện',
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function getCategoryBadgeClassAttribute(): string
    {
        return match ($this->category) {
            'Khen thưởng' => 'bg-success-subtle text-success border-success-subtle',
            'Nội quy' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
            'Phúc lợi' => 'bg-info-subtle text-info-emphasis border-info-subtle',
            'Hoạt động', 'Sự kiện' => 'bg-primary-subtle text-primary border-primary-subtle',
            default => 'bg-light text-secondary border',
        };
    }

    public function getDisplayDateAttribute(): string
    {
        $dt = $this->published_at ?? $this->created_at;
        return $dt ? $dt->format('d/m/Y H:i') : '---';
    }
}
