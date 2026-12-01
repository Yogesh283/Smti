<?php

namespace App\Filament\Resources\FundExpenses\Pages;

use App\Filament\Resources\FundExpenses\FundExpenseResource;
use App\Models\FundExpense;
use Filament\Resources\Pages\CreateRecord;

class CreateFundExpense extends CreateRecord
{
    protected static string $resource = FundExpenseResource::class;

    public function getTitle(): string
    {
        return 'नया खर्च लिखें';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['serial_no'] = $data['serial_no'] ?? FundExpense::nextSerial();
        $data['created_by'] = auth()->id();

        return $data;
    }
}
