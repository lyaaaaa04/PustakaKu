<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PustakaKu</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/x-icon">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-[#f9f9f9]">

    <div class="min-h-screen flex flex-col items-center pt-8 px-4 bg-[#f9f9f9]">

        <!-- Header: Back + Logo -->
        <div class="flex justify-between w-full max-w-4xl mb-6">
            <a href="{{ route('welcome') }}" class="flex items-center text-green-900 hover:underline">
                <!-- Icon -->
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke halaman sebelumnya
            </a>
            <div class="text-green-700 font-bold text-xl flex items-center space-x-2">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-10">
                <span class="font-bold text-lg text-green-900">PustakaKu</span>
            </div>
        </div>

        <!-- Card Container -->
        <div class="w-full max-w-4xl bg-white rounded-3xl shadow-md p-10">
            {{ $slot }}
        </div>
    </div>

</body>
</html>
