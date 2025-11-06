<?php

namespace Database\Factories;

use App\Models\Flight;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Flight>
 */
class CreateFlightsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
// تعريف المودل   التاكد من ربطه
        protected $model = Flight::class;

    public function definition(): array
    {
        return [


       'name' => $this->faker->name,
            'created_at' => now(),        ];
    }
}