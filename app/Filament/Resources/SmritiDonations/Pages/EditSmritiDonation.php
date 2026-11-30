<?php

namespace App\Filament\Resources\SmritiDonations\Pages;

use App\Filament\Resources\SmritiDonations\SmritiDonationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSmritiDonation extends EditRecord
{
    protected static string $resource = SmritiDonationResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
