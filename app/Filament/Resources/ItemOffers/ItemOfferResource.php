<?php

namespace App\Filament\Resources\ItemOffers;

use App\Filament\Resources\ItemOffers\Pages\CreateItemOffer;
use App\Filament\Resources\ItemOffers\Pages\EditItemOffer;
use App\Filament\Resources\ItemOffers\Pages\ListItemOffers;
use App\Filament\Resources\ItemOffers\Pages\ViewItemOffer;
use App\Filament\Resources\ItemOffers\Schemas\ItemOfferForm;
use App\Filament\Resources\ItemOffers\Schemas\ItemOfferInfolist;
use App\Filament\Resources\ItemOffers\Tables\ItemOffersTable;
use App\Models\ItemOffer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ItemOfferResource extends Resource
{
    protected static ?string $model = ItemOffer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGift;

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Item offers';

    protected static ?string $modelLabel = 'Item offer';

    protected static ?string $pluralModelLabel = 'Item offers';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return ItemOfferForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ItemOfferInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ItemOffersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListItemOffers::route('/'),
            'create' => CreateItemOffer::route('/create'),
            'view' => ViewItemOffer::route('/{record}'),
            'edit' => EditItemOffer::route('/{record}/edit'),
        ];
    }
}
