<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FundExpense extends Model
{
    protected $fillable = [
        'serial_no',
        'spent_on',
        'purpose',
        'amount',
        'project_slug',
        'note',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'spent_on' => 'date',
            'amount' => 'integer',
            'serial_no' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function nextSerial(): int
    {
        $max = (int) static::query()->max('serial_no');

        return $max > 0 ? $max + 1 : 1;
    }
}
