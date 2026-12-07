<?php

namespace Database\Factories;

use App\Enums\NoticeCategory;
use App\Enums\NoticePriority;
use App\Enums\NoticeStatus;
use App\Models\Notice;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notice>
 */
class NoticeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => rtrim(fake()->sentence(6), '.'),
            'body' => fake()->paragraphs(3, true),
            'category' => fake()->randomElement(NoticeCategory::cases()),
            'priority' => NoticePriority::Normal,
            'status' => NoticeStatus::Published,
            'published_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'expires_at' => null,
        ];
    }

    public function important(): static
    {
        return $this->state(fn (array $attributes) => ['priority' => NoticePriority::Important]);
    }

    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => ['priority' => NoticePriority::Urgent]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => NoticeStatus::Draft,
            'published_at' => null,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => ['expires_at' => now()->subDay()]);
    }
}
