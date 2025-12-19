<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use App\Models\PostView;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Pengguna', User::count())
                ->description('Jumlah pengguna terdaftar')
                ->color('success'),
            Stat::make('Total Postingan', Post::count())
                ->description('Jumlah postingan yang dipublikasikan')
                ->color('primary'),
            Stat::make('Total Dilihat', PostView::count())
                ->description('Total semua postingan dilihat')
                ->color('info'),
        ];
    }
}
