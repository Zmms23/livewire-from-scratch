<?php

use App\Models\Article;
use Livewire\Exceptions\CannotUpdateLockedPropertyException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('home page loads successfully', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Livewire From Scratch')
        ->assertSee('Greeting Lab')
        ->assertSee('Article Search');
});

test('search page loads successfully', function () {
    $this->get('/search')
        ->assertOk()
        ->assertSee('Find seeded content as you type');
});

test('login page loads successfully', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Login')
        ->assertSee('Email')
        ->assertSee('Password');
});

test('dashboard redirects guests to login', function () {
    $this->get('/dashboard')
        ->assertRedirect(route('login'));
});

test('login requires a valid email and password', function () {
    Livewire::test(\App\Livewire\Login::class)
        ->set('email', 'not-an-email')
        ->set('password', '123')
        ->call('login')
        ->assertHasErrors(['email', 'password']);
});

test('login accepts any valid email and password and redirects to dashboard', function () {
    Livewire::test(\App\Livewire\Login::class)
        ->set('email', 'demo@example.com')
        ->set('password', 'password123')
        ->call('login')
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();
});

test('article index page loads successfully', function () {
    Article::create([
        'title' => 'Collection entry',
        'body' => 'This should appear on the article index page.',
        'published' => true,
        'send_notification' => true,
        'notification_option' => 'email',
    ]);

    $this->get('/articles')
        ->assertOk()
        ->assertSee('Articles')
        ->assertSee('Collection entry');
});

test('article detail page loads successfully', function () {
    $article = Article::create([
        'title' => 'Testing the article page',
        'body' => 'This page should render the stored article body.',
        'published' => true,
        'send_notification' => true,
        'notification_option' => 'sms',
    ]);

    $this->get(route('articles.show', $article))
        ->assertOk()
        ->assertSee($article->title)
        ->assertSee($article->body);
});

test('dashboard loads successfully', function () {
    $this->actingAs(\App\Models\User::factory()->create())
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Admin Dashboard')
        ->assertSee('Create article')
        ->assertSee('Published');
});

test('dashboard article list loads successfully', function () {
    Article::create([
        'title' => 'Admin listing article',
        'body' => 'This article should appear inside the admin list.',
        'published' => false,
        'send_notification' => false,
        'notification_option' => 'none',
    ]);

    $this->actingAs(\App\Models\User::factory()->create())
        ->get('/dashboard/articles')
        ->assertOk()
        ->assertSee('Manage Articles')
        ->assertSee('Admin listing article');
});

test('create article page loads successfully', function () {
    $this->actingAs(\App\Models\User::factory()->create())
        ->get('/dashboard/articles/create')
        ->assertOk()
        ->assertSee('Create Article')
        ->assertSee('Published')
        ->assertSee('Send Notification')
        ->assertSee('Photo')
        ->assertSee('Save');
});

test('edit article page shows download button when a photo exists', function () {
    $article = Article::create([
        'title' => 'Photo article',
        'body' => 'This article already has a stored photo path for editing.',
        'photo_path' => 'articles/example-photo.jpg',
        'published' => true,
        'send_notification' => true,
        'notification_option' => 'email',
    ]);

    $this->actingAs(\App\Models\User::factory()->create())
        ->get(route('dashboard.articles.edit', $article))
        ->assertOk()
        ->assertSee('Download photo');
});

test('dashboard article can be created', function () {
    Livewire::test(\App\Livewire\Admin\CreateArticle::class)
        ->set('form.title', 'New article title')
        ->set('form.body', 'This is the content for a brand new article.')
        ->set('form.published', true)
        ->set('form.sendNotification', 'yes')
        ->set('form.notificationOption', 'email')
        ->call('save');

    $article = Article::query()->where('title', 'New article title')->first();

    expect($article)->not->toBeNull();
    expect($article->published)->toBeTrue();
    expect($article->send_notification)->toBeTrue();
    expect($article->notification_option)->toBe('email');
});

test('dashboard article can be updated', function () {
    $article = Article::create([
        'title' => 'Old title',
        'body' => 'Old body content for editing.',
        'published' => false,
        'send_notification' => false,
        'notification_option' => 'none',
    ]);

    Livewire::test(\App\Livewire\Admin\EditArticle::class, ['article' => $article])
        ->set('title', 'Updated title')
        ->set('body', 'Updated body content for this article.')
        ->set('published', true)
        ->set('sendNotification', 'yes')
        ->set('notificationOption', 'sms')
        ->call('save');

    expect($article->fresh()->title)->toBe('Updated title');
    expect($article->fresh()->body)->toBe('Updated body content for this article.');
    expect($article->fresh()->published)->toBeTrue();
    expect($article->fresh()->send_notification)->toBeTrue();
    expect($article->fresh()->notification_option)->toBe('sms');
});

test('dashboard article requires delete confirmation before removal', function () {
    $article = Article::create([
        'title' => 'Delete me',
        'body' => 'This article should be deleted only after confirmation.',
        'published' => false,
        'send_notification' => false,
        'notification_option' => 'none',
    ]);

    Livewire::test(\App\Livewire\Admin\ArticleList::class)
        ->call('deleteArticle', $article->id);

    expect(Article::query()->whereKey($article->id)->exists())->toBeTrue();

    Livewire::test(\App\Livewire\Admin\ArticleList::class)
        ->call('confirmDelete', $article->id)
        ->call('deleteArticle', $article->id);

    expect(Article::query()->whereKey($article->id)->exists())->toBeFalse();
});

test('dashboard article filters and search are stored in the session', function () {
    Article::factory()->create([
        'title' => 'Published Laravel article',
        'body' => 'This published article should match the saved search term.',
        'published' => true,
    ]);

    Livewire::test(\App\Livewire\Admin\ArticleList::class)
        ->call('showPublished')
        ->set('search', 'Laravel')
        ->assertSet('filter', 'published')
        ->assertSet('search', 'Laravel');

    Livewire::test(\App\Livewire\Admin\ArticleList::class)
        ->assertSet('filter', 'published')
        ->assertSet('search', 'Laravel')
        ->assertSee('Show Published (1)')
        ->assertSee('Published Laravel article');
});

test('dashboard article list create button redirects with a livewire action', function () {
    Livewire::test(\App\Livewire\Admin\ArticleList::class)
        ->call('goToCreateArticle')
        ->assertRedirect(route('dashboard.articles.create'));
});

test('dashboard article delete id is locked from client-side mutation', function () {
    $article = Article::create([
        'title' => 'Still here',
        'body' => 'A locked property should block client-side tampering.',
        'published' => false,
        'send_notification' => false,
        'notification_option' => 'none',
    ]);

    try {
        Livewire::test(\App\Livewire\Admin\ArticleList::class)
            ->set('pendingDeleteId', $article->id);

        $this->fail('Expected a locked property exception to be thrown.');
    } catch (CannotUpdateLockedPropertyException $exception) {
        expect($exception->getMessage())->toContain('Cannot update locked property');
    }

    expect(Article::query()->whereKey($article->id)->exists())->toBeTrue();
});
