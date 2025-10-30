<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me</title>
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
                <a href="/about" class="hover:text-red-200 transition underline underline-offset-4">About Me</a>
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

    <!-- Profile Header -->
    <div class="bw-full bg-gradient-to-r from-red-700 via-red-600 to-red-500 text-white p-8 md:p-10 mb-10 flex flex-col md:flex-row items-center md:justify-between shadow-lg rounded-b-xl">
        <div class="flex items-center space-x-6">
            <img src="{{ asset('imgs/id-pic.jpg') }}" alt="Profile Photo" class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-xl object-cover">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold">Kiana Kae M. Cirilo</h1>
                <p class="text-lg opacity-90">Bachelor of Science in Information Technology – 3rd Year</p>
                <p class="opacity-80">University of Cebu - Lapu-Lapu and Mandaue</p>
            </div>
        </div>

        <div class="mt-6 md:mt-0">
            <p class="text-sm text-red-100">📍 San Jose, Northern Samar</p>
            <p class="text-sm text-red-100">📧 kianacirilo23@gmail.com</p>
            <p class="text-sm text-red-100">📞 0915-588-8268</p>
        </div>
    </div>

    <!-- CV Body -->
    <div class="bg-white rounded-xl shadow-lg p-8 space-y-8">

        <!-- Objectives -->
        <section>
            <h2 class="text-2xl font-semibold text-red-600 border-l-4 border-red-600 pl-3 mb-3">Objectives</h2>
            <p class="text-gray-700 leading-relaxed">
                As a second-year Information Technology student, I aim to further develop my programming, system design,
                and web development skills. I seek opportunities that help finance my education and advance my academic
                growth. I am dedicated to learning emerging technologies and contributing to projects with real-world impact.
            </p>
        </section>

        <!-- Skills and Expertise -->
        <section>
            <h2 class="text-2xl font-semibold text-red-600 border-l-4 border-red-600 pl-3 mb-3">Skills and Expertise</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">Programming Languages</h3>
                    <ul class="list-disc list-inside text-gray-700">
                        <li>C</li>
                        <li>C#</li>
                        <li>Java</li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">Web Development</h3>
                    <ul class="list-disc list-inside text-gray-700">
                        <li>HTML</li>
                        <li>CSS</li>
                        <li>JavaScript</li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">Software & Tools</h3>
                    <ul class="list-disc list-inside text-gray-700">
                        <li>Visual Studio Code</li>
                        <li>Quincy</li>
                        <li>JGrasp</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Achievements -->
        <section>
            <h2 class="text-2xl font-semibold text-red-600 border-l-4 border-red-600 pl-3 mb-3">Achievements</h2>
            <ul class="list-disc list-inside text-gray-700 leading-relaxed">
                <li>2nd Place – University of Cebu 10th ICT Congress General Information Quiz Bowl (2023–2024)</li>
                <li>Dean’s Lister</li>
            </ul>
        </section>

        <!-- Family Background -->
        <section>
            <h2 class="text-2xl font-semibold text-red-600 border-l-4 border-red-600 pl-3 mb-3">Family Background</h2>
            <div class="grid md:grid-cols-2 gap-4 text-gray-700">
                <div>
                    <p><strong>Mother’s Name:</strong> Gilda M. Cirilo</p>
                    <p><strong>Occupation:</strong> Teacher</p>
                    <p><strong>Contact:</strong> 0945-248-7946</p>
                </div>
                <div>
                    <p><strong>Father’s Name:</strong> Ernesto A. Cirilo</p>
                    <p><strong>Occupation:</strong> N/A</p>
                    <p><strong>Contact:</strong> 0906-062-4559</p>
                </div>
            </div>
            <p class="mt-3"><strong>Number of Siblings:</strong> 3</p>
        </section>

        <!-- Educational Background -->
        <section>
            <h2 class="text-2xl font-semibold text-red-600 border-l-4 border-red-600 pl-3 mb-3">Educational Background</h2>
            <ul class="space-y-3 text-gray-700">
                <li>
                    <strong>College:</strong> Dean’s Lister – University of Cebu - Lapu-Lapu and Mandaue (A.Y. 2024–2025)
                </li>
                <li>
                    <strong>Senior High School:</strong> With High Honors – St. Francis College, Allen, Northern Samar (S.Y. 2022–2023)
                </li>
                <li>
                    <strong>Junior High School:</strong> St. Joseph Academy, San Jose Northern Samar (S.Y. 2020–2021)
                </li>
                <li>
                    <strong>Elementary:</strong> With Honors – San Jose Central School, San Jose Northern Samar (S.Y. 2016–2017)
                </li>
            </ul>
        </section>
    </div>

    <!-- Footer Line -->
    <div class="mt-10 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} – Designed by Kiana Cirilo | IT-EL1 Midterm Exam
    </div>
</body>
</html>
