@extends('layouts.website')

@section('title', 'शिकायत')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">शिकायत / Complaint</span><span class="lang-en">Complaint</span></h1>
        <p class="muted"><span class="lang-hi">अपनी समस्या लिखें। एडमिन पैनल में यह दिखेगी।</span><span class="lang-en">Write your issue. It will appear in the admin panel.</span></p>
    </div>

    @if (session('complaint_ok'))
        <p class="panel" style="max-width: 720px; border-color:#b7e4c7; background:#e8f8ee;">
            <span class="lang-hi">शिकायत सेव हो गई। धन्यवाद।</span>
            <span class="lang-en">Complaint saved. Thank you.</span>
        </p>
    @endif

    <form class="panel form" method="POST" action="{{ url('/complaint') }}" style="max-width: 720px;">
        @csrf
        <label class="field"><span class="lang-hi">नाम</span><span class="lang-en">Name</span>
            <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required maxlength="80">
        </label>
        <label class="field"><span class="lang-hi">मोबाइल</span><span class="lang-en">Mobile</span>
            <input type="text" name="mobile" value="{{ old('mobile', auth()->user()->mobile ?? '') }}" inputmode="numeric" maxlength="10">
        </label>
        <label class="field"><span class="lang-hi">ईमेल</span><span class="lang-en">Email</span>
            <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}">
        </label>
        <label class="field"><span class="lang-hi">विषय</span><span class="lang-en">Subject</span>
            <input type="text" name="subject" value="{{ old('subject') }}" required maxlength="160">
        </label>
        <label class="field"><span class="lang-hi">विवरण</span><span class="lang-en">Details</span>
            <textarea name="message" rows="5" required maxlength="2000">{{ old('message') }}</textarea>
        </label>
        <button class="btn btn-blue" type="submit"><span class="lang-hi">शिकायत भेजें</span><span class="lang-en">Submit complaint</span></button>
    </form>
@endsection
