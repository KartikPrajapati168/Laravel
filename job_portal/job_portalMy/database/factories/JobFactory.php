<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        //below rand function is create id for 1 to 3 id 
        // 'user_id'=>rand(1,3),
        return [
            'title'=>fake()->name,
            // 'user_id'=>rand(1,3),
            'user_id'=>3,
            'job_type_id'=>rand(1,5),
            'category_id'=>rand(1,5),
            'vacancy'=>rand(1,5),
            'location'=>fake()->city,
            'description'=>fake()->text,
            'experience'=>rand(1,10),
            'company_name'=>fake()->name
        ];
    }
}
