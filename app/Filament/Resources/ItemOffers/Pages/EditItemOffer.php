<?php

namespace App\Filament\Resources\ItemOffers\Pages;

use App\Filament\Resources\ItemOffers\ItemOfferResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditItemOffer extends EditRecord
{
    protected static string $resource = ItemOfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
