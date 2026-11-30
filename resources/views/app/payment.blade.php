@extends('layouts.mobile')

@section('title', 'भुगतान')

@section('screen')
    <header class="app-top">
        <a class="icon-btn" href="{{ url('/app/donate') }}" aria-label="Back">←</a>
        <h1><span class="lang-hi">भुगतान विकल्प</span><span class="lang-en">Payment options</span></h1>
    </header>
    <div class="app-block stack">
        <p class="summary" data-pay-summary></p>
        <div class="methods">
            <button class="pay-method is-selected" type="button" data-method="upi">UPI<small><span class="lang-hi">QR / UPI ऐप</span><span class="lang-en">QR / UPI app</span></small></button>
            <button class="pay-method" type="button" data-method="card"><span class="lang-hi">डेबिट / क्रेडिट कार्ड</span><span class="lang-en">Debit / credit card</span></button>
            <button class="pay-method" type="button" data-method="netbanking"><span class="lang-hi">नेट बैंकिंग</span><span class="lang-en">Net banking</span></button>
            <button class="pay-method" type="button" data-method="wallet"><span class="lang-hi">वॉलेट</span><span class="lang-en">Wallet</span></button>
        </div>
        <label class="field"><span class="lang-hi">राशि</span><span class="lang-en">Amount</span>
            <input data-amount-input inputmode="numeric" value="{{ request('amount') ?: '501' }}">
        </label>
        <a class="btn btn-green btn-block" href="{{ url('/payment') }}" data-go data-type="donation">
            <span class="lang-hi">UPI भुगतान पर जाएँ</span><span class="lang-en">Go to UPI payment</span>
        </a>
        <p class="muted"><span class="lang-hi">जो राशि चाहें वही दें। सत्यापित भुगतान पर रसीद मिलेगी।</span><span class="lang-en">Give any amount you wish. Receipt after verified payment.</span></p>
    </div>
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
