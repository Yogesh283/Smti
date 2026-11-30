<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'slug',
        'sort_order',
        'title_hi',
        'title_en',
        'lead_hi',
        'lead_en',
        'summary_hi',
        'summary_en',
        'detail_hi',
        'detail_en',
        'progress_hi',
        'progress_en',
        'image_path',
        'color',
        'status',
        'show_donate',
        'is_active',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'show_donate' => 'boolean',
            'is_active' => 'boolean',
            'is_public' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopePublicActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('is_public', true);
    }

    public function scopeRunning(Builder $query): Builder
    {
        return $query->where('status', 'running');
    }

    public function isRunning(): bool
    {
        return $this->status === 'running';
    }

    public function canDonate(): bool
    {
        return $this->isRunning() && $this->show_donate;
    }

    public function statusLabelHi(): string
    {
        return match ($this->status) {
            'running' => 'Running',
            'upcoming' => 'Upcoming',
            default => 'Preparation',
        };
    }

    public function imageUrl(): ?string
    {
        if (! filled($this->image_path)) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        if (str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return asset('storage/'.$this->image_path);
    }
}
