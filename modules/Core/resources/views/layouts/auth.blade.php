<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full font-sans antialiased bg-gray-50">
    <div class="min-h-full flex">
        {{-- Left side - decorative --}}
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-primary-700 via-primary-800 to-primary-950 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" viewBox="0 0 800 600" fill="none">
                    <circle cx="400" cy="300" r="300" stroke="white" stroke-width="0.5" opacity="0.3"/>
                    <circle cx="400" cy="300" r="200" stroke="white" stroke-width="0.5" opacity="0.2"/>
                    <circle cx="400" cy="300" r="100" stroke="white" stroke-width="0.5" opacity="0.1"/>
                </svg>
            </div>
            <div class="relative z-10 flex flex-col items-center justify-center w-full px-12">
                <div class="w-16 h-16 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-8">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.504 1.132a1 1 0 01.992 0l7 4A1 1 0 0118 6v8a1 1 0 01-.504.868l-7 4a1 1 0 01-.992 0l-7-4A1 1 0 012 14V6a1 1 0 01.504-.868l7-4z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-white mb-4">VibeCMS</h2>
                <p class="text-primary-200 text-center max-w-md text-lg">
                    Platform manajemen konten modern untuk website company profile profesional.
                </p>
            </div>
        </div>

        {{-- Right side - form --}}
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                {{-- Mobile logo --}}
                <div class="lg:hidden text-center mb-8">
                    <div class="w-12 h-12 bg-primary-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.504 1.132a1 1 0 01.992 0l7 4A1 1 0 0118 6v8a1 1 0 01-.504.868l-7 4a1 1 0 01-.992 0l-7-4A1 1 0 012 14V6a1 1 0 01.504-.868l7-4z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">VibeCMS</h2>
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>
