<?php

namespace App\Queries;

use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class PostQuery
{
    public static function trending_of_week($limit = 5)
    {
        $startDate = Carbon::now()->subWeek()->startOfDay();
        $endDate = Carbon::now();

        return Post::query()
            ->published()
            ->withCategory()
            ->withCount([
                'views' => function (Builder $query) use ($startDate, $endDate) {
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                },
            ])
            ->whereHas('views', function (Builder $query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->orderByDesc('views_count')
            ->limit($limit)
            ->get();
    }

    public static function trending($limit = 5)
    {
        return Post::query()
            ->withCategory()
            ->published()
            ->withCount('views')
            ->orderByDesc('views_count')
            ->whereHas('views')
            ->limit($limit)
            ->get();
    }

    public static function recordView(Post $post, ?int $userId = null, ?string $ip = null)
    {
        return $post->views()->create([
            'user_id' => $userId,
            'viewer_ip' => $ip,
        ]);
    }

    public static function releatedPosts(Post $post, int $limit = 5)
    {
        $categoryIds = $post->categories->pluck('id');
        $tagIds = $post->tags->pluck('id');

        return Post::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->where(function ($query) use ($categoryIds, $tagIds) {
                $query
                    ->whereHas('categories', function ($q) use ($categoryIds) {
                        $q->whereIn('categories.id', $categoryIds);
                    })
                    ->orWhereHas('tags', function ($q) use ($tagIds) {
                        $q->whereIn('tags.id', $tagIds);
                    });
            })
            ->latest('published_at')
            ->limit(8)
            ->get();
    }

    public static function latestPosts($limit = 5)
    {
        return Post::published()
            ->withCategory()
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public static function latestPostsNonVideo()
    {
        return Post::published()
            ->withCategory()
            ->nonVideo()
            ->orderBy('published_at', 'desc')
            ->paginate(10);
    }

    public static function latestVideos($limit = 4)
    {
        return Post::published()
            ->video()
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public static function profilPosts($limit = 4)
    {
        return Post::whereHas('categories', function ($query) {
            $query->where('slug', 'profil');
        })
            ->published()
            ->latest('published_at')
            ->take($limit)
            ->get();
    }
}
