<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Collection;

class ProjectCatalog
{
    public function allPublic(): Collection
    {
        return Project::query()->publicActive()->ordered()->get();
    }

    public function runningForDonate(): Collection
    {
        return Project::query()
            ->publicActive()
            ->running()
            ->where('show_donate', true)
            ->ordered()
            ->get();
    }

    public function slugs(): array
    {
        return Project::query()->pluck('slug')->all();
    }

    public function findBySlug(string $slug): ?Project
    {
        return Project::query()->where('slug', $slug)->first();
    }
}
