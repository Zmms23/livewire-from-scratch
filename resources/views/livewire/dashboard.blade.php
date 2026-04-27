<section class="mx-auto grid w-full max-w-[980px] gap-6 lg:grid-cols-[1.15fr_0.85fr]">
    <div class="border border-[#182230] bg-[#111827] p-7">
        <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Dashboard</p>
        <h2 class="mt-3 text-3xl font-medium text-white">Admin Dashboard</h2>
        <p class="mt-4 max-w-xl text-sm leading-7 text-slate-400">
            Manage content, review article totals, and jump into your article workspace with the same dark editorial style used across the site.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            <a
                href="{{ route('dashboard.articles.index') }}"
                class="bg-[#2f6bff] px-5 py-3 text-sm font-medium text-white transition hover:bg-[#4a7dff]"
            >
                Open articles
            </a>
            <a
                href="{{ route('dashboard.articles.create') }}"
                class="border border-[#293448] px-5 py-3 text-sm font-medium text-slate-200 transition hover:border-[#3c4c69] hover:text-white"
            >
                Create article
            </a>
        </div>
    </div>

    <div class="grid gap-6">
        <div class="border border-[#182230] bg-[#111827] p-7">
            <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Articles</p>
            <h3 class="mt-3 text-4xl font-medium text-white">{{ $articleCount }}</h3>
            <p class="mt-3 text-sm leading-7 text-slate-400">
                Total articles currently available in the project.
            </p>
        </div>

        <livewire:published-count />
    </div>
</section>
