<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class PaymentsChart extends ChartWidget
{
    protected ?string $heading = 'Last 7 days payments (₹)';

    protected function getData(): array
    {
        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $labels[] = $day->format('d M');
            $data[] = (int) Payment::query()
                ->where('status', 'paid')
                ->whereDate('paid_at', $day)
                ->sum('amount');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Amount',
                    'data' => $data,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
