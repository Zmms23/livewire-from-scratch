<?php

use App\Livewire\Admin\CreateArticle;
use App\Livewire\Admin\ArticleList;
use App\Livewire\Admin\EditArticle;
use App\Livewire\ArticleIndex;
use App\Livewire\Dashboard;
use App\Livewire\Login;
use App\Livewire\Search;
use App\Livewire\ShowArticle;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/login', Login::class)->middleware('guest')->name('login');
Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/dashboard/articles', ArticleList::class)->name('dashboard.articles.index');
    Route::get('/dashboard/articles/create', CreateArticle::class)->name('dashboard.articles.create');
    Route::get('/dashboard/articles/{article}/edit', EditArticle::class)->name('dashboard.articles.edit');
});

Route::get('/articles', ArticleIndex::class)->name('articles.index');
Route::get('/search', Search::class)->name('search');
Route::get('/articles/{article}', ShowArticle::class)->name('articles.show');
