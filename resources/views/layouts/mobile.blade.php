<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.lang-boot')
    <script>if (window.self !== window.top) document.documentElement.classList.add("in-frame");</script>
    @include('partials.device-switch')
    <title>@yield('title', 'समिति ऐप')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/samaj.css') }}">
</head>
<body class="app-body">
    <div class="phone">
        @unless (request()->is('app'))
            <div class="app-menu-bar">
                <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="app-menu" aria-label="Menu">
                    <span class="menu-icon" aria-hidden="true"></span>
                </button>
                <nav id="app-menu" class="app-drawer" data-nav>
                    <a href="{{ url('/app/home') }}"><span class="lang-hi">होम</span><span class="lang-en">Home</span></a>
                    <a href="{{ url('/app/projects') }}"><span class="lang-hi">प्रोजेक्ट</span><span class="lang-en">Projects</span></a>
                    <a @auth data-membership @endauth href="{{ auth()->check() ? url('/app/payment').'?type=membership&amount=100&project=membership&method=upi' : url('/app/membership') }}"><span class="lang-hi">सदस्यता</span><span class="lang-en">Membership</span></a>
                    <a href="{{ url('/app/donate') }}"><span class="lang-hi">दान</span><span class="lang-en">Donate</span></a>
                    <a href="{{ url('/app/dashboard') }}"><span class="lang-hi">प्रोफाइल</span><span class="lang-en">Profile</span></a>
                    @auth
                        <a href="{{ url('/profile') }}"><span class="lang-hi">केवाईसी प्रोफाइल</span><span class="lang-en">KYC profile</span></a>
                    @endauth
                    @guest
                        <a href="{{ url('/login') }}"><span class="lang-hi">लॉगिन</span><span class="lang-en">Login</span></a>
                        <a href="{{ url('/register') }}"><span class="lang-hi">रजिस्टर</span><span class="lang-en">Register</span></a>
                    @else
                        <form method="POST" action="{{ url('/logout') }}">
                            @csrf
                            <button type="submit"><span class="lang-hi">लॉगआउट</span><span class="lang-en">Logout</span></button>
                        </form>
                    @endguest
                </nav>
            </div>
        @endunless
        @if (request()->is('app/home'))
            <div class="lang-bar">@include('partials.lang-switch')</div>
        @endif
        <div class="screen">
            @yield('screen')
        </div>
        @hasSection('bottom')
            @yield('bottom')
        @endif
    </div>
    @include('partials.ui-feedback')
    @include('partials.user-boot')
    <script src="{{ asset('js/samaj.js') }}" defer></script>
</body>
</html>
