<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="relative">
        @if ($post->cover_image)
            <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
        @endif
        @if($post->video_url)
            <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-25">
                <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path></svg>
            </div>
        @endif
    </div>
    <div class="p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $post->title }}</h2>
        <p class="text-gray-600 text-sm mb-4">
            By {{ $post->author->name ?? 'Unknown' }} on {{ $post->published_at->format('M d, Y') }}
        </p>
        <p class="text-gray-700 leading-relaxed mb-4">{{ $post->excerpt }}</p>
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach ($post->categories as $category)
                <a href="{{ route('posts.by_category', $category) }}" class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full hover:bg-blue-200">{{ $category->name }}</a>
            @endforeach
            @foreach ($post->tags as $tag)
                <a href="{{ route('posts.by_tag', $tag) }}" class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full hover:bg-green-200">{{ $tag->name }}</a>
            @endforeach
        </div>
        <a href="{{ route('posts.show', $post->slug) }}" class="text-blue-500 hover:underline">Read More</a>
    </div>
</div>
