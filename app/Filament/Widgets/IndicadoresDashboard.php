<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class IndicadoresDashboard extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Condomínios', '12')
                ->description('Condomínios geridos')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('primary'),

            Stat::make('Frações', '148')
                ->description('Frações registadas')
                ->descriptionIcon('heroicon-m-home')
                ->color('success'),

            Stat::make('Ocorrências abertas', '8')
                ->description('Necessitam de acompanhamento')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('warning'),

            Stat::make('Quotas pendentes', '24')
                ->description('Aguardam pagamento')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('danger'),
        ];
    }
}