<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Greeting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        foreach (['Hello', 'Hi', 'Hey', 'Howdy'] as $greeting) {
            Greeting::query()->firstOrCreate([
                'greeting' => $greeting,
                'title' => $greeting,
                'contenct' => "{$greeting} greeting",
            ]);
        }

        Article::query()
            ->whereNull('title')
            ->orWhere('title', '')
            ->get()
            ->each(function (Article $article): void {
                $article->update([
                    'title' => fake()->sentence(5),
                    'body' => $article->body ?: fake()->paragraphs(4, true),
                    'published' => (bool) ($article->published ?? true),
                    'send_notification' => (bool) ($article->send_notification ?? false),
                    'notification_option' => $article->notification_option ?: 'none',
                ]);
            });

        $missingCount = max(0, 50 - Article::query()->count());

        if ($missingCount > 0) {
            Article::factory()->count($missingCount)->create();
        }
    }
}
