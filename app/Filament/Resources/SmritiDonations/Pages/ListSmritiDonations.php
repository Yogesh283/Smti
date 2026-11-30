<?php

namespace App\Filament\Resources\SmritiDonations\Pages;

use App\Filament\Resources\SmritiDonations\SmritiDonationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSmritiDonations extends ListRecords
{
    protected static string $resource = SmritiDonationResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
