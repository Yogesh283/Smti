<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\Storage;

class DonationReceiptImageService
{
    /** Template is 670×1024 — coords tuned for id-receipt-format.jpg */
    private const TEMPLATE = 'images/id-receipt-format.jpg';

    public function generate(Payment $payment): string
    {
        $payment->loadMissing(['user.memberProfile']);

        $templatePath = public_path(self::TEMPLATE);
        if (! is_file($templatePath)) {
            throw new \RuntimeException('Receipt template missing.');
        }

        $im = imagecreatefromjpeg($templatePath);
        if (! $im) {
            throw new \RuntimeException('Cannot load receipt template.');
        }

        $font = $this->fontPath(false);
        $fontBold = $this->fontPath(true);
        $ink = imagecolorallocate($im, 45, 20, 10);
        $inkSoft = imagecolorallocate($im, 70, 35, 15);

        $user = $payment->user;
        $name = trim((string) ($user?->name ?: 'दाता'));
        $mobile = trim((string) ($user?->mobile ?: ''));
        $address = trim((string) ($payment->donor_address ?: ($user?->memberProfile?->address ?? '')));
        $purpose = $this->purposeLabel($payment->project);
        $words = filled($payment->amount_in_words)
            ? $payment->amount_in_words
            : AmountInWords::hindi((int) $payment->amount);
        $receiptNo = (string) $payment->receipt_no;
        $amount = (string) $payment->amount;
        $date = optional($payment->paid_at)->timezone('Asia/Kolkata')?->format('d/m/Y') ?: now('Asia/Kolkata')->format('d/m/Y');

        $nameLine = $name;
        $purposeLine = $purpose;
        $wordsLine = $words.(str_contains($words, 'रुपये') ? ' मात्र' : ' रुपये मात्र');
        $extraLine = trim(($mobile !== '' ? 'मो.: '.$mobile : '').($address !== '' ? '  '.$address : '').'  दिनांक: '.$date);

        // —— TOP parchment (counterfoil) ——
        $this->fitText($im, $font, 11, 200, 178, 420, $nameLine, $ink);
        $this->fitText($im, $font, 10, 170, 208, 450, $purposeLine, $inkSoft);
        $this->fitText($im, $font, 10, 275, 238, 350, $wordsLine, $ink);
        $this->fitText($im, $fontBold, 11, 100, 308, 140, $receiptNo, $ink);
        $this->fitText($im, $fontBold, 14, 450, 308, 130, $amount, $ink);

        // —— BOTTOM parchment (main receipt) ——
        $this->fitText($im, $fontBold, 13, 100, 745, 110, $receiptNo, $ink);
        $this->fitText($im, $fontBold, 18, 455, 748, 145, $amount, $ink);
        $this->fitText($im, $font, 13, 200, 802, 420, $nameLine, $ink);
        $this->fitText($im, $font, 12, 165, 832, 455, $purposeLine, $inkSoft);
        $this->fitText($im, $font, 12, 275, 862, 350, $wordsLine, $ink);
        $this->fitText($im, $font, 11, 165, 892, 455, $extraLine, $inkSoft);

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
        if (filled($payment->receipt_image_path) && Storage::disk('local')->exists($payment->receipt_image_path)) {
            return $payment->receipt_image_path;
        }

        return $this->generate($payment);
    }

    private function purposeLabel(string $project): string
    {
        return match ($project) {
            'yuva' => 'युवा सम्मेलन',
            'dharamshala' => 'धर्मशाला निर्माण',
            'vivah' => 'कन्या विवाह सहायता',
            'ann' => 'अन्न सेवा / लंगर',
            'shiksha' => 'शिक्षा एवं छात्रवृत्ति',
            'mahila' => 'महिला स्वावलंबन',
            'gaushala' => 'गौ सेवा',
            'vriddh' => 'वरिष्ठ सेवा',
            'kalyan' => 'श्री राम मंदिर निर्माण',
            'membership' => 'सदस्यता सहयोग',
            'mandir' => 'श्री राम मंदिर निर्माण',
            default => $project !== '' ? $project : 'श्री राम मंदिर निर्माण',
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

        // If still too long, truncate with ellipsis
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
