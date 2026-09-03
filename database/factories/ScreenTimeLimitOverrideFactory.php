<?php

namespace Database\Factories;

use App\Models\ScreenTimeLimitOverride;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScreenTimeLimitOverride>
 */
class ScreenTimeLimitOverrideFactory extends Factory
{
    public function definition(): array
    {
        return [
            // See UserFactory: reuse the test's existing tenant rather than
            // creating a second, unrelated one.
            'tenant_id' => fn () => Tenant::query()->value('id') ?? Tenant::factory()->create()->id,
            'date' => today(),
            'minutes' => fake()->numberBetween(0, 360),
        ];
    }
}
