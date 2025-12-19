<header x-data="{ mobileMenuOpen: false, dropdownOpen: false, showTopBar: false }" x-init="window.addEventListener('scroll', () => {
{{--    if (window.scrollY > 50) { // Sembunyikan jika scroll lebih dari 50px--}}
{{--        showTopBar = false;--}}
{{--    } else { // Tampilkan jika scroll kembali ke atas atau di posisi awal--}}
{{--        showTopBar = true;--}}
{{--    }--}}
});" class="bg-white shadow-lg sticky top-0 z-50 fade-in">
    <!-- Top Bar dengan animasi slide down -->
    <div x-show="showTopBar" x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="opacity-0 transform -translate-y-full"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform -translate-y-full" class="gradient-bg text-blue-800 py-2">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="text-sm flex items-center space-x-2">
                <i class="fas fa-clock animate-pulse"></i>
                <span id="current-date" class="fade-in"></span>
            </div>
            <div class="flex space-x-4 text-sm">
                <a href="#" class="hover:text-amber-200 transition-colors duration-300 transform hover:scale-105">
                    <i class="fas fa-map-marker-alt mr-1"></i> Peta Situs
                </a>
                <a href="#" class="hover:text-amber-200 transition-colors duration-300 transform hover:scale-105">
                    <i class="fas fa-globe mr-1"></i> English
                </a>
                <a href="#" class="hover:text-amber-200 transition-colors duration-300 transform hover:scale-105">
                    <i class="fas fa-phone mr-1"></i> Kontak
                </a>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <!-- Logo dengan animasi -->
            <div class="flex items-center space-x-4 ">
                <div
                    class="bg-gradient-to-br from-blue-700 to-blue-800 text-white p-3 rounded-lg shadow-md transform transition duration-500">
                    <i class="{{ config('site.icon') }} text-2xl"></i>
                </div>
                <div class="fade-in">
                    <h1 class="text-2xl font-bold text-blue-800 tracking-tight">{{ config('site.name') }}</h1>
                    <p class="text-sm text-gray-600 mt-1">{{ config('site.description') }}</p>
                </div>
            </div>

            <!-- Search Bar dengan animasi -->
            <div class="hidden md:flex items-center fade-in">
                <div class="relative transform transition duration-500 hover:scale-105">
                    <form action="{{ route('posts.search') }}">
                        <input type="text" placeholder="{{ config('site.search_placeholder') }}"
                               class="pl-10 pr-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent w-64 transition-all duration-300"
                               name="s" value="{{ request('s') }}">
                    </form>
                    <div class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Button dengan animasi -->
            <div class="md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="text-blue-800 focus:outline-none transition-transform duration-300 transform hover:scale-110">
                    <i class="fas fa-bars text-2xl" x-bind:class="mobileMenuOpen ? 'fa-times' : 'fa-bars'"></i>
                </button>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="hidden md:flex justify-between items-center mt-6 border-t border-gray-200 pt-4 fade-in">
            <div class="flex space-x-8">
                @if(isset($menus))
                    @foreach ($menus as $menu)
                        @if ($menu->children->isEmpty())
                            {{-- Regular Menu Item --}}
                            <a href="{{ url($menu->link) }}"
                               class="nav-link text-blue-800 font-medium hover:text-blue-600 transition-all duration-300 flex items-center">
                                @if($menu->icon)
                                    <i class="{{ $menu->icon }} mr-2 text-amber-600"></i>
                                @endif {{ $menu->name }}
                            </a>
                        @else
                            {{-- Dropdown Menu Item --}}
                            <div class="relative flex items-center" x-data="{ open: false }">
                                <button @click="open = !open"
                                        class="nav-link text-blue-800 font-medium hover:text-blue-600 transition-all duration-300 flex items-center"
                                        :class="open ? 'text-amber-600' : ''">
                                    @if($menu->icon)
                                        <i class="{{ $menu->icon }} mr-2 text-amber-600"></i>
                                    @endif {{ $menu->name }} <i
                                        class="fas fa-chevron-down ml-1 text-xs transition-transform duration-300"
                                        :class="open ? 'rotate-180' : ''"></i>
                                </button>
                                <div x-show="open" @click.away="open = false" x-transition:enter="dropdown-enter"
                                     x-transition:enter-start="dropdown-enter"
                                     x-transition:enter-end="dropdown-enter-active"
                                     x-transition:leave="dropdown-exit" x-transition:leave-start="dropdown-exit"
                                     x-transition:leave-end="dropdown-exit-active"
                                     class="absolute top-full left-0 z-10 w-48 mt-2 bg-white rounded-md shadow-lg py-1 border border-amber-100">
                                    @foreach ($menu->children as $child)
                                        <a href="{{ url($child->link) }}"
                                           class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-amber-50 transition-colors duration-200">
                                            @if($child->icon)
                                                <span class="w-5 flex justify-center text-amber-600">
                                                    <i class="{{ $child->icon }}"></i>
                                                </span>
                                            @endif
                                            <span>{{ $child->name }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </nav>

        <!-- Mobile Menu dengan animasi slide -->
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="md:hidden mt-4 py-4 border-t border-gray-200 bg-white rounded-lg shadow-lg">
            <div class="flex flex-col space-y-4 px-4">
                @if(isset($menus))
                    @foreach ($menus as $menu)
                        <a href="{{ url($menu->link) }}"
                           class="text-blue-800 font-medium hover:text-blue-600 transition-all duration-300 flex items-center py-2 border-b border-gray-100">
                            @if($menu->icon)
                                <i class="{{ $menu->icon }} mr-3 text-amber-600 w-5 text-center"></i>
                            @endif {{ $menu->name }}
                        </a>
                        @if ($menu->children->isNotEmpty())
                            @foreach ($menu->children as $child)
                                <a href="{{ url($child->link) }}"
                                   class="text-gray-600 font-medium hover:text-blue-600 transition-all duration-300 flex items-center py-2 pl-8 border-b border-gray-100">
                                    @if($child->icon)
                                        <i class="{{ $child->icon }} mr-3 text-amber-600 w-5 text-center"></i>
                                    @endif {{ $child->name }}
                                </a>
                            @endforeach
                        @endif
                    @endforeach
                @endif

                <!-- Mobile Search -->
                <div class="relative mt-4 transform transition duration-500 hover:scale-105">
                    <input type="text" placeholder="{{ config('site.search_placeholder') }}"
                           class="pl-10 pr-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent w-full transition-all duration-300">
                    <div class="absolute left-3 top-2.5 text-gray-400">
                        <i class="fas fa-search"></i>
                    </div>
                </div>

                <!-- Donasi Button Mobile -->
                <div class="mt-4 transform transition duration-500 hover:scale-105">
                    <a href="#"
                       class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-medium py-3 px-4 rounded-lg shadow-md transition-all duration-300 flex items-center justify-center pulse-glow">
                        <i class="fas fa-heart mr-2 animate-pulse"></i>DONASI
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
