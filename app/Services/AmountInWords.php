<?php

namespace App\Services;

class AmountInWords
{
    public static function hindi(int $amount): string
    {
        if ($amount <= 0) {
            return 'शून्य रुपये';
        }

        $ones = ['', 'एक', 'दो', 'तीन', 'चार', 'पाँच', 'छह', 'सात', 'आठ', 'नौ', 'दस', 'ग्यारह', 'बारह', 'तेरह', 'चौदह', 'पंद्रह', 'सोलह', 'सत्रह', 'अठारह', 'उन्नीस'];
        $tens = ['', '', 'बीस', 'तीस', 'चालीस', 'पचास', 'साठ', 'सत्तर', 'अस्सी', 'नब्बे'];

        $two = function (int $n) use ($ones, $tens): string {
            if ($n < 20) {
                return $ones[$n];
            }
            $t = intdiv($n, 10);
            $u = $n % 10;

            return trim($tens[$t].($u ? ' '.$ones[$u] : ''));
        };

        $parts = [];
        $crore = intdiv($amount, 10000000);
        $amount %= 10000000;
        $lakh = intdiv($amount, 100000);
        $amount %= 100000;
        $thousand = intdiv($amount, 1000);
        $amount %= 1000;
        $hundred = intdiv($amount, 100);
        $rest = $amount % 100;

        if ($crore) {
            $parts[] = $two($crore).' करोड़';
        }
        if ($lakh) {
            $parts[] = $two($lakh).' लाख';
        }
        if ($thousand) {
            $parts[] = $two($thousand).' हजार';
        }
        if ($hundred) {
            $parts[] = $ones[$hundred].' सौ';
        }
        if ($rest) {
            $parts[] = $two($rest);
        }

        return trim(implode(' ', $parts)).' रुपये';
    }
}
