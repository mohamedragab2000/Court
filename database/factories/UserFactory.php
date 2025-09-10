<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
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
        $phonePrefix = fake()->randomElement(['010', '011', '012', '015']);
        $phoneNumber = $phonePrefix . fake()->numerify('########');
        return [
             'first_name'   => fake()->firstName(),
             'last_name'    => fake()->lastName(),
             'phone_number' => $phoneNumber,
             'email'        => fake()->unique()->safeEmail(),
             'address'      => fake()->address(),
             'password'     => bcrypt('Pass@1234'),
             'country'      => fake()->country(),
             'city'         => fake()->city(),
             'image' => 'default-profile.jpg',
             'DOB'          => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
             'remember_token' => Str::random(10),
        ];
    }

        public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'first_name' => 'Admin',
            'last_name'  => 'Master',
            'email'      => 'admin@admin.com',
            'phone_number' => '01205943338',
            'role'       => 'admin',
            'password'   => bcrypt('Admin@1234'),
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
