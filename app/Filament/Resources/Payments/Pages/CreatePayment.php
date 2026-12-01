<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use App\Services\DonationReceiptImageService;
use App\Services\ReceiptSerialService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;

    public function getTitle(): string
    {
        return 'नई कैश / दान रसीद';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['source'] = $data['source'] ?? 'physical';
        $data['type'] = $data['type'] ?? 'donation';
        $data['gateway'] = $data['gateway'] ?? 'manual';
        $data['method'] = $data['method'] ?? 'cash';
        $data['status'] = $data['status'] ?? 'paid';
        $data['show_on_donor_list'] = array_key_exists('show_on_donor_list', $data)
            ? (bool) $data['show_on_donor_list']
            : true;
        $data['show_photo_public'] = (bool) ($data['show_photo_public'] ?? true);
        $data['show_mobile_public'] = (bool) ($data['show_mobile_public'] ?? false);
        $data['donated_on'] = $data['donated_on'] ?? now()->toDateString();
        $data['paid_at'] = $data['paid_at'] ?? now();

        if (! filled($data['receipt_no'] ?? null)) {
            $data['receipt_no'] = (string) app(ReceiptSerialService::class)->nextNumber();
        }

        $data['donor_mobile'] = preg_replace('/\D+/', '', (string) ($data['donor_mobile'] ?? '')) ?: null;

        return $data;
    }

    protected function afterCreate(): void
    {
        $payment = $this->record;

        try {
            if ($payment->status === 'paid') {
                app(DonationReceiptImageService::class)->generate($payment->fresh(['user.memberProfile']));
            }
        } catch (\Throwable $e) {
            report($e);
            Notification::make()
                ->title('दान सेव हो गया, पर रसीद इमेज नहीं बनी')
                ->body($e->getMessage())
                ->warning()
                ->send();

            return;
        }

        Notification::make()
            ->title('कैश रसीद बन गई')
            ->body('रसीद नं. '.$payment->receipt_no.' · वेबसाइट पर देखने के लिए /receipt/'.$payment->id)
            ->success()
            ->send();
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'दान एंट्री सेव हो गई';
    }
}
