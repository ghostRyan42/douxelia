@extends('layouts.admin')

@section('content')
<<<<<<< HEAD
    <div class="container mx-auto py-6">
        <h1 class="text-2xl font-semibold text-gray-900 mb-4">Modifier le Paiement</h1>

        <form action="{{ route('payments.update', $payment->id) }}" method="POST" class="bg-white shadow-md rounded-lg p-6">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="amount" class="block text-sm font-medium text-gray-700">Montant</label>
                <input type="text" id="amount" name="amount" value="{{ old('amount', $payment->amount) }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                @error('amount')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700">Statut</label>
                <select id="status" name="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <option value="pending" @selected($payment->status == 'pending')>En attente</option>
                    <option value="paid" @selected($payment->status == 'paid')>Payé</option>
                    <option value="failed" @selected($payment->status == 'failed')>Échoué</option>
                </select>
                @error('status')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex justify-between mt-6">
                <button type="submit" class="bg-indigo-600 text-white py-2 px-4 rounded hover:bg-indigo-700">Mettre à jour</button>
                <a href="{{ route('payments.index') }}" class="bg-gray-500 text-white py-2 px-4 rounded hover:bg-gray-600">Annuler</a>
            </div>
        </form>
    </div>
=======
<div class="container mx-auto p-8 bg-white rounded-lg shadow-md">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Modifier le paiement : #{{ $payment->id }}</h2>
        <a href="{{ route('payments.index') }}" class="btn btn-dark rounded d-inline flex items-center text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left w-5 h-5 mr-1"></i>
            Retour aux paiements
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

    <form action="{{ route('payments.update', $payment->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Montant -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="amount" class="block text-lg font-medium text-gray-700 mb-2">Montant</label>
            <input type="text" id="amount" name="amount" value="{{ old('amount', $payment->amount) }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                   placeholder="Entrez le montant du paiement">
            @error('amount')
                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <!-- Statut -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="status" class="block text-lg font-medium text-gray-700 mb-2">Statut du paiement</label>
            <select id="status" name="status"
                    class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150">
                <option value="pending" @selected($payment->status === 'pending')>En attente</option>
                <option value="paid" @selected($payment->status === 'paid')>Payé</option>
                <option value="failed" @selected($payment->status === 'failed')>Échoué</option>
            </select>
            @error('status')
                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <!-- Boutons -->
        <div class="flex justify-end gap-4 mt-6">
            <a href="{{ route('payments.index') }}" class="bg-gray-500 text-white py-2 px-4 rounded hover:bg-gray-600 transition duration-150">
                Annuler
            </a>
            <button type="submit" class="bg-indigo-600 text-white py-2 px-6 rounded hover:bg-indigo-700 transition duration-150">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
@endsection
