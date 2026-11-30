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

        $font = $this->fontPath(false);
        $fontBold = $this->fontPath(true);
        $ink = imagecolorallocate($im, 40, 18, 12);
        $inkSoft = imagecolorallocate($im, 70, 35, 18);

        $name = trim((string) ($payment->donor_name ?: $payment->user?->name ?: 'दाता'));
        $mobile = trim((string) ($payment->donor_mobile ?: $payment->user?->mobile ?: ''));
        $address = trim((string) ($payment->donor_address ?: ($payment->user?->memberProfile?->address ?? '')));
        $purpose = $this->purposeLabel((string) $payment->project);
        $words = filled($payment->amount_in_words)
            ? $payment->amount_in_words
            : AmountInWords::hindi((int) $payment->amount);
        $receiptNo = (string) $payment->receipt_no;
        $amount = (string) ((int) $payment->amount);
        $date = optional($payment->donated_on ?: $payment->paid_at)->timezone('Asia/Kolkata')?->format('d/m/Y')
            ?: now('Asia/Kolkata')->format('d/m/Y');

        $wordsLine = $words.(str_contains($words, 'रुपये') ? ' मात्र' : ' रुपये मात्र');
        $thanksExtra = trim(($mobile !== '' ? 'मो.: '.$mobile : '').($address !== '' ? ' · '.$address : ''));

        // Cream form fields on donation-receipt-format.jpg (981×1024)
        // दिनांक (top-right of cream box)
        $this->fitText($im, $fontBold, 15, 700, 538, 200, $date, $ink);

        // मान्यवर श्री : ________
        $this->fitText($im, $font, 16, 265, 582, 620, $name, $ink);

        // ________ द्वारा मंदिर निर्माण हेतु  (blank before "द्वारा" = दाता / स्वयं)
        $this->fitText($im, $font, 14, 118, 628, 300, $name, $inkSoft);

        // सहयोग राशि शब्दों में : ________
        $this->fitText($im, $font, 13, 395, 672, 490, $wordsLine, $ink);

        // ________ सधन्यवाद प्राप्त हुई ।  (मोबाइल / पता / प्रोजेक्ट)
        $thanksLine = trim(($purpose !== '' ? $purpose.' · ' : '').$thanksExtra);
        $this->fitText($im, $font, 12, 118, 716, 700, $thanksLine !== '' ? $thanksLine : 'सहयोग', $inkSoft);

        // क्र. box (bottom-left white field)
        $this->fitText($im, $fontBold, 18, 145, 775, 160, $receiptNo, $ink);

        // रू. box (bottom-right white field)
        $this->fitText($im, $fontBold, 20, 730, 775, 170, $amount, $ink);

        $dir = 'receipts/'.$payment->id;
        Storage::disk('local')->makeDirectory($dir);
        $rel = $dir.'/receipt-'.$payment->receipt_no.'.jpg';
        $abs = Storage::disk('local')->path($rel);

        imagejpeg($im, $abs, 92);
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
        // Always redraw from current temple receipt template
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
            'yuva' => 'समाज सेवा',
            'membership' => 'सहयोग',
            default => $project !== '' ? 'मंदिर निर्माण' : 'मंदिर निर्माण',
        };
    }

    private function fontPath(bool $bold): string
    {
        $name = $bold ? 'NotoSansDevanagari-Bold.ttf' : 'NotoSansDevanagari-Regular.ttf';
        $path = storage_path('fonts/'.$name);
        if (! is_file($path)) {
            throw new \RuntimeException('Hindi font missing: '.$name);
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
        while ($use >= 8) {
            $box = imagettfbbox($use, 0, $font, $text);
            $w = abs($box[2] - $box[0]);
            if ($w <= $maxWidth) {
                break;
            }
            $use -= 0.5;
        }

        while ($use >= 8) {
            $box = imagettfbbox($use, 0, $font, $text);
            $w = abs($box[2] - $box[0]);
            if ($w <= $maxWidth) {
                break;
            }
            $text = mb_substr($text, 0, max(1, mb_strlen($text) - 2)).'…';
        }

        imagettftext($im, $use, 0, $x, $y, $color, $font, $text);
    }
}
