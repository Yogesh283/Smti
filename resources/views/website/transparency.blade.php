@extends('layouts.website')

@section('title', 'दानकर्ताओं की सूची')

@section('content')
    @php
        if (! isset($donors)) {
            $donors = \App\Models\Payment::query()
                ->where('status', 'paid')
                ->when(
                    \Illuminate\Support\Facades\Schema::hasColumn('payments', 'show_on_donor_list'),
                    fn ($q) => $q->where('show_on_donor_list', true)
                )
                ->whereRaw("receipt_no REGEXP '^[0-9]+$'")
                ->orderByRaw('CAST(receipt_no AS UNSIGNED) asc')
                ->paginate(50);
        }
    @endphp
    <div class="page-hero">
        <h1><span class="lang-hi">दानकर्ताओं की सूची</span><span class="lang-en">Donor list</span></h1>
        <p class="muted"><span class="lang-hi">स्वीकृत दानदाताओं का रिकॉर्ड।</span><span class="lang-en">Record of approved donors.</span></p>
    </div>
    <div class="panel" style="overflow:auto;">
        <table class="data-table" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="text-align:left;padding:8px;">#</th>
                    <th style="text-align:left;padding:8px;"><span class="lang-hi">फोटो</span><span class="lang-en">Photo</span></th>
                    <th style="text-align:left;padding:8px;"><span class="lang-hi">नाम</span><span class="lang-en">Name</span></th>
                    <th style="text-align:left;padding:8px;"><span class="lang-hi">रसीद</span><span class="lang-en">Receipt</span></th>
                    <th style="text-align:left;padding:8px;"><span class="lang-hi">राशि</span><span class="lang-en">Amount</span></th>
                    <th style="text-align:left;padding:8px;"><span class="lang-hi">दान की वस्तु</span><span class="lang-en">Donated items</span></th>
                    <th style="text-align:left;padding:8px;"><span class="lang-hi">मोबाइल</span><span class="lang-en">Mobile</span></th>
                    <th style="text-align:left;padding:8px;"><span class="lang-hi">तारीख</span><span class="lang-en">Date</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($donors as $i => $d)
                    @php $photo = method_exists($d, 'donorPhotoUrl') ? $d->donorPhotoUrl(false) : null; @endphp
                    <tr>
                        <td style="padding:8px;">{{ method_exists($donors, 'firstItem') ? ($donors->firstItem() + $i) : ($i + 1) }}</td>
                        <td style="padding:8px;">
                            @if ($photo)
                                <img src="{{ $photo }}" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:50%;">
                            @else
                                —
                            @endif
                        </td>
                        <td style="padding:8px;">{{ method_exists($d, 'displayName') ? $d->displayName() : ($d->donor_name ?? $d->user?->name ?? 'दानदाता') }}</td>
                        <td style="padding:8px;">{{ $d->receipt_no }}</td>
                        <td style="padding:8px;">₹ {{ number_format($d->amount) }}</td>
                        <td style="padding:8px;">{{ filled($d->donated_items ?? null) ? $d->donated_items : '—' }}</td>
                        <td style="padding:8px;">{{ method_exists($d, 'publicMobile') ? $d->publicMobile() : '—' }}</td>
                        <td style="padding:8px;">{{ optional($d->donated_on ?? $d->paid_at)->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="padding:12px;" class="muted"><span class="lang-hi">अभी कोई स्वीकृत दान नहीं।</span><span class="lang-en">No approved donations yet.</span></td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="padding:12px;">{{ method_exists($donors, 'links') ? $donors->links() : '' }}</div>
    </div>
@endsection
