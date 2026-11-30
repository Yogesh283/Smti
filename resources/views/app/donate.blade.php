@extends('layouts.mobile')

@section('title', 'दान करें')

@section('screen')
    <header class="app-top">
        <a class="icon-btn" href="{{ url('/app/home') }}" aria-label="Back">←</a>
        <h1><span class="lang-hi">दान</span><span class="lang-en">Donate</span></h1>
    </header>
    <div class="app-block stack">
        <p class="muted"><span class="lang-hi">जो राशि अच्छा लगे वही दें। प्रोजेक्ट चुनकर आगे बढ़ें।</span><span class="lang-en">Give any amount you wish. Choose a project and continue.</span></p>
        @include('partials.projects', ['style' => 'picks'])
        <div class="amounts">
            @foreach (['101', '501', '1100', '2100', '5100'] as $amount)
                <button class="choice {{ $amount === '501' ? 'is-selected' : '' }}" type="button" data-amount="{{ $amount }}">₹ {{ $amount }}</button>
            @endforeach
        </div>
        <label class="field"><span class="lang-hi">अपनी राशि</span><span class="lang-en">Your amount</span>
            <input data-amount-input inputmode="numeric" value="501">
        </label>
        <a class="btn btn-red btn-block" href="{{ url('/app/payment') }}" data-go data-type="donation"><span class="lang-hi">भुगतान पर जाएँ</span><span class="lang-en">Go to payment</span></a>
        <a class="btn btn-blue btn-block" href="{{ auth()->check() ? url('/item-offer') : url('/login').'?next='.urlencode('/item-offer') }}"><span class="lang-hi">वस्तु दान (तेल, घी, सीमेंट…)</span><span class="lang-en">Donate items (oil, ghee, cement…)</span></a>
    </div>
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
