<?php

namespace App\Filament\Resources\MemberRanks;

use App\Filament\Resources\MemberRanks\Pages\CreateMemberRank;
use App\Filament\Resources\MemberRanks\Pages\EditMemberRank;
use App\Filament\Resources\MemberRanks\Pages\ListMemberRanks;
use App\Filament\Resources\MemberRanks\Schemas\MemberRankForm;
use App\Filament\Resources\MemberRanks\Tables\MemberRanksTable;
use App\Models\MemberRank;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MemberRankResource extends Resource
{
    protected static ?string $model = MemberRank::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static string|UnitEnum|null $navigationGroup = 'Members';

    protected static ?string $navigationLabel = 'Special ranks';

    protected static ?string $modelLabel = 'Rank';

    protected static ?string $pluralModelLabel = 'Special ranks';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return MemberRankForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MemberRanksTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMemberRanks::route('/'),
            'create' => CreateMemberRank::route('/create'),
            'edit' => EditMemberRank::route('/{record}/edit'),
        ];
    }
}
