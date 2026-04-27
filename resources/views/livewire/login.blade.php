<section class="mx-auto flex w-full max-w-[440px] flex-col gap-6 pt-10">
    <div class="border border-[#182230] bg-[#101722] p-8">
        <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Auth</p>
        <h1 class="mt-3 text-3xl font-medium text-white">Login</h1>
        <p class="mt-3 text-sm leading-7 text-slate-400">
            Enter a valid email and password to continue to the dashboard.
        </p>
    </div>

    <form wire:submit="login" class="space-y-6 border border-[#182230] bg-[#101722] p-8">
        <div class="grid gap-2">
            <label for="email" class="text-sm font-medium text-slate-300">Email</label>
            <input
                id="email"
                type="email"
                wire:model.live="email"
                class="border border-[#2a3445] bg-[#232d3d] px-4 py-3 text-white outline-none transition focus:border-[#2f6bff]"
                placeholder="you@example.com"
            >
            @error('email')
                <p class="text-sm text-rose-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-2">
            <label for="password" class="text-sm font-medium text-slate-300">Password</label>
            <input
                id="password"
                type="password"
                wire:model.live="password"
                class="border border-[#2a3445] bg-[#232d3d] px-4 py-3 text-white outline-none transition focus:border-[#2f6bff]"
                placeholder="Minimum 8 characters"
            >
            @error('password')
                <p class="text-sm text-rose-500">{{ $message }}</p>
            @enderror

            @if (! request()->isSecure())
                <p class="text-sm leading-6 text-amber-300">
                    This connection is not secure. Logins entered here could be compromised.
                    <a href="https://developer.mozilla.org/en-US/docs/Web/Security" target="_blank" rel="noreferrer" class="underline underline-offset-4">
                        Learn more
                    </a>
                </p>
            @endif
        </div>

        <button
            type="submit"
            class="w-full bg-[#2f6bff] px-5 py-3 text-sm font-medium text-white transition hover:bg-[#4d80ff]"
        >
            Login
        </button>
    </form>
</section>
