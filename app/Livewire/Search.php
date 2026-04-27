<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class Search extends Component
{
    public string $searchText = '';

    public $results = [];

    public function updatedSearchText(string $value): void
    {
        $term = trim($value);

        if ($term === '') {
            $this->results = [];

            return;
        }

        if (! Schema::hasTable('articles')) {
            $this->results = [];

            return;
        }

        $searchTerm = "%{$term}%";

        $this->results = Article::query()
            ->where(function ($query) use ($searchTerm) {
                $query->where('title', 'like', $searchTerm)
                    ->orWhere('body', 'like', $searchTerm);
            })
            ->latest()
            ->limit(6)
            ->get();
    }

    public function clear(): void
    {
        $this->reset('results', 'searchText');
    }

    public function render()
    {
        return view('livewire.search');
    }
}
