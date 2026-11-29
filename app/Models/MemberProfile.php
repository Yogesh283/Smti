<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MemberProfile extends Model
{
    protected $fillable = [
        'user_id',
        'member_code',
        'rank_id',
        'admin_issued',
        'issued_by',
        'headline',
        'about',
        'city',
        'district',
        'state',
        'occupation',
        'address',
        'photo_path',
        'aadhaar_last4',
        'kyc_verified_at',
        'membership_status',
        'joined_at',
        'membership_amount',
    ];

    protected function casts(): array
    {
        return [
            'kyc_verified_at' => 'datetime',
            'joined_at' => 'datetime',
            'admin_issued' => 'boolean',
            'membership_amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rank(): BelongsTo
    {
        return $this->belongsTo(MemberRank::class, 'rank_id');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function hasPhoto(): bool
    {
        return filled($this->photo_path) && Storage::disk('local')->exists($this->photo_path);
    }

    public function photoUrl(): ?string
    {
        return $this->hasPhoto() ? url('/profile/photo') : null;
    }

    public function locationLine(): string
    {
        return collect([$this->city, $this->district, $this->state])
            ->filter()
            ->implode(', ');
    }

    public function isFilled(): bool
    {
        return $this->hasPhoto()
            || filled($this->about)
            || filled($this->city)
            || filled($this->occupation)
            || filled($this->headline);
    }

    public function rankLabelHi(): string
    {
        return $this->rank?->name_hi ?: 'सदस्य';
    }

    public function rankLabelEn(): string
    {
        return $this->rank?->name_en ?: 'Member';
    }

    public function joiningDate(): ?\Carbon\Carbon
    {
        return $this->joined_at ?: $this->kyc_verified_at ?: $this->created_at;
    }

    public function statusLabel(): string
    {
        return match ($this->membership_status) {
            'active' => 'Active',
            'expired' => 'Expired',
            default => 'Pending',
        };
    }

    public function statusLabelHi(): string
    {
        return match ($this->membership_status) {
            'active' => 'सक्रिय',
            'expired' => 'समाप्त',
            default => 'प्रतीक्षित',
        };
    }

    public function isActive(): bool
    {
        return $this->membership_status === 'active';
    }
}
