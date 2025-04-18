@extends('layouts.admin')

@section('content')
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
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('payments.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Sélection de la commande -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="order_id" class="block text-lg font-medium text-gray-700 mb-2">Commande</label>
            <select id="order_id" name="order_id" class="block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" required>
                <option value="">-- Sélectionner une commande --</option>
                @foreach ($orders as $order)
                    <option value="{{ $order->id }}" @selected(old('order_id') == $order->id)>
                        Commande #{{ $order->id }} - {{ $order->customer_name ?? 'Client inconnu' }}
                    </option>
                @endforeach
            </select>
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
                @foreach ($paymentStatuses as $status)
                    <option value="{{ $status->value }}" @selected(old('status') == $status->value)>
                        {{ ucfirst(str_replace('_', ' ', $status->name)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Méthode de paiement -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="payment_method" class="block text-lg font-medium text-gray-700 mb-2">Méthode de Paiement</label>
            <select id="payment_method" name="payment_method" class="block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" required>
                @foreach ($paymentMethods as $method)
                    <option value="{{ $method->value }}" @selected(old('payment_method') == $method->value)>
                        {{ $method->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Boutons -->
        <div class="flex justify-end gap-4 pt-4">
            <a href="{{ route('payments.index') }}" class="inline-flex items-center px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">Annuler</a>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">Ajouter le Paiement</button>
        </div>
    </form>
</div>
@endsection
