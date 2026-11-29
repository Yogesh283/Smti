<?php

namespace App\Filament\Resources\MemberRanks\Pages;

use App\Filament\Resources\MemberRanks\MemberRankResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMemberRanks extends ListRecords
{
    protected static string $resource = MemberRankResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
