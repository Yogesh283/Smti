<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemOffer extends Model
{
    protected $fillable = [
        'user_id',
        'items_text',
        'purpose',
        'quantity_note',
        'status',
        'whatsapp_status',
        'whatsapp_sent_at',
        'whatsapp_error',
    ];

    protected function casts(): array
    {
        return [
            'whatsapp_sent_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
