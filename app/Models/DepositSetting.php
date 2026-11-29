<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DepositSetting extends Model
{
    protected $fillable = [
        'qr_path',
        'upi_id',
        'account_name',
        'note',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function current(): self
    {
        $row = static::query()->where('is_active', true)->latest('id')->first();

        if ($row) {
            return $row;
        }

        return static::query()->create([
            'qr_path' => 'images/OR.png',
            'upi_id' => null,
            'account_name' => 'श्रीराम फुलमाली समाज कल्याण समिति',
            'note' => 'Scan QR, pay, then enter UTR for admin approval.',
            'is_active' => true,
        ]);
    }

    public function qrUrl(): string
    {
        $path = (string) $this->qr_path;

        if ($path === '') {
            return asset('images/OR.png');
        }

        if (str_starts_with($path, 'images/') || str_starts_with($path, 'http')) {
            return str_starts_with($path, 'http') ? $path : asset($path);
        }

        return Storage::disk('public')->url($path);
    }
}
