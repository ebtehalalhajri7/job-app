<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Shaghalni') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600;700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Figtree', sans-serif;
        }
    </style>
</head>

<body class="relative min-h-screen overflow-hidden bg-black text-white flex items-center justify-center">

    <!-- Background -->
    <div class="absolute inset-0">

        <div class="absolute -top-32 -left-32 w-[500px] h-[500px] rounded-full bg-indigo-500/20 blur-[140px]">
        </div>

        <div class="absolute bottom-0 right-0 w-[450px] h-[450px] rounded-full bg-rose-500/20 blur-[140px]">
        </div>

        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[350px] h-[350px] rounded-full bg-violet-500/10 blur-[130px]">
        </div>

        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(255,255,255,.06),transparent_60%)]">
        </div>

    </div>

    <!-- Card -->
    <div class="relative z-10 w-full max-w-md px-6" x-data="{ show:false }" x-init="setTimeout(()=>show=true,250)">

        <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-700"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
            class="text-center mb-8">

            <a href="{{ url('/') }}">
                <x-application-logo class="mx-auto w-16 h-16 text-white" />
            </a>

            <h1 class="mt-5 text-4xl font-bold tracking-tight text-white">
                Shaghalni
            </h1>

            <p class="mt-2 text-gray-400">
                Find your dream job.
            </p>

        </div>

        <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-700 delay-150"
            x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
            class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl shadow-2xl px-8 py-8">

            {{ $slot }}

        </div>

    </div>

</body>

</html>
