@extends('layouts.mobile')

@section('title', 'श्रीराम फुलमाली समाज कल्याण समिति')

@section('screen')
    <div class="launch">
        <article class="splash-card">
            <div class="splash-logo">
                @include('partials.logo')
            </div>
            <h1 class="splash-title">
                <span class="lang-hi">श्रीराम फुलमाली<br>समाज कल्याण समिति</span>
                <span class="lang-en">Shri Ram Phoolmali<br>Samaj Kalyan Samiti</span>
                <span class="splash-band"><span class="lang-hi">सेवा समिति</span><span class="lang-en">Seva Samiti</span></span>
            </h1>
            <p class="splash-tag">
                <span class="lang-hi">शिक्षा | एकता | सेवा | स्वाभिमान | समृद्ध समाज</span>
                <span class="lang-en">Education | Unity | Service | Dignity | Prosperity</span>
            </p>
            <div class="splash-people">
                <img src="{{ asset('images/splash-people.jpg') }}" alt="">
            </div>
        </article>
        <a class="btn btn-blue btn-block splash-next" href="{{ url('/app/home') }}"><span class="lang-hi">आगे बढ़ें</span><span class="lang-en">Continue</span></a>
    </div>
@endsection
