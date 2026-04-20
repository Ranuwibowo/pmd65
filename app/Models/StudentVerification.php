<?php

namespace App\Models;

use App\Enums\VerificationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentVerification extends Model
{
    protected $fillable = [
        'user_id',
        'nik',
        'ijazah_path',
        'kk_path',
        'status',
        'remarks',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', VerificationStatus::PENDING->value);
    }

    public function isPending(): bool
    {
        return $this->status === VerificationStatus::PENDING->value;
    }

    public function isApproved(): bool
    {
        return $this->status === VerificationStatus::APPROVED->value;
    }

    public function isRejected(): bool
    {
        return $this->status === VerificationStatus::REJECTED->value;
    }
}
