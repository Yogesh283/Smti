<?php

namespace App\Filament\Resources\SmritiDonations;

use App\Filament\Resources\SmritiDonations\Pages\CreateSmritiDonation;
use App\Filament\Resources\SmritiDonations\Pages\EditSmritiDonation;
use App\Filament\Resources\SmritiDonations\Pages\ListSmritiDonations;
use App\Filament\Resources\SmritiDonations\Schemas\SmritiDonationForm;
use App\Filament\Resources\SmritiDonations\Tables\SmritiDonationsTable;
use App\Models\SmritiDonation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SmritiDonationResource extends Resource
{
    protected static ?string $model = SmritiDonation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Smriti donations';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return SmritiDonationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SmritiDonationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSmritiDonations::route('/'),
            'create' => CreateSmritiDonation::route('/create'),
            'edit' => EditSmritiDonation::route('/{record}/edit'),
        ];
    }
}
