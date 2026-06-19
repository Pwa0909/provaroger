<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Postagem;

class ComentarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'postagem_id' => Postagem::factory(),
            'autor' => fake()->name(),
            'texto' => fake()->paragraph()
        ];
    }
}