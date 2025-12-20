<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('site.name', 'UmamEdu'))</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
        }

        .carousel-slide {
            transition: transform 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }

        .slide-in-right {
            animation: slideInRight 0.8s ease-out;
        }

        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .gradient-overlay {
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.7) 80%);
        }

        .pulse-dot {
            animation: pulseDot 2s infinite;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulseDot {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            }

            70% {
                transform: scale(1.1);
                box-shadow: 0 0 0 10px rgba(34, 197, 94, 0);
            }

            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0);
            }
        }

        .nav-button {
            transition: all 0.3s ease;
            opacity: 0.8;
        }

        .nav-button:hover {
            opacity: 1;
            transform: scale(1.1);
        }

        .dot-indicator {
            transition: all 0.3s ease;
        }

        .dot-indicator.active {
            transform: scale(1.3);
        }

        .post-tag {
            background: rgba(251, 191, 36, 0.9);
        }

        .read-more-btn {
            background: linear-gradient(135deg, #15803d 0%, #16a34a 100%);
            transition: all 0.3s ease;
        }

        .read-more-btn:hover {
            background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(34, 197, 94, 0.4);
        }

        .autoplay-progress {
            animation: progress 5s linear;
        }

        @keyframes progress {
            0% {
                width: 0%;
            }

            100% {
                width: 100%;
            }
        }

        .post-card {
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .post-image {
            transition: transform 0.5s ease;
        }

        .post-card:hover .post-image {
            transform: scale(1.05);
        }

        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }

        .stagger-item {
            opacity: 0;
            transform: translateY(10px);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .gradient-overlay {
            background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.7) 100%);
        }

        .read-time {
            background: rgba(0, 0, 0, 0.7);
        }

        .video-indicator {
            background: rgba(220, 38, 38, 0.9);
        }

        .category-tag {
            position: relative;
            overflow: hidden;
        }

        .category-tag::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s;
        }

        .category-tag:hover::after {
            left: 100%;
        }

        /* Styling global untuk tabel hasil Tiptap */
        .prose table {
            @apply min-w-full table-auto border-collapse text-sm;
        }

        .prose table th {
            @apply bg-gray-100 text-gray-700 px-4 py-3 border-b border-gray-300 font-semibold text-left;
        }

        .prose table td {
            @apply px-4 py-3 border-b border-gray-200;
        }

        .prose table tr:hover td {
            @apply bg-gray-50;
        }

        .prose table {
            @apply overflow-hidden rounded-xl border border-gray-300 shadow-sm;
        }

        .ratio-19-6 {
            position: relative;
            padding-bottom: 31.5789%; /* rasio 19:6 */
            height: 0;
        }

        .ratio-19-6 > * {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

    </style>

    @stack('styles')

</head>

<body class="bg-gray-100 flex flex-col min-h-screen">
@include('layouts._header')

@yield('hero')

<main class="flex-grow container mx-auto p-4">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
        <div class="md:col-span-8">
            @yield('content')
        </div>
        <div class="md:col-span-4">
            @yield('right_content')
        </div>
    </div>
</main>

@include('layouts._footer')
<script>
    // Menampilkan tanggal terkini
    function updateDate() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        document.getElementById('current-date').textContent = now.toLocaleDateString('id-ID', options);
    }

    // Inisialisasi
    document.addEventListener('DOMContentLoaded', function () {
        updateDate();

        // Animasi tambahan untuk elemen saat scroll
        // const observerOptions = {
        //     threshold: 0.1,
        //     rootMargin: '0px 0px -50px 0px'
        // };

        // const observer = new IntersectionObserver(function(entries) {
        //     entries.forEach(entry => {
        //         if (entry.isIntersecting) {
        //             entry.target.classList.add('fade-in');
        //         }
        //     });
        // }, observerOptions);

        // Observasi elemen yang perlu animasi saat scroll
        document.querySelectorAll('main .grid > div').forEach(el => {
            observer.observe(el);
        });
    });
</script>

@stack('scripts')

</body>

</html>
