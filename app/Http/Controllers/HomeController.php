<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\SiteMedia;

class HomeController extends Controller
{
    public function index()
    {
        $feedbacks = Feedback::query()
            ->where('is_visible', true)
            ->latest()
            ->limit(24)
            ->get();

        $avgRating = round((float) Feedback::query()->where('is_visible', true)->avg('rating'), 1);

        $slides = SiteMedia::query()
            ->where('is_active', true)
            ->whereIn('type', ['slider', 'banner'])
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $gallery = SiteMedia::query()
            ->where('is_active', true)
            ->where('type', 'gallery')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $video = SiteMedia::query()
            ->where('is_active', true)
            ->where('type', 'video')
            ->orderBy('sort_order')
            ->first();

        $myFeedback = null;
        if (auth()->check()) {
            $myFeedback = Feedback::query()
                ->where('user_id', auth()->id())
                ->latest()
                ->first();
        }

        return view('website.home', [
            'feedbacks' => $feedbacks,
            'avgRating' => $avgRating,
            'feedbackCount' => Feedback::query()->where('is_visible', true)->count(),
            'myFeedback' => $myFeedback,
            'slides' => $slides,
            'gallery' => $gallery,
            'homeVideo' => $video,
        ]);
    }
}
