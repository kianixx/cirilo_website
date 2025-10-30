<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">
    <!-- NAVBAR -->
    <nav class="bg-gradient-to-r from-red-700 via-red-600 to-red-500 shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-white text-2xl font-bold tracking-wide hover:text-red-200 transition">My Laravel Site</a>
            <div class="hidden md:flex space-x-6 text-white font-medium">
                <a href="/" class="hover:text-red-200 transition underline underline-offset-4">Home</a>
                <a href="/about" class="hover:text-red-200 transition">About Me</a>
                <a href="/gallery" class="hover:text-red-200 transition">Gallery</a>
            </div>
            <button id="menu-toggle" class="md:hidden text-white focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-red-700">
            <a href="/" class="block px-6 py-2 text-white bg-red-800">Home</a>
            <a href="/about" class="block px-6 py-2 text-white hover:bg-red-800">About Me</a>
            <a href="/gallery" class="block px-6 py-2 text-white hover:bg-red-800">Gallery</a>
        </div>
    </nav>

    <div class="bg-white p-8 rounded-xl shadow-md border-l-4 border-red-600 space-y-8">

        <section>
            <h2 class="text-2xl font-semibold text-red-600 mb-3">What is Laravel?</h2>
            <p class="text-gray-700 leading-relaxed">
                Laravel is a modern PHP web framework that helps developers build web applications quickly and efficiently.
                It uses an elegant syntax, supports MVC (Model-View-Controller) architecture, and provides tools for
                authentication, routing, and database management.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-semibold text-red-600 mb-3">How to Set Up Laravel</h2>
            <ol class="list-decimal list-inside text-gray-700 leading-relaxed space-y-1">
                <li>Install Composer from <a href="https://getcomposer.org" class="text-red-600 hover:underline">getcomposer.org</a>.</li>
                <li>Run <code class="bg-gray-100 px-2 py-1 rounded">composer create-project laravel/laravel yourProjectName</code>.</li>
                <li>Go to your project folder: <code class="bg-gray-100 px-2 py-1 rounded">cd yourProjectName</code>.</li>
                <li>Start the development server: <code class="bg-gray-100 px-2 py-1 rounded">php artisan serve</code>.</li>
                <li>Open your browser and visit <code>http://localhost:8000/</code>.</li>
            </ol>
        </section>

        <section>
            <h2 class="text-2xl font-semibold text-red-600 mb-3">Why Use Laravel?</h2>
            <ul class="list-disc list-inside text-gray-700 space-y-1">
                <li>Clean and elegant syntax</li>
                <li>Built-in security and authentication</li>
                <li>Database migration and ORM (Eloquent)</li>
                <li>Blade templating for flexible UI</li>
            </ul>
        </section>
    </div>

    <!-- Footer -->
    <div class="mt-10 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} – Designed by Kiana Cirilo | IT-EL1 Midterm Exam
    </div>
</body>
</html>
