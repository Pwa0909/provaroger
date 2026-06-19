<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PostagemController;
use App\Http\Controllers\ComentarioController;

Route::get('/',[HomeController::class,'index']);

Route::resource('categorias',CategoriaController::class);

Route::post('/postagem',[PostagemController::class,'store']);

Route::post('/comentario',[ComentarioController::class,'store']);