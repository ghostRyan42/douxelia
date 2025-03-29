@extends('layouts.admin')

@section('content')
<div class=" w-full mx-auto bg-white rounded-lg p-6 shadow-sm">
    <h2 class="text-2xl font-semibold text-gray-700 mb-6">Modifier la commande #{{ $order->id }}</h2>

    <form action="{{ route('orders.update', $order->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Utilisateur (Readonly) -->
        <div class="mb-4">
            <label for="user_id" class="block text-sm font-medium text-gray-600">Utilisateur</label>
            <input type="text" value="{{ $order->user->name }}" class="w-full px-4 py-2 border rounded-lg bg-gray-100 cursor-not-allowed" readonly>
        </div>

        <!-- Statut -->
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-600">Statut</label>
            <div class="relative">
                <select name="status" class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-md appearance-none focus:outline-none focus:border-blue-500">
                    <option value="pending" @if($order->status == 'pending') selected @endif class="py-2">En attente</option>
                    <option value="completed" @if($order->status == 'completed') selected @endif class="py-2">Complétée</option>
                    <option value="canceled" @if($order->status == 'canceled') selected @endif class="py-2">Annulée</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total -->
        <div class="mb-4">
            <label for="total_price" class="block text-sm font-medium text-gray-600">Total</label>
            <input type="number" name="total_price" value="{{ $order->total_price }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <!-- Boutons -->
        <div class="flex justify-between space-x-4">
            <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400">
                Mettre à jour la commande
            </button>
            <a href="{{ route('orders.index') }}" class="bg-red-400 text-white px-4 py-2 text-decoration-none hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-gray-400">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
