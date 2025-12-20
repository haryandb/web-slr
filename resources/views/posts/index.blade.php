@extends('layouts.app')

@section('hero')
    <!-- Image Slider -->
    <div class="mb-8" x-data="{
        activeSlide: 0,
        slides: [
            'https://umamedu.com/storage/post-cover-images/01KCTQZEPPAV3BR7W8R9JWH4BT.jpg',
            'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&h=500&q=80',
            'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&h=500&q=80',
        ],
        autoplay: true,
        autoplayInterval: 3000,
        init() {
            if (this.autoplay) {
                setInterval(() => {
                    this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                }, this.autoplayInterval);
            }
        }
    }">
        <div class="relative overflow-hidden">
            <!-- Slides Container -->
            <div class="flex transition-transform duration-500 ease-in-out" :style="`transform: translateX(-${activeSlide * 100}%)`">
                <template x-for="(slide, index) in slides" :key="index">
                    <div class="w-full flex-shrink-0">
                        <div class="relative" style="padding-top: 31.25%;"> {{-- 1600x500 aspect ratio --}}
                            <img :src="slide" alt="Image slide" class="absolute top-0 left-0 w-full h-full object-cover">
                        </div>
                    </div>
                </template>
            </div>

            <!-- Navigation Buttons -->
            <button @click="activeSlide = (activeSlide - 1 + slides.length) % slides.length"
                class="absolute top-1/2 left-4 -translate-y-1/2 bg-white bg-opacity-20 backdrop-blur-sm text-white p-3 rounded-full shadow-lg focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button @click="activeSlide = (activeSlide + 1) % slides.length"
                class="absolute top-1/2 right-4 -translate-y-1/2 bg-white bg-opacity-20 backdrop-blur-sm text-white p-3 rounded-full shadow-lg focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

            <!-- Dots Indicator -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="activeSlide = index"
                        :class="{ 'bg-white': activeSlide === index, 'bg-white/50': activeSlide !== index }"
                        class="w-3 h-3 rounded-full transition-colors"></button>
                </template>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="container mx-auto fade-in">
        <!-- Carousel -->
        <div class="mb-8 relative rounded-xl overflow-hidden shadow-xl hover-lift" x-data="{
            activeSlide: 0,
            carouselPosts: {{ Js::from(
                $latestPosts->map(function ($post) {
                    return [
                        'id' => $post->id,
                        'title' => $post->title,
                        'excerpt' => Str::limit($post->excerpt, 150),
                        'cover_image' => $post->cover_image
                            ? asset('storage/' . $post->cover_image)
                            : 'https://via.placeholder.com/1470x827?text=No+Image', // Fallback image
                        'published_at' => $post->published_at->format('M d, Y'),
                        'category_name' => $post->categories->first()->name ?? 'Uncategorized', // Ambil nama kategori pertama
                        'category_slug' => $post->categories->first()->slug ?? null, // Add this
                        'slug' => $post->slug,
                    ];
                }),
            ) }},
            slides: 0, // Akan diatur di init()
            autoplay: true,
            autoplayInterval: 5000,
            init() {
                this.slides = this.carouselPosts.length;
                if (this.autoplay) {
                    setInterval(() => {
                        if (this.activeSlide < this.slides - 1) {
                            this.activeSlide++;
                        } else {
                            this.activeSlide = 0;
                        }
                    }, this.autoplayInterval);
                }
            }
        }">

            <!-- Progress Bar untuk Autoplay -->
            <div class="absolute top-0 left-0 w-full bg-gray-200 z-20">
                <div class="h-full bg-amber-500 autoplay-progress" x-show="autoplay"></div>
            </div>

            <div class="relative overflow-hidden rounded-xl">
                <!-- Slides Container -->
                <div class="flex carousel-slide" :style="`transform: translateX(-${activeSlide * 100}%)`">
                    <!-- Slide -->
                    <template x-for="(post, index) in carouselPosts" :key="post.id">
                        <div class="w-full flex-shrink-0">
                            <div class="relative" style="padding-top: 56.25%;">
                                <img :src="post.cover_image" :alt="post.title"
                                    class="absolute top-0 left-0 w-full h-full object-cover">
                                <div class="absolute inset-0 gradient-overlay flex items-end p-6 md:p-8">
                                    <div class="text-white w-full">
                                        <div class="flex justify-between items-start mb-3">
                                            <a :href="post.category_slug ? `{{ url('categories') }}/${post.category_slug}` : '#'"
                                                class="post-tag text-xs font-semibold px-3 py-1 rounded-full text-gray-800"
                                                x-text="post.category_name"></a>
                                            <span class="text-sm bg-black bg-opacity-40 px-2 py-1 rounded"
                                                x-text="post.published_at"></span>
                                        </div>
                                        <h3 class="text-xl md:text-4xl font-bold mb-3 md:mb-6 truncate md:max-lines-1 slide-in-right"
                                            x-text="post.title">
                                        </h3>
                                        <p class="hidden md:flex text-lg mb-4 opacity-90 max-w-2xl" x-text="post.excerpt">
                                        </p>
                                        <div class="hidden md:flex items-center space-x-4">
                                            <a :href="`{{ url('posts') }}/${post.slug}`"
                                                class="read-more-btn text-white font-semibold py-3 px-6 rounded-lg flex items-center">
                                                <span>Baca Selengkapnya</span>
                                                <i class="fas fa-arrow-right ml-2"></i>
                                            </a>
                                            <button
                                                class="text-white bg-black bg-opacity-40 rounded-full p-3 hover:bg-opacity-60 transition">
                                                <i class="fas fa-share-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Navigation Buttons -->
                <button x-show="activeSlide > 0" @click="activeSlide = activeSlide - 1"
                    class="absolute top-1/2 left-4 -translate-y-1/2 bg-white bg-opacity-20 backdrop-blur-sm text-white p-3 rounded-full shadow-lg nav-button focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button x-show="activeSlide < slides - 1" @click="activeSlide = activeSlide + 1"
                    class="absolute top-1/2 right-4 -translate-y-1/2 bg-white bg-opacity-20 backdrop-blur-sm text-white p-3 rounded-full shadow-lg nav-button focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

                <!-- Dots Indicator -->
                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-3">
                    <template x-for="(post, index) in carouselPosts" :key="post.id">
                        <button @click="activeSlide = index"
                            :class="{
                                'bg-amber-500 w-4 h-4 pulse-dot': activeSlide === index,
                                'bg-white bg-opacity-50 w-3 h-3': activeSlide !== index
                            }"
                            class="dot-indicator rounded-full transition-all duration-300"></button>
                    </template>
                </div>

                <!-- Autoplay Toggle -->
                <div class="absolute top-4 right-4">
                    <button @click="autoplay = !autoplay" :class="autoplay ? 'bg-blue-600' : 'bg-gray-500'"
                        class="text-white p-2 rounded-full shadow-md transition-colors">
                        <i class="fas" :class="autoplay ? 'fa-pause' : 'fa-play'"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Thumbnail Preview -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <template x-for="(post, index) in carouselPosts" :key="post.id">
                <div @click="activeSlide = index" :class="{ 'ring-2 ring-amber-500': activeSlide === index }"
                    class="cursor-pointer rounded-lg overflow-hidden transition-all duration-300 transform hover:scale-105">
                    <div class="relative" style="padding-top: 75%;">
                        <img :src="post.cover_image" :alt="`Thumbnail ${post.title}`"
                            class="absolute top-0 left-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center"
                            x-show="activeSlide === index">
                            <i class="fas fa-play text-white text-lg"></i>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Popular Tags --}}
    <div class="mb-10">
        <h3 class="text-lg font-bold text-gray-900 border-b border-gray-200 pb-3 mb-5 flex items-center gap-2">
            <i class="fa-solid fa-tags text-blue-600"></i>
            <span>Popular Tags</span>
        </h3>

        <div class="flex flex-wrap gap-2">
            @forelse ($popularTags as $tag)
                <a href="{{ route('posts.by_tag', $tag) }}"
                    class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-700 border border-gray-200
                       hover:bg-blue-50 hover:text-blue-700 hover:border-blue-200
                       px-3 py-1.5 rounded-full text-sm font-medium transition-all duration-200">
                    <i class="fa-solid fa-hashtag text-gray-500"></i>
                    <span>{{ $tag->name }}</span>
                </a>
            @empty
                <p class="text-sm text-gray-500 italic">
                    Belum ada tag populer untuk saat ini.
                </p>
            @endforelse
        </div>
    </div>

    <!-- Latest Posts Section -->
    <div class="mb-12 fade-in">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Artikel Terbaru</h3>
                    <p class="text-gray-600 mt-1">Kumpulan tulisan dan berita terkini dari Muhammadiyah</p>
                </div>
            </div>
            <div class="hidden md:block">
                <a href="{{ route('posts.search') }}"
                    class="text-blue-700 hover:text-blue-800 font-medium flex items-center transition-colors">
                    <span>Lihat Semua Artikel</span>
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>

        <!-- Posts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="posts-container">
            <!-- Post items akan dimasukkan di sini dengan JavaScript -->
        </div>

        <!-- Mobile View All Button -->
        <div class="mt-8 md:hidden text-center">
            <a href="{{ route("posts.search") }}"
                class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                <span>Lihat Semua Artikel</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>

    {{-- Post Video --}}
    <div class="mb-8">
        <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
            </svg>
            Video Terbaru
        </h3>

        <!-- Video Highlight/Featured -->
        @if ($videos->count() > 0)
            @php $featuredVideo = $videos->first(); @endphp
            <div class="mb-6 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-md transition-all duration-300"
                x-data="{
                    isHovered: false,
                    showPlayButton: true
                }" @mouseenter="isHovered = true"
                @mouseleave="isHovered = false; showPlayButton = true">

                <!-- Thumbnail Besar -->
                <div class="relative h-64 md:h-80 bg-gray-900 overflow-hidden">
                    @if ($featuredVideo->cover_image)
                        <img src="{{ asset('storage/' . $featuredVideo->cover_image) }}" alt="{{ $featuredVideo->title }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    @else
                        <div
                            class="w-full h-full bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    @endif

                    <!-- Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent opacity-60"></div>

                    <!-- Play Button Besar -->
                    <div class="absolute inset-0 flex items-center justify-center">
                        <button
                            class="w-16 h-16 bg-white bg-opacity-90 rounded-full flex items-center justify-center transition-all duration-300 transform hover:scale-110 hover:bg-opacity-100 shadow-2xl"
                            :class="isHovered ? 'scale-110 bg-opacity-100' : 'scale-100'" @click="showPlayButton = false">
                            <svg class="w-8 h-8 text-blue-600 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Video Info Overlay -->
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="bg-blue-600 text-white text-xs px-2 py-1 rounded">
                                {{ $featuredVideo->duration ?? '00:00' }}
                            </span>
                            <span class="text-sm opacity-90">
                                {{ $featuredVideo->views_count ? number_format($featuredVideo->views_count) . 'x ditonton' : 'Baru' }}
                            </span>
                            <span class="text-sm opacity-90">
                                {{ $featuredVideo->published_at->diffForHumans() }}
                            </span>
                        </div>
                        <h4 class="text-xl md:text-2xl font-bold mb-2 leading-tight">
                            <a href="{{ route('posts.show', $featuredVideo->slug) }}"
                                class="hover:text-blue-300 transition-colors duration-200">
                                {{ $featuredVideo->title }}
                            </a>
                        </h4>
                        <p class="text-gray-200 text-sm leading-relaxed opacity-90 line-clamp-2">
                            {{ Str::limit($featuredVideo->excerpt, 150) }}
                        </p>
                    </div>
                </div>

                <!-- Content Info -->
                <div class="p-6">
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div class="flex items-center gap-4 text-sm text-gray-600">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                {{ $featuredVideo->author->name ?? 'Unknown' }}
                            </span>

                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ $featuredVideo->published_at->format('d M Y') }}
                            </span>
                        </div>

                        <!-- Tags -->
                        @if ($featuredVideo->tags && $featuredVideo->tags->count() > 0)
                            <div class="flex items-center gap-2">
                                @foreach ($featuredVideo->tags->take(3) as $tag)
                                    <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full border">
                                        {{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- List Video Lainnya -->
        <div class="space-y-4">
            @foreach ($videos->skip(1) as $video)
                <div class="flex items-start bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300 group"
                    x-data="{
                        isHovered: false,
                        videoDuration: '{{ $video->duration ?? '00:00' }}',
                        views: {{ $video->views ?? 0 }}
                    }" @mouseenter="isHovered = true" @mouseleave="isHovered = false">

                    <!-- Thumbnail -->
                    <div class="relative w-32 h-20 mr-4 flex-shrink-0 rounded-lg overflow-hidden">
                        @if ($video->cover_image)
                            <img src="{{ asset('storage/' . $video->cover_image) }}" alt="{{ $video->title }}"
                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                        @else
                            <div
                                class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        @endif

                        <!-- Play button overlay -->
                        <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-30 transition-all duration-300"
                            :class="isHovered ? 'bg-opacity-20' : 'bg-opacity-30'">
                            <div class="w-8 h-8 bg-white bg-opacity-90 rounded-full flex items-center justify-center transition-all duration-300"
                                :class="isHovered ? 'scale-110 bg-opacity-100' : ''">
                                <svg class="w-4 h-4 text-blue-600 ml-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Video duration -->
                        <div
                            class="absolute bottom-1 right-1 bg-black bg-opacity-70 text-white text-xs px-1 py-0.5 rounded">
                            <span x-text="videoDuration"></span>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <h4 class="text-lg font-bold text-gray-800 mb-2 leading-tight">
                            <a href="{{ route('posts.show', $video->slug) }}"
                                class="hover:text-blue-700 transition-colors duration-200 line-clamp-2"
                                :class="isHovered ? 'text-blue-700 underline' : 'text-gray-800'">
                                {{ $video->title }}
                            </a>
                        </h4>

                        <!-- Meta information -->
                        <div class="flex items-center flex-wrap gap-3 text-sm text-gray-600 mb-2">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                {{ $video->author->name ?? 'Unknown' }}
                            </span>

                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ $video->published_at->format('d M Y') }}
                            </span>

                            <span class="flex items-center gap-1" x-show="views > 0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <span x-text="views.toLocaleString() + 'x'"></span>
                            </span>
                        </div>

                        <!-- Excerpt -->
                        <p class="text-gray-700 text-sm leading-relaxed line-clamp-2">
                            {{ Str::limit($video->excerpt, 100) }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Empty State -->
        @if ($videos->count() === 0)
            <div class="text-center py-12 bg-gray-50 rounded-xl border border-gray-200">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-gray-600 font-medium">Belum ada video tersedia</p>
                <p class="text-gray-400 text-sm mt-1">Nantikan video menarik lainnya</p>
            </div>
        @endif
    </div>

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

    {{-- Main list of posts --}}
    <div x-data="{
        page: 1,
        hasMore: {{ $posts->hasMorePages() ? 'true' : 'false' }},
        loading: false,
        loadMore() {
            if (!this.hasMore || this.loading) return;
            this.loading = true;
            this.page++;
            fetch(`{{ route('posts.load-more') }}?page=${this.page}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(response => response.json())
                .then(data => {
                    document.querySelector('#post-grid').insertAdjacentHTML('beforeend', data.html);
                    this.hasMore = data.hasMore;
                    this.loading = false;
                });
        }
    }">
        <div id="post-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @each('posts._post_card', $posts, 'post', 'posts._empty_post_card')
        </div>

        {{-- Load More Button --}}
        <div class="mt-8 text-center">
            <button x-show="hasMore" @click="loadMore" :disabled="loading"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg disabled:bg-gray-400 transition">
                <span x-show="!loading">Load More</span>
                <span x-show="loading" class="flex items-center justify-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 100-16 8 8 0 000 16zM9 12H5a7 7 0 0114 0h-4a3 3 0 00-6 0z">
                        </path>
                    </svg>
                    Loading...
                </span>
            </button>
        </div>
    </div>
@endsection

@section('right_content')
    <div class="sticky top-52">
        @include('posts._trending_post')
        @include('posts._profil_post')
    </div>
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

@push('scripts')
    <script>
        // Data postingan terbaru diambil dari variabel $posts controller PHP
        const initialPosts =
            {{ Js::from(
                $posts->getCollection()->map(function ($post) {
                    return [
                        'id' => $post->id,
                        'title' => $post->title,
                        'excerpt' => Str::limit($post->excerpt, 100), // Sesuaikan panjang excerpt untuk kartu
                        'cover_image' => $post->cover_image
                            ? asset('storage/' . $post->cover_image)
                            : 'https://via.placeholder.com/500x300?text=No+Image', // Fallback image untuk kartu
                        'published_at' => $post->published_at->format('M d, Y'),
                        'category_name' => $post->categories->first()->name ?? 'Uncategorized', // Ambil nama kategori pertama
                        'slug' => $post->slug,
                        'author_name' => $post->author->name ?? 'Unknown', // Asumsi relasi author ada
                        // 'read_time' dan 'has_video' dihapus karena tidak ada di data $posts yang di-map secara default
                    ];
                }),
            ) }};

        // Warna untuk kategori
        const categoryColors = {
            "Pendidikan": "bg-blue-100 text-blue-800",
            "Kemanusiaan": "bg-red-100 text-red-800",
            "Ekonomi Syariah": "bg-green-100 text-green-800",
            "Prestasi": "bg-amber-100 text-amber-800",
            "Lingkungan": "bg-emerald-100 text-emerald-800",
            "Kajian Islam": "bg-purple-100 text-purple-800",
            "Uncategorized": "bg-gray-100 text-gray-800" // Tambahkan fallback untuk kategori tidak terdefinisi
        };

        // Fungsi untuk merender postingan
        function renderPosts() {
            const container = document.getElementById('posts-container');
            container.innerHTML = ''; // Bersihkan konten yang ada sebelum merender

            initialPosts.forEach((post, index) => { // Menggunakan initialPosts
                const postElement = document.createElement('div');
                postElement.className =
                    `post-card stagger-item bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100`;
                postElement.style.animationDelay = `${index * 0.1}s`;

                // Tentukan warna kategori, dengan fallback
                const categoryClass = categoryColors[post.category_name] || 'bg-gray-100 text-gray-800';

                postElement.innerHTML = `
                    <div class="relative overflow-hidden">
                        <div class="h-48 bg-gray-200">
                            <img src="${post.cover_image}" alt="${post.title}" class="post-image w-full h-full object-cover">
                        </div>
                        ${/* Logika hasVideo dihapus */ ''}
                        ${/* Logika readTime dihapus */ ''}
                        <div class="category-tag absolute bottom-3 left-3 ${categoryClass} text-xs font-medium px-3 py-1 rounded-full transition-all duration-300">
                            ${post.category_name}
                        </div>
                    </div>
                    <div class="p-5">
                        <h4 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2 leading-tight">
                            <a href="{{ url('posts') }}/${post.slug}" class="hover:text-blue-700 transition-colors">${post.title}</a>
                        </h4>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">${post.excerpt ?? ''}</p>
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-50 rounded-full flex items-center justify-center mr-2">
                                    <i class="fas fa-user text-blue-600 text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-gray-700">${post.author_name}</p>
                                    <p class="text-xs text-gray-500">${post.published_at}</p>
                                </div>
                            </div>
                            <a href="{{ url('posts') }}/${post.slug}" class="text-blue-700 hover:text-blue-800 text-sm font-medium flex items-center transition-colors">
                                Baca <i class="fas fa-arrow-right ml-1 text-xs"></i>
                            </a>
                        </div>
                    </div>
                `;

                container.appendChild(postElement);
            });

            // Animasi stagger
            setTimeout(() => {
                const staggerItems = document.querySelectorAll('.stagger-item');
                staggerItems.forEach(item => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                    item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                });
            }, 100);
        }

        // Inisialisasi saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            renderPosts();
        });
    </script>
@endpush
