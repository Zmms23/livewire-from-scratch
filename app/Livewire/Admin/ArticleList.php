<?php

namespace App\Livewire\Admin;

use App\Models\Article;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Session;
use Livewire\Component;
use Livewire\WithPagination;

class ArticleList extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $pendingDeleteId = null;

    #[Session]
    public string $filter = 'all';

    #[Session(key: 'dashboard-articles-search')]
    public string $search = '';

    protected int $perPage = 8;

    public function showAll(): void
    {
        $this->filter = 'all';
        $this->resetPage();
    }

    public function showPublished(): void
    {
        $this->filter = 'published';
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->reset('search');
        $this->resetPage();
    }

    public function confirmDelete(int $articleId): void
    {
        $this->pendingDeleteId = $articleId;
    }

    public function cancelDelete(): void
    {
        $this->pendingDeleteId = null;
    }

    public function deleteArticle(int $articleId): void
    {
        if ($this->pendingDeleteId !== $articleId) {
            return;
        }

        $article = Article::query()->findOrFail($articleId);

        if ($article->photo_path) {
            Storage::disk('public')->delete($article->photo_path);
        }

        $article->delete();

        $this->pendingDeleteId = null;

        session()->flash('status', 'Article successfully deleted.');
    }

    public function goToCreateArticle(): void
    {
        $this->redirectRoute('dashboard.articles.create', navigate: true);
    }

    #[Computed]
    public function publishedCount(): int
    {
        if (! Schema::hasTable('articles')) {
            return 0;
        }

        return Article::query()->where('published', true)->count();
    }

    public function render()
    {
        $articles = new \Illuminate\Pagination\LengthAwarePaginator([], 0, $this->perPage);

        if (Schema::hasTable('articles')) {
            $query = Article::query()->latest();

            if ($this->filter === 'published') {
                $query->where('published', true);
            }

            if ($search = trim($this->search)) {
                $query->where(function ($builder) use ($search) {
                    $builder
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            }

            $articles = $query->paginate($this->perPage);
        }

        return view('livewire.admin.article-list', [
            'articles' => $articles,
        ])->layout('layouts.admin', [
            'title' => 'Manage Articles',
        ]);
    }
}
