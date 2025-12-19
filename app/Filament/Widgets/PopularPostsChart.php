<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PopularPostsChart extends ChartWidget
{
    protected static ?string $heading = 'Postingan Terpopuler';

    protected function getData(): array
    {
        $popularPosts = Post::select('title', DB::raw('COUNT(post_views.id) as view_count'))
            ->leftJoin('post_views', 'posts.id', '=', 'post_views.post_id')
            ->groupBy('posts.id', 'posts.title')
            ->orderByDesc('view_count')
            ->limit(6)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Dilihat',
                    'data' => $popularPosts->pluck('view_count')->toArray(),
                ],
            ],
            'labels' => $popularPosts->pluck('title')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
