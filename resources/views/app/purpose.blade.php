@extends('layouts.mobile')

@section('title', 'राशि चुनें')

@section('screen')
    <header class="app-top">
        <a class="icon-btn" href="{{ url('/app/donate') }}" aria-label="Back">←</a>
        <h1><span class="lang-hi">राशि चुनें</span><span class="lang-en">Choose an amount</span></h1>
    </header>
    <div class="app-block stack">
        <p class="summary" data-pay-summary></p>
        <div class="amounts">
            @foreach (['101', '501', '1100', '2100', '5100', '11000'] as $amount)
                <button class="choice {{ $amount === '501' ? 'is-selected' : '' }}" type="button" data-amount="{{ $amount }}">₹ {{ $amount }}</button>
            @endforeach
        </div>
        <label class="field"><span class="lang-hi">अन्य राशि</span><span class="lang-en">Other amount</span>
            <input data-amount-input inputmode="numeric" value="501">
        </label>
        <a class="btn btn-red btn-block" href="{{ url('/app/payment') }}" data-go data-type="donation"><span class="lang-hi">भुगतान पर जाएँ</span><span class="lang-en">Go to payment</span></a>
    </div>
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
