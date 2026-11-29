<?php

namespace App\Http\Controllers;

use App\Models\DepositSetting;
use App\Models\Payment;
use App\Services\AmountInWords;
use App\Services\DonationReceiptImageService;
use App\Services\ReceiptSerialService;
use App\Services\WhatsAppReceiptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    private const PROJECTS = [
        'yuva', 'dharamshala', 'vivah', 'ann', 'shiksha',
        'mahila', 'gaushala', 'vriddh', 'kalyan', 'membership',
    ];

    private const METHODS = ['upi', 'card', 'netbanking', 'wallet'];

    public function donate()
    {
        return view('website.donate');
    }

    public function payment(Request $request)
    {
        return view('website.payment', [
            'type' => $request->query('type', 'donation'),
            'amount' => $request->query('amount'),
            'project' => $request->query('project'),
            'method' => $request->query('method', 'upi'),
            'deposit' => DepositSetting::current(),
        ]);
    }

    public function confirm(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['donation', 'membership'])],
            'project' => ['required', Rule::in(self::PROJECTS)],
            'amount' => ['required', 'integer', 'min:1', 'max:500000'],
            'method' => ['required', Rule::in(self::METHODS)],
            'utr' => ['required', 'string', 'min:8', 'max:64', 'regex:/^[A-Za-z0-9]+$/', 'unique:payments,utr'],
        ]);

        $data['utr'] = strtoupper(trim($data['utr']));

        if ($data['type'] === 'membership') {
            $data['project'] = 'membership';
            $data['amount'] = 100;
        }

        if ($data['type'] === 'donation' && $data['project'] === 'membership') {
            return response()->json(['message' => 'project_invalid'], 422);
        }

        $user = $request->user();

        if ($data['type'] === 'membership') {
            $exists = Payment::query()
                ->where('user_id', $user->id)
                ->where('type', 'membership')
                ->whereIn('status', ['paid', 'pending'])
                ->exists();

            if ($exists) {
                return response()->json([
                    'message' => 'already_member',
                    'redirect' => url('/transactions'),
                ]);
            }
        }

        $payment = DB::transaction(function () use ($user, $data) {
            $receipt = $this->uniqueReceiptNo();

            return Payment::create([
                'user_id' => $user->id,
                'type' => $data['type'],
                'project' => $data['project'],
                'amount' => $data['amount'],
                'method' => $data['method'],
                'utr' => $data['utr'],
                'status' => 'pending',
                'receipt_no' => $receipt,
                'gateway' => 'upi_qr',
                'gateway_order_id' => 'ORD'.now()->format('ymdHis').$user->id,
                'note' => 'Awaiting admin UTR match and approval.',
                'paid_at' => null,
            ]);
        });

        return response()->json([
            'message' => 'pending',
            'receipt_no' => $payment->receipt_no,
            'redirect' => url('/transactions'),
            'payment_id' => $payment->id,
        ]);
    }

    public function transactions()
    {
        $payments = Payment::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('website.transactions', [
            'payments' => $payments,
        ]);
    }

    public function receipt(Payment $payment, DonationReceiptImageService $images, ReceiptSerialService $serials)
    {
        abort_unless($payment->user_id === auth()->id() || auth()->user()?->is_admin, 404);
        abort_unless($payment->isPaid(), 404);

        $serials->assignOnPaid($payment);
        $payment->refresh()->loadMissing(['user.memberProfile']);

        $words = AmountInWords::hindi((int) $payment->amount);
        if (! filled($payment->amount_in_words)) {
            $payment->amount_in_words = $words;
            $payment->save();
        }

        try {
            $images->ensure($payment);
            $payment->refresh();
        } catch (\Throwable $e) {
            report($e);
        }

        return view('website.receipt', [
            'payment' => $payment,
            'amountWords' => $payment->amount_in_words ?: $words,
        ]);
    }

    public function receiptImage(Payment $payment, DonationReceiptImageService $images)
    {
        abort_unless($payment->user_id === auth()->id() || auth()->user()?->is_admin, 404);
        abort_unless($payment->isPaid(), 404);

        $path = $images->absolutePath($payment);
        if (! $path) {
            $images->ensure($payment->fresh(['user', 'user.memberProfile']));
            $payment->refresh();
            $path = $images->absolutePath($payment);
        }

        abort_unless($path && is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'private, max-age=600',
        ]);
    }

    public function receiptDownload(Payment $payment, DonationReceiptImageService $images)
    {
        abort_unless($payment->user_id === auth()->id() || auth()->user()?->is_admin, 404);
        abort_unless($payment->isPaid(), 404);

        $images->ensure($payment->fresh(['user', 'user.memberProfile']));
        $payment->refresh();
        $path = $images->absolutePath($payment);
        abort_unless($path && is_file($path), 404);

        return response()->download($path, $payment->receipt_no.'-receipt.jpg', [
            'Content-Type' => 'image/jpeg',
        ]);
    }

    private function uniqueReceiptNo(): string
    {
        do {
            $code = 'SMR-'.str_pad((string) (Payment::query()->count() + 1), 6, '0', STR_PAD_LEFT);
            // fallback unique if collision
            if (Payment::where('receipt_no', $code)->exists()) {
                $code = 'SMR-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
            }
        } while (Payment::where('receipt_no', $code)->exists());

        return $code;
    }
}
