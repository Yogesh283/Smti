@extends('layouts.mobile')

@section('title', '10 प्रोजेक्ट')

@section('screen')
    <header class="app-top">
        <a class="icon-btn" href="{{ url('/app/home') }}" aria-label="Back">←</a>
        <h1><span class="lang-hi">सेवाएँ / 10 प्रोजेक्ट</span><span class="lang-en">Services / 10 projects</span></h1>
    </header>
    @include('partials.projects', ['projects' => $projects, 'style' => 'rows'])
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
