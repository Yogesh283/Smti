@extends('layouts.mobile')

@section('title', 'मेरा डैशबोर्ड')

@section('screen')
    <header class="app-top">
        <a class="icon-btn" href="{{ url('/app/home') }}" aria-label="Back">←</a>
        <h1><span class="lang-hi">यूजर डैशबोर्ड</span><span class="lang-en">User dashboard</span></h1>
    </header>
    <section class="dash-card">
        <p class="lead" style="margin:0;"><span class="lang-hi">नमस्कार</span><span class="lang-en">Welcome</span></p>
        <p class="muted" style="margin:4px 0 0;"><span class="lang-hi">यहाँ से दान और रसीद देख सकते हैं।</span><span class="lang-en">Donate and view receipts from here.</span></p>
    </section>
    <div class="dash-links" style="margin: 0 16px 16px;">
        <a href="{{ url('/app/donate') }}"><span class="lang-hi">दान करें</span><span class="lang-en">Donate</span></a>
        <a href="{{ auth()->check() ? url('/item-offer') : url('/login').'?next='.urlencode('/item-offer') }}"><span class="lang-hi">वस्तु दान</span><span class="lang-en">Item donate</span></a>
        <a href="{{ url('/transactions') }}"><span class="lang-hi">मेरी ट्रांजैक्शन / रसीद</span><span class="lang-en">My transactions / receipts</span></a>
        <a href="{{ url('/app/projects') }}"><span class="lang-hi">प्रोजेक्ट</span><span class="lang-en">Projects</span></a>
        <a href="{{ url('/profile') }}"><span class="lang-hi">प्रोफाइल</span><span class="lang-en">Profile</span></a>
        <a href="{{ url('/app/home') }}"><span class="lang-hi">ऐप होम</span><span class="lang-en">App home</span></a>
    </div>
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
