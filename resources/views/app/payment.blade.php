@extends('layouts.mobile')

@section('title', 'भुगतान')

@section('screen')
    <header class="app-top">
        <a class="icon-btn" href="{{ url('/app/purpose') }}" aria-label="Back">←</a>
        <h1><span class="lang-hi">भुगतान विकल्प</span><span class="lang-en">Payment options</span></h1>
    </header>
    <div class="app-block stack">
        <p class="summary" data-pay-summary></p>
        <div class="methods">
            <button class="pay-method is-selected" type="button" data-method="upi">UPI<small><span class="lang-hi">दिखावट मात्र</span><span class="lang-en">Appearance only</span></small></button>
            <button class="pay-method" type="button" data-method="card"><span class="lang-hi">डेबिट / क्रेडिट कार्ड</span><span class="lang-en">Debit / credit card</span></button>
            <button class="pay-method" type="button" data-method="netbanking"><span class="lang-hi">नेट बैंकिंग</span><span class="lang-en">Net banking</span></button>
            <button class="pay-method" type="button" data-method="wallet"><span class="lang-hi">वॉलेट</span><span class="lang-en">Wallet</span></button>
        </div>
        <label class="field" data-member-photo @unless (request('type') === 'membership') hidden @endunless>
            <span class="lang-hi">सदस्य फोटो</span><span class="lang-en">Member photo</span>
            <input type="file" accept="image/*" data-photo>
            <img class="photo-preview" data-photo-preview alt="" hidden>
            <p class="form-error" data-photo-error hidden><span class="lang-hi">जमा करने से पहले अपनी फोटो चुनें।</span><span class="lang-en">Choose your photo before depositing.</span></p>
        </label>
        <a class="btn btn-green btn-block" href="{{ url('/app/receipt') }}" data-go>
            @if (request('type') === 'membership')
                <span class="lang-hi">₹100 जमा करें</span><span class="lang-en">Deposit ₹100</span>
            @else
                <span class="lang-hi">भुगतान करें</span><span class="lang-en">Pay</span>
            @endif
        </a>
        <p class="muted"><span class="lang-hi">राशि अभी नहीं कटेगी। अगली स्क्रीन रसीद है।</span><span class="lang-en">No amount will be charged. The next screen is the receipt.</span></p>
    </div>
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
