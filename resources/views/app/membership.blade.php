@extends('layouts.mobile')

@section('title', 'सदस्यता')

@section('screen')
    <header class="app-top">
        <a class="icon-btn" href="{{ url('/app/home') }}" aria-label="Back">←</a>
        <h1><span class="lang-hi">सदस्यता अभियान</span><span class="lang-en">Membership drive</span></h1>
    </header>
    <section class="member-banner">
        <p style="margin:0;"><span class="lang-hi">केवल</span><span class="lang-en">Only</span></p>
        <p class="price">₹100</p>
        <p><span class="lang-hi">में सदस्य बनें। एक बार की सदस्यता राशि।</span><span class="lang-en">to become a member. A one-time membership amount.</span></p>
    </section>
    <div class="app-block">
        <ul class="check">
            <li><span class="lang-hi">सभी 9 प्रोजेक्ट से जुड़ाव</span><span class="lang-en">A link to all 9 projects</span></li>
            <li><span class="lang-hi">समाज के काम में भागीदारी</span><span class="lang-en">A part in the community’s work</span></li>
            <li><span class="lang-hi">रसीद पर नमूना सदस्य नंबर</span><span class="lang-en">A sample member number on the receipt</span></li>
            <li><span class="lang-hi">दान इससे अलग, इच्छानुसार</span><span class="lang-en">A donation is separate, as you wish</span></li>
        </ul>
        <a class="btn btn-green btn-block" data-membership href="{{ auth()->check() ? url('/app/payment').'?type=membership&amount=100&project=membership&method=upi' : url('/login').'?next='.urlencode('/app/payment?type=membership&amount=100&project=membership&method=upi') }}"><span class="lang-hi">₹100 जमा करें</span><span class="lang-en">Deposit ₹100</span></a>
    </div>
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
