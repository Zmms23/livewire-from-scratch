<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Attributes\Lazy;
use Livewire\Component;

#[Lazy]
class PublishedCount extends Component
{
    public function placeholder()
    {
        return view('livewire.placeholders.published-count');
    }

    public function render()
    {
        return view('livewire.published-count', [
            'publishedCount' => Article::query()->where('published', true)->count(),
        ]);
    }
}
