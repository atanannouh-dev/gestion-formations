<?php

namespace Database\Factories;

use App\Models\ProfilesModel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<ProfilesModel>
 */
class ProfilesModelFactory extends Factory
{
    protected $model = ProfilesModel::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => fake()->optional()->dateTime(),
            'password' => Hash::make('password'),
        ];
    }
}
