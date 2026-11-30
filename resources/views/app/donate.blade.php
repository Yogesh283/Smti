@extends('layouts.mobile')

@section('title', 'दान')

@section('screen')
    <header class="app-top">
        <a class="icon-btn" href="{{ url('/app/home') }}" aria-label="Back">←</a>
        <h1><span class="lang-hi">दान</span><span class="lang-en">Donate</span></h1>
    </header>
    <div class="dash-card">
        <p class="muted"><span class="lang-hi">Running प्रोजेक्ट के लिए दान पेज खोलें।</span><span class="lang-en">Open donate page for Running projects.</span></p>
        <a class="btn btn-red btn-block" href="{{ url('/donate') }}"><span class="lang-hi">दान पेज</span><span class="lang-en">Donate page</span></a>
        <a class="btn btn-blue btn-block" href="{{ url('/donate#item-donate') }}"><span class="lang-hi">वस्तु दान</span><span class="lang-en">Item donate</span></a>
    </div>
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
