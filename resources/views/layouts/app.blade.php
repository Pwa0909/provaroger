<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <title>Blog do Roger</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.ico') }}" />

    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
</head>

<body>

    <!-- Responsive navbar-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container">

            <a class="navbar-brand" href="/">
                Blog do Roger
            </a>

            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">

                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            Blog
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/categorias">
                            Categorias
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- Page content -->
    <div class="container mt-5">

        <div class="row">

            <!-- Conteúdo principal -->
            <div class="col-lg-8">

                @yield('content')

            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">

                <!-- Search widget -->
                <div class="card mb-4">

                    <div class="card-header">
                        Search
                    </div>

                    <div class="card-body">

                        <form action="/" method="GET">

                            <div class="input-group">

                                <input
                                    class="form-control"
                                    type="text"
                                    name="busca"
                                    placeholder="Enter search term...">

                                <button
                                    class="btn btn-primary"
                                    type="submit">

                                    Go!

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

                <!-- Categories widget -->
                <div class="card mb-4">

                    <div class="card-header">
                        Categories
                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-sm-12">

                                <ul class="list-unstyled mb-0">

                                    @foreach($categorias as $categoria)

                                        <li>

                                            {{ $categoria->nome }}

                                        </li>

                                    @endforeach

                                </ul>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Core theme JS-->
    <script src="{{ asset('js/scripts.js') }}"></script>

</body>

</html>