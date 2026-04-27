<div>
    <div class="border border-[#182230] bg-[#101722] p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.24em] text-slate-500">Greeting Lab</p>
                <h2 class="mt-2 text-2xl font-medium text-white">Say it with a little more style</h2>
            </div>
            <div class="border border-[#293448] bg-[#141d29] px-3 py-1 text-xs font-medium text-slate-300">
                Livewire
            </div>
        </div>

        <div class="mt-5 border border-[#202b3d] bg-[#0b111b] p-4">
            <p class="text-sm text-slate-400">Current preview</p>
            <p class="mt-2 text-2xl font-medium text-white">{{ $greetingMessage }}</p>
        </div>

        <div class="mt-6">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-medium text-slate-200">Iterating over the greetings collection</p>
                <p class="text-xs uppercase tracking-[0.2em] text-slate-600">{{ $greetings->count() }} items</p>
            </div>

            <div class="mt-3 grid gap-2 sm:grid-cols-2">
                @foreach ($greetings as $item)
                    <button
                        type="button"
                        class="flex items-center justify-between border px-4 py-3 text-left transition {{ $greeting === $item->greeting ? 'border-[#2f6bff] bg-[#10224b] text-white' : 'border-[#202b3d] bg-[#0b111b] text-slate-300 hover:border-[#334864] hover:text-white' }}"
                        wire:click="useGreeting('{{ $item->greeting }}')"
                    >
                        <span class="font-medium">{{ $item->greeting }}</span>
                        <span class="text-xs text-slate-400">#{{ $loop->iteration }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="mt-6 grid gap-4">
            <label class="grid gap-2">
                <span class="text-sm font-medium text-slate-200">Who are we greeting?</span>
                <input
                    type="text"
                    class="w-full border border-[#2a3445] bg-[#232d3d] px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-[#2f6bff]"
                    wire:model.live.debounce.300ms="newName"
                    placeholder="Type a name..."
                >
            </label>

            @error('newName')
                <div class="text-sm text-rose-300">{{ $message }}</div>
            @enderror

            <label class="grid gap-2">
                <span class="text-sm font-medium text-slate-200">Pick a tone</span>
                <select
                    class="w-full border border-[#2a3445] bg-[#232d3d] px-4 py-3 text-white outline-none transition focus:border-[#2f6bff]"
                    wire:model="greeting"
                >
                    @foreach ($greetings as $item)
                        <option value="{{ $item->greeting }}">{{ $item->greeting }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="mt-6 flex items-center gap-3">
            <button
                class="inline-flex items-center justify-center bg-[#2f6bff] px-5 py-3 font-semibold text-white transition hover:bg-[#4d80ff]"
                wire:click="changeGreeting"
            >
                Update greeting
            </button>
            <p class="text-sm text-slate-400">Choose a greeting and preview it instantly.</p>
        </div>
    </div>
</div>
