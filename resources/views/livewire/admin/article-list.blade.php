<section class="mx-auto w-full max-w-[620px] space-y-5">
    <div class="flex items-center justify-between gap-4">
        <button
            type="button"
            wire:click="goToCreateArticle"
            class="text-sm text-[#2f6bff] transition hover:text-[#5d88ff]"
        >
            Create Article
        </button>

        <div class="flex items-center gap-2">
            <button
                type="button"
                wire:click="showAll"
                class="px-4 py-2 text-sm transition {{ $filter === 'all' ? 'bg-[#303a4c] text-white' : 'bg-[#182231] text-slate-300 hover:bg-[#223046]' }}"
            >
                Show All
            </button>
            <button
                type="button"
                wire:click="showPublished"
                class="px-4 py-2 text-sm transition {{ $filter === 'published' ? 'bg-[#2f6bff] text-white' : 'bg-[#182231] text-slate-300 hover:bg-[#223046]' }}"
            >
                Show Published ({{ $this->publishedCount }})
            </button>
        </div>
    </div>

    <div class="flex gap-3">
        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="type something to search"
            class="min-w-0 flex-1 border border-[#2a3445] bg-[#232d3d] px-4 py-3 text-sm text-slate-200 placeholder:text-slate-500 outline-none"
        >

        <button
            type="button"
            wire:click="clearSearch"
            class="border border-[#243041] px-4 py-3 text-sm text-slate-300 transition hover:bg-[#192131]"
        >
            Clear
        </button>
    </div>

    <div class="overflow-hidden border border-[#1e2838] bg-[#151d29]">
        <table class="min-w-full">
            <thead class="bg-[#293244]">
                <tr>
                    <th class="px-4 py-3 text-center text-[11px] font-medium uppercase tracking-[0.18em] text-slate-400">Title</th>
                    <th class="px-4 py-3 text-right text-[11px] font-medium uppercase tracking-[0.18em] text-slate-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#253042]">
                @forelse ($articles as $article)
                    @php($articleTitle = $article->title ?: \Illuminate\Support\Str::limit($article->body ?: 'Article '.$article->id, 55, ''))
                    <tr class="bg-[#151d29]">
                        <td class="px-4 py-5 text-sm text-slate-400">
                            <div class="flex items-center gap-3">
                                @if ($article->photo_path)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::url($article->photo_path) }}"
                                        alt="{{ $articleTitle }}"
                                        class="h-12 w-12 object-cover"
                                    >
                                @endif
                                <span>{{ $articleTitle }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-5">
                            <div class="flex justify-end gap-3">
                                <a
                                    href="{{ route('dashboard.articles.edit', $article) }}"
                                    class="text-sm text-slate-200 transition hover:text-white"
                                >
                                    Edit
                                </a>

                                @if ($pendingDeleteId === $article->id)
                                    <button
                                        type="button"
                                        wire:click="deleteArticle({{ $article->id }})"
                                        class="bg-[#c61d1d] px-3 py-2 text-sm text-white"
                                    >
                                        Confirm
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="cancelDelete"
                                        class="border border-[#2a3445] px-3 py-2 text-sm text-slate-300"
                                    >
                                        Cancel
                                    </button>
                                @else
                                    <button
                                        type="button"
                                        wire:click="confirmDelete({{ $article->id }})"
                                        class="bg-[#c61d1d] px-3 py-2 text-sm text-white"
                                    >
                                        Delete
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-4 py-8 text-center text-sm text-slate-500">
                            No articles have been created yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($pendingDeleteId)
        <p class="text-sm text-rose-400">
            Are you sure you want to delete this article?
        </p>
    @endif

    @if ($articles->lastPage() > 1)
        <div class="flex justify-end gap-2">
            <button
                type="button"
                wire:click="previousPage"
                @disabled($articles->onFirstPage())
                class="border border-[#2a3445] px-3 py-2 text-sm text-slate-300 disabled:opacity-40"
            >
                Prev
            </button>

            @for ($page = 1; $page <= $articles->lastPage(); $page++)
                <button
                    type="button"
                    wire:click="gotoPage({{ $page }})"
                    class="min-w-10 px-3 py-2 text-sm {{ $articles->currentPage() === $page ? 'bg-[#2f6bff] text-white' : 'border border-[#2a3445] text-slate-300' }}"
                >
                    {{ $page }}
                </button>
            @endfor

            <button
                type="button"
                wire:click="nextPage"
                @disabled(! $articles->hasMorePages())
                class="border border-[#2a3445] px-3 py-2 text-sm text-slate-300 disabled:opacity-40"
            >
                Next
            </button>
        </div>
    @endif
</section>
