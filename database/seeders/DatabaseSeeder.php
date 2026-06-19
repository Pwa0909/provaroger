<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Postagem;
use App\Models\Comentario;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
       Categoria::factory(5)->create();

         foreach(Categoria::all() as $categoria){

           Postagem::factory(3)->create([
            'categoria_id' => $categoria->id
            ]);

        }

        foreach(Postagem::all() as $postagem){

            Comentario::factory(2)->create([
                'postagem_id' => $postagem->id
            ]);

        }
    }
}