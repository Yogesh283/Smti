<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\Storage;

class DonationReceiptImageService
{
    /** New mandir receipt art — 981×1024 */
    private const TEMPLATE = 'images/donation-receipt-format.jpg';

    public function generate(Payment $payment): string
    {
        $payment->loadMissing(['user.memberProfile']);

        $templatePath = public_path(self::TEMPLATE);
        if (! is_file($templatePath)) {
            throw new \RuntimeException('Receipt template missing: '.self::TEMPLATE);
        }

        $im = @imagecreatefromjpeg($templatePath);
        if (! $im) {
            throw new \RuntimeException('Cannot load receipt template.');
        }

        // Solid black so filled values read clearly on cream paper
        $black = imagecolorallocate($im, 0, 0, 0);

        $name = $this->cleanText((string) ($payment->donor_name ?: $payment->user?->name ?: 'दाता'));
        $mobile = preg_replace('/\D+/', '', (string) ($payment->donor_mobile ?: $payment->user?->mobile ?: '')) ?: '';
        $address = $this->cleanText((string) ($payment->donor_address ?: ($payment->user?->memberProfile?->address ?? '')));
        $purpose = $this->purposeLabel((string) $payment->project);
        $words = filled($payment->amount_in_words)
            ? $payment->amount_in_words
            : AmountInWords::hindi((int) $payment->amount);
        $words = $this->cleanText($words);
        $receiptNo = (string) $payment->receipt_no;
        $amount = (string) ((int) $payment->amount);
        $date = optional($payment->donated_on ?: $payment->paid_at)->timezone('Asia/Kolkata')?->format('d/m/Y')
            ?: now('Asia/Kolkata')->format('d/m/Y');

        $wordsLine = $words.(str_contains($words, 'रुपये') ? ' मात्र' : ' रुपये मात्र');
        // Phone icon already on template — digits only (Latin font, no tofu)
        $thanks = $mobile !== '' ? $mobile : $purpose;
        if ($mobile !== '' && $address !== '') {
            $thanks = $mobile.' '.mb_substr($address, 0, 36);
        }

        // Baselines sit on dotted lines of donation-receipt-format.jpg (981×1024)
        $this->fitText($im, $this->fontFor($date, true), 16, 728, 574, 175, $date, $black);
        $this->fitText($im, $this->fontFor($name, true), 16, 335, 616, 540, $name, $black);
        $this->fitText($im, $this->fontFor('स्वयं', false), 15, 165, 656, 270, 'स्वयं', $black);
        $this->fitText($im, $this->fontFor($wordsLine, false), 14, 420, 698, 460, $wordsLine, $black);
        $this->fitText($im, $this->fontFor($thanks, false), 14, 155, 738, 640, $thanks, $black);
        $this->fitText($im, $this->fontFor($receiptNo, true), 20, 208, 796, 130, $receiptNo, $black);
        $this->fitText($im, $this->fontFor($amount, true), 22, 785, 796, 140, $amount, $black);

        // JPEG softens ink — crush near-black anti-alias pixels in the form area to pure black
        $this->crushInk($im, 70, 530, 920, 820);

        $dir = 'receipts/'.$payment->id;
        Storage::disk('local')->makeDirectory($dir);
        $rel = $dir.'/receipt-'.$payment->receipt_no.'.jpg';
        $abs = Storage::disk('local')->path($rel);

        imagejpeg($im, $abs, 100);
        imagedestroy($im);

        $payment->forceFill([
            'receipt_image_path' => $rel,
            'amount_in_words' => $words,
        ])->save();

        return $rel;
    }

    public function absolutePath(Payment $payment): ?string
    {
        if (! filled($payment->receipt_image_path)) {
            return null;
        }

        if (! Storage::disk('local')->exists($payment->receipt_image_path)) {
            return null;
        }

        return Storage::disk('local')->path($payment->receipt_image_path);
    }

    public function ensure(Payment $payment): string
    {
        return $this->generate($payment);
    }

    private function purposeLabel(string $project): string
    {
        return match ($project) {
            'ram-mandir', 'mandir', 'kalyan' => 'मंदिर निर्माण',
            'dharamshala' => 'धर्मशाला',
            'vivah' => 'सामूहिक विवाह',
            'ann' => 'अन्न सेवा',
            'shiksha' => 'शिक्षा सहायता',
            'mahila' => 'महिला स्वावलंबन',
            'gaushala' => 'गौ सेवा',
            'vriddh' => 'वरिष्ठ सेवा',
            'yuva', 'membership' => 'सहयोग',
            default => 'मंदिर निर्माण',
        };
    }

    private function cleanText(string $text): string
    {
        $text = str_replace(["\u{00A0}", '·', '•', '–', '—', "\u{FEFF}"], [' ', '-', '-', '-', '-', ''], $text);
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);

        return $text;
    }

    private function hasDevanagari(string $text): bool
    {
        return (bool) preg_match('/\p{Devanagari}/u', $text);
    }

    private function fontFor(string $text, bool $bold): string
    {
        if ($this->hasDevanagari($text)) {
            $name = $bold ? 'NotoSansDevanagari-Bold.ttf' : 'NotoSansDevanagari-Regular.ttf';
        } else {
            $name = $bold ? 'NotoSans-Bold.ttf' : 'NotoSans-Regular.ttf';
        }

        $path = storage_path('fonts/'.$name);
        if (! is_file($path)) {
            // Fallback chain
            foreach ([
                'NotoSansDevanagari-Regular.ttf',
                'NotoSans-Regular.ttf',
                'NotoSansDevanagari-Bold.ttf',
            ] as $fallback) {
                $try = storage_path('fonts/'.$fallback);
                if (is_file($try)) {
                    return $try;
                }
            }
            throw new \RuntimeException('Font missing: '.$name);
        }

        return $path;
    }

    private function fitText($im, string $font, float $size, int $x, int $y, int $maxWidth, string $text, int $color): void
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
        if ($text === '') {
            return;
        }

        $use = $size;
        while ($use >= 9) {
            $box = imagettfbbox($use, 0, $font, $text);
            $w = abs($box[2] - $box[0]);
            if ($w <= $maxWidth) {
                break;
            }
            $use -= 0.5;
        }

        while ($use >= 9) {
            $box = imagettfbbox($use, 0, $font, $text);
            $w = abs($box[2] - $box[0]);
            if ($w <= $maxWidth) {
                break;
            }
            $text = mb_substr($text, 0, max(1, mb_strlen($text) - 2)).'...';
        }

        // Double-stroke so ink stays solid black after JPEG
        imagettftext($im, $use, 0, $x, $y, $color, $font, $text);
        imagettftext($im, $use, 0, $x + 1, $y, $color, $font, $text);
    }

    /** Force dark gray anti-aliased text pixels to pure black in a region. */
    private function crushInk($im, int $x1, int $y1, int $x2, int $y2): void
    {
        $black = imagecolorallocate($im, 0, 0, 0);
        for ($y = $y1; $y < $y2; $y++) {
            for ($x = $x1; $x < $x2; $x++) {
                $c = imagecolorat($im, $x, $y);
                $r = ($c >> 16) & 0xFF;
                $g = ($c >> 8) & 0xFF;
                $b = $c & 0xFF;
                // Only near-neutral dark pixels (skip maroon / gold art)
                if ($r < 85 && $g < 85 && $b < 95 && abs($r - $g) < 18 && abs($g - $b) < 22) {
                    imagesetpixel($im, $x, $y, $black);
                }
            }
        }
    }
}
