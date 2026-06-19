@extends('layouts.app')

@section('content')

@foreach($postagens as $postagem)

<article>

    <header class="mb-4">

        <h1 class="fw-bolder mb-1">
            {{ $postagem->titulo }}
        </h1>

        <div class="text-muted fst-italic mb-2">
            Postado por {{ $postagem->autor }}
        </div>

        <a class="badge bg-secondary text-decoration-none link-light" href="#">
            {{ $postagem->categoria->nome }}
        </a>

    </header>

    <section class="mb-3">

        <p class="fs-5 mb-4">
            {{ $postagem->texto }}
        </p>

    </section>

</article>

<button class="btn btn-sm btn-link mb-3 toggle_comments">
    Ver/ocultar comentários
</button>

<section class="mb-5 comments_section">

    <div class="card bg-light">

        <div class="card-body">

            <form class="mb-4" action="/comentario" method="POST">

                @csrf

                <input
                    type="hidden"
                    name="postagem_id"
                    value="{{ $postagem->id }}">

                <div class="row">

                    <div class="col-md-6">

                        <input
                            type="text"
                            name="autor"
                            class="form-control mb-2"
                            placeholder="Seu nome">

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-10">

                        <textarea
                            class="form-control"
                            rows="2"
                            name="texto"
                            placeholder="Digite seu comentário"></textarea>

                    </div>

                    <div class="col-md-2">

                        <button
                            class="btn btn-primary w-100 h-100"
                            type="submit">

                            Enviar

                        </button>

                    </div>

                </div>

            </form>

            @foreach($postagem->comentarios as $comentario)

            <div class="d-flex mb-4">

                <div class="flex-shrink-0">

                    <img
                        class="rounded-circle"
                        src="https://dummyimage.com/50x50/ced4da/6c757d.jpg"
                        alt="...">

                </div>

                <div class="ms-3">

                    <div class="fw-bold">
                        {{ $comentario->autor }}
                    </div>

                    {{ $comentario->texto }}

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<hr>

@endforeach

@endsection