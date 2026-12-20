<?php

namespace Database\Factories;

use App\Models\Confession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Confession>
 */
class ConfessionFactory extends Factory
{
    protected $model = Confession::class;

    public function definition(): array
    {
        return [
            'title' => Confession::DEFAULT_TITLE,
            'message' => Confession::DEFAULT_MESSAGE,
            'is_published' => true,
            'published_at' => now()->subMinute(),
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn () => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
