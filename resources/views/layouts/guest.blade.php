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
        </style>
    </head>
    {{-- Menggunakan background gradien ungu secara default --}}
    {{-- Jika ingin menggunakan gambar DPMPTSP, tambahkan class "dpmptsp-bg" pada body --}}
    <body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-indigo-800 to-purple-900 min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        {{-- Logo atau judul aplikasi di atas form --}}
        <div>
            <a href="/">
                {{-- Anda bisa mengganti ini dengan logo DPMPTSP --}}
                <h1 class="text-4xl font-extrabold text-white mb-6">DPMPTSP</h1>
            </a>
        </div>

        {{ $slot }}
    </body>
</html>
