<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    /** @use HasFactory<\Database\Factories\ArticleFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'body',
        'photo_path',
        'published',
        'send_notification',
        'notification_option',
    ];

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'send_notification' => 'boolean',
        ];
    }
}
