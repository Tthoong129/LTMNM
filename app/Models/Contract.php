<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Contract extends Model
{
    protected $fillable = [
        'employee_id',
        'contract_number',
        'contract_type',
        'start_date',
        'end_date',
        'salary',
        'file_path',
        'status',
        'signed_date',
        'note',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'signed_date' => 'date',
        'salary' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Kiểm tra hợp đồng có sắp hết hạn (trong vòng 30 ngày) không
     */
    public function isExpiringSoon(): bool
    {
        if (!$this->end_date) {
            return false;
        }
        $today = Carbon::today();
        return $this->end_date->gte($today) && $this->end_date->diffInDays($today) <= 30;
    }

    /**
     * Kiểm tra hợp đồng đã hết hạn
     */
    public function isExpired(): bool
    {
        if (!$this->end_date) {
            return false;
        }
        return $this->end_date->lt(Carbon::today());
    }

    /**
     * Trả về badge trạng thái hiển thị
     */
    public function getStatusBadgeAttribute(): string
    {
        if ($this->isExpired()) {
            return '<span class="badge bg-danger">Hết hạn</span>';
        }
        if ($this->isExpiringSoon()) {
            $days = $this->end_date->diffInDays(Carbon::today());
            return '<span class="badge bg-warning text-dark">Sắp hết hạn (' . $days . ' ngày)</span>';
        }
        return '<span class="badge bg-success">Còn hiệu lực</span>';
    }
}
