@php
    /** @var \App\Models\Post $post */
@endphp
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
        <!-- Header -->
        <div class="mb-5 pb-3 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-900">Trending Minggu Ini</h2>
            <p class="text-sm text-gray-600 mt-1">Yang sedang banyak dibaca</p>
        </div>

        <!-- Daftar konten -->
        <div class="space-y-4">
            @forelse($popularPostsThisWeek as $index => $post)
                <div class="flex items-start gap-3 pb-4 border-b border-gray-100 last:border-b-0 last:pb-0">
                    <!-- Nomor urut -->
                    <div class="flex-shrink-0">
                        <div class="w-7 h-7 bg-green-600 text-white rounded flex items-center justify-center">
                            <span class="text-sm font-bold">{{ $index + 1 }}</span>
                        </div>
                    </div>

                    <!-- Konten -->
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('posts.show', $post->slug) }}"
                            class="block text-gray-800 font-medium leading-tight line-clamp-2 hover:text-green-700 transition-colors duration-200 mb-1">
                            {{ $post->title }}
                        </a>
                        <div class="flex items-center text-xs text-gray-500">
                            <span>{{ $post->published_at->format('d M Y') }}</span>
                            @if ($post->views_count)
                                <span class="mx-2">•</span>
                                <span>{{ number_format($post->views_count) }}x dibaca</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-4">
                    <p class="text-gray-500 text-sm">Belum ada postingan trending</p>
                </div>
            @endforelse
        </div>

        <!-- Footer -->
        {{-- @if (count($popularPostsThisWeek) > 0)
        <div class="mt-4 pt-3 border-t border-gray-100">
            <a href="" class="inline-flex items-center text-sm font-medium text-green-700 hover:text-green-800">
                <span>Lihat semua trending</span>
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    @endif --}}
    </div>
