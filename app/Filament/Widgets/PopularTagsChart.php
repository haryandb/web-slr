<?php

namespace App\Filament\Widgets;

use App\Models\Tag;
use Filament\Widgets\ChartWidget;

class PopularTagsChart extends ChartWidget
{
    protected static ?string $heading = 'Tag Terpopuler';

    protected function getData(): array
    {
        $tags = Tag::withCount('posts')
            ->orderByDesc('posts_count')
            ->limit(6)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Postingan',
                    'data' => $tags->pluck('posts_count')->toArray(),
                ],
            ],
            'labels' => $tags->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
