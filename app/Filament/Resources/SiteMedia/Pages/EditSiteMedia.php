<?php

namespace App\Filament\Resources\SiteMedia\Pages;

use App\Filament\Resources\SiteMedia\SiteMediaResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSiteMedia extends EditRecord
{
    protected static string $resource = SiteMediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
