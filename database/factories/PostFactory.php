<?php

namespace Database\Factories;

use App\Enums\PostStatusEnum;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(4);
        $status = fake()->randomElement([PostStatusEnum::DRAFT, PostStatusEnum::PUBLISHED]);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => fake()->paragraphs(3, true),
            'excerpt' => fake()->sentence(12),
            'status' => $status,
            'published_at' => $status === PostStatusEnum::PUBLISHED
                ? fake()->dateTimeThisYear()
                : null,
            'cover_url' => fake()->optional()->imageUrl(800, 400, 'posts', true, 'Post'),
            'tags' => fake()->optional()->words(rand(1, 5)),
            'author_email' => fake()->optional()->safeEmail(),
        ];
    }
}
