<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Productos Activos', Product::where('is_active', true)->count())
                ->description('Catálogo actual')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('success'),

            Stat::make('Solicitudes Pendientes', Inquiry::where('status', 'pending')->count())
                ->description('Requieren atención')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('warning'),

            Stat::make('Pedidos del Mes', Order::whereMonth('created_at', now()->month)->count())
                ->description('Este mes')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),

            Stat::make('Usuarios Registrados', User::count())
                ->description('Total de cuentas')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
        ];
    }
}
