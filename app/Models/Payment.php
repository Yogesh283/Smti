<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'donor_name',
        'donor_mobile',
        'type',
        'source',
        'project',
        'amount',
        'donated_items',
        'method',
        'utr',
        'status',
        'receipt_no',
        'gateway',
        'gateway_order_id',
        'gateway_payment_id',
        'note',
        'donor_address',
        'donor_photo_path',
        'show_mobile_public',
        'show_photo_public',
        'show_on_donor_list',
        'amount_in_words',
        'receipt_image_path',
        'whatsapp_status',
        'whatsapp_sent_at',
        'whatsapp_error',
        'paid_at',
        'donated_on',
        'approved_at',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'approved_at' => 'datetime',
            'whatsapp_sent_at' => 'datetime',
            'donated_on' => 'date',
            'show_mobile_public' => 'boolean',
            'show_photo_public' => 'boolean',
            'show_on_donor_list' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function displayName(): string
    {
        foreach ([$this->donor_name, $this->user?->name] as $candidate) {
            $name = trim(preg_replace('/\s+/u', ' ', (string) $candidate) ?? '');
            if ($name === '') {
                continue;
            }
            // Ignore placeholder labels — never treat these as a real donor name
            if (in_array($name, ['दाता', 'दानदाता', 'Donor', 'donor', 'N/A', '-'], true)) {
                continue;
            }

            return $name;
        }

        return 'दानदाता';
    }

    public function displayMobile(): ?string
    {
        return $this->donor_mobile ?: $this->user?->mobile;
    }

    public function maskedMobile(): string
    {
        $m = preg_replace('/\D+/', '', (string) $this->displayMobile());
        if (strlen($m) < 4) {
            return '—';
        }

        return str_repeat('*', max(0, strlen($m) - 4)).substr($m, -4);
    }

    public function publicMobile(): string
    {
        return $this->show_mobile_public
            ? (string) ($this->displayMobile() ?: '—')
            : $this->maskedMobile();
    }

    public function donorPhotoUrl(bool $requireConsent = false): ?string
    {
        if (! filled($this->donor_photo_path)) {
            return null;
        }

        if ($requireConsent && ! $this->show_photo_public) {
            return null;
        }

        // Hostinger often blocks /storage symlink (403). Serve via app route instead.
        return url('/donor-photo/'.$this->id);
    }

    public function donorPhotoAbsolutePath(): ?string
    {
        if (! filled($this->donor_photo_path)) {
            return null;
        }

        $rel = ltrim(str_replace('\\', '/', (string) $this->donor_photo_path), '/');
        if (str_starts_with($rel, 'storage/')) {
            $rel = substr($rel, strlen('storage/'));
        }

        $path = storage_path('app/public/'.$rel);
        if (is_file($path)) {
            return $path;
        }

        // Fallback if file was copied into public/storage
        $public = public_path('storage/'.$rel);
        if (is_file($public)) {
            return $public;
        }

        return null;
    }
}
