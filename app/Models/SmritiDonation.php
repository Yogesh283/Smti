<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SmritiDonation extends Model
{
    protected $fillable = [
        'departed_name',
        'donor_name',
        'donor_photo_path',
        'kind',
        'amount',
        'item_name',
        'item_detail',
        'item_estimated_value',
        'item_photo_path',
        'project_slug',
        'receipt_no',
        'description',
        'donated_on',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'item_estimated_value' => 'integer',
            'donated_on' => 'date',
            'is_public' => 'boolean',
        ];
    }

    public function scopePublicList(Builder $query): Builder
    {
        return $query->where('is_public', true)->orderByDesc('donated_on')->orderByDesc('id');
    }
}
