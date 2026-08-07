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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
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

        /* sidebar of canvas styles */

        /* Styles pour la sidebar off-canvas */
            .offcanvas.offcanvas-end {
            width: 400px;
            max-width: 90vw;
            transition: transform 0.3s ease-in-out;
            }

            /* Style pour l'en-tête de la sidebar */
            .offcanvas-header {
            padding: 1rem;
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            }

            .offcanvas-title {
            font-weight: 600;
            color: #212529;
            font-size: 1.1rem;
            }

            /* Styles pour les notifications */
            .notifications-container {
            padding: 0.5rem;
            }

            .notification-item {
            transition: background-color 0.2s ease;
            border-left: 3px solid transparent;
            }

            .notification-item:hover {
            background-color: rgba(0, 123, 255, 0.05);
            }

            .notification-item.unread {
            border-left-color: var(--bs-primary);
            }

            .notification-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            }

            .notification-content {
            width: calc(100% - 60px);
            }

            .notification-title {
            margin-bottom: 0.25rem;
            font-size: 0.9rem;
            color: #212529;
            transition: font-weight 0.2s ease;
            }

            .notification-text {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
            }

            /* Style pour les onglets de navigation */
            #notificationTabs {
            border-bottom: 1px solid #dee2e6;
            }

            #notificationTabs .nav-link {
            color: #495057;
            border: none;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            font-weight: 500;
            position: relative;
            }

            #notificationTabs .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--bs-primary);
            transition: width 0.3s ease;
            }

            #notificationTabs .nav-link.active {
            color: var(--bs-primary);
            background-color: transparent;
            border-color: transparent;
            }

            #notificationTabs .nav-link.active::after {
            width: 100%;
            }

            #notificationTabs .badge {
            font-size: 0.65rem;
            padding: 0.25em 0.5em;
            border-radius: 10px;
            }

            /* Style pour les listes de notifications */
            .notification-list {
            max-height: 70vh;
            overflow-y: auto;
            padding-right: 5px;
            }

            .notification-list::-webkit-scrollbar {
            width: 5px;
            }

            .notification-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
            }

            .notification-list::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
            }

            .notification-list::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
            }

            /* Style pour le bouton "Marquer comme lu" */
            .mark-as-read {
            padding: 0.2rem 0.5rem;
            font-size: 0.75rem;
            color: var(--bs-primary);
            background-color: transparent;
            border: none;
            transition: all 0.2s ease;
            }

            .mark-as-read:hover {
            background-color: rgba(0, 123, 255, 0.1);
            color: var(--bs-primary);
            }

            /* Style pour l'état vide */
            .empty-state {
            color: #6c757d;
            padding: 2rem 1rem;
            }

            .empty-state i {
            font-size: 3rem;
            color: #dee2e6;
            margin-bottom: 1rem;
            }

            /* Animations */
            @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
            }

            .fade-in {
            animation: fadeIn 0.3s ease-in-out;
            }

            /* Responsive */
            @media (max-width: 576px) {
            .offcanvas.offcanvas-end {
                width: 100%;
            }

            .notification-icon {
                width: 35px;
                height: 35px;
            }

            .notification-title {
                font-size: 0.85rem;
            }

            .notification-text {
                font-size: 0.8rem;
            }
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
                <a href="{{ route('messages.index') }}" class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200
                    {{ Request::routeIs('messages.index') ? 'bg-indigo-700 border-l-4 border-white font-bold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-18 8h18a2 2 0 002-2V6a2 2 0 00-2-2H3a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span class="toggle-text text-base">Messages</span>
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

                {{--<a href="{{ route('transactions.index') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200
             {{ request()->routeIs('transactions.index') ? 'bg-indigo-700' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="toggle-text text-base">Transactions</span>
                </a>--}}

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

                <a href="{{ route('catalog-filters.index') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200
             {{ request()->routeIs('catalog-filters.*') ? 'bg-indigo-700' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 12.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-8.586L3.293 6.707A1 1 0 013 6V4z" />
                    </svg>
                    <span class="toggle-text text-base">Filtres catalogue</span>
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

                <a href="{{ route('admin.documentation') }}"
                    class="flex items-center py-3 px-4 text-white hover:bg-indigo-700 transition-colors duration-200
             {{ request()->routeIs('admin.documentation') ? 'bg-indigo-700' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span class="toggle-text text-base">Mode d'emploi</span>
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
                        <div class="h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="ml-3 toggle-text">
                            <p class="text-sm font-medium text-white">{{ Auth::user()->fullname }}</p>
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
        @include('__include.__adminHeader', ['notifications' => []])
        <div class="container px-6 mt-1 mx-auto">
            @yield('content')
        </div>
    </main>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="dynamicSidebar" aria-labelledby="dynamicSidebarLabel">
        <div class="offcanvas-header bg-light border-bottom">
            <h5 class="offcanvas-title" id="dynamicSidebarLabel">Chargement...</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Fermer"></button>
        </div>
        <div class="offcanvas-body p-0">
            <!-- Le contenu sera chargé dynamiquement ici -->
            <div id="sidebarContent" class="p-3">
            <div class="d-flex justify-content-center align-items-center h-100">
                <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
                </div>
            </div>
            </div>
        </div>
    </div>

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
            // Vérifier si des messages de session existent.
            // Encodés en JSON plutôt qu'interpolés dans une chaîne : un message
            // contenant une apostrophe — « l'article » — s'afficherait échappé.
            const successMessage = @json(session('success'));
            const errorMessage = @json(session('error'));
            const warningMessage = @json(session('warning'));
            const infoMessage = @json(session('info'));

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
      // notifications.js - Script pour la gestion des notifications

      /**
       * Gérer le clic sur une notification
       * @param {Event} e - L'événement de clic
       * @param {string} id - ID de la notification
       * @param {string} url - URL de redirection
       */
      function handleNotificationClick(e, id, url) {
        if (e.target.closest('.mark-as-read')) {
          e.stopPropagation();
          return;
        }

        const notificationElement = document.querySelector(`.notification-item[data-id="${id}"]`);
        if (notificationElement && notificationElement.classList.contains('unread')) {
          markNotificationAsRead(id);
        }

        if (url && url !== '#') {
          window.location.href = url;
        }
      }

      /**
       * Marquer une notification comme lue
       * @param {string|number} id - ID de la notification
       */
      function markNotificationAsRead(id) {
        let url = "{{ route('notifications.markasread', ':id') }}";
        url = url.replace(':id', id);

        $.ajax({
            url: url,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            success: function(response) {
                updateNotificationUI(id);
                updateMainNotificationCounter();
            },
            error: function(xhr, status, error) {
                console.error('Erreur lors du marquage de la notification comme lue:', error);
                notifyError('Erreur lors du marquage de la notification comme lu');
            }
        });
      }

      /**
       * Marquer toutes les notifications comme lues
       */
      function markAllNotificationsAsRead() {
        $.ajax({
            url: "{{ route('notifications.mark-all-asread') }}",
            method: 'POST',
            headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
            success: function(response) {
                window.location.reload();
                updateMainNotificationCounter(0);
            },
            error: function(xhr, status, error) {
                console.error('Erreur lors du marquage de toutes les notifications comme lues:', error);
                notifyError('Erreur lors du marquage de toutes les notifications comme lues')
            }
        });
      }

      /**
       * Mettre à jour l'interface utilisateur après avoir marqué une notification comme lue
       * @param {string|number} id - ID de la notification
       */
      function updateNotificationUI(id) {
        const notificationItems = document.querySelectorAll(`.notification-item[data-id="${id}"]`);
        notificationItems.forEach(item => {
          // Supprimer la classe unread
          item.classList.remove('unread', 'bg-light');

          // Supprimer le point de notification
          const dot = item.querySelector('.position-absolute');
          if (dot) dot.remove();

          // Mettre à jour l'icône
          const icon = item.querySelector('.notification-icon');
          if (icon) {
            icon.classList.remove('bg-primary', 'text-white');
            icon.classList.add('bg-light', 'text-secondary');
          }

          // Mettre à jour le titre
          const title = item.querySelector('.notification-title');
          if (title) title.classList.remove('fw-bold');

          // Supprimer le bouton "Marquer comme lu"
          const button = item.querySelector('.mark-as-read');
          if (button) button.remove();
        });

        // Mettre à jour les compteurs
        const unreadCountElement = document.querySelector('.unread-count');
        const readCountElement = document.querySelector('.read-count');

        if (unreadCountElement && readCountElement) {
          const unreadCount = parseInt(unreadCountElement.textContent) - 1;
          const readCount = parseInt(readCountElement.textContent) + 1;

          unreadCountElement.textContent = unreadCount;
          readCountElement.textContent = readCount;

          // Si la liste des non lus est maintenant vide, afficher un message
          if (unreadCount === 0) {
            const unreadList = document.querySelector('.unread-list');
            if (unreadList) {
              unreadList.innerHTML = `
                <div class="text-center p-4 text-muted">
                  <i class="fas fa-check-circle mb-2"></i>
                  <p class="mb-0">Aucune notification non lue</p>
                </div>
              `;
            }
          }
        }

        // Déplacer la notification vers la liste des lus si nécessaire
        const unreadTab = document.getElementById('unread-tab');
        const readTab = document.getElementById('read-tab');

        // Si on est dans l'onglet des non lus, masquer cette notification
        if (unreadTab && unreadTab.classList.contains('active')) {
          const unreadItem = document.querySelector(`.unread-list .notification-item[data-id="${id}"]`);
          if (unreadItem) {
            // Effet de transition avant de supprimer
            unreadItem.style.transition = 'opacity 0.3s';
            unreadItem.style.opacity = '0';
            setTimeout(() => {
              unreadItem.remove();
            }, 300);
          }
        }
      }

      /**
       * Mettre à jour le compteur de notification dans le menu principal
       * @param {number} count - Nombre de notifications non lues (optionnel)
       */
      function updateMainNotificationCounter(count) {
        // Si count n'est pas fourni, calculer à partir du DOM
        if (count === undefined) {
          const unreadCountElement = document.querySelector('.unread-count');
          if (unreadCountElement) {
            count = parseInt(unreadCountElement.textContent);
          } else {
            count = 0;
          }
        }

        const mainCounter = document.querySelector('#notification-btn .bg-red-500');
        if (mainCounter) {
          if (count === 0) {
            mainCounter.remove();
          } else {
            mainCounter.textContent = count;
          }
        } else if (count > 0) {
          // Créer un nouveau compteur si nécessaire
          const notificationBtn = document.querySelector('#notification-btn');
          if (notificationBtn) {
            const span = document.createElement('span');
            span.className = 'absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-4 h-4 text-xs flex items-center justify-center';
            span.textContent = count;
            notificationBtn.appendChild(span);
          }
        }
      }

      // Initialiser les événements au chargement du document
      document.addEventListener('DOMContentLoaded', function() {
        // Initialiser le bouton pour marquer tout comme lu
        const markAllBtn = document.getElementById('markAllAsRead');
        if (markAllBtn) {
          markAllBtn.addEventListener('click', markAllNotificationsAsRead);
        }
      });
    </script>
    <script>
            // Intercepter les événements d'ouverture pour mettre à jour le contenu
            document.getElementById('voirNotifs').addEventListener('click', function (event) {
                // Récupérer les données du bouton qui a déclenché la sidebar (si disponible)
                var sidebar = new bootstrap.Offcanvas($('#dynamicSidebar').width('600px'));
                sidebar.show()
                const triggerBtn = event.target.closest('button');
                if (triggerBtn) {
                const sidebarTitle = triggerBtn.getAttribute('data-sidebar-title') || 'Contenu';
                const contentType = triggerBtn.getAttribute('data-content-type');
                const contentUrl = triggerBtn.getAttribute('data-content-url');


                // Mettre à jour le titre
                document.getElementById('dynamicSidebarLabel').textContent = sidebarTitle;

                // Charger le contenu approprié
                if (contentType === 'notifications') {
                    loadNotifications();
                } else if (contentUrl) {
                    loadExternalContent(contentUrl);
                }
                }
            });


            // Fonction pour charger du contenu externe via AJAX
        function loadExternalContent(url) {
            const contentContainer = document.getElementById('sidebarContent');

            // Afficher le spinner
            contentContainer.innerHTML = `
                <div class="d-flex justify-content-center align-items-center h-100">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                </div>
            `;

            // Charger le contenu via AJAX
            $.ajax({
                url: url,
                method: 'GET',
                success: function(response) {
                contentContainer.innerHTML = response;
                },
                error: function(xhr, status, error) {
                contentContainer.innerHTML = `
                    <div class="alert alert-danger m-3">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Erreur lors du chargement du contenu: ${error}
                    </div>
                `;
                }
            });
        }

        function loadNotifications() {

            const contentContainer = document.getElementById('sidebarContent');

            // Afficher le spinner
            contentContainer.innerHTML = `
                <div class="d-flex justify-content-center align-items-center h-100">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                </div>
            `;

            // Charger le contenu via AJAX
            $.ajax({
                url: "{{ route('notifications.getall') }}",
                method: 'GET',
                success: function(response) {
                    contentContainer.innerHTML = response;
                },
                error: function(xhr, status, error) {
                    contentContainer.innerHTML = `
                        <div class="alert alert-danger m-3">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Erreur lors du chargement du contenu: ${error}
                        </div>
                    `;
                }
            });
        }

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
