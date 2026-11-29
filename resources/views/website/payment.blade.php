@extends('layouts.website')

@section('title', 'भुगतान')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">UPI से जमा करें</span><span class="lang-en">Deposit via UPI</span></h1>
        <p class="muted"><span class="lang-hi">QR स्कैन करके भुगतान करें, फिर UTR नंबर डालें। एडमिन मैच करके अप्रूव करेगा — उसके बाद ट्रांजैक्शन दिखेगी।</span><span class="lang-en">Scan the QR, pay, then enter the UTR. Admin will match and approve — then the transaction will show as paid.</span></p>
    </div>
    <div class="panel stack deposit-panel" style="max-width: 720px;">
        <p class="summary" data-pay-summary></p>

        <div class="deposit-qr-box">
            <img class="deposit-qr" src="{{ $deposit->qrUrl() }}" alt="UPI QR">
            <div class="deposit-qr-meta">
                @if ($deposit->account_name)
                    <p><strong>{{ $deposit->account_name }}</strong></p>
                @endif
                @if ($deposit->upi_id)
                    <p><span class="lang-hi">UPI ID:</span><span class="lang-en">UPI ID:</span> <code>{{ $deposit->upi_id }}</code></p>
                @endif
                @if ($deposit->note)
                    <p class="muted">{{ $deposit->note }}</p>
                @endif
                <p class="muted"><span class="lang-hi">QR एडमिन पैनल से कभी भी बदला जा सकता है।</span><span class="lang-en">QR can be changed anytime from the admin panel.</span></p>
            </div>
        </div>

        <div class="methods">
            <button class="pay-method is-selected" type="button" data-method="upi">UPI<small><span class="lang-hi">QR स्कैन / UPI ऐप</span><span class="lang-en">QR scan / UPI app</span></small></button>
        </div>

        <label class="field" @if (request('type') === 'membership') hidden @endif><span class="lang-hi">राशि</span><span class="lang-en">Amount</span>
            <input data-amount-input inputmode="numeric" value="{{ request('type') === 'membership' ? '100' : (request('amount') ?: '501') }}" @if (request('type') === 'membership') readonly @endif>
        </label>

        <label class="field">
            <span class="lang-hi">UTR / Transaction ID</span><span class="lang-en">UTR / Transaction ID</span>
            <input data-utr-input name="utr" required minlength="8" maxlength="64" autocomplete="off" data-ph-hi="भुगतान के बाद UTR लिखें" data-ph-en="Enter UTR after payment" placeholder="e.g. 123456789012">
            <small class="muted"><span class="lang-hi">UPI ऐप की सक्सेस स्क्रीन पर UTR दिखता है।</span><span class="lang-en">UTR appears on the UPI success screen.</span></small>
        </label>

        <p class="form-error" data-utr-error hidden></p>

        <a class="btn btn-green btn-block" href="#" data-go data-pay-confirm>
            @if (request('type') === 'membership')
                <span class="lang-hi">UTR जमा करें (₹100)</span><span class="lang-en">Submit UTR (₹100)</span>
            @else
                <span class="lang-hi">UTR जमा करें — अप्रूवल के लिए</span><span class="lang-en">Submit UTR for approval</span>
            @endif
        </a>
        <a class="btn btn-line btn-block" href="{{ url('/transactions') }}"><span class="lang-hi">मेरी ट्रांजैक्शन देखें</span><span class="lang-en">My transactions</span></a>
    </div>
@endsection
