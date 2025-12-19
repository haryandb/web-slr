<?php

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the home page returns a successful response', function () {
    Post::factory()->published()->count(5)->create();
    $this->get('/')
        ->assertStatus(200)
        ->assertViewIs('posts.index')
        ->assertViewHas('posts')
        ->assertViewHas('latestPosts');
});

test('the load more posts endpoint returns a successful json response', function () {
    Post::factory()->published()->withCategories(1)->count(10)->create();
    $response = $this->get('/posts/load-more');
    $response->assertStatus(200);
    $response->assertJsonStructure(['html', 'hasMore']);
    // Assert that the HTML content contains a string indicative of the partial view
    // This is a basic check, more robust checks might involve parsing the HTML
    $this->assertStringContainsString('class="bg-white rounded-lg shadow-md overflow-hidden"', $response->json('html'));
});

test('a single post page returns a successful response', function () {
    $post = Post::factory()->published()->create();
    $this->get("/posts/{$post->slug}")
        ->assertStatus(200)
        ->assertViewIs('posts.show')
        ->assertViewHas('post', $post);
});

test('the search page returns a successful response', function () {
    Post::factory()->published()->withCategories(1)->count(5)->create();
    $this->get('/posts')
        ->assertStatus(200)
        ->assertViewIs('posts.search')
        ->assertViewHas('viewModel');
});

test('the search page returns a successful response with a search query', function () {
    Post::factory()->published()->withCategories(1)->create(['title' => 'Test Search Post']);
    Post::factory()->published()->withCategories(1)->create(['title' => 'Another Post']);

    $this->get('/posts?s=Test')
        ->assertStatus(200)
        ->assertViewIs('posts.search')
        ->assertViewHas('viewModel', function (\App\ViewModels\PostSearchViewModel $viewModel) {
            $posts = $viewModel->posts;

            return $posts->count() === 1 && $posts->first()->title === 'Test Search Post';
        });
});
