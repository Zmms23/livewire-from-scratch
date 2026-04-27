<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Livewire From Scratch' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(74,222,128,0.18),_transparent_28%),linear-gradient(180deg,_#07111f_0%,_#0f172a_55%,_#111827_100%)] text-slate-100">
    <div class="mx-auto flex min-h-screen w-full max-w-5xl flex-col px-6 py-8 lg:px-8">
        <div class="mb-8 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm text-slate-200 transition hover:border-emerald-300/40 hover:bg-white/10">
                <span class="text-emerald-300">←</span>
                <span>Back home</span>
            </a>
        </div>

        {{ $slot }}
    </div>

    @livewireScripts
</body>
</html>
