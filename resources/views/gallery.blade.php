<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="bg-gradient-to-r from-red-700 via-red-600 to-red-500 shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-white text-2xl font-bold tracking-wide hover:text-red-200 transition">My Laravel Site</a>
            <div class="hidden md:flex space-x-6 text-white font-medium">
                <a href="/" class="hover:text-red-200 transition">Home</a>
                <a href="/about" class="hover:text-red-200 transition">About Me</a>
                <a href="/gallery" class="hover:text-red-200 transition underline underline-offset-4">Gallery</a>
            </div>
            <button id="menu-toggle" class="md:hidden text-white focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-red-700">
            <a href="/" class="block px-6 py-2 text-white hover:bg-red-800">Home</a>
            <a href="/about" class="block px-6 py-2 text-white hover:bg-red-800">About Me</a>
            <a href="/gallery" class="block px-6 py-2 text-white bg-red-800">Gallery</a>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="max-w-7xl mx-auto mt-10 px-6">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-red-600 mb-3">My Gallery</h1>
            <p class="text-gray-700">Here are some of my favorite moments captured in photos.</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @for ($i = 1; $i <= 15; $i++) <div class="relative overflow-hidden rounded-lg shadow-md group">
                <img src="{{ asset('imgs/photo' . $i . '.jpg') }}" alt="Photo {{ $i }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-red-600/60 via-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        </div>
        @endfor
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="mt-16 py-6 text-center text-gray-600 border-t">
        &copy; {{ date('Y') }} IT-EL1 Midterm Exam | All photos by Kiana Cirilo.
    </footer>

    <script>
        const menuBtn = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

    </script>
</body>
</html>
