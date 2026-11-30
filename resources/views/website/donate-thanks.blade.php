@extends('layouts.website')

@section('title', 'UTR प्राप्त')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">धन्यवाद — UTR जमा हो गया</span><span class="lang-en">Thank you — UTR received</span></h1>
        <p class="muted"><span class="lang-hi">एडमिन भुगतान मिलान के बाद आधिकारिक रसीद जारी करेगा। अस्थायी कोड: {{ $payment->receipt_no }}</span><span class="lang-en">Admin will issue the official receipt after matching payment. Temporary code: {{ $payment->receipt_no }}</span></p>
    </div>
    <div class="panel stack" style="max-width:640px;">
        <p><strong>{{ $payment->displayName() }}</strong> · ₹ {{ number_format($payment->amount) }}</p>
        <p>Project: {{ $payment->project }}</p>
        <a class="btn btn-blue" href="{{ url('/my-receipts') }}"><span class="lang-hi">मोबाइल से रसीद खोजें</span><span class="lang-en">Find receipts by mobile</span></a>
        <a class="btn btn-line" href="{{ url('/') }}"><span class="lang-hi">होम</span><span class="lang-en">Home</span></a>
    </div>
@endsection
