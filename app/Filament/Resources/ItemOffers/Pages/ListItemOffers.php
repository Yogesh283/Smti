<?php

namespace App\Filament\Resources\ItemOffers\Pages;

use App\Filament\Resources\ItemOffers\ItemOfferResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListItemOffers extends ListRecords
{
    protected static string $resource = ItemOfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
