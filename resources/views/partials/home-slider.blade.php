@php
    $slideRows = collect($slides ?? []);
    if ($slideRows->isEmpty()) {
        $slideRows = collect([
            [
                'url' => asset('images/home-hero-main.jpg'),
                'badge_text' => 'एक समाज — एक संकल्प — सेवा और विकास',
                'badge_text_en' => 'One community — one resolve — service and progress',
                'headline' => 'श्रीराम फुलमाली समाज कल्याण समिति',
                'headline_en' => 'Shri Ram Phoolmali Samaj Kalyan Samiti',
                'subtitle' => 'शिक्षा, सहयोग, महिला स्वावलंबन और समाज सेवा के माध्यम से कल्याण',
                'subtitle_en' => 'Welfare through education, support, women’s self-reliance and community service',
                'cta_text' => 'दान करें',
                'cta_text_en' => 'Donate',
                'cta_url' => url('/donate'),
            ],
            [
                'url' => asset('images/home-g4.jpeg'),
                'badge_text' => 'एकता से संगठन, संगठन से सेवा',
                'badge_text_en' => 'From unity comes organisation and service',
                'headline' => 'समाज की एकता और सम्मान',
                'headline_en' => 'Unity and dignity of the community',
                'subtitle' => 'कार्यक्रम, बैठक और साझा प्रयास — सबके साथ, सबके लिए',
                'subtitle_en' => 'Programmes, meetings and shared effort — with everyone, for everyone',
                'cta_text' => 'और जानें',
                'cta_text_en' => 'Learn more',
                'cta_url' => url('/about'),
            ],
            [
                'url' => asset('images/home-g2.jpeg'),
                'badge_text' => 'पारदर्शिता और सेवा हमारा आधार',
                'badge_text_en' => 'Transparency and service are our base',
                'headline' => 'हर परिवार का सहयोग',
                'headline_en' => 'Support for every family',
                'subtitle' => 'जरूरतमंदों तक सहायता, युवा विकास और सामुदायिक सहयोग',
                'subtitle_en' => 'Help for those in need, youth growth and community support',
                'cta_text' => 'प्रोजेक्ट देखें',
                'cta_text_en' => 'See projects',
                'cta_url' => url('/projects'),
            ],
        ]);
    } else {
        $slideRows = $slideRows->map(fn ($s) => [
            'url' => $s->url(),
            'badge_text' => $s->badge_text,
            'badge_text_en' => $s->badge_text_en ?: $s->badge_text,
            'headline' => $s->headline ?: ($s->title ?: 'श्रीराम फुलमाली समाज कल्याण समिति'),
            'headline_en' => $s->headline_en ?: ($s->headline ?: 'Shri Ram Phoolmali Samaj Kalyan Samiti'),
            'subtitle' => $s->subtitle,
            'subtitle_en' => $s->subtitle_en ?: $s->subtitle,
            'cta_text' => (filled($s->cta_text) && ! str_contains((string) $s->cta_text, 'सदस्यता')) ? $s->cta_text : 'दान करें',
            'cta_text_en' => (filled($s->cta_text_en) && ! str_contains(mb_strtolower((string) $s->cta_text_en), 'member')) ? $s->cta_text_en : 'Donate',
            'cta_url' => (filled($s->cta_url) && ! str_contains((string) $s->cta_url, 'membership')) ? $s->cta_url : url('/donate'),
        ]);
    }
@endphp

<section class="landing-hero" data-home-slider aria-label="मुख्य झलक">
    <div class="landing-hero-track">
        @foreach ($slideRows as $i => $slide)
            <article class="landing-slide {{ $i === 0 ? 'is-active' : '' }}" data-slide>
                <div class="landing-slide-bg" style="background-image: url('{{ $slide['url'] }}')"></div>
                <div class="landing-slide-shade"></div>
                <div class="landing-slide-inner wrap">
                    @if (!empty($slide['badge_text']))
                        <p class="landing-pill lang-hi">{{ $slide['badge_text'] }}</p>
                    @endif
                    @if (!empty($slide['badge_text_en']))
                        <p class="landing-pill lang-en">{{ $slide['badge_text_en'] }}</p>
                    @endif
                    <h1 class="landing-title lang-hi">{{ $slide['headline'] }}</h1>
                    <h1 class="landing-title lang-en">{{ $slide['headline_en'] }}</h1>
                    @if (!empty($slide['subtitle']))
                        <p class="landing-sub lang-hi">{{ $slide['subtitle'] }}</p>
                    @endif
                    @if (!empty($slide['subtitle_en']))
                        <p class="landing-sub lang-en">{{ $slide['subtitle_en'] }}</p>
                    @endif
                    <div class="landing-actions">
                        <a class="landing-btn landing-btn-primary" href="{{ $slide['cta_url'] }}">
                            <span aria-hidden="true">♥</span>
                            <span class="lang-hi">{{ $slide['cta_text'] }}</span>
                            <span class="lang-en">{{ $slide['cta_text_en'] }}</span>
                        </a>
                        <a class="landing-btn landing-btn-ghost" href="{{ url('/donors') }}">
                            <span class="lang-hi">दानकर्ता सूची</span>
                            <span class="lang-en">Donor list</span>
                        </a>
                        <a class="landing-btn landing-btn-ghost" href="{{ url('/#services') }}">
                            <span class="lang-hi">सेवाएँ देखें</span>
                            <span class="lang-en">See services</span>
                        </a>
                    </div>
                    <div class="landing-trust">
                        <span class="lang-hi">पंजीकृत समिति</span><span class="lang-en">Registered samiti</span>
                        <span class="lang-hi">पारदर्शी रिकॉर्ड</span><span class="lang-en">Transparent records</span>
                        <span class="lang-hi">सेवा आधारित</span><span class="lang-en">Service led</span>
                        <span class="lang-hi">स्वतंत्र दान</span><span class="lang-en">Donate freely</span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    @if ($slideRows->count() > 1)
        <div class="landing-dots" role="tablist" aria-label="स्लाइड">
            @foreach ($slideRows as $i => $slide)
                <button type="button" class="landing-dot {{ $i === 0 ? 'is-active' : '' }}" data-slide-dot="{{ $i }}" aria-label="Slide {{ $i + 1 }}"></button>
            @endforeach
        </div>
        <button type="button" class="landing-nav landing-prev" data-slide-prev aria-label="Previous">‹</button>
        <button type="button" class="landing-nav landing-next" data-slide-next aria-label="Next">›</button>
    @endif
</section>
