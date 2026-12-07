<?php

namespace Database\Factories;

use App\Enums\DocumentCategory;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = rtrim(fake()->sentence(3), '.');

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'description' => fake()->sentence(12),
            'category' => fake()->randomElement(DocumentCategory::cases()),
            'original_filename' => Str::slug($title).'.pdf',
            'file_path' => 'documents/'.Str::uuid().'.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => fake()->numberBetween(20_000, 4_000_000),
        ];
    }
}
