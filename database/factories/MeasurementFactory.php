<?php
declare(strict_types=1);

namespace Database\Factories;

use App\Models\Measurement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Measurement>
 */
class MeasurementFactory extends Factory
{
    protected $model = Measurement::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'measured_at' => $this->faker->dateTimeBetween('-7 days', 'now'),
            'weight_kg' => $this->faker->randomFloat(2, 45, 120),
            'waist_cm' => $this->faker->randomFloat(1, 60, 120),
            'neck_cm' => $this->faker->randomFloat(1, 30, 60),
            'chest_cm' => $this->faker->randomFloat(1, 70, 140),
            'hips_cm' => $this->faker->randomFloat(1, 70, 140),
            'shoulders_cm' => $this->faker->randomFloat(1, 80, 160),
            'bicep_cm' => $this->faker->randomFloat(1, 25, 60),
            'forearm_cm' => $this->faker->randomFloat(1, 20, 50),
            'wrist_cm' => $this->faker->randomFloat(1, 12, 25),
            'thigh_cm' => $this->faker->randomFloat(1, 40, 80),
            'calf_cm' => $this->faker->randomFloat(1, 30, 60),
            'photo_path' => null,
        ];
    }
}

