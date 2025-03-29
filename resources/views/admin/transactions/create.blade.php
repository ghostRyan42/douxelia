@extends('layouts.admin')

@section('content')
<div class="mx-auto bg-white rounded-lg p-6">
    <h2 class="text-2xl font-semibold text-center uppercase text-decoration-underline text-gray-700">Créer une nouvelle Transaction</h2>

    <!-- Formulaire pour créer une nouvelle transaction -->
    <form action="{{ route('transactions.store') }}" method="POST" class="mt-6">
        @csrf

        <!-- Sélection du paiement -->
        <div class="mb-4 relative">
            <label for="payment_id" class="block text-sm font-medium text-gray-600">Paiement</label>
            <select name="payment_id" id="payment_id" class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-md appearance-none focus:outline-none focus:border-blue-500" required>
                <option value="">Sélectionnez un paiement</option>
                @foreach ($payments as $payment)
                    <option value="{{ $payment->id }}" {{ old('payment_id') == $payment->id ? 'selected' : '' }}>{{ $payment->id }}</option>
                @endforeach
            </select>
            @error('payment_id')
                <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Montant -->
        <div class="mb-4">
            <label for="amount" class="block text-sm font-medium text-gray-600">Montant</label>
            <input type="number" name="amount" id="amount" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('amount') }}" required>
            @error('amount')
                <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Statut -->
        <div class="mb-4 relative">
            <label for="status" class="block text-sm font-medium text-gray-600">Statut</label>
            <select name="status" id="status" class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-md appearance-none focus:outline-none focus:border-blue-500" required>
                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Complétée</option>
                <option value="canceled" {{ old('status') == 'canceled' ? 'selected' : '' }}>Annulée</option>
            </select>
            @error('status')
                <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Données supplémentaires -->
        <div class="mb-4">
            <label for="metadata" class="block text-sm font-medium text-gray-600">Données supplémentaires</label>
            <textarea name="metadata" id="metadata" rows="4" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('metadata') }}</textarea>
            @error('metadata')
                <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Créer la Transaction</button>
            <button type="button" class="bg-red-400 text-white px-6 py-2 rounded-lg hover:bg-red-600" onclick="window.history.back()">Annuler</button>
        </div>
    </form>
</div>
@endsection
