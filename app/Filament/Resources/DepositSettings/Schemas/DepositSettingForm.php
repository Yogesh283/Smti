<?php

namespace App\Filament\Resources\DepositSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DepositSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('qr_path')
                    ->label('UPI QR image')
                    ->disk('public')
                    ->directory('deposit')
                    ->image()
                    ->visibility('public')
                    ->required(),
                TextInput::make('upi_id')
                    ->label('UPI ID (optional)')
                    ->maxLength(120),
                TextInput::make('account_name')
                    ->label('Account / payee name')
                    ->maxLength(160),
                TextInput::make('note')
                    ->label('Note under QR')
                    ->maxLength(255),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}
