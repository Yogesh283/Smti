<?php

namespace App\Filament\Resources\FundExpenses\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FundExpensesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('serial_no')
            ->columns([
                TextColumn::make('serial_no')->label('#')->sortable(),
                TextColumn::make('spent_on')->label('Date')->date('d-m-Y')->sortable(),
                TextColumn::make('purpose')->label('Use of funds')->searchable()->wrap(),
                TextColumn::make('amount')->label('Amount')->money('INR')->sortable(),
                TextColumn::make('project_slug')->label('Project')->toggleable(),
                TextColumn::make('note')->limit(40)->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
