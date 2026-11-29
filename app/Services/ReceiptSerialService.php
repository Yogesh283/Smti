<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class ReceiptSerialService
{
    /** First official serial for successful payments */
    public const START = 1001;

    /**
     * Assign next sequential serial (1001, 1002, …) only once.
     * Existing official serials are never changed.
     */
    public function assignOnPaid(Payment $payment): string
    {
        if ($this->isOfficial($payment->receipt_no)) {
            return $payment->receipt_no;
        }

        return DB::transaction(function () use ($payment) {
            $locked = Payment::query()->whereKey($payment->id)->lockForUpdate()->first();

            if ($this->isOfficial($locked->receipt_no)) {
                return $locked->receipt_no;
            }

            $next = $this->nextNumber();
            $code = (string) $next;

            // rare collision guard
            while (Payment::where('receipt_no', $code)->where('id', '!=', $locked->id)->exists()) {
                $next++;
                $code = (string) $next;
            }

            $locked->receipt_no = $code;
            $locked->save();

            return $code;
        });
    }

    public function nextNumber(): int
    {
        $max = Payment::query()
            ->whereRaw("receipt_no REGEXP '^[0-9]+$'")
            ->whereRaw('CAST(receipt_no AS UNSIGNED) >= ?', [self::START])
            ->selectRaw('MAX(CAST(receipt_no AS UNSIGNED)) as m')
            ->value('m');

        if (! $max) {
            return self::START;
        }

        return ((int) $max) + 1;
    }

    public function isOfficial(?string $code): bool
    {
        if (! filled($code)) {
            return false;
        }

        return (bool) preg_match('/^\d+$/', $code) && (int) $code >= self::START;
    }
}
