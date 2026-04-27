<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $articleCount = 0;

        if (Schema::hasTable('articles')) {
            $articleCount = Article::query()->count();
        }

        return view('livewire.dashboard', [
            'articleCount' => $articleCount,
        ])->layout('layouts.admin', [
            'title' => 'Admin Dashboard',
        ]);
    }
}
