<?php

namespace App\Filament\Widgets;

use App\Models\Complaint;
use App\Models\Feedback;
use App\Models\Payment;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PaymentStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $todayTotal = (int) Payment::query()
            ->where('status', 'paid')
            ->whereDate('paid_at', today())
            ->sum('amount');

        $allTotal = (int) Payment::query()
            ->where('status', 'paid')
            ->sum('amount');

        $todayCount = Payment::query()
            ->where('status', 'paid')
            ->whereDate('paid_at', today())
            ->count();

        return [
            Stat::make('Today payments', '₹ '.$todayTotal)
                ->description($todayCount.' paid today')
                ->color('success'),
            Stat::make('Total payments', '₹ '.$allTotal)
                ->description(Payment::query()->where('status', 'paid')->count().' paid records')
                ->color('primary'),
            Stat::make('Users', (string) User::query()->count())
                ->description('Registered accounts')
                ->color('info'),
            Stat::make('Feedback', (string) Feedback::query()->count())
                ->description('Open complaints: '.Complaint::query()->where('status', 'open')->count())
                ->color('warning'),
        ];
    }
}
