@extends('layouts.website')

@section('title', 'जानकारी')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">जानकारी (Info)</span><span class="lang-en">Info</span></h1>
        <p class="muted"><span class="lang-hi">सदस्यता, दान, वस्तु दान और पहचान पत्र की छोटी जानकारी।</span><span class="lang-en">Short info on membership, donations, item offerings and the identity card.</span></p>
    </div>
    <div class="trust-grid">
        <article class="trust">
            <h2><span class="lang-hi">सदस्यता</span><span class="lang-en">Membership</span></h2>
            <p><span class="lang-hi">प्रस्तावित एक बार का शुल्क ₹100। दान से अलग।</span><span class="lang-en">Proposed one-time fee ₹100. Separate from a donation.</span></p>
            <a class="btn btn-line" href="{{ url('/membership') }}"><span class="lang-hi">सदस्यता पेज</span><span class="lang-en">Membership page</span></a>
        </article>
        <article class="trust">
            <h2><span class="lang-hi">पैसे का दान</span><span class="lang-en">Money donation</span></h2>
            <p><span class="lang-hi">लॉगिन के बाद प्रोजेक्ट चुनकर दान दर्ज करें। अभी लोकल टेस्ट मोड है।</span><span class="lang-en">After login, choose a project and record a donation. Local test mode for now.</span></p>
            <a class="btn btn-line" href="{{ auth()->check() ? url('/donate') : url('/login').'?next='.urlencode('/donate') }}"><span class="lang-hi">दान करें</span><span class="lang-en">Donate</span></a>
        </article>
        <article class="trust">
            <h2><span class="lang-hi">वस्तु दान</span><span class="lang-en">Item offering</span></h2>
            <p><span class="lang-hi">सीमेंट, अनाज, वस्त्र या अन्य सामान की सूची लिखकर भेजें।</span><span class="lang-en">Send a typed list of cement, grain, clothes or other items.</span></p>
            <a class="btn btn-line" href="{{ auth()->check() ? url('/item-offer') : url('/login').'?next='.urlencode('/item-offer') }}"><span class="lang-hi">वस्तु दान</span><span class="lang-en">Item offer</span></a>
        </article>
        <article class="trust">
            <h2><span class="lang-hi">आईडी कार्ड</span><span class="lang-en">ID card</span></h2>
            <p><span class="lang-hi">प्रोफाइल में फोटो कैप्चर और केवाईसी के बाद सदस्य कार्ड तैयार होता है।</span><span class="lang-en">After photo capture and KYC in profile, the member card is ready.</span></p>
            <a class="btn btn-line" href="{{ auth()->check() ? url('/profile') : url('/login').'?next='.urlencode('/profile') }}"><span class="lang-hi">प्रोफाइल</span><span class="lang-en">Profile</span></a>
        </article>
    </div>
@endsection
