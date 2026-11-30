@extends('layouts.mobile')

@section('title', 'ऐप होम')

@section('screen')
    <header class="app-top">
        <h1><span class="lang-hi">श्रीराम कल्याण</span><span class="lang-en">Shri Ram Kalyan</span></h1>
    </header>
    <section class="dash-card">
        <p class="lead" style="margin:0;"><span class="lang-hi">सेवा और दान</span><span class="lang-en">Service and donate</span></p>
        <p class="muted" style="margin:4px 0 0;"><span class="lang-hi">बिना लॉगिन दान संभव।</span><span class="lang-en">Donate without login.</span></p>
    </section>
    <div class="dash-links" style="margin: 0 16px 16px;">
        <a href="{{ url('/donate') }}"><span class="lang-hi">दान करें</span><span class="lang-en">Donate</span></a>
        <a href="{{ url('/app/projects') }}"><span class="lang-hi">सेवाएँ</span><span class="lang-en">Services</span></a>
        <a href="{{ url('/my-receipts') }}"><span class="lang-hi">मेरी रसीदें</span><span class="lang-en">My receipts</span></a>
        <a href="{{ url('/app/dashboard') }}"><span class="lang-hi">डैशबोर्ड</span><span class="lang-en">Dashboard</span></a>
        <a href="{{ url('/see-more') }}"><span class="lang-hi">⋮ मेन्यू</span><span class="lang-en">⋮ Menu</span></a>
    </div>
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
