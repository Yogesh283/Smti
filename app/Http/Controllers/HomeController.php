<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\NewsPost;
use App\Models\Payment;
use App\Models\SiteMedia;
use App\Models\SmritiDonation;
use App\Services\ProjectCatalog;

class HomeController extends Controller
{
    public function index(ProjectCatalog $catalog)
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

        $projects = $catalog->allPublic();
        $running = $catalog->runningForDonate();

        $donors = Payment::query()
            ->where('status', 'paid')
            ->where('show_on_donor_list', true)
            ->whereRaw("receipt_no REGEXP '^[0-9]+$'")
            ->orderByRaw('CAST(receipt_no AS UNSIGNED) asc')
            ->limit(40)
            ->get();

        $smriti = SmritiDonation::query()->publicList()->limit(20)->get();

        $news = NewsPost::query()
            ->published()
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        return view('website.home', [
            'feedbacks' => $feedbacks,
            'avgRating' => $avgRating,
            'feedbackCount' => Feedback::query()->where('is_visible', true)->count(),
            'myFeedback' => $myFeedback,
            'slides' => $slides,
            'gallery' => $gallery,
            'homeVideo' => $video,
            'projects' => $projects,
            'runningProjects' => $running,
            'donors' => $donors,
            'smritiDonations' => $smriti,
            'newsPosts' => $news,
        ]);
    }
}
