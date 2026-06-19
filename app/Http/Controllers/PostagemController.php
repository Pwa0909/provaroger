<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Postagem;

class PostagemController extends Controller
{
    // Salva nova postagem
    public function store(Request $request)
    {
        $request->validate([
            'categoria_id'=>'required',
            'titulo'=>'required',
            'texto'=>'required'
        ]);

        $postagem = new Postagem();

        $postagem->categoria_id = $request->categoria_id;
        $postagem->autor = $request->autor;
        $postagem->titulo = $request->titulo;
        $postagem->texto = $request->texto;

        $postagem->save();

        return redirect('/');
    }
}