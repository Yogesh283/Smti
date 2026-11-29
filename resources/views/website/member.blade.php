@extends('layouts.website')

@php
    $user = auth()->user();
    $profile = $user?->memberProfile;
    if ($profile) {
        $profile->loadMissing('rank');
    }
    $ready = $profile && $profile->hasPhoto() && filled($profile->member_code);
    $issuedAt = $profile?->kyc_verified_at ?: $profile?->updated_at ?: now();
@endphp

@section('title', 'सदस्य पहचान पत्र')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">सदस्य पहचान पत्र</span><span class="lang-en">Member identity card</span></h1>
        <p class="muted"><span class="lang-hi">सिंपल आईडी कार्ड — फोटो, नाम और सदस्य कोड। कभी भी डाउनलोड कर सकते हो।</span><span class="lang-en">Simple ID card — photo, name and member code. Download anytime.</span></p>
    </div>
    <div data-member-root
        @if ($ready)
            data-server-card="1"
            data-name="{{ $user->name }}"
            data-mobile="{{ $user->mobile }}"
            data-code="{{ $profile->member_code }}"
            data-rank-hi="{{ $profile->rankLabelHi() }}"
            data-rank-en="{{ $profile->rankLabelEn() }}"
            data-date="{{ $issuedAt->timezone('Asia/Kolkata')->toIso8601String() }}"
            data-photo="{{ url('/profile/photo') }}"
            data-amount="100"
        @endif
    >
        <p class="panel" data-member-empty @if ($ready) hidden @endif>
            <span class="lang-hi">पहले प्रोफाइल में फोटो सेव करें, फिर “आईडी जनरेट + WhatsApp” दबाएँ।</span>
            <span class="lang-en">First save a photo in profile, then tap “Generate ID + WhatsApp”.</span>
            <a href="{{ url('/profile') }}"><span class="lang-hi">प्रोफाइल खोलें</span><span class="lang-en">Open profile</span></a>
        </p>
        <div class="member-sheet" data-member-ready @unless ($ready) hidden @endunless>
            <article class="simple-id-card">
                <div class="simple-id-band">
                    <p class="simple-id-org"><span class="lang-hi">श्रीराम फुलमाली समाज कल्याण समिति</span><span class="lang-en">Shri Ram Phoolmali Samaj Kalyan Samiti</span></p>
                    <p class="simple-id-sub"><span class="lang-hi">सदस्य पहचान पत्र</span><span class="lang-en">Member identity card</span></p>
                </div>
                <div class="simple-id-body">
                    <img class="simple-id-photo" data-card-photo alt="">
                    <div class="simple-id-copy">
                        <p class="simple-id-name" data-card-name></p>
                        <p class="simple-id-rank"><span class="lang-hi" data-card-rank-hi></span><span class="lang-en" data-card-rank-en></span></p>
                        <p><span class="lang-hi">सदस्य कोड</span><span class="lang-en">Member code</span>: <strong data-card-id></strong></p>
                        <p><span class="lang-hi">मोबाइल</span><span class="lang-en">Mobile</span>: <strong data-card-mobile-plain></strong></p>
                        <p><span class="lang-hi">दिनांक</span><span class="lang-en">Date</span>: <strong data-card-date></strong></p>
                        <p class="muted"><span class="lang-hi">सदस्यता सहयोग ₹100</span><span class="lang-en">Membership support ₹100</span></p>
                    </div>
                </div>
            </article>

            <article class="receipt-card" id="download" data-member-receipt>
                <h2><span class="lang-hi">डाउनलोड</span><span class="lang-en">Download</span></h2>
                <div class="receipt-list" hidden>
                    <div><span class="lang-hi">नाम</span><span class="lang-en">Name</span><strong data-m="name"></strong></div>
                    <div><span class="lang-hi">सदस्य कोड</span><span class="lang-en">Member code</span><strong data-m="member"></strong></div>
                    <div><span class="lang-hi">मोबाइल</span><span class="lang-en">Mobile</span><strong data-m="mobile"></strong></div>
                    <div><span class="lang-hi">राशि</span><span class="lang-en">Amount</span><strong data-m="amount"></strong></div>
                    <div><span class="lang-hi">तारीख</span><span class="lang-en">Date</span><strong data-m="date"></strong></div>
                    <div><span class="lang-hi">रसीद नंबर</span><span class="lang-en">Receipt number</span><strong data-m="receipt"></strong></div>
                </div>
                <div class="receipt-actions no-print">
                    <button class="btn btn-blue" type="button" data-download-card><span class="lang-hi">आईडी कार्ड डाउनलोड</span><span class="lang-en">Download ID card</span></button>
                    <form method="POST" action="{{ url('/profile/id-card/whatsapp') }}">
                        @csrf
                        <button class="btn btn-line" type="submit"><span class="lang-hi">WhatsApp भेजें</span><span class="lang-en">Send on WhatsApp</span></button>
                    </form>
                </div>
            </article>
        </div>
    </div>
@endsection
