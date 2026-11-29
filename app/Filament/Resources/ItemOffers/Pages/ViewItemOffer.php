<?php

namespace App\Filament\Resources\ItemOffers\Pages;

use App\Filament\Resources\ItemOffers\ItemOfferResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewItemOffer extends ViewRecord
{
    protected static string $resource = ItemOfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
