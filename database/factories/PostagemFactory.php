<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Categoria;

class PostagemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(),
            'autor' => fake()->name(),
            'titulo' => fake()->sentence(),
            'texto' => fake()->paragraph(5)
        ];
    }
}