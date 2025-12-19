<?php

namespace App\ViewModels;

use App\Models\Category;
use App\Models\Tag;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PostSearchViewModel
{
    public function __construct(
        public LengthAwarePaginator $posts,
        public Collection $popularPostsThisWeek,
        public ?Category $category = null,
        public ?Tag $tag = null,
        public ?string $searchQuery = null,
        public ?Collection $profilPosts = null
    ) {}

    public function title(): string
    {
        if ($this->category) {
            return 'Artikel dalam kategori: "'.$this->category->name.'"';
        }

        if ($this->tag) {
            return 'Artikel dengan tag: "'.$this->tag->name.'"';
        }

        if ($this->searchQuery) {
            return 'Hasil untuk "'.$this->searchQuery.'"';
        }

        return 'Search Results';
    }
}
