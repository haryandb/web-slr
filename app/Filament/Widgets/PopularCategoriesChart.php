<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\ChartWidget;

class PopularCategoriesChart extends ChartWidget
{
    protected static ?string $heading = 'Kategori Terpopuler';

    protected function getData(): array
    {
        $categories = Category::withCount('posts')
            ->orderByDesc('posts_count')
            ->limit(6)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Postingan',
                    'data' => $categories->pluck('posts_count')->toArray(),
                ],
            ],
            'labels' => $categories->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
