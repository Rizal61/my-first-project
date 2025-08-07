<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Absensi DPMPTSP Kab. Kediri</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- Body with purple gradient background, consistent with app.blade.php --}}
<body class="font-sans antialiased bg-gradient-to-br from-indigo-800 to-purple-900 min-h-screen flex flex-col items-center justify-center text-white p-8 sm:p-10 md:p-12 lg:p-16">
    
    {{-- Main Glassmorphism container wrapping all content --}}
    <div class="glass-container welcome-main-card px-10 sm:px-12 md:px-14 lg:px-16 max-w-xl w-full text-white text-center relative z-10">
        {{-- Main title with futuristic font and glow effect --}}
        <h1 class="main-title text-4xl sm:text-5xl md:text-6xl lg:text-6xl xl:text-7xl font-extrabold mb-2 leading-none tracking-tight">
            Absensi DPMPTSP
        </h1>
        
        {{-- Subtitle with bold font and matching color --}}
        <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-blue-200 opacity-90 mb-6 tracking-wide">
            Kabupaten Kediri
        </h2>
        


        {{-- "Mulai Absensi Sekarang!" button with bright gradient and hover effect --}}
        <a href="{{ route('login') }}" class="inline-block w-full max-w-xs sm:max-w-sm bg-gradient-to-r from-cyan-400 to-blue-600 hover:from-cyan-500 hover:to-blue-700 text-white font-bold py-4 px-10 rounded-full transition ease-in-out duration-300 shadow-xl transform hover:scale-105 text-center text-lg">
            Mulai Absensi Sekarang!
        </a>
    </div>

    {{-- Copyright information --}}
    <footer class="mt-12 text-center text-sm text-gray-300 opacity-80 z-10">
        &copy; {{ date('Y') }} DPMPTSP Kab. Kediri. All rights reserved.
    </footer>
</body>
</html>
