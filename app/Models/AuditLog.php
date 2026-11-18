<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLog extends Model
{
    public $timestamps = false; // Chỉ sử dụng cột created_at tự động

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'target_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Ghi lại một hoạt động hệ thống (System Activity)
     */
    public static function record(
        string $action,
        string $module,
        string $description,
        ?int $targetId = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): self {
        return self::create([
            'user_id' => Auth::id(),
            'action' => strtoupper($action),
            'module' => $module,
            'target_id' => $targetId,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip() ?? '127.0.0.1',
            'user_agent' => substr(request()->userAgent() ?? 'System / Console', 0, 250),
            'created_at' => now(),
        ]);
    }
}
