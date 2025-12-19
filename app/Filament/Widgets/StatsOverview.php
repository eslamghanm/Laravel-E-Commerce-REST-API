<?php

namespace App\Filament\Widgets;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Revenue', '$' . number_format(Order::sum('total'), 2))
                ->description('Total earnings from orders')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),
            
            Stat::make('Total Orders', Order::count())
                ->description('Total number of orders placed')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary'),
            
            Stat::make('Active Carts', CartItem::distinct('user_id')->count())
                ->description('Users with items in cart')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('info'),

            Stat::make('Total Products', Product::count())
                ->description('Total available products')
                ->descriptionIcon('heroicon-m-cube')
                ->color('warning'),
        ];
    }
}
