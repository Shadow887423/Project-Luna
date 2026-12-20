<?php

namespace Database\Factories;

use App\Models\Confession;
use App\Models\ConfessionResponse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ConfessionResponse>
 */
class ConfessionResponseFactory extends Factory
{
    protected $model = ConfessionResponse::class;

    public function definition(): array
    {
        return [
            'confession_id' => Confession::factory(),
            'response' => $this->faker->randomElement(ConfessionResponse::allowedValues()),
            'optional_message' => $this->faker->optional()->sentence(),
        ];
    }
}
