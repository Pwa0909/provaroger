<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Postagem;
use App\Models\Categoria;

class HomeController extends Controller
{
    // Página inicial do blog
    public function index(Request $request)
    {
        $busca = $request->busca;

        // Faz busca por título ou texto
        if($busca){

            $postagens = Postagem::where('titulo','like',"%$busca%")
            ->orWhere('texto','like',"%$busca%")
            ->get();

        }else{

            // Lista todas as postagens
            $postagens = Postagem::all();

        }

        $categorias = Categoria::all();

        return view('index',[
            'postagens'=>$postagens,
            'categorias'=>$categorias
        ]);
    }
}