@extends('layouts.website')

@section('title', 'पारदर्शिता')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">दानदाताओं की सूची</span><span class="lang-en">Donor list</span></h1>
        <p class="muted"><span class="lang-hi">नाम, रसीद क्रमांक, राशि और तारीख।</span><span class="lang-en">Name, receipt no, amount and date.</span></p>
    </div>
    <div class="panel" style="overflow:auto;">
        <table class="data-table" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="text-align:left;padding:8px;">#</th>
                    <th style="text-align:left;padding:8px;"><span class="lang-hi">नाम</span><span class="lang-en">Name</span></th>
                    <th style="text-align:left;padding:8px;"><span class="lang-hi">रसीद</span><span class="lang-en">Receipt</span></th>
                    <th style="text-align:left;padding:8px;"><span class="lang-hi">राशि</span><span class="lang-en">Amount</span></th>
                    <th style="text-align:left;padding:8px;"><span class="lang-hi">तारीख</span><span class="lang-en">Date</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($donors as $i => $d)
                    <tr>
                        <td style="padding:8px;">{{ $donors->firstItem() + $i }}</td>
                        <td style="padding:8px;">{{ $d->displayName() }}</td>
                        <td style="padding:8px;">{{ $d->receipt_no }}</td>
                        <td style="padding:8px;">₹ {{ number_format($d->amount) }}</td>
                        <td style="padding:8px;">{{ optional($d->donated_on ?: $d->paid_at)->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:12px;" class="muted"><span class="lang-hi">अभी कोई स्वीकृत दान नहीं।</span><span class="lang-en">No approved donations yet.</span></td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="padding:12px;">{{ $donors->links() }}</div>
    </div>
@endsection
