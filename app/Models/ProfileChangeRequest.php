<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileChangeRequest extends Model
{
    protected $fillable = [
        'employee_id',
        'requested_changes',
        'reason',
        'status',
        'reviewed_by',
        'review_note',
        'reviewed_at',
    ];

    protected $casts = [
        'requested_changes' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public static function fieldLabels(): array
    {
        return [
            'phone' => 'Số điện thoại',
            'address' => 'Địa chỉ hiện tại',
            'hometown' => 'Quê quán',
            'bank_name' => 'Ngân hàng nhận lương',
            'bank_account_number' => 'Số tài khoản ngân hàng',
            'emergency_contact_name' => 'Người liên hệ khẩn cấp',
            'emergency_contact_phone' => 'SĐT khẩn cấp',
            'emergency_contact_relation' => 'Mối quan hệ khẩn cấp',
        ];
    }
}
