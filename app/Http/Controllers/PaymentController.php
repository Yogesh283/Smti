<?php

namespace App\Http\Controllers;

use App\Models\DepositSetting;
use App\Models\Payment;
use App\Models\Project;
use App\Services\AmountInWords;
use App\Services\DonationReceiptImageService;
use App\Services\ProjectCatalog;
use App\Services\ReceiptSerialService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    private const METHODS = ['upi', 'card', 'netbanking', 'wallet', 'cash', 'bank'];

    public function donate(ProjectCatalog $catalog)
    {
        return view('website.donate', [
            'projects' => $catalog->runningForDonate(),
        ]);
    }

    public function payment(Request $request, ProjectCatalog $catalog)
    {
        $slug = (string) $request->query('project');
        $project = $catalog->findBySlug($slug);
        abort_unless($project && $project->canDonate(), 404);

        return view('website.payment', [
            'type' => 'donation',
            'amount' => $request->query('amount'),
            'project' => $project,
            'method' => $request->query('method', 'upi'),
            'deposit' => DepositSetting::current(),
        ]);
    }

    public function confirm(Request $request, ProjectCatalog $catalog)
    {
        $runningSlugs = $catalog->runningForDonate()->pluck('slug')->all();

        $request->merge([
            'amount' => (int) preg_replace('/\D+/', '', (string) $request->input('amount')),
            'utr' => strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $request->input('utr'))),
            'donor_name' => trim((string) $request->input('donor_name')),
            'donor_mobile' => preg_replace('/\D+/', '', (string) $request->input('donor_mobile')),
            'donor_address' => mb_substr(trim((string) $request->input('donor_address')), 0, 250),
            'donated_items' => mb_substr(trim((string) $request->input('donated_items')), 0, 255),
            'method' => $request->input('method') ?: 'upi',
        ]);

        $data = $request->validate([
            'project' => ['required', Rule::in($runningSlugs ?: ['__none__'])],
            'amount' => ['nullable', 'integer', 'min:0', 'max:500000'],
            'donated_items' => ['nullable', 'string', 'max:255'],
            'method' => ['required', Rule::in(self::METHODS)],
            'utr' => ['required', 'string', 'min:6', 'max:64', 'unique:payments,utr'],
            'donor_name' => ['required', 'string', 'max:120'],
            'donor_mobile' => ['required', 'string', 'min:10', 'max:15'],
            'donor_address' => ['nullable', 'string', 'max:250'],
            'donor_photo' => ['nullable', 'image', 'max:8192'],
            'show_mobile_public' => ['nullable', 'boolean'],
            'show_photo_public' => ['nullable', 'boolean'],
        ]);

        if ((int) ($data['amount'] ?? 0) < 1 && blank($data['donated_items'] ?? null)) {
            return back()->withInput()->withErrors([
                'amount' => 'राशि या दान की वस्तु (सीमेंट, ईंट आदि) में से कम से कम एक भरें।',
            ]);
        }
        $data['amount'] = (int) ($data['amount'] ?? 0);

        $photoPath = null;
        if ($request->hasFile('donor_photo')) {
            try {
                $photoPath = $request->file('donor_photo')->store('donors', 'public');
            } catch (\Throwable $e) {
                report($e);
            }
        }

        try {
            $payment = DB::transaction(function () use ($request, $data, $photoPath) {
                return Payment::create([
                    'user_id' => $request->user()?->id,
                    'donor_name' => $data['donor_name'],
                    'donor_mobile' => $data['donor_mobile'],
                    'donor_address' => $data['donor_address'] ?? null,
                    'donor_photo_path' => $photoPath,
                    'show_mobile_public' => (bool) ($data['show_mobile_public'] ?? false),
                    'show_photo_public' => (bool) ($photoPath && ($data['show_photo_public'] ?? true)),
                    'show_on_donor_list' => true,
                    'type' => 'donation',
                    'source' => 'online',
                    'project' => $data['project'],
                    'amount' => $data['amount'],
                    'donated_items' => filled($data['donated_items'] ?? null) ? $data['donated_items'] : null,
                    'method' => $data['method'],
                    'utr' => $data['utr'],
                    'status' => 'pending',
                    'receipt_no' => $this->tempReceiptNo(),
                    'gateway' => 'upi_qr',
                    'gateway_order_id' => 'ORD'.now()->format('ymdHis').random_int(100, 999),
                    'note' => 'Awaiting admin UTR match and approval.',
                    'donated_on' => now()->toDateString(),
                    'paid_at' => null,
                ]);
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors([
                'utr' => 'दान सेव नहीं हो सका। UTR दोबारा चेक करें या थोड़ी देर बाद कोशिश करें।',
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'pending',
                'receipt_no' => $payment->receipt_no,
                'redirect' => url('/donate/thanks?payment='.$payment->id),
                'payment_id' => $payment->id,
            ]);
        }

        return redirect()->to(url('/donate/thanks?payment='.$payment->id))
            ->with('ok', 'UTR जमा हो गया। एडमिन अप्रूव के बाद रसीद जारी होगी।');
    }

    public function thanks(Request $request)
    {
        $payment = Payment::query()->findOrFail((int) $request->query('payment'));

        return view('website.donate-thanks', ['payment' => $payment]);
    }

    public function receipt(Payment $payment, DonationReceiptImageService $images, ReceiptSerialService $serials)
    {
        abort_unless($payment->isPaid(), 404);
        $this->authorizeReceiptView($payment);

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
        abort_unless($payment->isPaid(), 404);
        $this->authorizeReceiptView($payment);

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
        abort_unless($payment->isPaid(), 404);
        $this->authorizeReceiptView($payment);

        $images->ensure($payment->fresh(['user', 'user.memberProfile']));
        $payment->refresh();
        $path = $images->absolutePath($payment);
        abort_unless($path && is_file($path), 404);

        return response()->download($path, $payment->receipt_no.'-receipt.jpg', [
            'Content-Type' => 'image/jpeg',
        ]);
    }

    public function donorPhoto(Payment $payment)
    {
        abort_unless($payment->isPaid() || auth()->user()?->is_admin, 404);

        $path = $payment->donorPhotoAbsolutePath();
        abort_unless($path, 404);

        return response()->file($path, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function myReceiptsForm()
    {
        return view('website.my-receipts');
    }

    public function myReceiptsLookup(Request $request)
    {
        $data = $request->validate([
            'mobile' => ['required', 'string', 'max:15'],
        ]);
        $mobile = preg_replace('/\D+/', '', $data['mobile']);

        $payments = Payment::query()
            ->where('status', 'paid')
            ->where(function ($q) use ($mobile) {
                $q->where('donor_mobile', $mobile)
                    ->orWhere('donor_mobile', '91'.$mobile)
                    ->orWhereHas('user', fn ($u) => $u->where('mobile', $mobile));
            })
            ->orderByRaw('CAST(receipt_no AS UNSIGNED) asc')
            ->get();

        return view('website.my-receipts', [
            'mobile' => $mobile,
            'payments' => $payments,
            'total' => $payments->sum('amount'),
        ]);
    }

    private function authorizeReceiptView(Payment $payment): void
    {
        if (auth()->user()?->is_admin) {
            return;
        }
        if (auth()->check() && $payment->user_id === auth()->id()) {
            return;
        }
        // Public token-less view for paid receipts is allowed via mobile match session later;
        // for now allow view if paid (link shared on WhatsApp).
    }

    private function tempReceiptNo(): string
    {
        do {
            $code = 'TMP-'.strtoupper(bin2hex(random_bytes(4)));
        } while (Payment::withTrashed()->where('receipt_no', $code)->exists());

        return $code;
    }
}
