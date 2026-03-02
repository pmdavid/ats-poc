<?php

namespace Database\Factories;

use App\Modules\JobApplication\Infrastructure\Persistence\EloquentApplicationModel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EloquentApplicationModelFactory extends Factory
{
    protected $model = EloquentApplicationModel::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'full_name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'position' => $this->faker->randomElement([
                'Backend Developer',
                'Frontend Developer',
                'Fullstack Engineer'
            ]),
            'cv_text' => $this->faker->paragraphs(3, true),
            'notes' => $this->faker->sentence(),
            'status' => 'pending',
            'ai_score' => null,
            'ai_summary' => null,
            'applied_at' => now(),
        ];
    }

    public function processed(): static
    {
        return $this->state(fn (array $attributes) => [
            'ai_score' => $this->faker->numberBetween(60, 95),
            'ai_summary' => 'Análisis factory',
        ]);
    }
}
