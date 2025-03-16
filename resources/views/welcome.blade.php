<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">MonEcommerce</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Inscription</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="bg-primary text-white text-center py-5">
        <div class="container">
            <h1 class="display-4">Bienvenue sur MonEcommerce</h1>
            <p class="lead">Achetez et vendez facilement vos produits en ligne.</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg">Créer un compte</a>
        </div>
    </header>

    <!-- Section à propos -->
    <section class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <h2>Pourquoi choisir notre plateforme ?</h2>
                <p>Nous offrons une expérience d'achat fluide et sécurisée. Découvrez une large gamme de produits et profitez de nos services de qualité.</p>
                <a href="#" class="btn btn-primary">En savoir plus</a>
            </div>
            <div class="col-md-6">
                <img src="https://via.placeholder.com/500" class="img-fluid rounded" alt="E-commerce">
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <p>&copy; {{ date('Y') }} MonEcommerce - Tous droits réservés.</p>
    </footer>
    </body>
</html>
