<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class ReceiptSerialService
{
    /** First official online serial after physical books 1–200 */
    public const START = 201;

    /**
     * Assign next sequential serial (201, 202, …) only once on paid.
     * Soft-deleted receipts still reserve their numbers.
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

            while ($this->numberExists($code, $locked->id)) {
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
        $max = Payment::withTrashed()
            ->whereRaw("receipt_no REGEXP '^[0-9]+$'")
            ->whereRaw('CAST(receipt_no AS UNSIGNED) >= ?', [self::START])
            ->selectRaw('MAX(CAST(receipt_no AS UNSIGNED)) as m')
            ->value('m');

        if (! $max) {
            return self::START;
        }

        return ((int) $max) + 1;
    }

    public function assertUnique(?string $code, ?int $ignoreId = null): bool
    {
        if (! filled($code)) {
            return false;
        }

        return ! $this->numberExists($code, $ignoreId);
    }

    public function isOfficial(?string $code): bool
    {
        if (! filled($code)) {
            return false;
        }

        return (bool) preg_match('/^\d+$/', $code) && (int) $code >= 1;
    }

    private function numberExists(string $code, ?int $ignoreId = null): bool
    {
        $q = Payment::withTrashed()->where('receipt_no', $code);
        if ($ignoreId) {
            $q->where('id', '!=', $ignoreId);
        }

        return $q->exists();
    }
}
