<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Tests that create several users without specifying a tenant expect
            // them all to land in the same one (mirroring "one app, one kid"
            // before multi-tenancy) — so reuse whichever tenant already exists
            // in this test's database, and only create one the first time.
            'tenant_id' => fn () => Tenant::query()->value('id') ?? Tenant::factory()->create()->id,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => UserRole::Parent,
        ];
    }

    /**
     * The kid: sees everything, changes nothing.
     */
    public function child(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Child,
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
