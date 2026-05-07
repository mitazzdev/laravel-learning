<?php

namespace Database\Factories;

use App\Models\ClientProject;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientProjectFactory extends Factory
{
    protected $model = ClientProject::class;

    public function definition(): array
    {
        $statuses = array_keys(ClientProject::statusOptions());
        $priorities = array_keys(ClientProject::priorityOptions());

        return [
            'name' => fake()->words(3, true),
            'client_name' => fake()->company(),
            'contact_email' => fake()->companyEmail(),
            'status' => fake()->randomElement($statuses),
            'priority' => fake()->randomElement($priorities),
            'deadline' => fake()->dateTimeBetween('+1 week', '+3 months')->format('Y-m-d'),
            'progress' => fake()->numberBetween(0, 100),
            'summary' => fake()->paragraph(),
        ];
    }
}
