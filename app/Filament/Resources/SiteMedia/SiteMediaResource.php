<?php

namespace App\Filament\Resources\SiteMedia;

use App\Filament\Resources\SiteMedia\Pages\CreateSiteMedia;
use App\Filament\Resources\SiteMedia\Pages\EditSiteMedia;
use App\Filament\Resources\SiteMedia\Pages\ListSiteMedia;
use App\Filament\Resources\SiteMedia\Pages\ViewSiteMedia;
use App\Filament\Resources\SiteMedia\Schemas\SiteMediaForm;
use App\Filament\Resources\SiteMedia\Schemas\SiteMediaInfolist;
use App\Filament\Resources\SiteMedia\Tables\SiteMediaTable;
use App\Models\SiteMedia;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SiteMediaResource extends Resource
{
    protected static ?string $model = SiteMedia::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Slider & Gallery';

    protected static ?string $modelLabel = 'Media';

    protected static ?string $pluralModelLabel = 'Slider & Gallery';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return SiteMediaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SiteMediaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SiteMediaTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSiteMedia::route('/'),
            'create' => CreateSiteMedia::route('/create'),
            'view' => ViewSiteMedia::route('/{record}'),
            'edit' => EditSiteMedia::route('/{record}/edit'),
        ];
    }
}
