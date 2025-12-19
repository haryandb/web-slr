<?php

use App\Models\Category;
use App\Models\Menu;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a post can be created', function () {
    $user = User::factory()->create();

    $post = Post::create([
        'title' => 'Test Post',
        'slug' => 'test-post',
        'content' => 'This is a test post.',
        'excerpt' => 'Test post excerpt.',
        'cover_image' => 'test.jpg',
        'status' => 'published',
        'author_id' => $user->id,
        'published_at' => now(),
    ]);

    $this->assertDatabaseHas('posts', [
        'title' => 'Test Post',
    ]);
});

test('a post belongs to an author', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create(['author_id' => $user->id]);

    expect($post->author)->toBeInstanceOf(User::class);
    expect($post->author->id)->toEqual($user->id);
});

test('a post can have categories', function () {
    $post = Post::factory()->create();
    $category1 = Category::factory()->create();
    $category2 = Category::factory()->create();

    $post->categories()->attach([$category1->id, $category2->id]);

    expect($post->categories)->toHaveCount(2);
});

test('a post can have tags', function () {
    $post = Post::factory()->create();
    $tag1 = Tag::factory()->create();
    $tag2 = Tag::factory()->create();

    $post->tags()->attach([$tag1->id, $tag2->id]);

    expect($post->tags)->toHaveCount(2);
});

test('it can filter for non video posts', function () {
    Post::factory()->create(['video_url' => 'https://example.com/video.mp4']);
    Post::factory()->create(['video_url' => null]);
    Post::factory()->create(['video_url' => '']);

    expect(Post::nonVideo()->get())->toHaveCount(2);
});

test('it can filter for video posts', function () {
    Post::factory()->create(['video_url' => 'https://example.com/video.mp4']);
    Post::factory()->create(['video_url' => null]);

    expect(Post::video()->get())->toHaveCount(1);
});

test('it can filter for published posts', function () {
    Post::factory()->create(['status' => 'published']);
    Post::factory()->create(['status' => 'draft']);

    expect(Post::published()->get())->toHaveCount(1);
});

test('it returns true if post is used in menu', function () {
    $post = Post::factory()->create(['slug' => 'test-post']);
    Menu::factory()->create(['link' => '/posts/'.$post->slug]);

    $this->assertTrue($post->isUsedInMenu());
});

test('it returns false if post is not used in menu', function () {
    $post = Post::factory()->create(['slug' => 'test-post']);

    $this->assertFalse($post->isUsedInMenu());
});
