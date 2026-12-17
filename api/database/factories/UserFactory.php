<?php

namespace Database\Factories;

use App\Enums\Common\Gender;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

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
            'account' => fake()->unique()->safeEmail(),
            're486' => static::$password ??= Hash::make('password'),
            'name' => fake()->name(),
            'gender' => fake()->randomElement(Gender::cases()),
            'birth' => fake()->date(),
            'is_enabled' => true,
            'is_super_admin' => false,
            'name_sortable' => fn (array $attributes) => $attributes['name'],
        ];
    }

    /**
     * Indicate that the user is a super admin.
     */
    public function superAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_super_admin' => true,
        ]);
    }

    /**
     * Indicate that the user is disabled.
     */
    public function disabled(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_enabled' => false,
        ]);
    }
}
