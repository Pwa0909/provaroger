<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comentario;

class ComentarioController extends Controller
{
    // Salva comentário
    public function store(Request $request)
    {
        $request->validate([
            'postagem_id'=>'required',
            'texto'=>'required'
        ]);

        $comentario = new Comentario();

        $comentario->postagem_id = $request->postagem_id;
        $comentario->autor = $request->autor;
        $comentario->texto = $request->texto;

        $comentario->save();

        return redirect('/');
    }
}