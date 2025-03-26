@extends('layouts.admin')

@section('content')
    <div class="bg-gray-100 p-6">
        <h2 class="text-2xl font-semibold text-gray-900">Tableau de bord Admin</h2>
        <p class="mt-4 text-gray-700">Bienvenue dans le tableau de bord de l'administrateur.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-semibold">📦 Produits</h3>
                <p class="text-gray-500">Gérez les produits en stock</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-semibold">🛒 Commandes</h3>
                <p class="text-gray-500">Suivez les commandes des clients</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-semibold">👥 Utilisateurs</h3>
                <p class="text-gray-500">Gérez les comptes utilisateurs</p>
            </div>
        </div>
    </div>
@endsection
