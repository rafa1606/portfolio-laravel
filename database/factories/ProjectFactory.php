<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->sentence(3);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraphs(2, true),
            'status' => 'published',
            'project_date' => fake()->date(),
            'is_featured' => false,
            'project_url' => null,
            'repository_url' => null,
        ];
    }

    // project yang tidak boleh tampil di halaman publik
    public function draft(): static
    {
        return $this->state(fn() => ['status' => 'draft']);
    }

    // project yang tampil di bagian unggulan beranda
    public function featured(): static
    {
        return $this->state(fn() => ['is_featured' => true]);
    }
}
