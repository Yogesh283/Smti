<?php

namespace App\Filament\Resources\MemberRanks\Pages;

use App\Filament\Resources\MemberRanks\MemberRankResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMemberRank extends EditRecord
{
    protected static string $resource = MemberRankResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
