<?php

namespace App\Livewire\Admin;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditArticle extends Component
{
    use WithFileUploads;

    public Article $article;

    #[Validate('required|min:3')]
    public string $title = '';

    #[Validate('required|min:10')]
    public string $body = '';

    public bool $published = false;

    #[Validate('required|in:yes,no')]
    public string $sendNotification = 'no';

    public string $notificationOption = 'none';
    public $photo = null;

    public function mount(Article $article): void
    {
        $this->article = $article;
        $this->title = $article->title ?? '';
        $this->body = $article->body ?? '';
        $this->published = (bool) ($article->published ?? false);
        $this->sendNotification = ($article->send_notification ?? false) ? 'yes' : 'no';
        $this->notificationOption = $article->notification_option ?? 'none';
    }

    

    public function save(): void
    {
        $this->validate();
        $this->validate([
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($this->sendNotification === 'yes') {
            validator(
                ['notificationOption' => $this->notificationOption],
                ['notificationOption' => ['required', 'in:email,sms,none']]
            )->validate();
        } else {
            $this->notificationOption = 'none';
        }

        $photoPath = $this->article->photo_path;

        if ($this->photo) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            $photoPath = $this->photo->store('articles', 'public');
        }

        $this->article->update([
            'title' => trim($this->title),
            'body' => trim($this->body),
            'photo_path' => $photoPath,
            'published' => $this->published,
            'send_notification' => $this->sendNotification === 'yes',
            'notification_option' => $this->notificationOption,
        ]);

        session()->flash('status', 'Article successfully updated.');

        $this->redirectRoute('dashboard.articles.index', navigate: true);
    }

    public function updatedSendNotification(string $value): void
    {
        if ($value === 'no') {
            $this->notificationOption = 'none';
        }
    }

    public function downloadPhoto()
    {
        abort_unless($this->article->photo_path, 404);

        $extension = pathinfo($this->article->photo_path, PATHINFO_EXTENSION);
        $fileName = str($this->article->title ?: 'article-photo')
            ->slug()
            ->append($extension ? '.'.$extension : '');

        return Storage::disk('public')->download($this->article->photo_path, (string) $fileName);
    }

    public function render()
    {
        return view('livewire.admin.edit-article')
            ->layout('layouts.admin', [
                'title' => 'Edit Article',
            ]);
    }
}
