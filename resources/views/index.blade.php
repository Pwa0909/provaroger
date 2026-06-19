@extends('layouts.app')

@section('content')

@foreach($postagens as $postagem)

<article>

    <header class="mb-4">

        <h1 class="fw-bolder mb-1">

            {{ $postagem->titulo }}

        </h1>

        <div class="text-muted fst-italic mb-2">

            Autor: {{ $postagem->autor }}

        </div>

        <span class="badge bg-secondary">

            {{ $postagem->categoria->nome }}

        </span>

    </header>

    <section>

        <p>

            {{ $postagem->texto }}

        </p>

    </section>

</article>

<div class="card bg-light mb-4">

    <div class="card-body">

        <form action="/comentario" method="POST">

            @csrf

            <input
            type="hidden"
            name="postagem_id"
            value="{{ $postagem->id }}">

            <input
            class="form-control mb-2"
            type="text"
            name="autor"
            placeholder="Autor">

            <textarea
            class="form-control mb-2"
            name="texto"></textarea>

            <button
            class="btn btn-primary">

            Comentar

            </button>

        </form>

    </div>

</div>

@foreach($postagem->comentarios as $comentario)

<div class="card mb-2">

    <div class="card-body">

        <b>{{ $comentario->autor }}</b>

        <p>

            {{ $comentario->texto }}

        </p>

    </div>

</div>

@endforeach

<hr>

@endforeach

@endsection