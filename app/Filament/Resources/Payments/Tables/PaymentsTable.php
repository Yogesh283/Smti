<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Models\Payment;
use App\Services\DonationReceiptImageService;
use App\Services\ReceiptSerialService;
use App\Services\WhatsAppReceiptService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('receipt_no')
                    ->label('रसीद')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('donor_name')
                    ->label('नाम')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('donor_mobile')
                    ->label('मोबाइल')
                    ->searchable(),
                TextColumn::make('amount')
                    ->label('राशि')
                    ->money('INR')
                    ->sortable(),
                TextColumn::make('donated_items')
                    ->label('दान की वस्तु')
                    ->placeholder('—')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('donor_address')
                    ->label('पता')
                    ->wrap()
                    ->limit(40)
                    ->toggleable(),
                TextColumn::make('utr')
                    ->label('UTR')
                    ->searchable()
                    ->copyable()
                    ->placeholder('—'),
                TextColumn::make('source')
                    ->label('स्रोत')
                    ->badge(),
                TextColumn::make('project')
                    ->label('प्रोजेक्ट')
                    ->searchable(),
                TextColumn::make('whatsapp_status')
                    ->label('WhatsApp')
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('स्थिति')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'rejected', 'failed' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('paid_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('pay_status')
                    ->label('स्थिति')
                    ->attribute('status')
                    ->options([
                        'pending' => 'Pending (अप्रूव बाकी)',
                        'paid' => 'Paid / Approved',
                        'rejected' => 'Rejected',
                        'failed' => 'Failed',
                    ]),
                SelectFilter::make('source')
                    ->options([
                        'online' => 'Online',
                        'physical' => 'Physical',
                    ]),
                SelectFilter::make('today')
                    ->label('Date')
                    ->options([
                        'today' => 'Paid today',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (($data['value'] ?? null) === 'today') {
                            return $query->whereDate('paid_at', today());
                        }

                        return $query;
                    }),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve UTR')
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->requiresConfirmation()
                    ->modalHeading('Approve this UTR payment?')
                    ->modalDescription(fn (Payment $record): string => 'UTR: '.($record->utr ?: '—').' · ₹'.$record->amount.' · '.$record->displayName())
                    ->visible(fn (Payment $record): bool => $record->status === 'pending')
                    ->action(function (Payment $record): void {
                        $record->status = 'paid';
                        $record->paid_at = now();
                        $record->donated_on = $record->donated_on ?: now()->toDateString();
                        $record->approved_at = now();
                        $record->approved_by = auth()->id();
                        $record->note = 'Approved after UTR match by admin.';
                        $record->gateway = 'upi_qr';
                        $record->save();

                        app(ReceiptSerialService::class)->assignOnPaid($record);
                        $record->refresh();

                        try {
                            app(DonationReceiptImageService::class)->generate($record->fresh(['user.memberProfile']));
                        } catch (\Throwable $e) {
                            report($e);
                        }

                        app(WhatsAppReceiptService::class)->sendPaymentReceipt($record->user, $record->fresh());

                        Notification::make()
                            ->title('Payment approved · receipt '.$record->receipt_no)
                            ->success()
                            ->send();
                    }),
                Action::make('resendWhatsApp')
                    ->label('Resend WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->visible(fn (Payment $record): bool => $record->isPaid())
                    ->action(function (Payment $record): void {
                        $result = app(WhatsAppReceiptService::class)->sendPaymentReceipt($record->user, $record);
                        Notification::make()
                            ->title('WhatsApp: '.($result['status'] ?? 'done'))
                            ->success()
                            ->send();
                    }),
                Action::make('reject')
                    ->label('Reject')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->requiresConfirmation()
                    ->visible(fn (Payment $record): bool => $record->status === 'pending')
                    ->action(function (Payment $record): void {
                        $record->status = 'rejected';
                        $record->approved_at = now();
                        $record->approved_by = auth()->id();
                        $record->note = 'Rejected by admin (UTR mismatch / invalid).';
                        $record->save();

                        Notification::make()
                            ->title('Payment rejected')
                            ->danger()
                            ->send();
                    }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
