<article class="mx-auto w-full max-w-[980px] border border-[#182230] bg-[#101722] p-8 lg:p-10">
    <div class="flex flex-wrap items-center gap-3">
        <span class="border border-[#293448] bg-[#141d29] px-3 py-1 text-xs font-medium uppercase tracking-[0.24em] text-slate-300">
            Article
        </span>
        <span class="border px-3 py-1 text-xs {{ $article->published ? 'border-emerald-400/30 bg-emerald-400/10 text-emerald-200' : 'border-[#293448] bg-[#141d29] text-slate-400' }}">
            {{ $article->published ? 'Published' : 'Draft' }}
        </span>
        <span class="text-sm text-slate-400">
            Notification: {{ strtoupper($article->notification_option ?? 'none') }}
        </span>
    </div>

    <h1 class="mt-6 text-4xl font-medium tracking-tight text-[#2d6cff]">
        {{ $article->title ?: 'Untitled article' }}
    </h1>

    @if ($article->photo_path)
        <img
            src="{{ \Illuminate\Support\Facades\Storage::url($article->photo_path) }}"
            alt="{{ $article->title ?: 'Article photo' }}"
            class="mt-6 h-72 w-full object-cover"
        >
    @endif

    <div class="mt-6 h-px w-full bg-[#1c2636]"></div>

    <div class="prose prose-invert mt-8 max-w-none text-base leading-8 text-slate-300 prose-p:text-slate-300">
        <p>{{ $article->body ?: 'This article does not have any content yet.' }}</p>
    </div>
</article>
