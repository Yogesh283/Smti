<?php

namespace App\Filament\Resources\FundExpenses\Pages;

use App\Filament\Resources\FundExpenses\FundExpenseResource;
use App\Models\FundExpense;
use App\Models\Payment;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFundExpenses extends ListRecords
{
    protected static string $resource = FundExpenseResource::class;

    protected function getHeaderActions(): array
    {
        $income = (int) Payment::query()->where('status', 'paid')->sum('amount');
        $spent = (int) FundExpense::query()->sum('amount');

        return [
            CreateAction::make()
                ->label('नया खर्च लिखें')
                ->extraAttributes([
                    'title' => 'आय ₹ '.number_format($income).' · खर्च ₹ '.number_format($spent).' · शेष ₹ '.number_format($income - $spent),
                ]),
        ];
    }

    public function getHeading(): string
    {
        $income = (int) Payment::query()->where('status', 'paid')->sum('amount');
        $spent = (int) FundExpense::query()->sum('amount');

        return 'खर्च रजिस्टर · कुल आय ₹'.number_format($income).' · कुल खर्च ₹'.number_format($spent).' · शेष ₹'.number_format($income - $spent);
    }
}
