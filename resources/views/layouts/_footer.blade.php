<footer class="bg-gray-900 text-gray-300 shadow-inner mt-auto">
    <div class="container mx-auto px-6 py-10">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

            <!-- About Section -->
            <div class="col-span-1 md:col-span-2">
                <h3 class="text-2xl font-bold text-white mb-4 border-b-2 border-blue-500 pb-2 inline-block">
                    {{ config('site.name', 'UmamEdu') }}
                </h3>
                <p class="text-gray-400 leading-relaxed">
                    {{ config('site.footer_description', 'Platform edukasi terpercaya dan mencerahkan.') }}
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-xl font-semibold text-white mb-4">Navigasi</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('posts.index') }}" class="hover:text-blue-400 transition-colors duration-300 flex items-center">
                            <i class="fas fa-home mr-2"></i> Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('posts.search') }}" class="hover:text-blue-400 transition-colors duration-300 flex items-center">
                            <i class="fas fa-newspaper mr-2"></i> Berita
                        </a>
                    </li>
                    {{-- Add other links with icons --}}
                    <li>
                        <a href="#" class="hover:text-blue-400 transition-colors duration-300 flex items-center">
                            <i class="fas fa-info-circle mr-2"></i> Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-blue-400 transition-colors duration-300 flex items-center">
                            <i class="fas fa-envelope mr-2"></i> Kontak
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Social Media -->
            <div>
                <h3 class="text-xl font-semibold text-white mb-4">Ikuti Kami</h3>
                <div class="flex space-x-4">
                    <a href="#" aria-label="Facebook" class="text-gray-400 hover:text-white bg-gray-800 hover:bg-blue-600 rounded-full h-10 w-10 flex items-center justify-center transition-all duration-300">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" aria-label="Twitter" class="text-gray-400 hover:text-white bg-gray-800 hover:bg-blue-400 rounded-full h-10 w-10 flex items-center justify-center transition-all duration-300">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" aria-label="Instagram" class="text-gray-400 hover:text-white bg-gray-800 hover:bg-pink-500 rounded-full h-10 w-10 flex items-center justify-center transition-all duration-300">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" aria-label="YouTube" class="text-gray-400 hover:text-white bg-gray-800 hover:bg-red-600 rounded-full h-10 w-10 flex items-center justify-center transition-all duration-300">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>

        </div>

        <!-- Copyright -->
        <div class="border-t border-gray-800 mt-8 pt-6 text-center">
            <p class="text-gray-500">&copy; {{ date('Y') }} {{ config('site.name', 'UmamEdu') }}. Hak Cipta Dilindungi.</p>
        </div>
    </div>
</footer>
