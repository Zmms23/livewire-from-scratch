<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class ArticleIndex extends Component
{
    public function render()
    {
        $articles = collect();

        if (Schema::hasTable('articles')) {
            $articles = Article::query()
                ->latest()
                ->get();
        }

        return view('livewire.article-index', [
            'articles' => $articles,
        ])->layout('layouts.app', [
            'title' => 'Articles',
        ]);
    }
}
