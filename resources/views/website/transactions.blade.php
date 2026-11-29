@extends('layouts.website')

@section('title', 'ट्रांजैक्शन')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">मेरी ट्रांजैक्शन</span><span class="lang-en">My transactions</span></h1>
        <p class="muted"><span class="lang-hi">पेमेंट सबमिट के बाद यहाँ pending दिखेगी। एडमिन UTR मैच कर अप्रूव करे तो paid हो जाएगी।</span><span class="lang-en">After submit, payment shows as pending here. After admin UTR match/approval it becomes paid.</span></p>
    </div>

    <div class="panel" style="max-width: 920px;">
        @forelse ($payments as $payment)
            <article class="txn-row">
                <div>
                    <strong>₹ {{ $payment->amount }}</strong>
                    <span class="txn-badge txn-{{ $payment->status }}">{{ $payment->status }}</span>
                    <p class="muted">
                        {{ $payment->type }} · {{ $payment->project }}
                        @if ($payment->utr)
                            · UTR {{ $payment->utr }}
                        @endif
                    </p>
                    <p class="muted">{{ $payment->receipt_no }} · {{ $payment->created_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}</p>
                </div>
                <div class="txn-actions">
                    @if ($payment->isPaid())
                        <a class="btn btn-blue" href="{{ url('/receipt/'.$payment->id) }}"><span class="lang-hi">रसीद</span><span class="lang-en">Receipt</span></a>
                    @else
                        <span class="muted"><span class="lang-hi">अप्रूवल बाकी</span><span class="lang-en">Awaiting approval</span></span>
                    @endif
                </div>
            </article>
        @empty
            <p class="muted"><span class="lang-hi">अभी कोई ट्रांजैक्शन नहीं।</span><span class="lang-en">No transactions yet.</span></p>
        @endforelse

        {{ $payments->links() }}
    </div>
@endsection
