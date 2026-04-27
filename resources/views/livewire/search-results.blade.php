<div class="{{ $show ? 'block' : 'hidden' }}">
    <div class="mt-4 overflow-hidden rounded-[28px] border border-white/10 bg-slate-950/85 shadow-2xl shadow-cyan-950/30 backdrop-blur">
        <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
            <div>
                <p class="text-sm font-medium text-white">Search results</p>
                <p class="text-xs text-slate-400">Open any article to read the full entry.</p>
            </div>
        </div>

        @forelse ($results as $result)
            <a
                href="{{ route('articles.show', $result) }}"
                class="block border-t border-white/5 px-5 py-4 transition hover:bg-white/5"
            >
                <p class="text-base font-semibold text-white">{{ $result->title ?: 'Untitled article' }}</p>
                <p class="mt-1 text-sm leading-6 text-slate-400">
                    {{ \Illuminate\Support\Str::limit($result->body, 120) }}
                </p>
            </a>
        @empty
            <div class="px-5 py-6 text-sm text-slate-400">
                No results yet. Try a different word or phrase.
            </div>
        @endforelse
    </div>
</div>
