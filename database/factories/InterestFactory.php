<?php

namespace Database\Factories;

use App\Models\Interest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Interest>
 */
class InterestFactory extends Factory
{
    protected $model = Interest::class;

    public function definition(): array
    {
        $label = fake()->unique()->words(2, true);

        return [
            'slug' => str()->slug($label),
            'label_id' => $label,
            'label_en' => $label,
        ];
    }
}
