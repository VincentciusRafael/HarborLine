<?php

namespace Database\Factories;

use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Opportunity>
 */
class OpportunityFactory extends Factory
{
    protected $model = Opportunity::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'description' => fake()->paragraphs(2, true),
            'category' => fake()->randomElement(['scholarship', 'competition', 'event']),
            'organizer_id' => User::factory(),
            'source_url' => 'https://example.test/opportunity',
            'deadline_at' => now()->addDays(10),
            'status' => 'published',
        ];
    }

    public function published(): static
    {
        return $this->state(['status' => 'published']);
    }

    public function pending(): static
    {
        return $this->state(['status' => 'pending']);
    }

    public function rejected(): static
    {
        return $this->state(['status' => 'rejected', 'rejection_reason' => 'Tidak sesuai kriteria.']);
    }

    public function archived(): static
    {
        return $this->state(['status' => 'archived']);
    }

    public function expired(): static
    {
        return $this->state(['deadline_at' => now()->subDays(3)]);
    }

    public function rolling(): static
    {
        return $this->state(['deadline_at' => null]);
    }
}
