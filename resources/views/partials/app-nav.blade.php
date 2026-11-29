<nav class="app-nav" aria-label="ऐप मेनू">
    <a class="{{ request()->is('app/home') ? 'is-active' : '' }}" href="{{ url('/app/home') }}">
        <span aria-hidden="true">⌂</span><span class="lang-hi">होम</span><span class="lang-en">Home</span>
    </a>
    <a class="{{ request()->is('app/projects') ? 'is-active' : '' }}" href="{{ url('/app/projects') }}">
        <span aria-hidden="true">▣</span><span class="lang-hi">प्रोजेक्ट</span><span class="lang-en">Projects</span>
    </a>
    <a class="{{ request()->is('app/membership') ? 'is-active' : '' }}" @auth data-membership @endauth href="{{ auth()->check() ? url('/app/payment').'?type=membership&amount=100&project=membership&method=upi' : url('/app/membership') }}">
        <span aria-hidden="true">✿</span><span class="lang-hi">सदस्य</span><span class="lang-en">Member</span>
    </a>
    <a class="{{ request()->is('app/donate') || request()->is('app/purpose') || request()->is('app/payment') ? 'is-active' : '' }}" href="{{ url('/app/donate') }}">
        <span aria-hidden="true">♥</span><span class="lang-hi">दान</span><span class="lang-en">Donate</span>
    </a>
    <a class="{{ request()->is('app/dashboard') ? 'is-active' : '' }}" href="{{ url('/app/dashboard') }}">
        <span aria-hidden="true">☺</span><span class="lang-hi">प्रोफाइल</span><span class="lang-en">Profile</span>
    </a>
</nav>
