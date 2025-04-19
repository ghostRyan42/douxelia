<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- jQuery et Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="path/to/chartjs/dist/chart.umd.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    </style>
    <style>
        /* Transitions pour le menu */
        .sidebar {
            transition: all 0.3s ease-in-out;
            overflow-y: auto;
            width: 280px;
            color: #023047;
            height: 100%;
            position: fixed;
            top: 0;
        }

        .sidebar.collapsed {
            width: 72px;
        }

        a {
            text-decoration: none;
        }

        .main-content {
            transition: margin-left 0.3s ease-in-out;
            margin-left: 280px;
        }

        .main-content.expanded {
            margin-left: 72px;
        }

        /* Masquer la barre de défilement tout en conservant la fonctionnalité */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background-color: rgba(0, 0, 0, 0.1);
        }

        /* Style pour le bouton de réduction */
        #collapse-btn {
            z-index: 999;
            transition: all 0.3s ease;
        }

        .sidebar.collapsed #collapse-btn {
            transform: rotate(180deg);
            background-color: #4f46e5;
            position: fixed;
            left: 40px;
            top: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        .sidebar a {
            text-decoration: none;
        }

        .nav-link.active {
            background-color: #fff;
            border-left: 4px solid white;
            font-weight: bold;
            color: #023047;
        }



        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1000;
                height: 100%; 
                position: fixed;
                top: 0;
                left: 0;
                width: 280px; 
            }

            .sidebar.visible {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0 !important;
            }
        }
    </style>
</head>

