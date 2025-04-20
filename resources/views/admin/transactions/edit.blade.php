@extends('layouts.admin')

@section('content')
<<<<<<< HEAD
<div class="mx-auto bg-white rounded-lg p-6">
    <h2 class="text-2xl font-semibold text-gray-700">Modifier la Transaction #{{ $transaction->id }}</h2>

    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST" class="mt-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="payment_id" class="block text-sm font-medium text-gray-600">Paiement</label>
            <select name="payment_id" id="payment_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="{{ $transaction->payment_id }}" selected>{{ $transaction->payment->id }}</option>
                @foreach ($payments as $payment)
                    <option value="{{ $payment->id }}">{{ $payment->id }}</option>
=======
<div class="container mx-auto p-8 bg-white rounded-lg shadow-md">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Modifier la Transaction #{{ $transaction->id }}</h2>
        <a href="{{ route('transactions.index') }}" class="btn btn-dark rounded d-inline flex items-center text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left w-5 h-5 mr-1"></i>
            Retour aux transactions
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
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Paiement -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="payment_id" class="block text-lg font-medium text-gray-700 mb-2">Paiement lié</label>
            <select name="payment_id" id="payment_id" class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                <option value="{{ $transaction->payment_id }}" selected>{{ $transaction->payment->id }}</option>
                @foreach ($payments as $payment)
                    @if($payment->id != $transaction->payment_id)
                        <option value="{{ $payment->id }}">{{ $payment->id }}</option>
                    @endif
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                @endforeach
            </select>
        </div>

<<<<<<< HEAD
        <div class="mb-4">
            <label for="amount" class="block text-sm font-medium text-gray-600">Montant</label>
            <input type="number" name="amount" id="amount" value="{{ $transaction->amount }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-600">Statut</label>
            <select name="status" id="status" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
=======
        <!-- Montant -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="amount" class="block text-lg font-medium text-gray-700 mb-2">Montant de la transaction</label>
            <input type="number" name="amount" id="amount" value="{{ $transaction->amount }}" class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>

        <!-- Statut -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="status" class="block text-lg font-medium text-gray-700 mb-2">Statut</label>
            <select name="status" id="status" class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                <option value="pending" @if($transaction->status == 'pending') selected @endif>En attente</option>
                <option value="completed" @if($transaction->status == 'completed') selected @endif>Complétée</option>
                <option value="canceled" @if($transaction->status == 'canceled') selected @endif>Annulée</option>
            </select>
        </div>

<<<<<<< HEAD
        <div class="mb-4">
            <label for="metadata" class="block text-sm font-medium text-gray-600">Données supplémentaires</label>
            <textarea name="metadata" id="metadata" rows="4" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ json_encode($transaction->metadata) }}</textarea>
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Mettre à jour la Transaction</button>
            <a href="{{ route('transactions.index') }}" class="bg-red-400 text-white px-6 py-2 text-decoration-none hover:bg-red-600">Annuler</a>
=======
        <!-- Métadonnées -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="metadata" class="block text-lg font-medium text-gray-700 mb-2">Données supplémentaires (JSON)</label>
            <textarea name="metadata" id="metadata" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ json_encode($transaction->metadata) }}</textarea>
            <p class="mt-2 text-sm text-gray-500">Vous pouvez y insérer des données additionnelles sous forme JSON.</p>
        </div>

        <!-- Boutons -->
        <div class="flex items-center justify-between pt-4">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-medium transition duration-150">
                Mettre à jour
            </button>
            <a href="{{ route('transactions.index') }}" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg font-medium transition duration-150">
                Annuler
            </a>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
        </div>
    </form>
</div>
@endsection
