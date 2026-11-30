@extends('layouts.mobile')

@section('title', 'मेरा डैशबोर्ड')

@section('screen')
    <header class="app-top">
        <a class="icon-btn" href="{{ url('/app/home') }}" aria-label="Back">←</a>
        <h1><span class="lang-hi">यूजर डैशबोर्ड</span><span class="lang-en">User dashboard</span></h1>
    </header>
    <section class="dash-card">
        <p class="lead" style="margin:0;"><span class="lang-hi">नमस्कार</span><span class="lang-en">Welcome</span></p>
        <p class="muted" style="margin:4px 0 0;"><span class="lang-hi">बिना सदस्यता दान करें और रसीद देखें।</span><span class="lang-en">Donate without membership and view receipts.</span></p>
    </section>
    <div class="dash-links" style="margin: 0 16px 16px;">
        <a href="{{ url('/donate') }}"><span class="lang-hi">दान करें</span><span class="lang-en">Donate</span></a>
        <a href="{{ url('/app/projects') }}"><span class="lang-hi">सेवाएँ / प्रोजेक्ट</span><span class="lang-en">Services / Projects</span></a>
        <a href="{{ url('/my-receipts') }}"><span class="lang-hi">मेरी रसीदें</span><span class="lang-en">My receipts</span></a>
        <a href="{{ url('/transparency') }}"><span class="lang-hi">पारदर्शिता</span><span class="lang-en">Transparency</span></a>
        <a href="{{ url('/news') }}"><span class="lang-hi">समाचार</span><span class="lang-en">News</span></a>
        <a href="{{ url('/about') }}"><span class="lang-hi">हमारे बारे में</span><span class="lang-en">About</span></a>
        <a href="{{ url('/see-more') }}"><span class="lang-hi">⋮ मेन्यू</span><span class="lang-en">⋮ Menu</span></a>
    </div>
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
