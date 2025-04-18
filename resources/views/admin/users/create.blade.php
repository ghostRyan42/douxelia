@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-8 bg-white rounded-lg shadow-md">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Créer un utilisateur</h2>
        <a href="{{ route('users.index') }}" class="btn btn-dark rounded d-inline flex items-center text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left w-5 h-5 mr-1"></i>
            Retour à la liste
        </a>
    </div>

    <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Nom -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="name" class="block text-lg font-medium text-gray-700 mb-2">Nom</label>
            <input type="text" 
                   name="name" 
                   id="name" 
                   value="{{ old('name') }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" 
                   required 
                   placeholder="Entrez le nom complet de l'utilisateur">
        </div>

        <!-- Email -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="email" class="block text-lg font-medium text-gray-700 mb-2">Adresse e-mail</label>
            <input type="email" 
                   name="email" 
                   id="email" 
                   value="{{ old('email') }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" 
                   required 
                   placeholder="exemple@domaine.com">
        </div>

        <!-- Mot de passe -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="password" class="block text-lg font-medium text-gray-700 mb-2">Mot de passe</label>
            <input type="password" 
                   name="password" 
                   id="password" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" 
                   required 
                   placeholder="Créer un mot de passe sécurisé">
        </div>

        <!-- Confirmation du mot de passe -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="password_confirmation" class="block text-lg font-medium text-gray-700 mb-2">Confirmer le mot de passe</label>
            <input type="password" 
                   name="password_confirmation" 
                   id="password_confirmation" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" 
                   required 
                   placeholder="Répéter le mot de passe">
        </div>

        <!-- Boutons -->
        <div class="flex justify-end space-x-4 pt-4">
            <a href="{{ route('users.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-300">
                Annuler
            </a>
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:from-green-600 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition duration-300">
                Créer l'utilisateur
            </button>
        </div>
    </form>
</div>
@endsection
