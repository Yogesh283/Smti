@extends('layouts.website')

@section('title', 'मेन्यू')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">मेन्यू</span><span class="lang-en">Menu</span></h1>
        <p class="muted"><span class="lang-hi">आवश्यक पेज यहाँ से खोलें।</span><span class="lang-en">Open key pages from here.</span></p>
    </div>
    <div class="trust-grid">
        <article class="trust"><h2>1. About</h2><p><a class="btn btn-blue" href="{{ url('/about') }}"><span class="lang-hi">हमारे बारे में</span><span class="lang-en">About us</span></a></p></article>
        <article class="trust"><h2>2. Services</h2><p><a class="btn btn-blue" href="{{ url('/projects') }}"><span class="lang-hi">10 प्रोजेक्ट</span><span class="lang-en">10 projects</span></a></p></article>
        <article class="trust"><h2>3. दानकर्ताओं की सूची</h2><p><a class="btn btn-blue" href="{{ url('/donors') }}"><span class="lang-hi">दानकर्ता सूची</span><span class="lang-en">Donor list</span></a></p></article>
        <article class="trust"><h2>4. News</h2><p><a class="btn btn-blue" href="{{ url('/news') }}"><span class="lang-hi">समाचार</span><span class="lang-en">News</span></a></p></article>
        <article class="trust"><h2>Donate</h2><p><a class="btn btn-gold" href="{{ url('/donate') }}"><span class="lang-hi">दान करें</span><span class="lang-en">Donate now</span></a></p></article>
        <article class="trust"><h2>Receipts</h2><p><a class="btn btn-line" href="{{ url('/my-receipts') }}"><span class="lang-hi">मेरी रसीदें</span><span class="lang-en">My receipts</span></a></p></article>
    </div>
@endsection
