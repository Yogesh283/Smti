@extends('layouts.website')

@section('title', 'दान करें')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">दान करें</span><span class="lang-en">Donate</span></h1>
        <p class="muted"><span class="lang-hi">प्रोजेक्ट और राशि चुनें। लॉगिन के बाद दान डेटाबेस में सेव होगा। अभी लोकल टेस्ट है — असली गेटवे जुड़ने तक रुपया नहीं कटेगा।</span><span class="lang-en">Choose a project and an amount. After login, the donation is saved in the database. Local test only — no real money until a live gateway is connected.</span></p>
    </div>
    <div class="panel stack" style="max-width: 860px;">
        <div>
            <h2><span class="lang-hi">प्रोजेक्ट चुनें</span><span class="lang-en">Choose a project</span></h2>
            @include('partials.projects', ['style' => 'picks'])
        </div>
        <div>
            <h2><span class="lang-hi">राशि चुनें</span><span class="lang-en">Choose an amount</span></h2>
            <div class="amounts">
                @foreach (['101', '501', '1100', '2100', '5100', '11000'] as $amount)
                    <button class="choice {{ $amount === '501' ? 'is-selected' : '' }}" type="button" data-amount="{{ $amount }}">₹ {{ $amount }}</button>
                @endforeach
            </div>
            <label class="field" style="margin-top: 12px;"><span class="lang-hi">अन्य राशि</span><span class="lang-en">Other amount</span>
                <input data-amount-input inputmode="numeric" value="501" data-aria-hi="दान की राशि" data-aria-en="Donation amount">
            </label>
        </div>
        <a class="btn btn-red" href="{{ url('/payment') }}" data-go data-type="donation"><span class="lang-hi">भुगतान के लिए आगे बढ़ें</span><span class="lang-en">Continue to payment</span></a>
    </div>

    <div class="panel stack" style="max-width: 860px; margin-top: 18px;" id="item-offer">
        <h2><span class="lang-hi">वस्तु / सामग्री भी दे सकते हैं</span><span class="lang-en">You can also give items or materials</span></h2>
        <p class="muted"><span class="lang-hi">सीमेंट, गट्टा, अनाज, वस्त्र, मंदिर की घंटी या कोई और सामान — लिस्ट टाइप करके भेजें।</span><span class="lang-en">Cement, gravel, grain, clothes, a temple bell, or any other item — type your list and send it.</span></p>
        <a class="btn btn-blue" href="{{ url('/item-offer') }}"><span class="lang-hi">वस्तु दान की सूची लिखें</span><span class="lang-en">Write an item offering list</span></a>
    </div>
@endsection

