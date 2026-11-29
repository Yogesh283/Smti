<?php

namespace App\Filament\Resources\MemberRanks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MemberRankForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Rank code (for ID)')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(40)
                    ->helperText('Example: PRESIDENT, SPECIAL — used in member ID'),
                TextInput::make('name_hi')
                    ->label('Name (Hindi)')
                    ->required()
                    ->maxLength(120),
                TextInput::make('name_en')
                    ->label('Name (English)')
                    ->required()
                    ->maxLength(120),
                Toggle::make('is_special')
                    ->label('Special rank')
                    ->default(true),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->required(),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
