<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Teacher;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    public function definition(): array
    {
        // teacher pool
        $teachers = Teacher::all();

        return [
            'name'       => $this->faker->words(3, true),
            'code'       => strtoupper($this->faker->unique()->bothify('CSE####')),
            'credit'     => $this->faker->randomElement([1,2,3,4]),
            'teacher_id' => $teachers->isNotEmpty() 
                            ? $this->faker->randomElement($teachers)->id 
                            : Teacher::factory(), 
        ];
    }
}
