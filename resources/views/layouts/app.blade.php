<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        {{-- Menambahkan font Orbitron dan Instrument Sans untuk konsistensi --}}
        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            /* Class untuk mengganti background body dengan gambar DPMPTSP (DIKOMENTARI SEMENTARA) */
            /* .dpmptsp-bg {
                background-image: url('{{ asset("images/dpmptsp_kediri_bg.png") }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                background-attachment: fixed;
            } */
            /* Custom styles for app layout header to match glassmorphism theme */
            .app-header-glass {
                background: rgba(255, 255, 255, 0.1); /* Semi-transparent background */
                backdrop-filter: blur(8px); /* Blur effect */
                -webkit-backdrop-filter: blur(8px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* Subtle shadow */
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
        </style>
    </head>
    {{-- Body dengan background gradien ungu secara default --}}
    <body class="font-sans antialiased bg-gradient-to-br from-indigo-800 to-purple-900 min-h-screen">
        {{-- Hapus class bg-gray-100 dari div ini agar background body terlihat --}}
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="app-header-glass"> {{-- Terapkan gaya Glassmorphism pada header --}}
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        {{-- PERBAIKAN DI SINI: Menambahkan stack untuk scripts --}}
        @stack('scripts')
    </body>
</html>
