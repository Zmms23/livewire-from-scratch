<section class="mx-auto w-full max-w-[980px] space-y-5 pt-4">
    @forelse ($articles as $article)
        <a
            href="{{ route('articles.show', $article) }}"
            class="group block border-b border-[#131c29] pb-6 transition hover:border-[#23408c]"
        >
            <div class="flex items-start gap-6">
                <div class="min-w-0 flex-1">
                    <h2 class="text-[20px] leading-8 font-medium text-[#2d6cff] transition group-hover:text-[#5b89ff]">
                        {{ $article->title ?: 'Untitled article' }}
                    </h2>

                    <p class="mt-2 max-w-3xl text-[15px] leading-7 text-slate-500">
                        {{ \Illuminate\Support\Str::limit($article->body ?: 'No content available yet.', 170) }}
                    </p>
                </div>

                @if ($article->photo_path)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::url($article->photo_path) }}"
                        alt="{{ $article->title ?: 'Article photo' }}"
                        class="hidden h-24 w-36 shrink-0 rounded-sm object-cover md:block"
                    >
                @endif
            </div>
        </a>
    @empty
        <div class="border border-dashed border-[#243041] bg-[#0b1220] px-6 py-10 text-center text-slate-500">
            No articles are available yet.
        </div>
    @endforelse
</section>
