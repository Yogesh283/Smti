<?php

namespace App\Filament\Resources\DepositSettings;

use App\Filament\Resources\DepositSettings\Pages\CreateDepositSetting;
use App\Filament\Resources\DepositSettings\Pages\EditDepositSetting;
use App\Filament\Resources\DepositSettings\Pages\ListDepositSettings;
use App\Filament\Resources\DepositSettings\Schemas\DepositSettingForm;
use App\Filament\Resources\DepositSettings\Tables\DepositSettingsTable;
use App\Models\DepositSetting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class DepositSettingResource extends Resource
{
    protected static ?string $model = DepositSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQrCode;

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Deposit QR';

    protected static ?string $modelLabel = 'Deposit QR';

    protected static ?string $pluralModelLabel = 'Deposit QR';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return DepositSettingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DepositSettingsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDepositSettings::route('/'),
            'create' => CreateDepositSetting::route('/create'),
            'edit' => EditDepositSetting::route('/{record}/edit'),
        ];
    }
}
