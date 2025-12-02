<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Taleo — Connect, Share, Explore</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@300;400;600;700&family=Funnel+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .font-utama { font-family: "Bricolage Grotesque", sans-serif; }
        .font-accent { font-family: "Funnel Sans", sans-serif; }
    </style>
</head>

<body class="bg-white font-accent text-gray-800">

    {{-- NAVBAR --}}
    <nav class="w-full bg-white shadow-sm fixed top-0 left-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <h1 class="text-3xl font-bold text-green-600 font-utama tracking-wide">
                Taleo
            </h1>

            <div class="space-x-6 hidden md:flex">
                <a href="#features" class="hover:text-green-600 transition">Features</a>
                <a href="#about" class="hover:text-green-600 transition">About</a>
                <a href="#cta" class="hover:text-green-600 transition">Join</a>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 transition">
                    Login
                </a>

                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition">
                    Register
                </a>
            </div>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <section class="pt-32 pb-20 bg-gradient-to-b from-green-50 to-white">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-5xl font-bold font-utama text-green-700 leading-tight">
                Connect. Share. Explore.
            </h2>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Taleo adalah platform sosial sederhana namun kuat untuk berbagi cerita, gambar, opini dan terhubung dengan orang-orang dari berbagai komunitas.
            </p>

            <a href="{{ route('register') }}"
               class="mt-8 inline-block px-8 py-3 bg-green-600 text-white text-lg rounded-xl hover:bg-green-700 shadow-md transition">
                Mulai Sekarang
            </a>
        </div>

        {{-- Illustration --}}
        <div class="max-w-5xl mx-auto mt-14">
            <img src="https://i.ibb.co/MBGt0dQ/social-image.png" alt="Hero Image" class="w-full rounded-xl shadow-xl">
        </div>
    </section>

    {{-- FEATURES --}}
    <section id="features" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h3 class="text-4xl font-bold font-utama text-green-700">Fitur Utama</h3>
            <p class="mt-3 text-gray-600">Semua yang kamu perlukan untuk bersosial di ruang digital.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mt-16">

                {{-- Posting --}}
                <div class="p-8 rounded-2xl shadow hover:shadow-lg transition">
                    <i class="fa-solid fa-pen-to-square text-4xl text-green-600"></i>
                    <h4 class="mt-4 font-bold text-xl">Posting Cepat</h4>
                    <p class="text-gray-600 mt-2">Bagikan ide, foto atau cerita dalam hitungan detik.</p>
                </div>

                {{-- Interaksi --}}
                <div class="p-8 rounded-2xl shadow hover:shadow-lg transition">
                    <i class="fa-solid fa-heart text-4xl text-red-500"></i>
                    <h4 class="mt-4 font-bold text-xl">Like, Bookmark & Repost</h4>
                    <p class="text-gray-600 mt-2">Temukan konten favorit dan bantu jangkau lebih luas.</p>
                </div>

                {{-- Komunitas --}}
                <div class="p-8 rounded-2xl shadow hover:shadow-lg transition">
                    <i class="fa-solid fa-users text-4xl text-blue-500"></i>
                    <h4 class="mt-4 font-bold text-xl">Follow System</h4>
                    <p class="text-gray-600 mt-2">Ikuti orang lain untuk membangun lingkaran sosialmu.</p>
                </div>

            </div>
        </div>
    </section>

    {{-- ABOUT SECTION --}}
    <section id="about" class="py-24 bg-green-50">
        <div class="max-w-6xl mx-auto px-6">
            <h3 class="text-4xl font-bold font-utama text-green-700 text-center">Tentang Taleo</h3>

            <p class="mt-6 text-gray-700 leading-relaxed text-lg text-center max-w-3xl mx-auto">
                Taleo diciptakan sebagai platform berbagi sederhana namun memberikan ruang untuk kebebasan berekspresi.
                Dengan dukungan fitur modern dan antarmuka yang bersih, Taleo membantu pengguna terhubung tanpa batas.
            </p>
        </div>
    </section>

    {{-- CTA SECTION --}}
    <section id="cta" class="py-24 bg-white">
        <div class="max-w-4xl mx-auto text-center px-6">
            <h3 class="text-4xl font-bold font-utama text-green-700">
                Siap Bergabu
