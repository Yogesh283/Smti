@extends('layouts.website')

@section('title', 'और देखें')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">और देखें</span><span class="lang-en">See more</span></h1>
        <p class="muted"><span class="lang-hi">और पेज और सेवाएँ यहाँ से खोलें।</span><span class="lang-en">Open more pages and services from here.</span></p>
    </div>
    <div class="trust-grid">
        <article class="trust"><h2><span class="lang-hi">9 प्रोजेक्ट</span><span class="lang-en">9 projects</span></h2><p><a class="btn btn-blue" href="{{ url('/projects') }}"><span class="lang-hi">खोलें</span><span class="lang-en">Open</span></a></p></article>
        <article class="trust"><h2><span class="lang-hi">दान</span><span class="lang-en">Donate</span></h2><p><a class="btn btn-blue" href="{{ auth()->check() ? url('/donate') : url('/login').'?next='.urlencode('/donate') }}"><span class="lang-hi">खोलें</span><span class="lang-en">Open</span></a></p></article>
        <article class="trust"><h2><span class="lang-hi">वस्तु दान</span><span class="lang-en">Item offer</span></h2><p><a class="btn btn-blue" href="{{ auth()->check() ? url('/item-offer') : url('/login').'?next='.urlencode('/item-offer') }}"><span class="lang-hi">खोलें</span><span class="lang-en">Open</span></a></p></article>
        <article class="trust"><h2><span class="lang-hi">सदस्य कार्ड</span><span class="lang-en">Member card</span></h2><p><a class="btn btn-blue" href="{{ auth()->check() ? url('/member') : url('/login').'?next='.urlencode('/member') }}"><span class="lang-hi">खोलें</span><span class="lang-en">Open</span></a></p></article>
        <article class="trust"><h2><span class="lang-hi">समाचार</span><span class="lang-en">News</span></h2><p><a class="btn btn-blue" href="{{ url('/news') }}"><span class="lang-hi">खोलें</span><span class="lang-en">Open</span></a></p></article>
        <article class="trust"><h2><span class="lang-hi">संपर्क</span><span class="lang-en">Contact</span></h2><p><a class="btn btn-blue" href="{{ url('/contact') }}"><span class="lang-hi">खोलें</span><span class="lang-en">Open</span></a></p></article>
    </div>
@endsection
