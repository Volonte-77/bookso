<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use App\Models\Purchase;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            // Statistique des Livres
            Stat::make('Livres en ligne', Book::count())
                ->description('Total du catalogue')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('success'),

            // Statistique du Chiffre d'Affaires
            Stat::make('Revenus Totaux', number_format(Purchase::sum('price_paid'), 0, '.', ' ') . ' CDF')
                ->description('Cumul des ventes')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary')
                ->chart([7, 2, 10, 3, 15, 4, 17]), // Affiche une petite courbe décorative

            // Statistique des Clients
            Stat::make('Utilisateurs', User::count())
                ->description('Clients inscrits')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
        ];
    }
}
