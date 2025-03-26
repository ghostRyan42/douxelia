@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white rounded-lg p-6">
    <h2 class="text-2xl font-semibold text-gray-700">Créer une nouvelle Transaction</h2>

    <!-- Formulaire pour créer une nouvelle transaction -->
    <form action="{{ route('transactions.store') }}" method="POST" class="mt-6">
        @csrf

        <!-- Sélection du paiement -->
        <div class="mb-4">
            <label for="payment_id" class="block text-sm font-medium text-gray-600">Paiement</label>
            <select name="payment_id" id="payment_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="">Sélectionnez un paiement</option>
                @foreach ($payments as $payment)
                    <option value="{{ $payment->id }}">{{ $payment->id }}</option>
                @endforeach
            </select>
        </div>

        <!-- Montant -->
        <div class="mb-4">
            <label for="amount" class="block text-sm font-medium text-gray-600">Montant</label>
            <input type="number" name="amount" id="amount" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <!-- Statut -->
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-600">Statut</label>
            <select name="status" id="status" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="pending">En attente</option>
                <option value="completed">Complétée</option>
                <option value="canceled">Annulée</option>
            </select>
        </div>

        <!-- Données supplémentaires -->
        <div class="mb-4">
            <label for="metadata" class="block text-sm font-medium text-gray-600">Données supplémentaires</label>
            <textarea name="metadata" id="metadata" rows="4" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Créer la Transaction</button>
            <a href="{{ route('transactions.index') }}" class="text-gray-500 hover:text-gray-700">Annuler</a>
        </div>
    </form>
</div>
@endsection
