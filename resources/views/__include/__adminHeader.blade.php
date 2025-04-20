<!-- Admin Header Component - Amélioré pour mobile -->
<header class="bg-white shadow-sm rounded-lg mb-4 transition-all duration-300">
    <div class="container mx-auto px-3">
        <div class="flex items-center justify-between py-3">
            <!-- Left Side: Mobile Toggle and Page Title -->
            <div class="flex items-center">
                <!-- Mobile Menu Toggle -->
                <div id="mobile-toggle"
                    class="lg:hidden flex items-center justify-center mr-3 bg-indigo-800 text-white rounded-full p-1.5 shadow-lg">
                    <i class="fas fa-bars text-sm"></i>
                </div>
<<<<<<< HEAD
                
                <!-- Titles - More compact for mobile -->
                <div>
                    <h1 class="hidden md:block text-xl font-bold text-gray-800">
                        @yield('title', 'Dashboard')
                    </h1>
                    <h5 class="md:hidden text-base font-semibold text-gray-700">Dashboard</h5>
                    
                    <!-- Simplified Breadcrumbs -->
                    <nav class="hidden sm:flex mt-1" aria-label="Breadcrumb">
                        <ol class="flex items-center space-x-1 text-xs text-gray-500">
                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600 transition-colors">
                                    <i class="fas fa-home"></i>
                                </a>
                            </li>
                            @hasSection('breadcrumbs')
                                <li class="flex items-center">
                                    <svg class="h-3 w-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
=======

                <!-- Titles - More compact for mobile -->
                <div>

                    <div class="flex items-center justify-between gap-3">
                        <li class="list-none m-0 p-0">
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600 list-none transition-colors ">
                                <i class="fas fa-home text-black text-lg"></i>
                            </a>
                        </li>
                        <h1 class="hidden md:block text-xl font-bold text-gray-800">
                            @yield('title', 'Dashboard')
                        </h1>
                    </div>

                    <h5 class="md:hidden text-base font-semibold text-gray-700">Dashboard</h5>

                    <!-- Simplified Breadcrumbs -->
                    <nav class="hidden sm:flex mt-1" aria-label="Breadcrumb">
                        <ol class="flex items-center space-x-1 text-xs text-gray-500">

                            @hasSection('breadcrumbs')
                                <li class="flex items-center">
                                    <svg class="h-3 w-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                            clip-rule="evenodd"></path>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                                    </svg>
                                    @yield('breadcrumbs')
                                </li>
                            @endif
                        </ol>
                    </nav>
                </div>
            </div>

            <!-- Right Side: Notifications and User Menu -->
            <div class="flex items-center space-x-2">
                <!-- Search Icon for Mobile (Triggers Mobile Search) -->
<<<<<<< HEAD
                <button class="md:hidden p-1.5 text-gray-600 bg-gray-100 rounded-full hover:bg-indigo-100 hover:text-indigo-600 transition-all focus:outline-none" id="mobile-search-toggle">
=======
                <button
                    class="md:hidden p-1.5 text-gray-600 bg-gray-100 rounded-full hover:bg-indigo-100 hover:text-indigo-600 transition-all focus:outline-none"
                    id="mobile-search-toggle">
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                    <i class="fas fa-search text-sm"></i>
                </button>

                <!-- Search Bar - Hidden on Mobile -->
                <div class="relative hidden md:block max-w-xs mr-2">
<<<<<<< HEAD
                    <input type="text" class="w-full pl-8 pr-3 py-1.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" placeholder="Rechercher...">
=======
                    <input type="text"
                        class="w-full pl-8 pr-3 py-1.5 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                        placeholder="Rechercher...">
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                    <div class="absolute left-2.5 top-2 text-gray-400">
                        <i class="fas fa-search text-xs"></i>
                    </div>
                </div>

                <!-- Notifications - More compact for mobile -->
                <div class="relative" id="notification-dropdown">
