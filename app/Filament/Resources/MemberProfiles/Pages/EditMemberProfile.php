<?php

namespace App\Filament\Resources\MemberProfiles\Pages;

use App\Filament\Resources\MemberProfiles\MemberProfileResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditMemberProfile extends EditRecord
{
    protected static string $resource = MemberProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadIdPdf')
                ->label('Download ID PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn (): string => url('/xyz/member-profiles/'.$this->record->id.'/id-card.pdf'))
                ->openUrlInNewTab()
                ->visible(fn (): bool => filled($this->record->member_code)),
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['photo_path'] = $data['photo_path'] ?? '';
        $data['aadhaar_last4'] = $data['aadhaar_last4'] ?? '';
        $data['membership_amount'] = $data['membership_amount'] ?? 100;

        return $data;
    }
}
