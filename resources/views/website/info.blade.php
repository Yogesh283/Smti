@extends('layouts.website')

@section('title', 'जानकारी')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">जानकारी</span><span class="lang-en">Info</span></h1>
        <p class="muted"><span class="lang-hi">दान, रसीद और प्रोजेक्ट की छोटी जानकारी।</span><span class="lang-en">Short info on donations, receipts and projects.</span></p>
    </div>
    <div class="trust-grid">
        <article class="trust">
            <h2><span class="lang-hi">दान</span><span class="lang-en">Donate</span></h2>
            <p><span class="lang-hi">बिना रजिस्ट्रेशन Running प्रोजेक्ट पर दान करें।</span><span class="lang-en">Donate to Running projects without registration.</span></p>
            <a class="btn btn-line" href="{{ url('/donate') }}"><span class="lang-hi">दान करें</span><span class="lang-en">Donate</span></a>
        </article>
        <article class="trust">
            <h2><span class="lang-hi">रसीदें</span><span class="lang-en">Receipts</span></h2>
            <p><span class="lang-hi">मोबाइल नंबर से अपनी रसीदें देखें। ऑनलाइन रसीद 201 से शुरू।</span><span class="lang-en">Find receipts by mobile. Online receipts start at 201.</span></p>
            <a class="btn btn-line" href="{{ url('/my-receipts') }}"><span class="lang-hi">मेरी रसीदें</span><span class="lang-en">My receipts</span></a>
        </article>
        <article class="trust">
            <h2><span class="lang-hi">पारदर्शिता</span><span class="lang-en">Transparency</span></h2>
            <p><span class="lang-hi">दानदाताओं की सार्वजनिक सूची।</span><span class="lang-en">Public donor list.</span></p>
            <a class="btn btn-line" href="{{ url('/transparency') }}"><span class="lang-hi">सूची देखें</span><span class="lang-en">View list</span></a>
        </article>
    </div>
@endsection
