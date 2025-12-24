@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article class="bg-white rounded-lg shadow-md overflow-hidden p-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ $post->title }}</h1>
        <p class="text-gray-600 text-sm mb-4">
            By {{ $post->author->name ?? 'Unknown' }} on {{ $post->published_at->format('M d, Y') }}
                <span class="ml-2 text-gray-500">{{ number_format($post->views_count) }}x dibaca</span>
        </p>

        <div class="mb-4">
            <!-- AddToAny BEGIN -->
            <div class="a2a_kit a2a_kit_size_32 a2a_default_style">
                <a class="a2a_dd" href="https://www.addtoany.com/share"></a>
                <a class="a2a_button_facebook"></a>
                <a class="a2a_button_email"></a>
                <a class="a2a_button_whatsapp"></a>
                <a class="a2a_button_telegram"></a>
                <a class="a2a_button_facebook_messenger"></a>
                <a class="a2a_button_threads"></a>
                <a class="a2a_button_x"></a>
            </div>
            <script defer src="https://static.addtoany.com/menu/page.js"></script>
            <!-- AddToAny END -->
        </div>

        @if ($post->video_url)
            @php
                $youtube_id = null;
                if (Str::contains($post->video_url, ['youtube.com', 'youtu.be'])) {
                    preg_match(
                        '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/',
                        $post->video_url,
                        $matches,
                    );
                    $youtube_id = $matches[1] ?? null;
                }
            @endphp

            <div class="ratio-19-6 mb-6 rounded-lg overflow-hidden shadow-md">
                @if ($youtube_id)
                    <iframe src="https://www.youtube.com/embed/{{ $youtube_id }}" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen class="w-full h-full"></iframe>
                @else
                    <video controls class="w-full h-full object-cover">
                        <source src="{{ $post->video_url }}">
                        Your browser does not support the video tag.
                    </video>
                @endif
            </div>

        @elseif ($post->cover_image)
            <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}"
                class="w-full h-96 object-cover mb-6 rounded-lg">
        @endif

        <div class="prose prose-lg max-w-none mb-6">
            {!! $post->content !!}
        </div>

        <div class="flex flex-wrap gap-2 mb-4">
            @foreach ($post->categories as $category)
                <a href="{{ route('posts.by_category', $category) }}"
                    class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full hover:bg-blue-200">{{ $category->name }}</a>
            @endforeach
            @foreach ($post->tags as $tag)
                <a href="{{ route('posts.by_tag', $tag) }}"
                    class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full hover:bg-green-200">{{ $tag->name }}</a>
            @endforeach
        </div>

        <a href="{{ route('posts.index') }}" class="text-blue-500 hover:underline mt-4 inline-block">&larr; Back to
            Posts</a>
    </article>

    @if ($relatedPosts->count())
        <div class="mt-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Artikel Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($relatedPosts as $post)
                    @include('posts._related_post_card', ['post' => $post])
                @endforeach
            </div>
        </div>
    @endif
@endsection


@section('right_content')
    @include('posts._trending_post')
    @include('posts._profil_post')
@endsection

@push('styles')
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endpush
