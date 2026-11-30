@extends('layouts.website')

@section('title', 'मेरी रसीदें')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">मेरी रसीदें</span><span class="lang-en">My receipts</span></h1>
        <p class="muted"><span class="lang-hi">मोबाइल नंबर से अपनी स्वीकृत रसीदें देखें।</span><span class="lang-en">Find your approved receipts by mobile number.</span></p>
    </div>
    <form class="panel stack" style="max-width:520px;" method="POST" action="{{ url('/my-receipts') }}">
        @csrf
        <label class="field"><span class="lang-hi">मोबाइल</span><span class="lang-en">Mobile</span>
            <input name="mobile" required value="{{ $mobile ?? old('mobile') }}" inputmode="tel">
        </label>
        <button class="btn btn-blue" type="submit"><span class="lang-hi">रसीदें दिखाएँ</span><span class="lang-en">Show receipts</span></button>
    </form>

    @isset($payments)
        <div class="panel stack" style="max-width:720px;margin-top:16px;">
            <p><strong><span class="lang-hi">कुल दान:</span><span class="lang-en">Total donated:</span></strong> ₹ {{ number_format($total ?? 0) }}</p>
            @forelse ($payments as $p)
                <article class="panel">
                    <p>रसीद {{ $p->receipt_no }} · ₹ {{ number_format($p->amount) }} · {{ optional($p->donated_on ?: $p->paid_at)->format('d-m-Y') }}</p>
                    <a class="btn btn-line" href="{{ url('/receipt/'.$p->id) }}">देखें</a>
                    <a class="btn btn-blue" href="{{ url('/receipt/'.$p->id.'/download') }}">PDF/JPG डाउनलोड</a>
                </article>
            @empty
                <p class="muted">इस नंबर पर कोई स्वीकृत रसीद नहीं मिली।</p>
            @endforelse
        </div>
    @endisset
@endsection
