@props(['payment', 'amountWords' => null])

{{-- Fallback HTML slip — primary display is generated JPG from DonationReceiptImageService --}}
@php
    $name = $payment->donor_name ?: ($payment->user?->name ?: 'दाता');
    $mobile = $payment->donor_mobile ?: ($payment->user?->mobile ?: '');
    $purpose = match ($payment->project) {
        'ram-mandir', 'mandir', 'kalyan' => 'मंदिर निर्माण',
        'dharamshala' => 'धर्मशाला',
        'vivah' => 'सामूहिक विवाह',
        'ann' => 'अन्न सेवा',
        'shiksha' => 'शिक्षा सहायता',
        'mahila' => 'महिला स्वावलंबन',
        'gaushala' => 'गौ सेवा',
        'vriddh' => 'वरिष्ठ सेवा',
        'membership' => 'सहयोग',
        default => 'मंदिर निर्माण',
    };
    $words = $amountWords ?: ($payment->amount_in_words ?: \App\Services\AmountInWords::hindi((int) $payment->amount));
    if (! str_contains($words, 'मात्र')) {
        $words .= ' मात्र';
    }
    $date = optional($payment->donated_on ?: $payment->paid_at)->timezone('Asia/Kolkata')?->format('d/m/Y')
        ?: now('Asia/Kolkata')->format('d/m/Y');
@endphp

<article {{ $attributes->class(['donation-slip']) }}>
    <img class="donation-slip-bg" src="{{ asset('images/donation-receipt-format.jpg') }}" alt="दान रसीद प्रारूप">
    <div class="donation-slip-layer">
        <div class="f f-date">{{ $date }}</div>
        <div class="f f-name">{{ $name }}</div>
        <div class="f f-by">{{ $name }}</div>
        <div class="f f-words">{{ $words }}</div>
        <div class="f f-extra">{{ trim($purpose.($mobile ? ' · मो.: '.$mobile : '')) }}</div>
        <div class="f f-kr">{{ $payment->receipt_no }}</div>
        <div class="f f-ru">{{ (int) $payment->amount }}</div>
    </div>
</article>
