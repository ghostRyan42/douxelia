@extends('layouts.admin')

@section('content')
<<<<<<< HEAD
<div class="mx-auto bg-white rounded-lg p-6">

    <h2 class="text-2xl text-center uppercase font-semibold text-decoration-underline text-gray-800 mb-6">Ajouter un Paiement</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
            <ul>
=======
<div class="container mx-auto p-8 bg-white rounded-lg shadow-md">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Ajouter un Paiement</h2>
        <a href="{{ route('payments.index') }}" class="btn btn-dark rounded d-inline flex items-center text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left w-5 h-5 mr-1"></i>
            Retour aux paiements
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
            <ul class="list-disc list-inside">
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<<<<<<< HEAD
    <form action="{{ route('payments.store') }}" method="POST">
        @csrf

        <!-- Sélection de la commande -->
        <div class="mb-4 relative">
            <label for="order_id" class="block text-sm font-medium text-gray-600">Commande</label>
            <select id="order_id" name="order_id" class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-md appearance-none focus:outline-none focus:border-blue-500" required>
=======
    <form action="{{ route('payments.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Sélection de la commande -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="order_id" class="block text-lg font-medium text-gray-700 mb-2">Commande</label>
            <select id="order_id" name="order_id" class="block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" required>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                <option value="">-- Sélectionner une commande --</option>
                @foreach ($orders as $order)
                    <option value="{{ $order->id }}" @selected(old('order_id') == $order->id)>
                        Commande #{{ $order->id }} - {{ $order->customer_name ?? 'Client inconnu' }}
                    </option>
                @endforeach
            </select>
<<<<<<< HEAD
            <div class="absolute inset-y-0 right-0 top-6 flex items-center px-2 pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </div>
        </div>

        <!-- Montant -->
        <div class="mb-4">
            <label for="amount" class="block text-sm font-medium text-gray-600">Montant</label>
            <input type="text" id="amount" name="amount" value="{{ old('amount') }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <!-- Statut du paiement -->
        <div class="mb-4 relative">
            <label for="status" class="block text-sm font-medium text-gray-600">Statut</label>
            <select id="status" name="status" class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-md appearance-none focus:outline-none focus:border-blue-500" required>
=======
        </div>

        <!-- Montant -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="amount" class="block text-lg font-medium text-gray-700 mb-2">Montant</label>
            <input type="text" id="amount" name="amount" value="{{ old('amount') }}" class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" required placeholder="Entrez le montant du paiement">
        </div>

        <!-- Statut du paiement -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="status" class="block text-lg font-medium text-gray-700 mb-2">Statut</label>
            <select id="status" name="status" class="block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" required>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                @foreach ($paymentStatuses as $status)
                    <option value="{{ $status->value }}" @selected(old('status') == $status->value)>
                        {{ ucfirst(str_replace('_', ' ', $status->name)) }}
                    </option>
                @endforeach
            </select>
<<<<<<< HEAD
            <div class="absolute inset-y-0 right-0 top-6 flex items-center px-2 pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </div>
        </div>

        <!-- Méthode de paiement -->
        <div class="mb-4 relative">
            <label for="payment_method" class="block text-sm font-medium text-gray-600">Méthode de Paiement</label>
            <select id="payment_method" name="payment_method" class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-md appearance-none focus:outline-none focus:border-blue-500" required>
=======
        </div>

        <!-- Méthode de paiement -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="payment_method" class="block text-lg font-medium text-gray-700 mb-2">Méthode de Paiement</label>
            <select id="payment_method" name="payment_method" class="block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" required>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                @foreach ($paymentMethods as $method)
                    <option value="{{ $method->value }}" @selected(old('payment_method') == $method->value)>
                        {{ $method->label() }}
                    </option>
                @endforeach
            </select>
<<<<<<< HEAD
            <div class="absolute inset-y-0 right-0 top-6 flex items-center px-2 pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </div>
        </div>

        <!-- Boutons de soumission -->
        <div class="flex justify-between items-center">
            <button type="submit" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">Ajouter le Paiement</button>
            <a href="{{ route('payments.index') }}" class="bg-red-400 text-decoration-none text-white px-6 py-2  hover:bg-red-600">Annuler</a>
        </div>
    </form>

=======
        </div>

        <!-- Boutons -->
        <div class="flex justify-end gap-4 pt-4">
            <a href="{{ route('payments.index') }}" class="inline-flex items-center px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">Annuler</a>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">Ajouter le Paiement</button>
        </div>
    </form>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
</div>
@endsection
