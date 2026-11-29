@extends('layouts.mobile')

@section('title', '9 प्रोजेक्ट')

@section('screen')
    <header class="app-top">
        <a class="icon-btn" href="{{ url('/app/home') }}" aria-label="Back">←</a>
        <h1><span class="lang-hi">हमारे 9 सामाजिक प्रोजेक्ट</span><span class="lang-en">Our 9 community projects</span></h1>
    </header>
    @include('partials.projects', ['style' => 'rows'])
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
