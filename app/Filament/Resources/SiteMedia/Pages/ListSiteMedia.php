<?php

namespace App\Filament\Resources\SiteMedia\Pages;

use App\Filament\Resources\SiteMedia\SiteMediaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSiteMedia extends ListRecords
{
    protected static string $resource = SiteMediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
