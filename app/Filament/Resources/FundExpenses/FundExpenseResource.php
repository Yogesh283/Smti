<?php

namespace App\Filament\Resources\FundExpenses;

use App\Filament\Resources\FundExpenses\Pages\CreateFundExpense;
use App\Filament\Resources\FundExpenses\Pages\EditFundExpense;
use App\Filament\Resources\FundExpenses\Pages\ListFundExpenses;
use App\Filament\Resources\FundExpenses\Schemas\FundExpenseForm;
use App\Filament\Resources\FundExpenses\Tables\FundExpensesTable;
use App\Models\FundExpense;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FundExpenseResource extends Resource
{
    protected static ?string $model = FundExpense::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Expense register';

    protected static ?string $modelLabel = 'Expense';

    protected static ?string $pluralModelLabel = 'Expenses';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return FundExpenseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FundExpensesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFundExpenses::route('/'),
            'create' => CreateFundExpense::route('/create'),
            'edit' => EditFundExpense::route('/{record}/edit'),
        ];
    }
}
