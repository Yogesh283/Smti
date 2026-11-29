@extends('layouts.mobile')

@section('title', 'रसीद')

@section('screen')
    <article class="app-block" data-receipt>
        <div class="tick" aria-hidden="true">✓</div>
        <h1>
            <span class="lang-hi" data-r-heading-hi>धन्यवाद</span>
            <span class="lang-en" data-r-heading-en>Thank you</span>
        </h1>
        <p>
            <span class="lang-hi" data-r-note-hi>यह रसीद केवल स्क्रीन पर है। रुपया अभी कहीं जमा नहीं हुआ।</span>
            <span class="lang-en" data-r-note-en>This receipt is only on the screen. No money has been received.</span>
        </p>
        <div class="receipt-list">
            <div><span class="lang-hi">राशि</span><span class="lang-en">Amount</span><strong data-r="amount">₹ 501</strong></div>
            <div><span class="lang-hi">उद्देश्य</span><span class="lang-en">Purpose</span><strong data-r="project"></strong></div>
            <div><span class="lang-hi">तरीका</span><span class="lang-en">Method</span><strong data-r="method">UPI</strong></div>
            <div><span class="lang-hi">तारीख</span><span class="lang-en">Date</span><strong data-r="date">—</strong></div>
            <div><span class="lang-hi">रसीद</span><span class="lang-en">Receipt</span><strong data-r="receipt">—</strong></div>
            <div><span class="lang-hi">सदस्य नंबर</span><span class="lang-en">Member number</span><strong data-r="member">SM30225001</strong></div>
        </div>
        <div class="stack no-print">
            <button class="btn btn-blue" type="button" data-print><span class="lang-hi">रसीद प्रिंट / PDF</span><span class="lang-en">Print receipt / PDF</span></button>
            <a class="btn btn-line" href="{{ url('/app/home') }}"><span class="lang-hi">होम पर जाएँ</span><span class="lang-en">Go to home</span></a>
        </div>
    </article>
@endsection
