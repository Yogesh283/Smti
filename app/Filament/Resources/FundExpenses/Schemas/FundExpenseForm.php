<?php

namespace App\Filament\Resources\FundExpenses\Schemas;

use App\Models\FundExpense;
use App\Models\Project;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FundExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('serial_no')
                ->label('Serial no')
                ->numeric()
                ->required()
                ->default(fn () => FundExpense::nextSerial())
                ->unique(ignoreRecord: true),
            DatePicker::make('spent_on')
                ->label('Date')
                ->required()
                ->default(now()),
            TextInput::make('purpose')
                ->label('Use of funds / purpose')
                ->required()
                ->maxLength(255),
            TextInput::make('amount')
                ->label('Amount (₹)')
                ->numeric()
                ->required()
                ->minValue(1),
            Select::make('project_slug')
                ->label('Related project (optional)')
                ->options(fn () => Project::query()->ordered()->pluck('title_hi', 'slug')->all())
                ->searchable(),
            Textarea::make('note')
                ->label('Remarks')
                ->columnSpanFull(),
        ]);
    }
}
