<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite('resources/css/app.css')
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Douxelia') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <!-- Google Fonts Mea Culpa -->
    <link href="https://fonts.googleapis.com/css2?family=Mea+Culpa&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/jquery-nice-select@1.1.0/css/nice-select.min.css" rel="stylesheet">
    


    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="preloader" id="preloader">
        <l-bouncy
            size="45"
            speed="1.95"
            color="#0d6efd" 
            >
        </l-bouncy>
    </div>
    
    <div id="app">
        @if(Auth::check())
            <header-component-2 :is-loged-in="{{ json_encode(true) }}"></header-component-2>
        @else
            <header-component-2></header-component-2>
        @endif
        <main class="py-4 my-auto pt-0">
            @yield('content')
            @include('__include.footer')
        </main>
    </div>
</body>
<style>
    html, body, #app{
        height: 100vh;
        width: 100%;
    }
    main{
        height: 100%;
    }
    .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease-in-out;
        }
</style>
<script type="module" src="https://cdn.jsdelivr.net/npm/ldrs/dist/auto/bouncy.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-nice-select@1.1.0/js/jquery.nice-select.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const preloaderOptions = {
            fadeOutTime: 500,  // en ms
            minDisplayTime: 800  //  en ms
        };
        
        function hidePreloader() {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.style.opacity = '0';
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, preloaderOptions.fadeOutTime);
            }
        }
        
        // Attendre que la page soit complètement chargée
        window.addEventListener('load', function() {
            // Assurer un temps d'affichage minimum pour éviter un flash
            setTimeout(hidePreloader, preloaderOptions.minDisplayTime);
        });
        
        // Fallback pour s'assurer que le preloader disparaît même si la page n'est pas complètement chargée
        setTimeout(hidePreloader, 5000);

        document.addEventListener('DOMContentLoaded', function() {

            $('select').niceSelect();
            
            // Appliquer la couleur au loader
            const bouncyLoader = document.getElementById('bouncy-loader');
            if (bouncyLoader) {
                bouncyLoader.setAttribute('color', primaryColor);
            }
        });

        function requireLogin() {
            Swal.fire({
                title: "Connexion requise",
                text: "Vous devez être connecté pour poursuivre cette opération.",
                icon: "warning",
                confirmButtonText: "Se connecter",
                showCancelButton: true,
                cancelButtonText: "Annuler",
                buttonsStyling: false,
                customClass: {
                    confirmButton: "btn btn-outline-primary mx-2",
                    cancelButton: "btn btn-secondary mx-2"
                    }
            }).then((result) => {
                if (result.isConfirmed) {
                window.location.href = "/login"; // Redirection vers la page de connexion
                }
            });
            }


    
</script>
</html>
