<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\SliderImage;
use App\Models\Tag;
use App\Queries\PostQuery;
use App\Queries\TagQuery;
use App\ViewModels\PostSearchViewModel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index()
    {
        $latestPosts = PostQuery::latestPosts(12);

        $posts = PostQuery::latestPostsNonVideo();

        $popularTags = TagQuery::popularTags(10);

        $videos = PostQuery::latestVideos(4);

        $popularPostsThisWeek = $this->getPopularPostsThisWeek();

        $profilPosts = PostQuery::profilPosts(4);

        $sliderImages = SliderImage::active()->orderBy('order')->get();

        return view(
            'posts.index',
            compact(
                'posts',
                'latestPosts',
                'popularTags',
                'videos',
                'popularPostsThisWeek',
                'profilPosts',
                'sliderImages'
            ),
        );
    }

    private function getPopularPostsThisWeek()
    {
        return PostQuery::trending_of_week() ?? PostQuery::trending();
    }

    public function show(Post $post)
    {
        $popularPostsThisWeek = $this->getPopularPostsThisWeek();

        PostQuery::recordView(
            $post,
            auth()->id(),
            request()->ip(),
        );

        $relatedPosts = PostQuery::releatedPosts($post);
        $profilPosts = PostQuery::profilPosts(4);

        $post->loadCount('views');

        return view(
            'posts.show',
            compact('post', 'popularPostsThisWeek', 'relatedPosts', 'profilPosts'),
        );
    }

    public function loadMore(Request $request)
    {
        $posts = PostQuery::latestPostsNonVideo();

        $html = '';
        foreach ($posts as $post) {
            $html .= view('posts._post_card', compact('post'))->render();
        }

        return response()->json([
            'html' => $html,
            'hasMore' => $posts->hasMorePages(),
        ]);
    }

    public function search(Request $request): View
    {
        $s = $request->input('s');
        $posts = Post::query()
            ->published()
            ->when($s, function ($query) use ($s) {
                $query
                    ->where('title', 'like', "%$s%")
                    ->orWhere('content', 'like', "%$s%");
            })
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        $viewModel = new PostSearchViewModel(
            posts: $posts,
            popularPostsThisWeek: $this->getPopularPostsThisWeek(),
            searchQuery: $s,
            profilPosts : PostQuery::profilPosts(4),
        );

        return view('posts.search', ['viewModel' => $viewModel]);
    }

    public function byCategory(Category $category): View
    {
        $posts = $category->posts()
            ->published()
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        $viewModel = new PostSearchViewModel(
            posts: $posts,
            popularPostsThisWeek: $this->getPopularPostsThisWeek(),
            category: $category,
            profilPosts: PostQuery::profilPosts(4)
        );

        return view('posts.search', ['viewModel' => $viewModel]);
    }

    public function byTag(Tag $tag): View
    {
        $posts = $tag->posts()
            ->published()
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        $viewModel = new PostSearchViewModel(
            posts: $posts,
            popularPostsThisWeek: $this->getPopularPostsThisWeek(),
            tag: $tag,
            profilPosts: PostQuery::profilPosts(4)
        );

        return view('posts.search', ['viewModel' => $viewModel]);
    }
}
