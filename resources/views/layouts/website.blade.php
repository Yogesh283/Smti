<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.lang-boot')
    @include('partials.device-switch')
    <title>@yield('title', 'श्रीराम फुलमाली समाज कल्याण समिति')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/samaj.css') }}?v=20261130b">
    @stack('styles')
</head>
<body>
    @hasSection('top')
        @yield('top')
    @endif
    <header class="mast">
        <div class="wrap mast-grid">
            <div class="mast-copy">
                <div class="brand">
                    <div>
                        <p class="eyebrow"><span class="lang-hi">समाज कल्याण समिति</span><span class="lang-en">Samaj Kalyan Samiti</span></p>
                        <p class="site-name"><span class="lang-hi">श्रीराम फुलमाली समाज कल्याण समिति</span><span class="lang-en">Shri Ram Phoolmali Samaj Kalyan Samiti</span></p>
                        <p class="tagline"><span class="lang-hi">एक समाज — एक संकल्प — सेवा और विकास का साझा प्रयास</span><span class="lang-en">One community — one resolve — a shared effort of service and progress</span></p>
                        <p class="reg-line">
                            <span class="reg-line-no">
                                <span class="lang-hi">पंजी.क्र. 01/02/03/35021/19</span>
                                <span class="lang-en">Reg. No. 01/02/03/35021/19</span>
                            </span>
                            <span class="reg-line-addr">
                                <span class="lang-hi">वार्ड नं. 6, लंगापुरा, आष्टा, जिला सीहोर (म.प्र.) 466116</span>
                                <span class="lang-en">Ward No. 6, Langapura, Ashta, Dist. Sehore (M.P.) 466116</span>
                            </span>
                        </p>
                    </div>
                </div>
                <div class="mast-side">
                    <blockquote class="quote-box"><span class="lang-hi">“एकता से संगठन, संगठन से सेवा, सेवा से समाज का उत्थान।”</span><span class="lang-en">“From unity comes organisation, from organisation service, and from service the rise of the community.”</span></blockquote>
                    <a class="gold-badge lang-hi" href="{{ url('/donate') }}">दान करें<br>जो चाहें उतना — राशि या वस्तु</a>
                    <a class="gold-badge lang-en" href="{{ url('/donate') }}">Donate<br>Any amount or items you wish</a>
                </div>
            </div>
        </div>
    </header>
    <div class="nav-bar">
        <div class="wrap nav-row">
            <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="site-nav" aria-label="Menu">
                <span class="menu-icon" aria-hidden="true"></span>
            </button>
            <div class="nav-cluster" id="site-nav" data-nav>
                <nav class="nav-links" aria-label="Main menu">
                    <a class="{{ request()->is('/') ? 'is-active' : '' }}" href="{{ url('/') }}"><span class="lang-hi">होम</span><span class="lang-en">Home</span></a>
                    <a class="{{ request()->is('about') ? 'is-active' : '' }}" href="{{ url('/about') }}"><span class="lang-hi">अबाउट</span><span class="lang-en">About</span></a>

                    <div class="nav-dd" data-nav-dd>
                        <button type="button" class="nav-dd-btn {{ request()->is('/') ? '' : '' }}" data-nav-dd-btn aria-expanded="false">
                            <span class="lang-hi">सेवाएँ</span><span class="lang-en">Services</span>
                            <span aria-hidden="true">▾</span>
                        </button>
                        <div class="nav-dd-menu" hidden data-nav-dd-menu>
                            <a href="{{ url('/projects') }}"><span class="lang-hi">सभी 10 प्रोजेक्ट</span><span class="lang-en">All 10 projects</span></a>
                            <a href="{{ url('/#projects') }}"><span class="lang-hi">होम पर प्रोजेक्ट</span><span class="lang-en">Projects on home</span></a>
                            <a href="{{ url('/donate') }}"><span class="lang-hi">दान करें</span><span class="lang-en">Donate</span></a>
                            <a href="{{ url('/donors') }}"><span class="lang-hi">दानकर्ताओं की सूची</span><span class="lang-en">Donor list</span></a>
                        </div>
                    </div>

                    <a class="{{ request()->is('projects') ? 'is-active' : '' }}" href="{{ url('/projects') }}"><span class="lang-hi">प्रोजेक्ट</span><span class="lang-en">Projects</span></a>
                    <a class="{{ request()->is('donors') || request()->is('transparency') ? 'is-active' : '' }}" href="{{ url('/donors') }}"><span class="lang-hi">दानकर्ताओं की सूची</span><span class="lang-en">Donor list</span></a>
                    <a class="{{ request()->is('activities') ? 'is-active' : '' }}" href="{{ url('/activities') }}"><span class="lang-hi">एक्टिविटी</span><span class="lang-en">Activities</span></a>
                    <a class="{{ request()->is('news') ? 'is-active' : '' }}" href="{{ url('/news') }}"><span class="lang-hi">न्यूज़</span><span class="lang-en">News</span></a>
                    <a class="{{ request()->is('contact') ? 'is-active' : '' }}" href="{{ url('/contact') }}"><span class="lang-hi">कॉन्टैक्ट</span><span class="lang-en">Contact</span></a>
                    <a href="{{ url('/#feedback') }}"><span class="lang-hi">फीडबैक</span><span class="lang-en">Feedback</span></a>
                    <a class="{{ request()->is('complaint') ? 'is-active' : '' }}" href="{{ url('/complaint') }}"><span class="lang-hi">शिकायत</span><span class="lang-en">Complaint</span></a>
                    <a class="{{ request()->is('info') ? 'is-active' : '' }}" href="{{ url('/info') }}"><span class="lang-hi">इन्फो</span><span class="lang-en">Info</span></a>
                    <a class="{{ request()->is('donate') ? 'is-active' : '' }}" href="{{ url('/donate') }}"><span class="lang-hi">दान</span><span class="lang-en">Donate</span></a>
                    <a class="{{ request()->is('my-receipts') ? 'is-active' : '' }}" href="{{ url('/my-receipts') }}"><span class="lang-hi">मेरी रसीदें</span><span class="lang-en">My receipts</span></a>
                    <a class="{{ request()->is('see-more') ? 'is-active' : '' }}" href="{{ url('/see-more') }}"><span class="lang-hi">⋮</span><span class="lang-en">More</span></a>
                </nav>
                <div class="nav-cta">
                    @include('partials.lang-switch')
                </div>
            </div>
        </div>
    </div>
    @hasSection('hero')
        @yield('hero')
    @endif
    <main class="page">
        <div class="wrap">
            @yield('content')
        </div>
    </main>
    <footer class="site-footer">
        <div class="wrap foot-grid">
            <div>
                <strong><span class="lang-hi">श्रीराम फुलमाली समाज कल्याण समिति</span><span class="lang-en">Shri Ram Phoolmali Samaj Kalyan Samiti</span></strong>
                <p class="fine"><span class="lang-hi">वार्ड नं. 6, लंगापुरा, आष्टा, जिला सीहोर (म.प्र.) 466116</span><span class="lang-en">Ward No. 6, Langapura, Ashta, Dist. Sehore (M.P.) 466116</span></p>
                <p class="fine"><span class="lang-hi">पंजी.क्र. 01/02/03/35021/19</span><span class="lang-en">Reg. No. 01/02/03/35021/19</span></p>
                <p class="fine foot-contact">
                    <a href="tel:+919111330687"><span class="lang-hi">मोबाइल: 91113 30687</span><span class="lang-en">Mobile: 91113 30687</span></a>
                    ·
                    <a href="mailto:shriramkalyansamiti@gmail.com">shriramkalyansamiti@gmail.com</a>
                </p>
                <p class="fine"><span class="lang-hi">एकता हमारी शक्ति है। सेवा हमारा संकल्प है। समाज का विकास हमारा उद्देश्य है।</span><span class="lang-en">Unity is our strength. Service is our resolve. The community’s progress is our purpose.</span></p>
                <p class="fine"><span class="lang-hi">Running प्रोजेक्ट पर दान खुला है। रसीद क्रमांक 201 से जारी होते हैं।</span><span class="lang-en">Donate is open on Running projects. Receipt numbers start from 201.</span></p>
            </div>
        </div>
    </footer>
    @include('partials.ui-feedback')
    @include('partials.user-boot')
    <script src="{{ asset('js/samaj.js') }}" defer></script>
</body>
</html>
