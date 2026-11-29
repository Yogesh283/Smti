<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class OtpService
{
    public function issue(string $purpose, string $target, int $minutes = 5): array
    {
        $otp = (string) random_int(100000, 999999);
        $key = $this->key($purpose, $target);

        Cache::put($key, [
            'hash' => Hash::make($otp),
            'tries' => 0,
            'expires' => now()->addMinutes($minutes)->timestamp,
        ], now()->addMinutes($minutes + 1));

        $payload = [
            'message' => 'otp_ready',
            'target' => $this->mask($target),
            'expires_in' => $minutes * 60,
        ];

        if (config('app.env') === 'local') {
            $payload['local_otp'] = $otp;
            $payload['notice'] = 'local_check_code_not_sms';
        }

        return $payload;
    }

    public function verify(string $purpose, string $target, string $otp): string
    {
        $key = $this->key($purpose, $target);
        $row = Cache::get($key);

        if (! is_array($row) || ($row['expires'] ?? 0) < now()->timestamp) {
            Cache::forget($key);

            return 'otp_expired';
        }

        if (($row['tries'] ?? 0) >= 5) {
            Cache::forget($key);

            return 'otp_locked';
        }

        if (! Hash::check($otp, $row['hash'] ?? '')) {
            $row['tries'] = ($row['tries'] ?? 0) + 1;
            Cache::put($key, $row, now()->addMinutes(6));

            return 'otp_wrong';
        }

        Cache::forget($key);

        return 'ok';
    }

    private function key(string $purpose, string $target): string
    {
        return 'otp:'.$purpose.':'.sha1(strtolower(trim($target)));
    }

    private function mask(string $target): string
    {
        if (preg_match('/^[0-9]{10}$/', $target)) {
            return substr($target, 0, 2).'******'.substr($target, -2);
        }

        if (str_contains($target, '@')) {
            [$name, $domain] = explode('@', $target, 2);

            return substr($name, 0, 1).'***@'.$domain;
        }

        return '***';
    }
}
