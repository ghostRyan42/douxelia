@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white rounded-lg p-6 shadow-md">
    <h2 class="text-2xl font-semibold text-gray-700 mb-6">Créer une nouvelle commande</h2>

    <form action="{{ route('orders.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Utilisateur -->
        <div class="mb-4">
            <label for="user_id" class="block text-sm font-medium text-gray-600">Utilisateur</label>
            <select name="user_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="">Sélectionnez un utilisateur</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Statut -->
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-600">Statut</label>
            <select name="status" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                {{-- Les statuts viennent de l'énumération : « Complétée » n'en a
                     jamais fait partie, et l'enregistrer rendait la commande
                     illisible partout où son statut est affiché. --}}
                @foreach (\App\Enums\OrderStatus::cases() as $status)
                    <option value="{{ $status->value }}">{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>

        <!-- Total -->
        <div class="mb-4">
            <label for="total_price" class="block text-sm font-medium text-gray-600">Total</label>
            <input type="number" name="total_price" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <!-- Boutons -->
        <div class="flex space-x-4">
            <a href="{{ route('orders.index') }}" class="bg-gray-500 text-white px-4 py-2 text-decoration-none hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-400">
                Annuler
            </a>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400">
                Créer la commande
            </button>
        </div>
    </form>
</div>
@endsection
