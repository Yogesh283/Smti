<?php

namespace App\Filament\Resources\MemberRanks\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MemberRanksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('code')->searchable()->sortable(),
                TextColumn::make('name_hi')->label('Hindi')->searchable(),
                TextColumn::make('name_en')->label('English')->searchable(),
                IconColumn::make('is_special')->boolean()->label('Special'),
                IconColumn::make('is_active')->boolean(),
                TextColumn::make('sort_order')->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
