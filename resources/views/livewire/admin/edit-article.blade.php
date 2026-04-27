<section class="space-y-6">
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-sm">
        <p class="text-sm font-medium text-slate-400">Articles</p>
        <h2 class="mt-1 text-2xl font-semibold text-white">Edit Article</h2>
        <p class="mt-2 text-sm text-slate-300">
            Update the title, content, photo, and notification settings.
        </p>
    </div>

    <form wire:submit="save" class="space-y-6 rounded-3xl border border-white/10 bg-white/5 p-6 shadow-sm">
        <div class="grid gap-2">
            <label for="title" class="text-sm font-medium text-slate-200">Title</label>
            <input
                id="title"
                type="text"
                wire:model.live="title"
                class="rounded-2xl border border-white/10 bg-black/30 px-4 py-3 text-white outline-none transition focus:border-blue-500"
            >
            @error('title')
                <p class="text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-2">
            <label for="body" class="text-sm font-medium text-slate-200">Content</label>
            <textarea
                id="body"
                rows="10"
                wire:model.live="body"
                class="rounded-2xl border border-white/10 bg-black/30 px-4 py-3 text-white outline-none transition focus:border-blue-500"
            ></textarea>
            @error('body')
                <p class="text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-3">
            <label for="photo" class="text-sm font-medium text-slate-200">Photo</label>
            <input
                id="photo"
                type="file"
                wire:model="photo"
                accept="image/*"
                class="rounded-2xl border border-white/10 bg-black/30 px-4 py-3 text-sm text-slate-200 file:mr-4 file:rounded-full file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white"
            >
            @error('photo')
                <p class="text-sm text-rose-600">{{ $message }}</p>
            @enderror

            <div wire:loading wire:target="photo" class="text-sm text-slate-400">
                Uploading photo...
            </div>

            @if ($photo)
                <img
                    src="{{ $photo->temporaryUrl() }}"
                    alt="New photo preview"
                    class="h-48 w-full rounded-2xl object-cover"
                >
            @elseif ($article->photo_path)
                <div class="space-y-3">
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::url($article->photo_path) }}"
                        alt="{{ $article->title }}"
                        class="h-48 w-full rounded-2xl object-cover"
                    >

                    <button
                        type="button"
                        wire:click="downloadPhoto"
                        class="rounded-full border border-white/10 px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10"
                    >
                        Download photo
                    </button>
                </div>
            @endif
        </div>

        <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-black/20 px-4 py-3">
            <input
                type="checkbox"
                wire:model="published"
                class="h-4 w-4 rounded border-white/20 bg-transparent text-blue-600 focus:ring-blue-500"
            >
            <span class="text-sm font-medium text-slate-200">Published</span>
        </label>

        <div class="grid gap-3">
            <p class="text-sm font-medium text-slate-200">Send Notification</p>
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach (['yes' => 'Yes', 'no' => 'No'] as $value => $label)
                    <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-black/20 px-4 py-3">
                        <input
                            type="radio"
                            wire:model.live="sendNotification"
                            value="{{ $value }}"
                            class="h-4 w-4 border-white/20 bg-transparent text-blue-600 focus:ring-blue-500"
                        >
                        <span class="text-sm font-medium text-slate-200">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            @error('sendNotification')
                <p class="text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        @if ($sendNotification === 'yes')
            <div class="grid gap-3">
                <p class="text-sm font-medium text-slate-200">Notification Options</p>
                <div class="grid gap-3 sm:grid-cols-3">
                    @foreach (['email' => 'Email', 'sms' => 'SMS', 'none' => 'None'] as $value => $label)
                        <label class="flex items-center gap-3 rounded-xl border border-white/10 bg-black/20 px-4 py-3">
                            <input
                                type="radio"
                                wire:model.live="notificationOption"
                                value="{{ $value }}"
                                class="h-4 w-4 border-white/20 bg-transparent text-blue-600 focus:ring-blue-500"
                            >
                            <span class="text-sm font-medium text-slate-200">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error('notificationOption')
                    <p class="text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <div class="flex flex-wrap items-center gap-3">
            <button
                type="submit"
                class="rounded-full bg-blue-600 px-5 py-3 text-sm font-medium text-white transition hover:bg-blue-700"
            >
                Save changes
            </button>
            <a
                href="{{ route('dashboard.articles.index') }}"
                class="rounded-full border border-white/10 px-5 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10"
            >
                Back to articles
            </a>
        </div>
    </form>
</section>
