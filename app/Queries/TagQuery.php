<?php

namespace App\Queries;

class TagQuery
{
    public static function popularTags($limit = 5)
    {
        return \App\Models\Tag::withCount('posts')
            ->orderBy('posts_count', 'desc')
            ->take($limit)
            ->get();
    }
}
