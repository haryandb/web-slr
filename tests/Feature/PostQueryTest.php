<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\PostView;
use App\Models\Tag;
use App\Models\User;
use App\Queries\PostQuery;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('it can get trending posts for the week', function () {

    $category = Category::factory()->create();

    // Create posts
    $post1 = Post::factory()->published()->withCategories(1)->create();
    $post2 = Post::factory()->published()->withCategories(1)->create();
    $post3 = Post::factory()->published()->withCategories(1)->create();
    $post4 = Post::factory()->unpublished()->withCategories(1)->create();

    // Create views for the posts
    // Post 1: 3 views this week
    PostView::factory()->count(3)->create([
        'post_id' => $post1->id,
        'created_at' => Carbon::now()->subDays(2),
    ]);

    // Post 2: 5 views this week
    PostView::factory()->count(5)->create([
        'post_id' => $post2->id,
        'created_at' => Carbon::now()->subDays(3),
    ]);

    // Post 3: 2 views this week, 3 views last week
    PostView::factory()->count(2)->create([
        'post_id' => $post3->id,
        'created_at' => Carbon::now()->subDays(1),
    ]);
    PostView::factory()->count(3)->create([
        'post_id' => $post3->id,
        'created_at' => Carbon::now()->subWeeks(2),
    ]);

    // Post 4 (unpublished): 10 views this week
    PostView::factory()->count(10)->create([
        'post_id' => $post4->id,
        'created_at' => Carbon::now()->subDays(1),
    ]);

    // Get trending posts
    $trendingPosts = PostQuery::trending_of_week(3);

    // Assertions
    expect($trendingPosts)->toHaveCount(3);
    expect($trendingPosts[0]->id)->toBe($post2->id);
    expect($trendingPosts[1]->id)->toBe($post1->id);
    expect($trendingPosts[2]->id)->toBe($post3->id);
    expect($trendingPosts[0]->views_count)->toBe(5);
    expect($trendingPosts[1]->views_count)->toBe(3);
    expect($trendingPosts[2]->views_count)->toBe(2);
});

test('it can get all-time trending posts', function () {

    $category = Category::factory()->create();

    // Create posts
    $post1 = Post::factory()->published()->withCategories(1)->create();
    $post2 = Post::factory()->published()->withCategories(1)->create();
    $post3 = Post::factory()->published()->withCategories(1)->create();
    $post4 = Post::factory()->unpublished()->withCategories(1)->create(); // unpublished

    // Create views
    PostView::factory()->count(10)->create(['post_id' => $post1->id]); // 10 views
    PostView::factory()->count(20)->create(['post_id' => $post2->id]); // 20 views
    PostView::factory()->count(5)->create(['post_id' => $post3->id]);  // 5 views
    PostView::factory()->count(30)->create(['post_id' => $post4->id]); // 30 views, but unpublished

    // Get trending posts
    $trendingPosts = PostQuery::trending(2);

    // Assertions
    expect($trendingPosts)->toHaveCount(2);
    expect($trendingPosts[0]->id)->toBe($post2->id);
    expect($trendingPosts[1]->id)->toBe($post1->id);
    expect($trendingPosts[0]->views_count)->toBe(20);
    expect($trendingPosts[1]->views_count)->toBe(10);
});

test('it can record a view for a post', function () {
    $post = Post::factory()->create();
    $user = User::factory()->create();
    $ip = '127.0.0.1';

    // Record a view with user and IP
    PostQuery::recordView($post, $user->id, $ip);

    $this->assertDatabaseHas('post_views', [
        'post_id' => $post->id,
        'user_id' => $user->id,
        'viewer_ip' => $ip,
    ]);

    // Record a view with only IP
    $ip2 = '192.168.1.1';
    PostQuery::recordView($post, null, $ip2);
    $this->assertDatabaseHas('post_views', [
        'post_id' => $post->id,
        'user_id' => null,
        'viewer_ip' => $ip2,
    ]);

    expect($post->views()->count())->toBe(2);
});

test('it can get related posts', function () {
    // Create categories and tags
    $category1 = Category::factory()->create();
    $category2 = Category::factory()->create();
    $tag1 = Tag::factory()->create();
    $tag2 = Tag::factory()->create();

    // Main post
    $mainPost = Post::factory()->published()->create();
    $mainPost->categories()->attach($category1);
    $mainPost->tags()->attach($tag1);

    // Related posts
    $relatedByCategory = Post::factory()->published()->create(['published_at' => now()->subDay()]);
    $relatedByCategory->categories()->attach($category1);

    $relatedByTag = Post::factory()->published()->create(['published_at' => now()]);
    $relatedByTag->tags()->attach($tag1);

    $relatedByBoth = Post::factory()->published()->create(['published_at' => now()->subHours(2)]);
    $relatedByBoth->categories()->attach($category1);
    $relatedByBoth->tags()->attach($tag1);

    // Unrelated post
    $unrelatedPost = Post::factory()->published()->create();
    $unrelatedPost->categories()->attach($category2);
    $unrelatedPost->tags()->attach($tag2);

    // Unpublished post
    $unpublishedPost = Post::factory()->unpublished()->create();
    $unpublishedPost->categories()->attach($category1);

    // Get related posts
    $relatedPosts = PostQuery::releatedPosts($mainPost, 3);

    // Assertions
    expect($relatedPosts)->toHaveCount(3);
    expect($relatedPosts->pluck('id'))
        ->toContain($relatedByTag->id)
        ->toContain($relatedByBoth->id)
        ->toContain($relatedByCategory->id)
        ->not->toContain($mainPost->id)
        ->not->toContain($unrelatedPost->id)
        ->not->toContain($unpublishedPost->id);

    // Check order (latest first)
    expect($relatedPosts[0]->id)->toBe($relatedByTag->id);
    expect($relatedPosts[1]->id)->toBe($relatedByBoth->id);
    expect($relatedPosts[2]->id)->toBe($relatedByCategory->id);
});
