<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'cover_image',
        'video_url',
        'status',
        'author_id',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'post_category');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'post_tag');
    }

    public function scopeNonVideo($query)
    {
        return $query->whereNull('video_url')->orWhere('video_url', '');
    }

    public function scopeVideo($query)
    {
        return $query->whereNotNull('video_url')->where('video_url', '!=', '');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function views()
    {
        return $this->hasMany(PostView::class);
    }

    public function scopeWithCategory($query)
    {
        return $query->whereHas('categories');
    }

    public function isUsedInMenu(): bool
    {
        return Menu::where('link', '/posts/'.$this->slug)->exists();
    }
}
