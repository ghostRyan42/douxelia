@extends('layouts.admin')
@section('content')
    <div class="flex justify-center items-center min-h-screen "
        style="background-image: url('{{ asset('assets/pannel.jpg') }}');">
        <div class="flex rounded-lg shadow-2xl w-full max-w-4xl bg-gray-500 overflow-hidden">
            <!-- Left panel - Mint green with bird illustration -->
            <div class="w-1/2 bg-dark-200 p-10 flex flex-col justify-between">
                <div>
                    <!-- Bird illustration would be an image in real implementation -->
                    <div class="mb-8">
                        <!-- This is where the colorful bird illustration would be -->
                    </div>
                    <h2 class="text-2xl  font-medium text-white mt-auto">Gestion du panneau d'administration</h2>
                    <p class="text-sm text-white/80 mt-2">Bienvenue dans le tableau de bord, où vous pouvez gérer toutes les
                        fonctionnalités du système. Utilisez les options à votre disposition pour contrôler et configurer
                        les paramètres.</p>
                </div>

            </div>

            <!-- Right panel - White with login form -->
            <div class="w-1/2 bg-white p-10 flex flex-col">
                <h2 class="text-gray-500 text-center mb-8">Pannel d'Administration</h2>

                <!-- Affichage des erreurs de validation -->
                @if ($errors->any())
                    <div class="text-red-500 text-center mb-4">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Affichage du message d'erreur général -->
                @if (session('error'))
                    <div class="text-red-500 text-center mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Formulaire de connexion -->
                <form action="{{ route('admin.login') }}" method="POST">
                    @csrf
                    <!-- Champ email/username -->
                    <div class="mb-4">
                        <label for="email" class="block text-xs text-gray-400">Email</label>
                        <input type="email" id="email" name="email" value="admin@example.com"
                            class="w-full py-2 border-b border-gray-300 focus:outline-none focus:border-gray-400" readonly>
                    </div>

                    <!-- Champ mot de passe -->
                    <div class="mb-2">
                        <label for="password" class="block text-xs text-gray-400">Mot de passe</label>
                        <input type="password" id="password" name="password" value="admin123"
                            class="w-full py-2 border-b border-gray-300 focus:outline-none focus:border-gray-400" readonly>
                    </div>

                    <!-- Mot de passe oublié -->
                    <div class="mb-6 text-right">
                        <a href="#" class="text-xs text-gray-400 hover:text-gray-600">Mot de passe oublié?</a>
                    </div>

                    <!-- Bouton de soumission -->
                    <button type="submit"
                        class="w-full bg-gray-500 text-white py-3 rounded-full hover:bg-gray-600 focus:outline-none">
                        Se connecter
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
