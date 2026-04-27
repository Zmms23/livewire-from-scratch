<?php

namespace App\Livewire\Forms;

use App\Models\Article;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ArticleForm extends Form
{
    #[Validate('required|min:3')]
    public string $title = '';

    #[Validate('required|min:10')]
    public string $body = '';

    public bool $published = false;

    #[Validate('required|in:yes,no')]
    public string $sendNotification = 'no';

    public string $notificationOption = 'none';

    public function store(?string $photoPath = null): Article
    {
        $this->validate();

        if ($this->sendNotification === 'yes') {
            validator(
                ['notificationOption' => $this->notificationOption],
                ['notificationOption' => ['required', 'in:email,sms,none']]
            )->validate();
        } else {
            $this->notificationOption = 'none';
        }

        return Article::query()->create([
            'title' => trim($this->title),
            'body' => trim($this->body),
            'photo_path' => $photoPath,
            'published' => $this->published,
            'send_notification' => $this->sendNotification === 'yes',
            'notification_option' => $this->notificationOption,
        ]);
    }
}