<<<<<<< HEAD
                    @php
                        $notifications = auth()->user()->unreadNotifications;
                        $notificationCount = count($notifications);
                    @endphp
                    
                    <!-- Bouton de notification amélioré -->
                    <button class="p-2 text-gray-600 bg-gray-100 rounded-full hover:bg-indigo-100 hover:text-indigo-600 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:ring-offset-2" id="notification-btn">
                        <i class="fas fa-bell text-sm"></i>
                        @if($notificationCount > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center shadow-sm animate-pulse">
                            {{ $notificationCount }}
                        </span>
                        @endif
                    </button>
                    
                    <!-- Menu de notification amélioré -->
                    <div class="absolute right-0 mt-3 w-80 sm:w-96 bg-white rounded-xl shadow-xl overflow-hidden z-50 transform scale-0 opacity-0 origin-top-right transition-all duration-200 border border-gray-100" id="notification-menu">
                        <!-- Entête -->
                        <div class="p-3 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-medium flex justify-between items-center">
                            <div class="flex items-center">
                                <i class="fas fa-bell-on mr-2 text-indigo-200"></i>
                                <span>Notifications</span>
                            </div>
                            @if($notificationCount > 0)
                            <span class="text-xs bg-white text-indigo-700 rounded-full px-2.5 py-1 font-semibold shadow-sm">
                                {{ $notificationCount }} nouvelle{{ $notificationCount > 1 ? 's' : '' }}
                            </span>
                            @endif
                        </div>
                        
                        <!-- Contenu des notifications -->
                        <div class="max-h-72 overflow-y-auto scrollbar-thin scrollbar-thumb-indigo-200 scrollbar-track-gray-50">
                            @if($notificationCount > 0)
                                @foreach($notifications as $notification)
                                <a href="{{ $notification->data['url'] ?? '#' }}?notifId={{ $notification->id }}" class="block px-4 py-3 border-b border-gray-100 hover:bg-indigo-50 transition-colors duration-200">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 bg-indigo-100 rounded-full p-2 shadow-sm">
                                            <i class="fas fa-shopping-cart text-sm text-indigo-600"></i>
                                        </div>
                                        <div class="ml-3 flex-1">
                                            <p class="text-sm font-medium text-gray-800">{{ $notification->data['titre'] ?? 'Titre non disponible' }}</p>
                                            <p class="text-xs text-gray-600 leading-relaxed">{{ $notification->data['message'] ?? 'Message non disponible' }}</p>
                                            <div class="flex items-center">
                                                <i class="far fa-clock text-xs text-gray-400 mr-1"></i>
                                                <p class="text-xs my-0 text-gray-400">{{ $notification->created_at->locale('fr')->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                        <div class="ml-2 self-center">
                                            <i class="fas fa-chevron-right text-xs text-gray-300 hover:text-indigo-500 transition-colors"></i>
                                        </div>
                                    </div>
                                </a>
                                @endforeach
                            @else
                                <div class="px-4 py-8 text-center">
                                    <div class="bg-gray-50 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                                        <i class="fas fa-bell-slash text-xl text-gray-400"></i>
                                    </div>
                                    <p class="text-sm text-gray-600">Aucune notification pour le moment</p>
                                    <p class="text-xs text-gray-400 mt-1">Revenez plus tard</p>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Pied de page -->
                        <div class="p-2.5 bg-gray-50 text-center border-t border-gray-100">
                            <button id="voirNotifs"
                                class="btn btn-secondary text-white" 
                                data-sidebar-title="Notifications" 
                                data-content-type="notifications"
                            >
                                <span>Voir toutes les notifications</span>
                                <i class="fas fa-arrow-right ml-1 text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- User Profile - More compact for mobile -->
                <div class="relative" id="profile-dropdown">
                    <button class="flex items-center space-x-1 focus:outline-none" id="profile-btn">
                        <img src="https://img.freepik.com/photos-gratuite/african-american-telemarketer-agent-operateur-entreprise-concept_1194-589135.jpg?uid=R146900485&ga=GA1.1.1557344089.1739607606&semt=ais_hybrid" alt="Profile" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full object-cover border-2 border-indigo-600">
=======
                    <button
                        class="p-1.5 text-gray-600 bg-gray-100 rounded-full hover:bg-indigo-100 hover:text-indigo-600 transition-all focus:outline-none"
                        id="notification-btn">
                        <i class="fas fa-bell text-sm"></i>
                        @if (count($notifications) > 0)
                            <span
                                class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-4 h-4 text-xs flex items-center justify-center">
                                {{ count($notifications) }}
                            </span>
                        @endif
                    </button>
                    <div class="absolute right-0 mt-2 w-72 sm:w-80 bg-white rounded-lg shadow-lg overflow-hidden z-50 transform scale-0 opacity-0 origin-top-right transition-all duration-200"
                        id="notification-menu">
                        <div class="p-2 bg-indigo-600 text-white font-semibold flex justify-between items-center">
                            <span class="text-sm">Notifications</span>
                            @if (count($notifications) > 0)
                                <span
                                    class="text-xs bg-white text-indigo-600 rounded-full px-2 py-0.5">{{ count($notifications) }}
                                    nouvelles</span>
                            @endif
                        </div>
                        <div class="max-h-60 overflow-y-auto">
                            @if (count($notifications) > 0)
                                @foreach ($notifications as $notification)
                                    <a href="#"
                                        class="block px-3 py-2 border-b hover:bg-gray-50 transition-colors">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0 bg-indigo-100 rounded-full p-1.5">
                                                <i class="fas fa-shopping-cart text-xs text-indigo-600"></i>
                                            </div>
                                            <div class="ml-2">
                                                <p class="text-xs font-medium text-gray-900">{{ $notification->title }}
                                                </p>
                                                <p class="text-xs text-gray-500">{{ $notification->message }}</p>
                                                <p class="text-xs text-gray-400 mt-0.5">
                                                    {{ $notification->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            @else
                                <div class="px-4 py-5 text-center text-gray-500">
                                    <i class="fas fa-bell-slash text-xl mb-1"></i>
                                    <p class="text-sm">Aucune notification</p>
                                </div>
                            @endif
                        </div>
                        <div class="p-1.5 bg-gray-50 text-center">
                            <a href="#"
                                class="text-xs text-indigo-600 hover:text-indigo-800 transition-colors">Voir toutes les
                                notifications</a>
                        </div>
                    </div>
                </div>

                <!-- User Profile - More compact for mobile -->
                <div class="relative" id="profile-dropdown">
                    <button class="flex items-center space-x-1 focus:outline-none" id="profile-btn">
                        <img src="https://img.freepik.com/photos-gratuite/african-american-telemarketer-agent-operateur-entreprise-concept_1194-589135.jpg?uid=R146900485&ga=GA1.1.1557344089.1739607606&semt=ais_hybrid"
                            alt="Profile"
                            class="w-8 h-8 sm:w-9 sm:h-9 rounded-full object-cover border-2 border-indigo-600">
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                        <span class="hidden md:flex flex-col items-start">
                            <span class="text-sm font-semibold text-gray-700">{{ Auth::user()->name }}</span>
                            <span class="text-xs text-gray-500">Admin</span>
                        </span>
                        <svg class="h-4 w-4 text-gray-500 hidden md:block" fill="currentColor" viewBox="0 0 20 20">
<<<<<<< HEAD
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg overflow-hidden z-50 transform scale-0 opacity-0 origin-top-right transition-all duration-200" id="profile-menu">
                        <div class="p-2 bg-indigo-600 text-white font-semibold text-sm">
                            {{ Auth::user()->name }}
                        </div>
                        <a href="#" class="block px-4 py-1.5 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                            <i class="fas fa-user mr-2 text-xs"></i> Mon profil
                        </a>
                        <a href="#" class="block px-4 py-1.5 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                            <i class="fas fa-cog mr-2 text-xs"></i> Paramètres
                        </a>
                        <div class="border-t border-gray-200"></div>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block px-4 py-1.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
=======
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg overflow-hidden z-50 transform scale-0 opacity-0 origin-top-right transition-all duration-200"
                        id="profile-menu">
                        <div class="p-2 bg-indigo-600 text-white font-semibold text-sm">
                            {{ Auth::user()->name }}
                        </div>
                        <a href="#"
                            class="block px-4 py-1.5 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                            <i class="fas fa-user mr-2 text-xs"></i> Mon profil
                        </a>
                        <a href="#"
                            class="block px-4 py-1.5 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                            <i class="fas fa-cog mr-2 text-xs"></i> Paramètres
                        </a>
                        <div class="border-t border-gray-200"></div>
                        <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="block px-4 py-1.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                            <i class="fas fa-sign-out-alt mr-2 text-xs"></i> Déconnexion
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Search Bar - Hidden by Default -->
<div class="bg-white shadow-sm rounded-lg mb-4 p-2 md:hidden hidden" id="mobile-search-area">
    <div class="relative">
<<<<<<< HEAD
        <input type="text" class="w-full pl-8 pr-3 py-2 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" placeholder="Rechercher...">
=======
        <input type="text"
            class="w-full pl-8 pr-3 py-2 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
            placeholder="Rechercher...">
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
        <div class="absolute left-2.5 top-2.5 text-gray-400">
            <i class="fas fa-search text-xs"></i>
        </div>
    </div>
</div>

<script>
<<<<<<< HEAD
$(document).ready(function() {
    const notificationBtn = document.getElementById('notification-btn');
    const voirNotifs = document.getElementById('voirNotifs');
    const notificationMenu = document.getElementById('notification-menu');
    const notificationDropdown = document.getElementById('notification-dropdown');
    // Mobile search toggle
    $("#mobile-search-toggle").click(function() {
        $("#mobile-search-area").slideToggle(200);
    });

    voirNotifs.addEventListener('click', function(event) {
        notificationMenu.classList.add('scale-0', 'opacity-0');
        notificationMenu.classList.remove('scale-100', 'opacity-100');
    });

    document.addEventListener('click', function(event) {
        if (!notificationDropdown.contains(event.target) && 
            !notificationMenu.classList.contains('scale-0')) {
            notificationMenu.classList.add('scale-0', 'opacity-0');
            notificationMenu.classList.remove('scale-100', 'opacity-100');
        }
    });

    // Notifications dropdown toggle
    $("#notification-btn").click(function(e) {
        e.stopPropagation();
        toggleDropdown("#notification-menu");
        $("#profile-menu").removeClass("scale-100 opacity-100").addClass("scale-0 opacity-0");
    });

    // Profile dropdown toggle
    $("#profile-btn").click(function(e) {
        e.stopPropagation();
        toggleDropdown("#profile-menu");
        $("#notification-menu").removeClass("scale-100 opacity-100").addClass("scale-0 opacity-0");
    });

    // Close dropdowns when clicking elsewhere
    $(document).click(function() {
        $(".absolute.right-0.mt-2").removeClass("scale-100 opacity-100").addClass("scale-0 opacity-0");
        
        // On bigger screens, close the mobile search area when clicking elsewhere
        if (window.innerWidth < 768) {
            // Keep mobile search open on mobile when clicking elsewhere
        } else {
            $("#mobile-search-area").slideUp(200);
        }
    });

    // Prevent clicks within dropdown from closing it
    $(".absolute.right-0.mt-2").click(function(e) {
        e.stopPropagation();
    });

    // Function to toggle dropdown visibility with animation
    function toggleDropdown(selector) {
        if ($(selector).hasClass("scale-0")) {
            $(selector).removeClass("scale-0 opacity-0").addClass("scale-100 opacity-100");
        } else {
            $(selector).removeClass("scale-100 opacity-100").addClass("scale-0 opacity-0");
        }
    }
    
    // Add smooth hover effect to all buttons
    $('button, a').addClass('transition-all duration-200');
});
</script>
=======
    $(document).ready(function() {
        // Mobile search toggle
        $("#mobile-search-toggle").click(function() {
            $("#mobile-search-area").slideToggle(200);
        });

        // Notifications dropdown toggle
        $("#notification-btn").click(function(e) {
            e.stopPropagation();
            toggleDropdown("#notification-menu");
            $("#profile-menu").removeClass("scale-100 opacity-100").addClass("scale-0 opacity-0");
        });

        // Profile dropdown toggle
        $("#profile-btn").click(function(e) {
            e.stopPropagation();
            toggleDropdown("#profile-menu");
            $("#notification-menu").removeClass("scale-100 opacity-100").addClass("scale-0 opacity-0");
        });

        // Close dropdowns when clicking elsewhere
        $(document).click(function() {
            $(".absolute.right-0.mt-2").removeClass("scale-100 opacity-100").addClass(
                "scale-0 opacity-0");

            // On bigger screens, close the mobile search area when clicking elsewhere
            if (window.innerWidth < 768) {
                // Keep mobile search open on mobile when clicking elsewhere
            } else {
                $("#mobile-search-area").slideUp(200);
            }
        });

        // Prevent clicks within dropdown from closing it
        $(".absolute.right-0.mt-2").click(function(e) {
            e.stopPropagation();
        });

        // Function to toggle dropdown visibility with animation
        function toggleDropdown(selector) {
            if ($(selector).hasClass("scale-0")) {
                $(selector).removeClass("scale-0 opacity-0").addClass("scale-100 opacity-100");
            } else {
                $(selector).removeClass("scale-100 opacity-100").addClass("scale-0 opacity-0");
            }
        }

        // Add smooth hover effect to all buttons
        $('button, a').addClass('transition-all duration-200');
    });
</script>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
