<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MemberRank extends Model
{
    protected $fillable = [
        'code',
        'name_hi',
        'name_en',
        'is_special',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_special' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function profiles(): HasMany
    {
        return $this->hasMany(MemberProfile::class, 'rank_id');
    }

    public function label(?string $lang = null): string
    {
        $lang = $lang ?: (app()->getLocale() === 'en' ? 'en' : 'hi');

        return $lang === 'en' ? $this->name_en : $this->name_hi;
    }
}
