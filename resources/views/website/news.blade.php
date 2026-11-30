@extends('layouts.website')

@section('title', 'समाचार')

@section('content')
    @php
        if (! isset($posts)) {
            $posts = \Illuminate\Support\Facades\Schema::hasTable('news_posts')
                ? \App\Models\NewsPost::query()->published()->orderByDesc('published_at')->orderBy('sort_order')->get()
                : collect();
        }
    @endphp
    <div class="page-hero">
        <h1><span class="lang-hi">समाचार</span><span class="lang-en">News</span></h1>
        <p class="muted"><span class="lang-hi">केवल एडमिन द्वारा प्रकाशित समाचार।</span><span class="lang-en">Only news published by admin.</span></p>
    </div>
    <div class="stack">
        @forelse ($posts as $post)
            <article class="news-card">
                @if ($post->category_hi || $post->category_en)
                    <p class="lead"><span class="lang-hi">{{ $post->category_hi }}</span><span class="lang-en">{{ $post->category_en }}</span></p>
                @endif
                <h2><span class="lang-hi">{{ $post->title_hi }}</span><span class="lang-en">{{ $post->title_en ?: $post->title_hi }}</span></h2>
                <p><span class="lang-hi">{{ $post->body_hi }}</span><span class="lang-en">{{ $post->body_en ?: $post->body_hi }}</span></p>
                @if ($post->published_at)
                    <p class="fine">{{ $post->published_at->format('d M Y') }}</p>
                @endif
            </article>
        @empty
            <p class="muted"><span class="lang-hi">अभी कोई समाचार प्रकाशित नहीं है।</span><span class="lang-en">No news published yet.</span></p>
        @endforelse
    </div>
@endsection
