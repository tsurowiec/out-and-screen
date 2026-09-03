<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->firstName(),
            'weekday_minutes' => 150,
            'weekend_minutes' => 180,
            'vacation_minutes' => 180,
        ];
    }
}
