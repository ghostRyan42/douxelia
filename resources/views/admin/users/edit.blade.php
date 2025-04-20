@extends('layouts.admin')

@section('content')
<<<<<<< HEAD
<div class="mx-auto bg-white rounded-lg p-6">
    <h2 class="text-2xl font-semibold uppercase text-center text-decoration-underline text-gray-800 mb-6">Modifier l'Utilisateur</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
            <ul>
=======
<div class="container mx-auto p-8 bg-white rounded-lg shadow-md">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Modifier l'utilisateur : {{ $user->name }}</h2>
        <a href="{{ route('users.index') }}" class="btn btn-dark rounded d-inline flex items-center text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left w-5 h-5 mr-2"></i>
            Retour à la liste des utilisateurs
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md">
            <div class="flex items-center">
                <svg class="h-5 w-5 mr-2 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <p class="font-medium">Veuillez corriger les erreurs suivantes :</p>
            </div>
            <ul class="mt-2 ml-5 list-disc text-sm">
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<<<<<<< HEAD
    <!-- Formulaire de modification -->
=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Nom -->
<<<<<<< HEAD
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-600">Nom</label>
            <input type="text" name="name" id="name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $user->name }}" required>
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-600">Email</label>
            <input type="email" name="email" id="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $user->email }}" required>
        </div>

        <!-- Mot de passe (facultatif) -->
        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-600">Mot de passe</label>
            <input type="password" name="password" id="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Confirmation du mot de passe -->
        <div class="mb-4">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-600">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Boutons -->
        <div class="flex items-center justify-between">
            <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400">Mettre à jour l'utilisateur</button>
            <a href="{{ route('users.index') }}" class="bg-red-400 text-white px-6 py-2 text-decoration-none hover:bg-red-600">Annuler</a>
=======
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="name" class="block text-lg font-medium text-gray-700 mb-2">Nom</label>
            <input type="text" 
                   name="name" 
                   id="name" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" 
                   required 
                   value="{{ old('name', $user->name) }}">
        </div>

        <!-- Email -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="email" class="block text-lg font-medium text-gray-700 mb-2">Email</label>
            <input type="email" 
                   name="email" 
                   id="email" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" 
                   required 
                   value="{{ old('email', $user->email) }}">
        </div>

        <!-- Mot de passe -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="password" class="block text-lg font-medium text-gray-700 mb-2">Mot de passe (laisser vide pour ne pas modifier)</label>
            <input type="password" 
                   name="password" 
                   id="password" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
        </div>

        <!-- Confirmation mot de passe -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="password_confirmation" class="block text-lg font-medium text-gray-700 mb-2">Confirmer le mot de passe</label>
            <input type="password" 
                   name="password_confirmation" 
                   id="password_confirmation" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
        </div>

        <!-- Boutons -->
        <div class="flex items-center justify-between mt-6">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-3 rounded-md shadow-sm transition duration-150">
                Mettre à jour l'utilisateur
            </button>
            <a href="{{ route('users.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-md shadow-sm transition duration-150">
                Annuler
            </a>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
        </div>
    </form>
</div>
@endsection
