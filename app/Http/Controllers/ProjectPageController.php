<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\ProjectCatalog;

class ProjectPageController extends Controller
{
    public function index(ProjectCatalog $catalog)
    {
        return view('website.projects', [
            'projects' => $catalog->allPublic(),
        ]);
    }

    public function show(string $slug)
    {
        $project = Project::query()->publicActive()->where('slug', $slug)->firstOrFail();

        return view('website.project-show', [
            'project' => $project,
        ]);
    }

    public function appIndex(ProjectCatalog $catalog)
    {
        return view('app.projects', [
            'projects' => $catalog->allPublic(),
        ]);
    }
}
