<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Admin Dashboard' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-black text-slate-100">
    <div class="border-b border-[#18212f] bg-[#09111d]">
        <div class="mx-auto flex w-full max-w-[1180px] flex-wrap items-center gap-7 px-6 py-4 text-sm">
            <a
                href="{{ route('dashboard') }}"
                class="transition {{ request()->routeIs('dashboard') ? 'text-[#2f6bff]' : 'text-slate-400 hover:text-[#2f6bff]' }}"
            >
                Admin Dashboard
            </a>
            <a
                href="{{ route('dashboard.articles.index') }}"
                class="transition {{ request()->routeIs('dashboard.articles.index') ? 'text-[#2f6bff]' : 'text-slate-400 hover:text-[#2f6bff]' }}"
            >
                Articles
            </a>
            <a
                href="{{ route('dashboard.articles.create') }}"
                class="transition {{ request()->routeIs('dashboard.articles.create') ? 'text-[#2f6bff]' : 'text-slate-400 hover:text-[#2f6bff]' }}"
            >
                Create Article
            </a>
            <a
                href="{{ route('home') }}"
                class="text-slate-400 transition hover:text-[#2f6bff]"
            >
                Home
            </a>
            <a
                href="{{ route('logout') }}"
                class="text-slate-400 transition hover:text-[#2f6bff]"
            >
                Logout
            </a>
        </div>
    </div>

    <div class="mx-auto flex min-h-[calc(100vh-61px)] w-full max-w-[1180px] flex-col px-6 py-8">
        @if (session('status'))
            <div class="mx-auto mb-4 w-full max-w-[620px] border border-[#167433] bg-[#118230] px-4 py-2 text-center text-sm text-[#dfffea]">
                {{ session('status') }}
            </div>
        @endif

        <main class="flex-1">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
