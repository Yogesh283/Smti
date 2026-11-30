@extends('layouts.website')

@section('title', 'दान करें')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">दान / Donate</span><span class="lang-en">Donate</span></h1>
        <p class="muted"><span class="lang-hi">आप अपनी इच्छा के अनुसार कोई भी राशि दान कर सकते हैं। सफल भुगतान के बाद रसीद मिलेगी। नीचे वस्तु दान भी दे सकते हैं।</span><span class="lang-en">Donate any amount you wish. After a successful payment you get a receipt. You can also offer items below.</span></p>
    </div>

    <div class="panel stack" style="max-width: 860px;" id="money-donate">
        <div>
            <h2><span class="lang-hi">1) राशि से दान</span><span class="lang-en">1) Donate money</span></h2>
            <p class="muted"><span class="lang-hi">प्रोजेक्ट चुनें, राशि लिखें या सुझाई गई राशि चुनें — जो अच्छा लगे उतना दें।</span><span class="lang-en">Choose a project, pick a suggested amount or type your own.</span></p>
        </div>
        <div>
            <h3><span class="lang-hi">प्रोजेक्ट चुनें</span><span class="lang-en">Choose a project</span></h3>
            @include('partials.projects', ['style' => 'picks'])
        </div>
        <div>
            <h3><span class="lang-hi">राशि चुनें / लिखें</span><span class="lang-en">Choose / enter amount</span></h3>
            <div class="amounts">
                @foreach (['101', '501', '1100', '2100', '5100', '11000'] as $amount)
                    <button class="choice {{ $amount === '501' ? 'is-selected' : '' }}" type="button" data-amount="{{ $amount }}">₹ {{ $amount }}</button>
                @endforeach
            </div>
            <label class="field" style="margin-top: 12px;"><span class="lang-hi">अपनी राशि (₹)</span><span class="lang-en">Your amount (₹)</span>
                <input data-amount-input inputmode="numeric" value="501" data-aria-hi="दान की राशि" data-aria-en="Donation amount">
            </label>
        </div>
        <a class="btn btn-red" href="{{ url('/payment') }}" data-go data-type="donation"><span class="lang-hi">भुगतान के लिए आगे बढ़ें</span><span class="lang-en">Continue to payment</span></a>
        <p class="fine"><span class="lang-hi">भुगतान सत्यापित होने के बाद आपकी रसीद तैयार होगी।</span><span class="lang-en">Your receipt is generated after payment is verified.</span></p>
    </div>

    <div class="panel stack" style="max-width: 860px; margin-top: 18px;" id="item-donate">
        <h2><span class="lang-hi">2) वस्तु / सामग्री दान</span><span class="lang-en">2) Donate items / materials</span></h2>
        <p class="muted"><span class="lang-hi">जो भी वस्तु या सामग्री देना चाहें, नीचे स्वयं लिखें। सूची समिति तक पहुँच जाएगी।</span><span class="lang-en">Write yourself whatever items or materials you wish to give. Your list reaches the samiti.</span></p>

        @if (session('item_offer_ok'))
            <p class="panel form-ok" style="margin: 0;">
                <span class="lang-hi">आपकी वस्तु-दान सूची सेव हो गई। धन्यवाद।</span>
                <span class="lang-en">Your item-donation list was saved. Thank you.</span>
            </p>
        @endif

        <form class="form stack" method="POST" action="{{ url('/item-offer') }}">
            @csrf
            <input type="hidden" name="redirect_to" value="{{ url('/donate#item-donate') }}">

            <label class="field">
                <span class="lang-hi">क्या-क्या देना चाहते हैं?</span>
                <span class="lang-en">What would you like to give?</span>
                <textarea name="items_text" rows="5" required maxlength="2000" data-ph-hi="उदाहरण: 5 लीटर घी, 10 बोरी सीमेंट, 2 ट्रॉली बजरी, कपड़े…" data-ph-en="Example: 5 litres ghee, 10 bags cement, 2 trolley gravel, clothes…">{{ old('items_text') }}</textarea>
            </label>
            @error('items_text')
                <p class="form-error">
                    <span class="lang-hi">कम से कम एक वस्तु चुनें या लिखें।</span>
                    <span class="lang-en">Select or type at least one item.</span>
                </p>
            @enderror

            <label class="field">
                <span class="lang-hi">किस काम के लिए? (वैकल्पिक)</span>
                <span class="lang-en">For which purpose? (optional)</span>
                <input type="text" name="purpose" value="{{ old('purpose') }}" maxlength="120" data-ph-hi="जैसे धर्मशाला, मंदिर, लंगर" data-ph-en="e.g. dharamshala, temple, langar">
            </label>

            <label class="field">
                <span class="lang-hi">नोट (वैकल्पिक)</span>
                <span class="lang-en">Note (optional)</span>
                <input type="text" name="quantity_note" value="{{ old('quantity_note') }}" maxlength="255" data-ph-hi="डिलीवरी / पिकअप का समय" data-ph-en="Delivery / pickup timing">
            </label>

            <button class="btn btn-blue" type="submit">
                <span class="lang-hi">वस्तु दान सबमिट करें</span>
                <span class="lang-en">Submit item donation</span>
            </button>
            <p class="fine"><span class="lang-hi">यह सूची एडमिन पैनल में दिखेगी। संपर्क बाद में होगा।</span><span class="lang-en">This list appears in the admin panel. Contact follows later.</span></p>
        </form>
    </div>
@endsection
