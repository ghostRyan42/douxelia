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
    <link rel="icon" href="{{ asset('douxelia.ico') }}" type="image/x-icon">
    


    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
    @if ($config->getLabelNumero('preloader') == '1')
        @include('__include.__cartPreloader')
    @else
        <div class="preloader" id="preloader">
            <l-bouncy
                size="45"
                speed="1.95"
                color="#0d6efd" 
                >
            </l-bouncy>
        </div>
    @endif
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
        <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
            <div class="offcanvas-header border-bottom">
                <h5 class="offcanvas-title" id="cartOffcanvasLabel"></h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body p-0">
                <div id="cart-content" class="h-100 d-flex flex-column">
<<<<<<< HEAD
=======
                <!-- Le contenu du panier sera chargé ici via AJAX -->
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2">Chargement de votre panier...</p>
                </div>
                </div>
            </div>
        </div>
    </div>
</body>
@yield('styles')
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

@if ($errors->any())
    <script>
        window.validationErrors = @json($errors->all());
    </script>
@endif


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Vérifier si des messages de session existent
        const successMessage = "{{ session('success') }}";
        const errorMessage = "{{ session('error') }}";
        const warningMessage = "{{ session('warning') }}";
        const infoMessage = "{{ session('info') }}";

        // Afficher SweetAlert pour le message de succès
        if (successMessage) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: successMessage,
                showConfirmButton: false,
                timer: 5000
            });
        }

        // Afficher SweetAlert pour le message d'erreur
        if (errorMessage) {
            setTimeout(() => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: errorMessage,
                    showConfirmButton: false,
                    timer: 3000
                });
            }, 2000);
        }

        // Afficher SweetAlert pour le message d'avertissement
        if (warningMessage) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'warning',
                title: warningMessage,
                showConfirmButton: false,
                timer: 5000
            });
        }

        // Afficher SweetAlert pour le message d'information
        if (infoMessage) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: infoMessage,
                showConfirmButton: false,
                timer: 5000
            });
        }

        if (typeof window.validationErrors !== 'undefined' && window.validationErrors.length > 0) {
            let errorList = window.validationErrors.map(err => `• ${err}`).join('<br>');

            Swal.fire({
                icon: 'error',
                title: 'Erreur de validation',
                html: errorList,
                confirmButtonText: 'OK',
            });
        }
    });
