@extends('layouts.mobile')

@section('title', 'दान करें')

@section('screen')
    <header class="app-top">
        <a class="icon-btn" href="{{ url('/app/home') }}" aria-label="Back">←</a>
        <h1><span class="lang-hi">दान का उद्देश्य</span><span class="lang-en">Purpose of the donation</span></h1>
    </header>
    <div class="app-block stack">
        <p class="muted"><span class="lang-hi">आपका दान समाज के एक चुने हुए काम तक दिखेगा।</span><span class="lang-en">Your donation is shown against one chosen work of the community.</span></p>
        @include('partials.projects', ['style' => 'picks'])
        <a class="btn btn-red btn-block" href="{{ url('/app/purpose') }}" data-go data-type="donation"><span class="lang-hi">आगे बढ़ें</span><span class="lang-en">Continue</span></a>
    </div>
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
