<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductStockWidget extends StatsOverviewWidget
{
    protected ?string $heading = 'Inventory overview';

    protected ?string $description = 'A live summary of your product catalog and stock health.';

    protected ?string $pollingInterval = '30s';

    protected int|array|null $columns = 4;

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $products = Product::query();

        $totalProducts = (clone $products)->count();
        $activeProducts = (clone $products)->active()->count();
        $totalUnits = (clone $products)->sum('stock');
        $lowStockProducts = (clone $products)
            ->whereBetween('stock', [1, 5])
            ->count();
        $outOfStockProducts = (clone $products)->outOfStock()->count();

        return [
            Stat::make('Total products', number_format($totalProducts))
                ->description(number_format($activeProducts).' active products')
                ->descriptionIcon(Heroicon::OutlinedCheckCircle)
                ->color('primary')
                ->chartColor('primary')
                ->icon(Heroicon::OutlinedCube),
            Stat::make('Units in stock', number_format($totalUnits))
                ->description('Across all products')
                ->descriptionIcon(Heroicon::OutlinedArchiveBox)
                ->color('success')
                ->chartColor('success')
                ->icon(Heroicon::OutlinedSquare2Stack),
            Stat::make('Low stock', number_format($lowStockProducts))
                ->description('1 to 5 units remaining')
                ->descriptionIcon(Heroicon::OutlinedExclamationTriangle)
                ->color($lowStockProducts > 0 ? 'warning' : 'success')
                ->chartColor($lowStockProducts > 0 ? 'warning' : 'success')
                ->icon(Heroicon::OutlinedExclamationCircle),
            Stat::make('Out of stock', number_format($outOfStockProducts))
                ->description($outOfStockProducts > 0 ? 'Needs replenishment' : 'All products available')
                ->descriptionIcon($outOfStockProducts > 0 ? Heroicon::OutlinedXCircle : Heroicon::OutlinedCheckCircle)
                ->color($outOfStockProducts > 0 ? 'danger' : 'success')
                ->chartColor($outOfStockProducts > 0 ? 'danger' : 'success')
                ->icon(Heroicon::OutlinedNoSymbol),
        ];
    }
}
