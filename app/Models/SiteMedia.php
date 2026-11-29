<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteMedia extends Model
{
    protected $table = 'site_media';

    protected $fillable = [
        'title',
        'badge_text',
        'badge_text_en',
        'headline',
        'headline_en',
        'subtitle',
        'subtitle_en',
        'cta_text',
        'cta_text_en',
        'cta_url',
        'type',
        'path',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function url(): string
    {
        if (str_starts_with($this->path, 'http://') || str_starts_with($this->path, 'https://') || str_starts_with($this->path, '/')) {
            return $this->path;
        }

        if (str_starts_with($this->path, 'images/')) {
            return asset($this->path);
        }

        return Storage::disk('public')->url($this->path);
    }
}
