<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'surnames' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'banner_img' => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSx5fitQFvbb64IVs1b6EtTRp-eYwT9thoYIrqe78zS6tyMsc3nSHS6iIXg6jMWo2Qqne8&usqp=CAU",
            'thumbnail_img' => "https://w7.pngwing.com/pngs/855/456/png-transparent-hip-hop-dance-street-dance-breakdancing-dance-studio-dance-miscellaneous-photography-shoe-thumbnail.png",
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token' => Str::random(10),
        ];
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
