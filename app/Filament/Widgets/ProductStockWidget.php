<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\Widget;

class ProductStockWidget extends Widget
{
    protected string $view = 'filament.widgets.product-stock-widget';

    protected int|string|array $columnSpan = 'full';

    public int $totalProduct = 0;

    public int $totalStock = 0;

    public int $stockHabis = 0;

    public function mount(): void
    {
        $this->loadStats();
    }

    public function refreshStats(): void
    {
        $this->loadStats();
    }

    protected function loadStats(): void
    {
        $this->totalProduct = (int) Product::query()->count();
        $this->totalStock = (int) Product::query()->sum('stock');
        $this->stockHabis = (int) Product::query()->where('stock', 0)->count();
    }
}
