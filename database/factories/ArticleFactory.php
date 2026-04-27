<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'body' => fake()->paragraphs(4, true),
            'photo_path' => null,
            'published' => fake()->boolean(70),
            'send_notification' => fake()->boolean(50),
            'notification_option' => fake()->randomElement(['email', 'sms', 'none']),
        ];
    }
}
