@extends('layouts.website')

@section('title', 'दान रसीद')

@section('content')
    <div class="page-hero no-print">
        <h1><span class="lang-hi">भुगतान सफल — दान रसीद</span><span class="lang-en">Payment successful — donation receipt</span></h1>
        <p class="muted">
            <span class="lang-hi">रसीद क्रमांक: <strong>{{ $payment->receipt_no }}</strong></span>
            <span class="lang-en">Receipt serial: <strong>{{ $payment->receipt_no }}</strong></span>
        </p>
    </div>

    <div class="receipt-actions no-print" style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-bottom:16px;">
        <button class="btn btn-blue" type="button" onclick="window.print()">
            <span class="lang-hi">प्रिंट / PDF सेव</span><span class="lang-en">Print / Save PDF</span>
        </button>
        <a class="btn btn-green" href="{{ url('/receipt/'.$payment->id.'/download') }}">
            <span class="lang-hi">JPG डाउनलोड</span><span class="lang-en">Download JPG</span>
        </a>
        <a class="btn btn-line" href="{{ url('/my-receipts') }}">
            <span class="lang-hi">मेरी रसीदें</span><span class="lang-en">My receipts</span>
        </a>
    </div>

    <div class="receipt-image-wrap" style="max-width:560px;margin:0 auto 24px;padding:0 10px;">
        <img
            src="{{ url('/receipt/'.$payment->id.'/image') }}?t={{ time() }}"
            alt="दान रसीद {{ $payment->receipt_no }}"
            style="width:100%;height:auto;display:block;border-radius:12px;box-shadow:0 8px 28px rgba(0,0,0,.18);background:#4a0e0e;"
        >
    </div>
@endsection
