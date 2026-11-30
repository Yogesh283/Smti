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

        // Solid black — filled values must read clearly on cream paper
        $black = imagecolorallocate($im, 0, 0, 0);

        // Real user/donor name only — never print placeholder दाता / दानदाता on the slip
        $name = $this->cleanText((string) ($payment->donor_name ?: $payment->user?->name ?: ''));
        if (in_array($name, ['दाता', 'दानदाता', 'Donor', 'donor', 'N/A', '-'], true)) {
            $name = $this->cleanText((string) ($payment->user?->name ?: ''));
            if (in_array($name, ['दाता', 'दानदाता', 'Donor', 'donor', 'N/A', '-'], true)) {
                $name = '';
            }
        }
        if ($name !== '' && ! filled($payment->donor_name)) {
            // Backfill so later regenerations / admin list keep the name
            $payment->forceFill(['donor_name' => $name])->save();
        }

        $mobile = preg_replace('/\D+/', '', (string) ($payment->displayMobile() ?: '')) ?: '';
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

        /*
         | Dotted-line centers from template scan (981×1024):
         | date≈567  name≈603  by≈641  words≈684  thanks≈727
         | White boxes: क्र 183–357×770–800 | रू 628–877×770–800
         */
        // Latin names/digits need a bit more Y than Devanagari to match printed Hindi labels
        // दिनांक
        $this->fitText($im, $this->fontFor($date, true), 17, 712, 574, 170, $date, $black);

        // मान्यवर श्री — user/donor name (bold highlight); skip if name missing
        if ($name !== '') {
            $this->fitText($im, $this->fontFor($name, true), 24, 328, 612, 535, $name, $black, true);
        }

        // ______ द्वारा मंदिर निर्माण हेतु (clear of temple icon)
        $this->fitText($im, $this->fontFor('स्वयं', true), 17, 200, 646, 240, 'स्वयं', $black, true);

        // सहयोग राशि शब्दों में
        $this->fitText($im, $this->fontFor($wordsLine, true), 15, 418, 690, 460, $wordsLine, $black, true);

        // ______ सधन्यवाद प्राप्त हुई (clear of check icon)
        $this->fitText($im, $this->fontFor($thanks, true), 15, 188, 734, 600, $thanks, $black, true);

        // क्र. / रू. white boxes
        $this->centerText($im, $this->fontFor($receiptNo, true), 22, 183, 357, 792, $receiptNo, $black);
        $this->centerText($im, $this->fontFor($amount, true), 24, 645, 865, 792, $amount, $black);

        // Soften only near-black glyph edges (skip navy dotted-line art)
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

    private function fitText($im, string $font, float $size, int $x, int $y, int $maxWidth, string $text, int $color, bool $highlight = false): void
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

        $this->strokeText($im, $use, $x, $y, $color, $font, $text, $highlight);
    }

    private function centerText($im, string $font, float $size, int $x1, int $x2, int $baseline, string $text, int $color): void
    {
        $text = trim($text);
        if ($text === '') {
            return;
        }

        $use = $size;
        $maxWidth = max(20, $x2 - $x1 - 16);
        while ($use >= 10) {
            $box = imagettfbbox($use, 0, $font, $text);
            $w = abs($box[2] - $box[0]);
            if ($w <= $maxWidth) {
                break;
            }
            $use -= 0.5;
        }

        $box = imagettfbbox($use, 0, $font, $text);
        $w = abs($box[2] - $box[0]);
        $x = (int) round(($x1 + $x2 - $w) / 2);

        $this->strokeText($im, $use, $x, $baseline, $color, $font, $text, true);
    }

    /** Multi-stroke so ink stays solid black / extra-bold when highlighted. */
    private function strokeText($im, float $size, int $x, int $y, int $color, string $font, string $text, bool $heavy = false): void
    {
        // Always double-stroke for readable black on cream JPEG
        imagettftext($im, $size, 0, $x, $y, $color, $font, $text);
        imagettftext($im, $size, 0, $x + 1, $y, $color, $font, $text);
        imagettftext($im, $size, 0, $x, $y + 1, $color, $font, $text);
        if ($heavy) {
            imagettftext($im, $size, 0, $x + 1, $y + 1, $color, $font, $text);
            imagettftext($im, $size, 0, $x + 2, $y, $color, $font, $text);
            imagettftext($im, $size, 0, $x + 2, $y + 1, $color, $font, $text);
        }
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
                // Tight threshold — avoid turning navy form-dots into strikethroughs
                if ($r < 55 && $g < 55 && $b < 55 && abs($r - $g) < 12 && abs($g - $b) < 12) {
                    imagesetpixel($im, $x, $y, $black);
                }
            }
        }
    }
}
