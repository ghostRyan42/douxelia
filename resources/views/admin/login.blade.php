@extends('layouts.neutral')
@section('content')
    <div class="flex justify-center items-center min-h-screen px-4 sm:px-6 lg:px-8"
        style="background-image: url('{{ asset('assets/pannel.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
        <div class="flex flex-col lg:flex-row rounded-lg shadow-2xl w-full max-w-4xl bg-gray-500 overflow-hidden">
            <!-- Left panel - Mint green with bird illustration -->
            <div class="w-full lg:w-1/2 bg-dark-200 p-6 sm:p-8 lg:p-10 flex flex-col justify-between min-h-[200px] lg:min-h-auto">
                <div>
                    <!-- Bird illustration would be an image in real implementation -->
                    <div class="mb-4 sm:mb-6 lg:mb-8">
                        <!-- This is where the colorful bird illustration would be -->
                    </div>
                    <h2 class="text-xl sm:text-2xl font-medium text-white mt-auto">Gestion du panneau d'administration</h2>
                    <p class="text-xs sm:text-sm text-white/80 mt-2 leading-relaxed">
                        Bienvenue dans le tableau de bord, où vous pouvez gérer toutes les
                        fonctionnalités du système. Utilisez les options à votre disposition pour contrôler et configurer
                        les paramètres.
                    </p>
                </div>
            </div>
            
            <!-- Right panel - White with login form -->
            <div class="w-full lg:w-1/2 bg-white p-6 sm:p-8 lg:p-10 flex flex-col">
                <h2 class="text-gray-500 text-center mb-6 sm:mb-8 text-lg sm:text-xl lg:text-2xl">
                    Panneau d'Administration
                </h2>
                
                <!-- Affichage des erreurs de validation -->
                @if ($errors->any())
                    <div class="text-red-500 text-center mb-4">
                        <ul class="text-sm">
                            @foreach ($errors->all() as $error)
                                <li class="mb-1">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <!-- Affichage du message d'erreur général -->
                @if (session('error'))
                    <div class="text-red-500 text-center mb-4 text-sm">
                        {{ session('error') }}
                    </div>
                @endif
                
                <!-- Formulaire de connexion -->
                <form action="{{ route('admin.login') }}" method="POST" class="flex-1">
                    @csrf
                    
                    <!-- Champ email/username -->
                    <div class="mb-4 sm:mb-6">
                        <label for="email" class="block text-xs sm:text-sm text-gray-400 mb-1">Email</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               placeholder="Entrez votre email"
                               required
                               class="w-full py-2 sm:py-3 border-b border-gray-300 focus:outline-none focus:border-gray-400 text-sm sm:text-base transition-colors duration-200">
                    </div>
                    
                    <!-- Champ mot de passe -->
                    <div class="mb-2 sm:mb-4">
                        <label for="password" class="block text-xs sm:text-sm text-gray-400 mb-1">Mot de passe</label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               placeholder="Entrez votre mot de passe"
                               required
                               class="w-full py-2 sm:py-3 border-b border-gray-300 focus:outline-none focus:border-gray-400 text-sm sm:text-base transition-colors duration-200">
                    </div>
                    
                    <!-- Mot de passe oublié -->
                    <div class="mb-6 sm:mb-8 text-right">
                        <a href="#" class="text-xs sm:text-sm text-gray-400 hover:text-gray-600 transition-colors duration-200">
                            Mot de passe oublié?
                        </a>
                    </div>
                    
                    <!-- Bouton de soumission -->
                    <button type="submit"
                        class="w-full bg-gray-500 text-white py-3 sm:py-4 rounded-full hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition-all duration-200 text-sm sm:text-base font-medium">
                        Se connecter
                    </button>
                </form>
                
                <!-- Footer optionnel pour mobile -->
                <div class="mt-6 text-center text-xs text-gray-400 lg:hidden">
                    Accès sécurisé au panneau d'administration
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Styles supplémentaires pour améliorer la responsivité */
        @media (max-width: 1023px) {
            .bg-dark-200 {
                background: linear-gradient(135deg, #374151 0%, #4B5563 100%);
            }
        }
        
        @media (max-width: 640px) {
            .min-h-screen {
                min-height: 100vh;
                padding-top: 1rem;
                padding-bottom: 1rem;
            }
            
            .max-w-4xl {
                max-width: 95vw;
            }
            
            .shadow-2xl {
                box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            }
        }
        
        @media (max-width: 480px) {
            .rounded-lg {
                border-radius: 0.5rem;
            }
            
            .p-6 {
                padding: 1rem;
            }
        }
        
        /* Amélioration des focus states pour l'accessibilité */
        input:focus {
            box-shadow: 0 1px 0 0 #6B7280;
        }
        
        /* Animation subtile pour les transitions */
        .flex {
            transition: all 0.3s ease-in-out;
        }
        
        /* Amélioration du contraste en mode sombre si nécessaire */
        @media (prefers-color-scheme: dark) {
            .text-gray-400 {
                color: #9CA3AF;
            }
            
            .text-gray-500 {
                color: #6B7280;
            }
        }
    </style>
@endsection