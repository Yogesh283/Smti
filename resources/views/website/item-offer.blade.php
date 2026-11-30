@extends('layouts.website')

@section('title', 'वस्तु दान')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">वस्तु / सामग्री दान</span><span class="lang-en">Item / material donation</span></h1>
        <p class="muted"><span class="lang-hi">जो भी वस्तु या सामग्री देना चाहें, स्वयं लिखें। सूची समिति तक पहुँचेगी।</span><span class="lang-en">Write yourself whatever items or materials you wish to give. Your list reaches the samiti.</span></p>
    </div>

    @if (session('item_offer_ok'))
        <p class="panel" style="max-width: 720px; border-color: #b7e4c7; background: #e8f8ee;">
            <span class="lang-hi">आपकी सूची सेव हो गई। धन्यवाद।</span>
            <span class="lang-en">Your list has been saved. Thank you.</span>
            @if (session('whatsapp_status') === 'sent')
                <br><span class="lang-hi">WhatsApp पर सूचना भेज दी गई।</span><span class="lang-en">A WhatsApp notice was sent.</span>
            @elseif (session('whatsapp_link'))
                <br><span class="lang-hi">WhatsApp API अभी बंद है — </span><span class="lang-en">WhatsApp API is off — </span>
                <a href="{{ session('whatsapp_link') }}" target="_blank" rel="noopener"><span class="lang-hi">रसीद WhatsApp पर खोलें</span><span class="lang-en">open receipt on WhatsApp</span></a>
            @endif
        </p>
    @endif

    <form class="panel form stack" method="POST" action="{{ url('/item-offer') }}" style="max-width: 720px;">
        @csrf
        <label class="field">
            <span class="lang-hi">क्या-क्या देना चाहते हैं?</span>
            <span class="lang-en">What would you like to give?</span>
            <textarea name="items_text" rows="6" required maxlength="2000" data-ph-hi="उदाहरण: 10 बोरी सीमेंट, 2 ट्रॉली बजरी, 5 लीटर घी…" data-ph-en="Example: 10 bags cement, 2 trolley gravel, 5 litres ghee…">{{ old('items_text') }}</textarea>
        </label>
        @error('items_text')
            <p class="form-error">
                @if ($message === 'items_long')
                    <span class="lang-hi">लिस्ट थोड़ी छोटी लिखें।</span><span class="lang-en">Please keep the list shorter.</span>
                @else
                    <span class="lang-hi">कम से कम एक वस्तु चुनें या लिखें।</span><span class="lang-en">Select or type at least one item.</span>
                @endif
            </p>
        @enderror

        <label class="field">
            <span class="lang-hi">किस काम के लिए? (वैकल्पिक)</span>
            <span class="lang-en">For which purpose? (optional)</span>
            <input type="text" name="purpose" value="{{ old('purpose') }}" maxlength="120" data-ph-hi="जैसे धर्मशाला, मंदिर, लंगर, विवाह" data-ph-en="e.g. dharamshala, temple, langar, wedding">
        </label>

        <label class="field">
            <span class="lang-hi">मात्रा / नोट (वैकल्पिक)</span>
            <span class="lang-en">Quantity / note (optional)</span>
            <input type="text" name="quantity_note" value="{{ old('quantity_note') }}" maxlength="255" data-ph-hi="जैसे अगले रविवार तक दे सकते हैं" data-ph-en="e.g. can deliver by next Sunday">
        </label>

        <button class="btn btn-blue" type="submit">
            <span class="lang-hi">सूची सबमिट करें</span>
            <span class="lang-en">Submit the list</span>
        </button>
        <p class="fine">
            <span class="lang-hi">यह सूची डेटाबेस में सेव होती है और एडमिन पैनल में दिखती है।</span>
            <span class="lang-en">This list is saved and shown in the admin panel.</span>
        </p>
        <p><a class="btn btn-line" href="{{ url('/donate') }}"><span class="lang-hi">राशि से दान करें</span><span class="lang-en">Donate money</span></a></p>
    </form>

    @if ($offers->isNotEmpty())
        <div class="panel stack" style="max-width: 720px; margin-top: 18px;">
            <h2><span class="lang-hi">आपकी पिछली सूचियाँ</span><span class="lang-en">Your earlier lists</span></h2>
            @foreach ($offers as $offer)
                <article class="trust" style="margin: 0;">
                    <p class="fine">{{ $offer->created_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') }} · {{ $offer->status }}</p>
                    <p style="white-space: pre-wrap; margin-bottom: 0;">{{ $offer->items_text }}</p>
                    @if ($offer->purpose)
                        <p class="fine" style="margin-top: 8px;"><span class="lang-hi">उद्देश्य:</span><span class="lang-en">Purpose:</span> {{ $offer->purpose }}</p>
                    @endif
                    @if ($offer->quantity_note)
                        <p class="fine"><span class="lang-hi">नोट:</span><span class="lang-en">Note:</span> {{ $offer->quantity_note }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
@endsection
