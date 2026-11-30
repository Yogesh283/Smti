<?php

namespace App\Services;

use App\Models\ItemOffer;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppReceiptService
{
    public function sendPaymentReceipt(?User $user, Payment $payment): array
    {
        $name = $payment->displayName();
        $mobileRaw = $payment->displayMobile() ?: $user?->mobile;
        $project = $payment->project;
        $words = AmountInWords::hindi((int) $payment->amount);
        $link = url('/receipt/'.$payment->id);

        $text = "नमस्कार {$name},\n"
            ."श्रीराम फुलमाली समाज कल्याण समिति\n"
            ."रसीद क्र.: {$payment->receipt_no}\n"
            .'राशि: ₹'.$payment->amount." ({$words})\n"
            ."प्रोजेक्ट: {$project}\n"
            .'तरीका: '.$payment->method."\n"
            ."रसीद देखें / डाउनलोड: {$link}\n"
            .'दान के लिए हार्दिक धन्यवाद।';

        return $this->dispatchToMobile((string) $mobileRaw, $text, function (string $status, ?string $error = null) use ($payment) {
            $payment->whatsapp_status = $status;
            $payment->whatsapp_error = $error;
            $payment->whatsapp_sent_at = $status === 'sent' ? now() : null;
            $payment->save();
        });
    }

    public function sendIdCard(User $user, string $memberCode): array
    {
        $link = url('/member');
        $text = "नमस्कार {$user->name},\n"
            ."श्रीराम फुलमाली समाज कल्याण समिति\n"
            ."आपका सदस्य पहचान पत्र तैयार है।\n"
            ."सदस्य कोड: {$memberCode}\n"
            ."कार्ड देखें / डाउनलोड: {$link}\n"
            .'धन्यवाद।';

        return $this->dispatchToMobile((string) $user->mobile, $text, function () {});
    }

    public function sendItemOfferReceipt(User $user, ItemOffer $offer): array
    {
        $purpose = $offer->purpose ?: 'सामान्य सेवा';
        $text = "नमस्कार {$user->name},\n"
            ."श्रीराम फुलमाली समाज कल्याण समिति\n"
            ."वस्तु दान सूची प्राप्त हुई।\n"
            ."उद्देश्य: {$purpose}\n"
            ."सूची: {$offer->items_text}\n"
            .($offer->quantity_note ? "नोट: {$offer->quantity_note}\n" : '')
            ."स्थिति: {$offer->status}\n"
            .'पेज: '.url('/item-offer')."\n"
            .'धन्यवाद। ट्रस्ट बाद में संपर्क करेगा।';

        return $this->dispatchToMobile((string) $user->mobile, $text, function (string $status, ?string $error = null) use ($offer) {
            $offer->whatsapp_status = $status;
            $offer->whatsapp_error = $error;
            $offer->whatsapp_sent_at = $status === 'sent' ? now() : null;
            $offer->save();
        });
    }

    private function dispatchToMobile(string $mobileRaw, string $text, callable $persist): array
    {
        $mobile = preg_replace('/\D+/', '', $mobileRaw);
        if (strlen($mobile) === 10) {
            $mobile = '91'.$mobile;
        }

        if (strlen($mobile) < 10) {
            $persist('failed', 'Missing mobile');

            return ['status' => 'failed', 'wa_me' => null, 'message' => 'no_mobile'];
        }

        $waMe = 'https://wa.me/'.$mobile.'?text='.rawurlencode($text);
        $enabled = (bool) config('services.whatsapp.enabled');
        $token = (string) config('services.whatsapp.token');
        $phoneId = (string) config('services.whatsapp.phone_number_id');

        if (! $enabled || $token === '' || $phoneId === '') {
            Log::info('whatsapp_receipt_local', [
                'to' => $mobile,
                'preview' => mb_substr($text, 0, 180),
            ]);
            $persist('local_logged', 'WhatsApp Business API keys not configured');

            return [
                'status' => 'local_logged',
                'wa_me' => $waMe,
                'message' => 'local_only',
            ];
        }

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->post("https://graph.facebook.com/v19.0/{$phoneId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to' => $mobile,
                    'type' => 'text',
                    'text' => ['body' => $text],
                ]);

            if (! $response->successful()) {
                $error = mb_substr($response->body(), 0, 240);
                $persist('failed', $error);

                return [
                    'status' => 'failed',
                    'wa_me' => $waMe,
                    'message' => 'send_failed',
                ];
            }

            $persist('sent');

            return [
                'status' => 'sent',
                'wa_me' => $waMe,
                'message' => 'sent',
            ];
        } catch (\Throwable $e) {
            $persist('failed', mb_substr($e->getMessage(), 0, 240));

            return [
                'status' => 'failed',
                'wa_me' => $waMe,
                'message' => 'send_failed',
            ];
        }
    }
}
