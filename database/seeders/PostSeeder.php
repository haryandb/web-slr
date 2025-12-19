<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostView;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $categories = Category::all();
        $tags = Tag::all();

        // Create 25 non-video posts
        Post::factory()->count(25)->create()->each(function ($post) use ($categories, $tags, $users) {
            $post->author_id = $users->random()->id;
            $post->save();
            $post->categories()->attach(
                $categories->random(rand(1, 3))->pluck('id')->toArray()
            );
            $post->tags()->attach(
                $tags->random(rand(1, 3))->pluck('id')->toArray()
            );
            PostView::factory()->count(rand(5, 100))->create([
                'post_id' => $post->id,
                'user_id' => $users->random()->id,
            ]);
        });

        // Create 25 video posts
        Post::factory()->count(25)->video()->create()->each(function ($post) use ($categories, $tags, $users) {
            $post->author_id = $users->random()->id;
            $post->save();
            $post->categories()->attach(
                $categories->random(rand(1, 3))->pluck('id')->toArray()
            );
            $post->tags()->attach(
                $tags->random(rand(1, 3))->pluck('id')->toArray()
            );
            PostView::factory()->count(rand(5, 100))->create([
                'post_id' => $post->id,
                'user_id' => $users->random()->id,
            ]);
        });
    }
}
