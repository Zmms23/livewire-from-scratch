<?php

namespace App\Livewire\Admin;

use App\Livewire\Forms\ArticleForm;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateArticle extends Component
{
    use WithFileUploads;

    public ArticleForm $form;
    public $photo = null;

    public function updatedFormSendNotification(string $value): void
    {
        if ($value === 'no') {
            $this->form->notificationOption = 'none';
        }
    }

    public function save(): void
    {
        $this->validate([
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $photoPath = $this->photo?->store('articles', 'public');

        $this->form->store($photoPath);

        session()->flash('status', 'Article successfully added.');

        $this->redirectRoute('dashboard.articles.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.create-article')
            ->layout('layouts.admin', [
                'title' => 'Create Article',
            ]);
    }
}