<body class="bg-gray-100 flex">
    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar bg-[#023047] text-gray-800 h-full fixed z-10 shadow-xl">
        <div class="p-4 border-b border-indigo-700 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <h3 class="text-xl text-white font-bold toggle-text">Admin Panel</h3>
            </div>
            <button id="collapse-btn" class="text-white p-2 rounded-full hover:bg-indigo-700 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
        </div>

        <div class="py-4">
            <div class="mb-4 px-4 toggle-text">
                <p class="text-xs text-indigo-300 uppercase tracking-wider">Navigation</p>
            </div>

            <nav class="space-y-1">

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200 
                       {{ Request::routeIs('admin.dashboard') ? 'bg-indigo-700 border-l-4 border-white font-bold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="toggle-text text-base">Dashboard</span>
                </a>

                <a href="{{ route('categories.index') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200 
                       {{ Request::routeIs('categories.index') ? 'bg-indigo-700 border-l-4 border-white font-bold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span class="toggle-text text-base">Catégories</span>
                </a>

                <a href="{{ route('products.index') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200 
                       {{ Request::routeIs('products.index') ? 'bg-indigo-700 border-l-4 border-white font-bold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <span class="toggle-text text-base">Produits</span>
                </a>

                <a href="{{ route('promotions.index') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200 
                    {{ Request::routeIs('promotions.index') ? 'bg-indigo-700 border-l-4 border-white font-bold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                        <line x1="7" y1="7" x2="7.01" y2="7"></line>
                    </svg>
                    <span class="toggle-text ms-3 text-base">Promotions</span>
                </a>

                <a href="{{ route('orders.index') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200 
                       {{ Request::routeIs('orders.index') ? 'bg-indigo-700 border-l-4 border-white font-bold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span class="toggle-text text-base">Commandes</span>
                </a>

                {{-- <a href="{{ route('payments.index') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200
             {{ request()->routeIs('payments.index') ? 'bg-indigo-700' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2" />
                        <path d="M7 15h0M2 9.5h20" />
                    </svg>
                    <span class="toggle-text ms-3 text-base">Paiements</span>
                </a> --}}

                <a href="{{ route('transactions.index') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200
             {{ request()->routeIs('transactions.index') ? 'bg-indigo-700' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="toggle-text text-base">Transactions</span>
                </a>

                <a href="{{ route('users.index') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200
             {{ request()->routeIs('users.index') ? 'bg-indigo-700' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="toggle-text text-base">Utilisateurs</span>
                </a>

                <a href="{{ route('reviews.index') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200
             {{ request()->routeIs('reviews.index') ? 'bg-indigo-700' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                    </svg>
                    <span class="toggle-text text-base">Reviews</span>
                </a>

                <a href="{{ route('configurations.index') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200
             {{ request()->routeIs('configurations.index') ? 'bg-indigo-700' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0=" />
                    </svg>
                    <span class="toggle-text text-base">Configurations</span>
                </a>


                <!-- Nouvel onglet Déconnexion -->
                <div class="mt-6 border-t border-indigo-700 pt-4">
                    <div class="mb-2 px-4 toggle-text">
                        <p class="text-xs text-indigo-300 uppercase tracking-wider">Compte</p>
                    </div>
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="toggle-text text-base">Déconnexion</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>

                <!-- Profil Utilisateur -->
                <div class="p-4 border-t border-indigo-700 mt-6 mb-20">
                    <div class="flex items-center">
                        <img src="https://img.freepik.com/photos-gratuite/african-american-telemarketer-agent-operateur-entreprise-concept_1194-589135.jpg?uid=R146900485&ga=GA1.1.1557344089.1739607606&semt=ais_hybrid"
                            alt="Avatar" class="h-10 w-10 rounded-full">
                        <div class="ml-3 toggle-text">
                            <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-indigo-300">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                </div>


    </aside>

    <!-- Bouton d'expansion pour le mode réduit -->
    <div id="expand-btn" class="fixed top-4 left-4 z-20 bg-indigo-800 text-white rounded-full p-2 shadow-lg hidden">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </div>

    <!-- Main Content -->
    <main id="main-content" class="main-content p-0 w-full min-h-screen bg-gray-100">
        @include('__include.__adminHeader',['notifications' => []])
        <div class="container px-6 mt-1 mx-auto">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/jquery-nice-select@1.1.0/js/jquery.nice-select.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('scripts')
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
        function notifyError(msg){
            var notyf = new Notyf({
                duration: 3000,
                position: {
                    x: 'right',
                    y: 'top',
                },
                dismissible: true
            });
            notyf.error(msg);
        }
        
        $(document).ready(function() {
            const sidebar = $('#sidebar');
            const mainContent = $('#main-content');
            const mobileToggle = $('#mobile-toggle');
            const collapseBtn = $('#collapse-btn');
            const expandBtn = $('#expand-btn');
            const toggleText = $('.toggle-text');

            // Function to check if we're on mobile
            function isMobile() {
                return window.innerWidth <= 768;
            }
            

            // Initialize sidebar state based on screen size
            function initSidebar() {
                if (isMobile()) {
                    sidebar.removeClass('visible');
                    sidebar.addClass('z-1000'); // z-index plus élevé que le header
                    mainContent.css('margin-left', '0');
                    expandBtn.hide();
                    sidebar.css('height', '100vh'); // Forcer la hauteur à 100% de la fenêtre
                } else {
                    sidebar.addClass('visible');
                    sidebar.removeClass('z-1000');
                }
            }

            // Call once on load
            initSidebar();

            // Toggle for mobile menu
            mobileToggle.click(function() {
                sidebar.toggleClass('visible');
                const icon = mobileToggle.find('i');
                if (sidebar.hasClass('visible')) {
                    icon.removeClass('fas fa-bars').addClass('fas fa-times'); // Icon for close (X)
                } else {
                    icon.removeClass('fas fa-times').addClass('fas fa-bars'); // Icon for menu (hamburger)
                }
            });

            // Toggle collapse for desktop
            collapseBtn.click(function() {
                if (!isMobile()) {
                    sidebar.toggleClass('collapsed');
                    mainContent.toggleClass('expanded');
                    toggleText.toggle();
                }
            });



            // Click handler for expand button
            expandBtn.click(function() {
                sidebar.removeClass('collapsed');
                mainContent.removeClass('expanded');
                toggleText.show();
                // updateExpandButton();
            });

            // Handle resize events
            $(window).resize(function() {
                initSidebar();

                if (!isMobile() && sidebar.hasClass('collapsed')) {
                    mainContent.addClass('expanded');
                    toggleText.hide();
                } else if (!isMobile() && !sidebar.hasClass('collapsed')) {
                    mainContent.removeClass('expanded');
                    toggleText.show();
                }

                // updateExpandButton();
            });

            // Update collapse/expand buttons on sidebar toggle
            sidebar.on('transitionend', function() {
                // updateExpandButton();
            });

            // Close sidebar when clicking outside on mobile
            $(document).click(function(event) {
                if (isMobile() &&
                    !$(event.target).closest('#sidebar').length &&
                    !$(event.target).closest('#mobile-toggle').length &&
                    sidebar.hasClass('visible')) {
                        sidebar.removeClass('visible');
                        const icon = mobileToggle.find('i');
                        icon.removeClass('fas fa-times').addClass('fas fa-bars'); // Icon for close (X)
                       
                }
            });

            $(window).scroll(function() {
                if ($(this).scrollTop() > 50) {
                    $('header').addClass('sticky top-0 z-30 animate__animated animate__fadeInDown');
                } else {
                    $('header').removeClass('sticky top-0 z-30 animate__animated animate__fadeInDown');
                }
            });

            // Initial update of button states
            // updateExpandButton();
        });
    </script>


</body>

</html>
