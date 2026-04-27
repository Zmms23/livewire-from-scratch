<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Livewire From Scratch</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-[#02060d] text-slate-100">
    <div class="border-b border-[#1a2435] bg-[#0a111d]">
        <div class="mx-auto flex w-full max-w-[1180px] flex-col gap-4 px-6 py-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-sm font-semibold tracking-[0.18em] text-slate-500 uppercase">
                    Livewire From Scratch
                </a>

                <nav class="flex flex-wrap items-center gap-7 text-sm">
                    <a href="{{ route('home') }}" class="text-[#2f6bff]">Home</a>
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="text-slate-400 transition hover:text-[#2f6bff]">Admin Dashboard</a>
                    <a href="{{ route('articles.index') }}" class="text-slate-400 transition hover:text-[#2f6bff]">Articles</a>
                    <a href="{{ route('search') }}" class="text-slate-400 transition hover:text-[#2f6bff]">Search</a>
                </nav>
            </div>
            <p>A clean space for greetings, article search, and simple content management.</p>
<p>Bundled Updates</p>
<p>Isolated Updates</p>

            <input
                type="text"
                placeholder="type something to search"
                class="w-full max-w-[270px] rounded-md border border-[#334055] bg-[#232d3d] px-4 py-3 text-sm text-slate-200 placeholder:text-slate-500 outline-none"
            >
        </div>
    </div>

    <main class="mx-auto flex min-h-[calc(100vh-85px)] w-full max-w-[1180px] flex-col px-6 py-8">
        <div
            wire:offline.flex
            wire:transition.duration.100ms
            class="mb-6 hidden items-center justify-between gap-3 border border-amber-400/30 bg-amber-400/10 px-4 py-3 text-sm text-amber-100"
        >
            <span>You are offline</span>
            <span class="text-xs uppercase tracking-[0.2em] text-amber-200">Offline State</span>
        </div>

        <section class="grid gap-5 py-2 lg:grid-cols-2">
            <livewire:greeter />
            <livewire:search />
        </section>

    </main>

    @livewireScripts
</body>
</html>
