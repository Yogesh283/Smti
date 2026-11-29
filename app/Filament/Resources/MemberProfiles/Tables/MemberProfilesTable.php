<?php

namespace App\Filament\Resources\MemberProfiles\Tables;

use App\Models\MemberProfile;
use App\Models\MemberRank;
use App\Services\MemberIdService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MemberProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('user.name')
                    ->label('Member')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('member_code')
                    ->label('Member ID')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('user.mobile')
                    ->label('Mobile')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('rank.name_hi')
                    ->label('Rank')
                    ->badge()
                    ->placeholder('सदस्य'),
                TextColumn::make('membership_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'active' => 'success',
                        'expired' => 'danger',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'active' => 'Active',
                        'expired' => 'Expired',
                        default => 'Pending',
                    }),
                IconColumn::make('admin_issued')
                    ->boolean()
                    ->label('Admin ID'),
                TextColumn::make('joined_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('kyc_verified_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('membership_status')
                    ->options([
                        'active' => 'Active',
                        'pending' => 'Pending',
                        'expired' => 'Expired',
                    ]),
            ])
            ->recordActions([
                Action::make('downloadIdPdf')
                    ->label('ID PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (MemberProfile $record): string => url('/xyz/member-profiles/'.$record->id.'/id-card.pdf'))
                    ->openUrlInNewTab()
                    ->visible(fn (MemberProfile $record): bool => filled($record->member_code)),
                Action::make('activate')
                    ->label('Activate')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (MemberProfile $record): bool => $record->membership_status !== 'active')
                    ->requiresConfirmation()
                    ->action(function (MemberProfile $record): void {
                        $record->membership_status = 'active';
                        $record->joined_at = $record->joined_at ?: now();
                        $record->save();
                        Notification::make()->title('Membership activated')->success()->send();
                    }),
                Action::make('deactivate')
                    ->label('Deactivate')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (MemberProfile $record): bool => $record->membership_status === 'active')
                    ->requiresConfirmation()
                    ->action(function (MemberProfile $record): void {
                        $record->membership_status = 'expired';
                        $record->save();
                        Notification::make()->title('Membership deactivated')->success()->send();
                    }),
                Action::make('assignRank')
                    ->label('Set rank')
                    ->icon('heroicon-o-star')
                    ->form([
                        Select::make('rank_id')
                            ->label('Rank')
                            ->options(fn () => MemberRank::query()->where('is_active', true)->orderBy('sort_order')->pluck('name_hi', 'id'))
                            ->required(),
                    ])
                    ->action(function (MemberProfile $record, array $data): void {
                        $record->rank_id = $data['rank_id'];
                        $record->admin_issued = true;
                        $record->issued_by = auth()->id();

                        if (! filled($record->member_code)) {
                            app(MemberIdService::class)->ensureUniqueCode(
                                $record,
                                MemberRank::find($data['rank_id'])?->code ?: 'SM'
                            );
                        }

                        $record->save();

                        Notification::make()->title('Rank saved on member ID')->success()->send();
                    }),
                Action::make('ensureId')
                    ->label('Ensure ID code')
                    ->icon('heroicon-o-identification')
                    ->requiresConfirmation()
                    ->modalDescription('Creates a member code only if missing. Existing codes are never replaced.')
                    ->action(function (MemberProfile $record): void {
                        $rankCode = $record->rank?->code ?: 'SM';
                        $code = app(MemberIdService::class)->ensureUniqueCode($record, $rankCode);
                        $record->admin_issued = true;
                        $record->issued_by = auth()->id();
                        $record->kyc_verified_at = $record->kyc_verified_at ?: now();
                        $record->joined_at = $record->joined_at ?: now();
                        $record->membership_amount = $record->membership_amount ?: 100;
                        if ($record->photo_path === null) {
                            $record->photo_path = '';
                        }
                        if ($record->aadhaar_last4 === null) {
                            $record->aadhaar_last4 = '';
                        }
                        $record->save();

                        Notification::make()
                            ->title('Member ID: '.$code)
                            ->success()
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
