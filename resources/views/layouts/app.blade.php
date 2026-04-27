<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Livewire From Scratch' }}</title>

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
                    <a
                        href="{{ route('home') }}"
                        class="transition {{ request()->routeIs('home') ? 'text-[#2f6bff]' : 'text-slate-400 hover:text-[#2f6bff]' }}"
                    >
                        Home
                    </a>
                    <a
                        href="{{ route('articles.index') }}"
                        class="transition {{ request()->routeIs('articles.index') ? 'text-[#2f6bff]' : 'text-slate-400 hover:text-[#2f6bff]' }}"
                    >
                        Articles
                    </a>
                    <a
                        href="{{ route('search') }}"
                        class="transition {{ request()->routeIs('search') ? 'text-[#2f6bff]' : 'text-slate-400 hover:text-[#2f6bff]' }}"
                    >
                        Search
                    </a>
                    <a
                        href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                        class="transition {{ request()->routeIs('dashboard*') || request()->routeIs('login') ? 'text-[#2f6bff]' : 'text-slate-400 hover:text-[#2f6bff]' }}"
                    >
                        Admin Dashboard
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden md:block">
                    <input
                        type="text"
                        placeholder="type something to search"
                        class="w-72 rounded-md border border-[#334055] bg-[#232d3d] px-4 py-3 text-sm text-slate-200 placeholder:text-slate-500 outline-none"
                    >
                </div>

                @auth
                    <a
                        href="{{ route('logout') }}"
                        class="text-sm text-slate-400 transition hover:text-[#2f6bff]"
                    >
                        Logout
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="text-sm text-slate-400 transition hover:text-[#2f6bff]"
                    >
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <div class="mx-auto flex min-h-[calc(100vh-85px)] w-full max-w-[1180px] flex-col px-6 py-8">
        @if (session('status'))
            <div class="mb-6 border border-[#167433] bg-[#118230] px-4 py-2 text-sm text-[#dfffea] shadow-[0_0_0_1px_rgba(16,112,49,0.15)]">
                {{ session('status') }}
            </div>
        @endif

        {{ $slot }}
    </div>

    @livewireScripts
</body>
</html>