</script>
<script>
    const preloaderOptions = {
            fadeOutTime: 500,  // en ms
            minDisplayTime: 800  //  en ms
        };
        const initialCartContent = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2">Chargement de votre panier...</p>
            </div>
        `;
        
        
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
            setTimeout(hidePreloader, preloaderOptions.minDisplayTime);
        });
        
        // Fallback pour s'assurer que le preloader disparaît même si la page n'est pas complètement chargée
        setTimeout(hidePreloader, 5000);

        document.addEventListener('DOMContentLoaded', function() {

            $('select').niceSelect();
            
            // Appliquer la couleur au loader
            // const bouncyLoader = document.getElementById('bouncy-loader');
            // if (bouncyLoader) {
            //     bouncyLoader.setAttribute('color', primaryColor);
            // }

            $('#wishlistOffcanvas').on('hidden.bs.offcanvas', function () {
                $('#cart-content').html(initialCartContent);
            });

            $('.toggle-wishlist-btn').on('click', function(e) {
                e.preventDefault();
                let isLogged = "{{ json_encode(Auth::check()) }}"
                if(isLogged == 'false'){
                    requireLogin();
                    return
                }

                const $this = $(this);
                const productId = $this.data('product-id');
                
                handleToggleWishlist(productId, $this);
            });

            $(document).on('click', '.open-cart-sidebar', function(e) {
                e.preventDefault();
                loadCartContent();
                const cartOffcanvas = new bootstrap.Offcanvas($('#cartOffcanvas').width('600px'));
                cartOffcanvas.show();
            });

            $(document).on('click', '.open-favorite-sidebar', function(e) {
                e.preventDefault();
                loadWishContent();
                const cartOffcanvas = new bootstrap.Offcanvas($('#cartOffcanvas'));
                cartOffcanvas.show();
            });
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

        // FONCTIONS CENTRALISÉES POUR PANIER ET FAVORIS
    
    /**
     * Ajoute un produit au panier
     * @param {number} productId - ID du produit
     * @param {number} quantity - Quantité (optionnel, par défaut 1)
     * @param {HTMLElement} button - Élément bouton qui a déclenché l'action
     * @param {Function} callback - Fonction de rappel optionnelle à exécuter après succès
     */
    function addToCart(productId, quantity = 1, button, prodOptions = null ,callback = null) { 
        const originalContent = $(button).html();
        const originalWidth = $(button).width();
        
        $(button).prop('disabled', true)
                 .css('min-width', originalWidth + 'px') // Maintenir la largeur pour éviter le rétrécissement
                 .html('<i class="fas fa-spinner fa-spin"></i> Ajout en cours...');

        let data = {};
        if(prodOptions){
            data = {
                product_id: productId,
                quantity: quantity,
                size: prodOptions.size,
                color: prodOptions.color,
            }
        }else{
            data = {
                product_id: productId,
                quantity: quantity
            }
        }
        
        // Requête AJAX pour ajouter au panier
        axios.post('{{ route("cart.add") }}', data)
        .then(response => {
            // Notification de succès
            window.$emitter.emit('cart:updated', response.data.cart_count)
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Produit ajouté au panier avec succès!',
                showConfirmButton: false,
                timer: 3000
            });
            
            // Exécuter le callback si fourni
            if (callback && typeof callback === 'function') {
                callback(response.data);
            }
        })
        .catch(error => {
            console.error('Erreur d\'ajout au panier:', error);
            
            let errorMsg = 'Une erreur est survenue. Veuillez réessayer.';
            
            if (error.response && error.response.data && error.response.data.message) {
                errorMsg = error.response.data.message;
            }
            
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: errorMsg,
                showConfirmButton: false,
                timer: 4000
            });
        })
        .finally(() => {
            // Réactiver le bouton et restaurer son contenu original
            setTimeout(function() {
                $(button).prop('disabled', false)
                         .css('min-width', '')
                         .html(originalContent);
            }, 500);
        });
    }
    
    function handleToggleWishlist(productId, $button) {
        const isInWishlist = $button.hasClass('in-wishlist');
        
        const originalContent = $button.html();
        const originalWidth = $button.width();
        
        // Désactiver le bouton et afficher le spinner
        $button.prop('disabled', true)
               .css('min-width', originalWidth + 'px')
               .html('<i class="fas fa-spinner fa-spin"></i>');
        
        // URL en fonction de l'action (ajouter ou retirer)
        const url = isInWishlist ? '{{ route("wishlist.remove") }}' : '{{ route("wishlist.add") }}';
        
        axios.post(url, {
            product_id: productId
        })
        .then(response => {
            if(response.data.success){
                const actionMsg = isInWishlist ? 
                    'Produit retiré des favoris' : 
                    'Produit ajouté aux favoris';

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    iconHtml: isInWishlist ? '<i class="far fa-heart"></i>' : '<i class="fas fa-heart"></i>',
                    title: actionMsg,
                    showConfirmButton: false,
                    timer: 3000
                });
                
                // Mettre à jour l'apparence du bouton
                if (isInWishlist) {
                    $button.removeClass('in-wishlist');
                    // $button.find('i.fa-heart').removeClass('fas').addClass('far');
                } else {
                    $button.addClass('in-wishlist');
                    // $button.find('i.fa-heart').removeClass('far').addClass('fas');
                }
                
                
                // Déclencher un événement personnalisé
                $(document).trigger('wishlistUpdated', [response.data]);
            }
        })
        .catch(error => {
            console.error('Erreur de gestion des favoris:', error);
            
            let errorMsg = 'Une erreur est survenue. Veuillez réessayer.';
            
            if (error.response && error.response.status === 401) {
                requireLogin();
                return;
            }
            
            if (error.response && error.response.data && error.response.data.message) {
                errorMsg = error.response.data.message;
            }
            
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: errorMsg,
                showConfirmButton: false,
                timer: 4000
            });
        })
        .finally(() => {
            // Réactiver le bouton avec le contenu approprié
            setTimeout(function() {
                $button.prop('disabled', false).css('min-width', '');
                
                // Si le bouton a été modifié entre-temps (changement de statut), ne pas restaurer
                if (!$button.find('.fa-spinner').length) {
                    return;
                }
                
                if (isInWishlist) {
                    // Si c'était dans les favoris et a été retiré
                    $button.html(originalContent.replace('fas fa-heart', 'far fa-heart'));
                } else {
                    // Si ce n'était pas dans les favoris et a été ajouté
                    $button.html(originalContent.replace('far fa-heart', 'fas fa-heart'));
                }
            }, 500);
        });
    }

    function loadCartContent() {
        $('#cartOffcanvasLabel').text('Votre panier');
        $('#cart-content').html(initialCartContent);
        axios.get("{{ route('cart.index') }}")
            .then(response => {
                if (response.data) {
                    $('#cart-content').html(response.data);
                }
            })
            .catch(error => {
                console.error('Erreur lors du chargement du panier:', error);
                $('#cart-content').html(`
                    <div class="p-4 text-center">
                        <i class="fas fa-exclamation-circle text-danger fa-3x mb-3"></i>
                        <p>Impossible de charger votre panier. Veuillez réessayer.</p>
                        <button class="btn btn-outline-primary mt-2" onclick="loadCartContent()">
                            <i class="fas fa-sync-alt me-2"></i>Réessayer
                        </button>
                    </div>
                `);
            });
    }

    function loadWishContent() {
        $('#cartOffcanvasLabel').text('Vos favoris');
        $('#cart-content').html(initialCartContent);
        axios.get("{{ route('wishlist.index') }}")
            .then(response => {
                if (response.data) {
                    $('#cart-content').html(response.data);
                }
            })
            .catch(error => {
                // console.error('Erreur lors du chargement du panier:', error);
                $('#cart-content').html(`
                    <div class="p-4 text-center">
                        <i class="fas fa-exclamation-circle text-danger fa-3x mb-3"></i>
                        <p>Impossible de charger votre panier. Veuillez réessayer.</p>
                        <button class="btn btn-outline-primary mt-2" onclick="loadCartContent()">
                            <i class="fas fa-sync-alt me-2"></i>Réessayer
                        </button>
                    </div>
                `);
            });
    }
</script>
@yield('scripts')
</html>
