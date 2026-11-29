@extends('layouts.website')

@section('title', 'सदस्यता')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">सदस्यता अभियान</span><span class="lang-en">Membership drive</span></h1>
        <p class="muted"><span class="lang-hi">एक बार ₹100। यही राशि सदस्य को सभी 9 प्रोजेक्ट से जोड़ती है।</span><span class="lang-en">Once, ₹100. This amount connects a member with all 9 projects.</span></p>
    </div>
    <section class="panel" style="max-width: 720px;">
        <p class="price">₹100</p>
        <ul class="check">
            <li><span class="lang-hi">एक सदस्यता – सभी 9 प्रोजेक्ट से जुड़ाव</span><span class="lang-en">One membership — a link to all 9 projects</span></li>
            <li><span class="lang-hi">समाज के हर बड़े काम की जानकारी</span><span class="lang-en">News of every major community work</span></li>
            <li><span class="lang-hi">रसीद पर सदस्यता नंबर</span><span class="lang-en">A membership number on the receipt</span></li>
            <li><span class="lang-hi">दान अलग से, अपनी क्षमता के अनुसार</span><span class="lang-en">A donation is separate, according to one’s capacity</span></li>
        </ul>
        <a class="btn btn-green" data-membership href="{{ auth()->check() ? url('/payment').'?type=membership&amount=100&project=membership&method=upi' : url('/login').'?next='.urlencode('/payment?type=membership&amount=100&project=membership&method=upi') }}"><span class="lang-hi">₹100 जमा करें</span><span class="lang-en">Deposit ₹100</span></a>
    </section>
@endsection
