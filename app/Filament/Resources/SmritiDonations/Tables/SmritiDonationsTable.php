<?php

namespace App\Filament\Resources\SmritiDonations\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SmritiDonationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('donated_on', 'desc')
            ->columns([
                TextColumn::make('departed_name')->searchable(),
                TextColumn::make('donor_name')->searchable(),
                TextColumn::make('kind')->badge(),
                TextColumn::make('amount')->money('INR'),
                TextColumn::make('item_name'),
                TextColumn::make('receipt_no')->searchable(),
                TextColumn::make('donated_on')->date(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
