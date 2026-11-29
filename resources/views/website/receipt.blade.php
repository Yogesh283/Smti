@extends('layouts.website')

@section('title', 'दान रसीद')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/donation-receipt.css') }}">
@endpush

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
        <a class="btn btn-line" href="{{ url('/transactions') }}">
            <span class="lang-hi">ट्रांजैक्शन</span><span class="lang-en">Transactions</span>
        </a>
    </div>

    <x-donation-receipt-slip :payment="$payment" :amount-words="$amountWords" />
@endsection
