@extends('layouts.mobile')

@section('title', 'मेरा डैशबोर्ड')

@section('screen')
    <header class="app-top">
        <a class="icon-btn" href="{{ url('/app/home') }}" aria-label="Back">←</a>
        <h1><span class="lang-hi">यूजर डैशबोर्ड</span><span class="lang-en">User dashboard</span></h1>
    </header>
    <section class="dash-card">
        <p class="lead" style="margin:0;"><span class="lang-hi">नमूना सदस्य</span><span class="lang-en">Sample member</span></p>
        <p class="muted" style="margin:4px 0 0;"><span class="lang-hi">सदस्य नंबर SM30225001</span><span class="lang-en">Member number SM30225001</span></p>
        <p class="price" style="font-size: 28px;">₹100</p>
        <p><span class="lang-hi">मेरी सदस्यता · एक बार की राशि की दिखावट</span><span class="lang-en">My membership · a preview of the one-time amount</span></p>
    </section>
    <div class="dash-links" style="margin: 0 16px 16px;">
        <a href="{{ url('/app/membership') }}"><span class="lang-hi">मेरी सदस्यता</span><span class="lang-en">My membership</span></a>
        <a href="{{ url('/app/receipt') }}?type=membership&amount=100&project=membership"><span class="lang-hi">मेरी रसीद</span><span class="lang-en">My receipt</span></a>
        <a href="{{ url('/app/projects') }}"><span class="lang-hi">9 प्रोजेक्ट</span><span class="lang-en">9 projects</span></a>
        <a href="{{ url('/app/donate') }}"><span class="lang-hi">दान करें</span><span class="lang-en">Donate</span></a>
        <a href="{{ url('/app/projects') }}"><span class="lang-hi">गतिविधियाँ</span><span class="lang-en">Activities</span></a>
        <a href="{{ url('/app/home') }}"><span class="lang-hi">ऐप होम</span><span class="lang-en">App home</span></a>
    </div>
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
