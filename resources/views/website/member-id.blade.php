@extends('layouts.website')

@section('title', 'Digital Membership ID')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/premium-id.css') }}">
@endpush

@section('content')
    <div class="page-hero no-print">
        <h1><span class="lang-hi">डिजिटल सदस्य पहचान पत्र</span><span class="lang-en">Digital membership ID</span></h1>
        <p class="muted"><span class="lang-hi">अपना प्रीमियम आईडी कार्ड देखें, डाउनलोड करें या प्रिंट करें।</span><span class="lang-en">View, download or print your premium ID card.</span></p>
    </div>

    @if (! $profile)
        <div class="panel" style="max-width:720px">
            <p><span class="lang-hi">आईडी कार्ड के लिए प्रोफाइल में फोटो सेव करें और आईडी जनरेट करें।</span><span class="lang-en">Save a photo in profile and generate your ID first.</span></p>
            <a class="btn btn-blue" href="{{ url('/profile') }}"><span class="lang-hi">प्रोफाइल खोलें</span><span class="lang-en">Open profile</span></a>
        </div>
    @else
        <div class="member-id-actions no-print">
            <a class="btn btn-blue" href="{{ url('/member/id-card/pdf') }}"><span class="lang-hi">PDF डाउनलोड</span><span class="lang-en">Download PDF</span></a>
            <a class="btn btn-green" href="{{ url('/member/id-card/print') }}" target="_blank"><span class="lang-hi">प्रिंट</span><span class="lang-en">Print</span></a>
            <a class="btn btn-line" href="{{ url('/profile') }}"><span class="lang-hi">प्रोफाइल</span><span class="lang-en">Profile</span></a>
        </div>

        <x-premium-id-card :profile="$profile" :qr="$qr" :photo="$photo" />

        <p class="muted" style="text-align:center;margin-top:12px">
            <span class="lang-hi">स्थिति:</span><span class="lang-en">Status:</span>
            <strong>{{ $profile->statusLabel() }}</strong>
            · {{ $profile->member_code }}
        </p>
    @endif
@endsection
