<?php

namespace App\Http\Controllers;

use App\Models\NewsPost;

class NewsController extends Controller
{
    public function index()
    {
        $posts = NewsPost::query()
            ->published()
            ->orderByDesc('published_at')
            ->orderBy('sort_order')
            ->get();

        return view('website.news', ['posts' => $posts]);
    }
}
