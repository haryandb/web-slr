@if ($profilPosts->count() > 0)
    <div class="mt-4 bg-white p-4 rounded-lg shadow-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Profil</h3>
        <div class="space-y-4">
            @foreach ($profilPosts as $post)
                <div class="flex items-start group">
                    <div class="flex-shrink-0 mr-4">
                        <a href="{{ route('posts.show', $post->slug) }}">
                            <img class="w-20 h-20 rounded-lg object-cover group-hover:opacity-80 transition-opacity"
                                src="{{ $post->cover_image ? asset('storage/' . $post->cover_image) : 'https://via.placeholder.com/150' }}"
                                alt="{{ $post->title }}">
                        </a>
                    </div>
                    <div>
                        <h4 class="text-base font-semibold leading-tight">
                            <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-green-700 transition-colors">
                                {{ $post->title }}
                            </a>
                        </h4>
                        <p class="text-sm text-gray-500 mt-1">{{ $post->published_at->format('M d, Y') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
         <div class="mt-4">
            <a href="{{ route('posts.by_category', 'profil') }}"
                class="text-green-700 hover:text-green-800 font-medium flex items-center transition-colors text-sm">
                <span>Lihat Semua Profil</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
@endif
