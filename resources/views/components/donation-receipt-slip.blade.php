@props(['payment', 'amountWords' => null])

@php
    $user = $payment->user;
    $name = $user?->name ?: 'दाता';
    $mobile = $user?->mobile ?: '';
    $purpose = match ($payment->project) {
        'yuva' => 'युवा सम्मेलन',
        'dharamshala' => 'धर्मशाला निर्माण',
        'vivah' => 'कन्या विवाह सहायता',
        'ann' => 'अन्न सेवा / लंगर',
        'shiksha' => 'शिक्षा एवं छात्रवृत्ति',
        'mahila' => 'महिला स्वावलंबन',
        'gaushala' => 'गौ सेवा',
        'vriddh' => 'वरिष्ठ सेवा',
        'kalyan', 'mandir' => 'श्री राम मंदिर निर्माण',
        'membership' => 'सदस्यता सहयोग',
        default => $payment->project ?: 'श्री राम मंदिर निर्माण',
    };
    $words = $amountWords ?: ($payment->amount_in_words ?: \App\Services\AmountInWords::hindi((int) $payment->amount));
    if (! str_contains($words, 'मात्र')) {
        $words .= ' मात्र';
    }
    $date = optional($payment->paid_at)->timezone('Asia/Kolkata')?->format('d/m/Y')
        ?: now('Asia/Kolkata')->format('d/m/Y');
    $serial = $payment->receipt_no;
    $amount = (string) $payment->amount;
    $extra = trim(($mobile !== '' ? 'मो.: '.$mobile : '').'  दिनांक: '.$date);
@endphp

<article {{ $attributes->class(['donation-slip']) }}>
    <img class="donation-slip-bg" src="{{ asset('images/id-receipt-format.jpg') }}" alt="दान रसीद प्रारूप">

    <div class="donation-slip-layer" aria-hidden="false">
        {{-- Top --}}
        <div class="f f-top-name">{{ $name }}</div>
        <div class="f f-top-purpose">{{ $purpose }}</div>
        <div class="f f-top-words">{{ $words }}</div>
        <div class="f f-top-kr">{{ $serial }}</div>
        <div class="f f-top-ru">{{ $amount }}</div>

        {{-- Bottom --}}
        <div class="f f-bot-kr">{{ $serial }}</div>
        <div class="f f-bot-ru">{{ $amount }}</div>
        <div class="f f-bot-name">{{ $name }}</div>
        <div class="f f-bot-purpose">{{ $purpose }}</div>
        <div class="f f-bot-words">{{ $words }}</div>
        <div class="f f-bot-extra">{{ $extra }}</div>
    </div>
</article>
