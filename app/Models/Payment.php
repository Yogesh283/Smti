<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'project',
        'amount',
        'method',
        'utr',
        'status',
        'receipt_no',
        'gateway',
        'gateway_order_id',
        'gateway_payment_id',
        'note',
        'donor_address',
        'amount_in_words',
        'receipt_image_path',
        'whatsapp_status',
        'whatsapp_sent_at',
        'whatsapp_error',
        'paid_at',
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
}
