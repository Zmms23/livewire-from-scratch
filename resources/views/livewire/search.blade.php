<div>
    <div class="border border-[#182230] bg-[#101722] p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.24em] text-slate-500">Article Search</p>
                <h2 class="mt-2 text-2xl font-medium text-white">Find seeded content as you type</h2>
            </div>
            <div class="border border-[#293448] bg-[#141d29] px-3 py-1 text-xs font-medium text-slate-300">
                Instant
            </div>
        </div>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input
                type="text"
                class="w-full border border-[#2a3445] bg-[#232d3d] px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-[#2f6bff]"
                wire:model.live.debounce.250ms="searchText"
                placeholder="Search by title or article text..."
            >

            <button
                class="inline-flex items-center justify-center border border-[#2a3445] px-5 py-3 font-semibold text-slate-200 transition hover:bg-[#192131] disabled:cursor-not-allowed disabled:opacity-50"
                wire:click="clear"
                @disabled(blank(trim($searchText)))
            >
                Reset
            </button>
        </div>

        <p class="mt-3 text-sm text-slate-400">
            The list updates live and opens each article on its own page.
        </p>
    </div>

    <livewire:search-results :results="$results" :show="filled(trim($searchText))" />
</div>
