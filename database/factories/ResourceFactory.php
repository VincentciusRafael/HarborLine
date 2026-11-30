<?php

namespace Database\Factories;

use App\Models\Resource;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Resource>
 */
class ResourceFactory extends Factory
{
    protected $model = Resource::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'type' => 'link',
            'url' => 'https://example.test/resource',
            'status' => 'published',
            'added_by_id' => User::factory(),
        ];
    }

    public function note(): static
    {
        return $this->state(['type' => 'note', 'url' => null, 'body' => fake()->paragraph()]);
    }

    public function pending(): static
    {
        return $this->state(['status' => 'pending']);
    }
}
