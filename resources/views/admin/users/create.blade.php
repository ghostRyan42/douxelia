@extends('layouts.admin')

@section('content')
<div class=" mx-auto  bg-white rounded-lg p-6">
    <h2 class="text-2xl font-semibold uppercase text-center text-decoration-underline text-gray-700">Créer un utilisateur</h2>

    <!-- Formulaire de création -->
    <form action="{{ route('users.store') }}" method="POST" class="mt-6">
        @csrf

        <!-- Nom -->
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-600">Nom</label>
            <input type="text" name="name" id="name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-600">Email</label>
            <input type="email" name="email" id="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <!-- Mot de passe -->
        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-600">Mot de passe</label>
            <input type="password" name="password" id="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <!-- Confirmation du mot de passe -->
        <div class="mb-4">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-600">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Créer l'utilisateur</button>
            <button type="button" class="bg-red-400 text-white px-6 py-2 rounded-lg hover:bg-red-600" onclick="window.history.back()">Annuler</button>
        </div>
    </form>
</div>
@endsection
