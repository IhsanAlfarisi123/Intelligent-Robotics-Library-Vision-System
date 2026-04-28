<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'IRLVS System') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #020617;
        }

        /*  Animated Blue Gradient (NO PURPLE) */
        .bg-animated {
            background: linear-gradient(270deg, #2563eb, #06b6d4, #0ea5e9);
            background-size: 600% 600%;
            animation: gradientMove 12s ease infinite;
        }

        @keyframes gradientMove {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }
    </style>
</head>

<body class="font-sans antialiased text-white">

<div class="min-h-screen flex items-center justify-center relative overflow-hidden">

    <!--  BACKGROUND -->
    <div class="absolute inset-0 bg-animated opacity-20 blur-2xl"></div>

    <!--  GRID (industrial feel) -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(0,255,255,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(0,255,255,0.05)_1px,transparent_1px)] bg-[size:40px_40px]"></div>

    <!--  NOISE -->
    <div class="absolute inset-0 opacity-[0.03] bg-[url('https://grainy-gradients.vercel.app/noise.svg')]"></div>

    <!--  GLOW -->
    <div class="absolute w-96 h-96 bg-cyan-500/20 rounded-full blur-3xl top-[-80px] left-[-80px]"></div>
    <div class="absolute w-96 h-96 bg-blue-500/20 rounded-full blur-3xl bottom-[-80px] right-[-80px]"></div>

    <!-- LOGO -->
    <div class="absolute top-6 text-center">
        <h1 class="text-lg tracking-widest text-cyan-400">
            🤖 IRLVS SYSTEM
        </h1>
    </div>

    <!--  MAIN CARD -->
    <div class="relative w-full max-w-md border border-cyan-400/20 rounded-2xl shadow-[0_0_40px_rgba(0,255,255,0.2)]">

        <div class="bg-black/50 backdrop-blur-xl rounded-2xl px-6 py-6">

            <!-- SLOT -->
            {{ $slot }}

        </div>

    </div>

    <!-- FOOTER -->
    <div class="absolute bottom-4 text-xs text-cyan-700 tracking-wider">
        © {{ date('Y') }} IRLVS • ROBOTIC INTERFACE
    </div>

</div>

</body>
</html>