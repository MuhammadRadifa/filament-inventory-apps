<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockProductsWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Stock attention needed')
            ->description('Products with five or fewer units available, ordered by the most urgent.')
            ->query(
                Product::query()
                    ->with('category')
                    ->where('is_active', true)
                    ->where('stock', '<=', 5)
                    ->orderBy('stock')
                    ->orderBy('name'),
            )
            ->columns([
                TextColumn::make('name')
                    ->description(fn (Product $record): string => $record->code)
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label('Category')
                    ->placeholder('Uncategorized'),
                TextColumn::make('stock')
                    ->label('Available')
                    ->badge()
                    ->formatStateUsing(fn (int $state): string => number_format($state).' units')
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'danger',
                        $state <= 2 => 'warning',
                        default => 'primary',
                    }),
                TextColumn::make('price')
                    ->label('Price')
                    ->money('IDR', divideBy: 1),
            ])
            ->recordUrl(fn (Product $record): string => ProductResource::getUrl('edit', ['record' => $record]))
            ->headerActions([
                Action::make('viewProducts')
                    ->label('View inventory')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(ProductResource::getUrl('index')),
            ])
            ->emptyStateHeading('Stock levels look healthy')
            ->emptyStateDescription('No active products have five or fewer units remaining.')
            ->emptyStateIcon(Heroicon::OutlinedCheckCircle);
    }
}
