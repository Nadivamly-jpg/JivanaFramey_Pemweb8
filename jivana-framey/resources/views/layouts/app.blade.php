<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | Jivana Framey</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

</head>

<body style="background:#FFF8FB; font-family:Poppins,sans-serif;">

    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">

        <div class="container">

            <a class="navbar-brand fw-bold fs-3" href="{{ route('dashboard') }}" style="color:#D61B72;">

                Jivana Framey

            </a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbar">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbar">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item me-3">

                        <a class="nav-link fw-medium" href="{{ route('dashboard') }}">

                            Home

                        </a>

                    </li>

                    <li class="nav-item me-3">

                        <a class="nav-link fw-medium" href="{{ route('frames.index') }}">

                            Gallery

                        </a>

                    </li>

                    <li class="nav-item me-3">

                        <span class="nav-link">

                            {{ Auth::user()->name }}

                        </span>

                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('edited-photo.index') }}">
                            My Photos
                        </a>
                    </li>

                    <li class="nav-item">

                        <form action="{{ route('logout') }}" method="POST">

                            @csrf

                            <button class="btn btn-danger rounded-pill px-4">

                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <main>

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.0/fabric.min.js"></script>

</body>

</html>