@extends('layouts.mobile')

@section('title', 'ऐप होम')

@section('screen')
    <div class="hello">
        <div class="brand">
            <div class="logo-mark small">@include('partials.logo')</div>
            <div>
                <p class="lead" style="margin:0;"><span class="lang-hi">नमस्कार</span><span class="lang-en">Welcome</span></p>
                <strong><span class="lang-hi">एक समाज, एक उद्देश्य, समृद्ध समाज</span><span class="lang-en">One community, one purpose, a prosperous society</span></strong>
            </div>
        </div>
    </div>
    <div class="dash-links" style="margin: 0 16px 12px;">
        <a href="{{ url('/app/donate') }}"><span class="lang-hi">दान करें</span><span class="lang-en">Donate</span></a>
        <a href="{{ auth()->check() ? url('/item-offer') : url('/login').'?next='.urlencode('/item-offer') }}"><span class="lang-hi">वस्तु दान</span><span class="lang-en">Item donate</span></a>
    </div>
    @include('partials.projects', ['style' => 'tiles'])
@endsection

@section('bottom')
    @include('partials.app-nav')
@endsection
