@extends('layouts.admin')

@section('content')
    <div class="container mx-auto py-6">
        <h1 class="text-2xl font-semibold text-gray-900 mb-4">Ajouter un Paiement</h1>

        <form action="{{ route('payments.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-6">
            @csrf

            <!-- Sélection de la commande -->
            <div class="mb-4">
                <label for="order_id" class="block text-sm font-medium text-gray-700">Commande</label>
                <select id="order_id" name="order_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <option value="">-- Sélectionner une commande --</option>
                    @foreach ($orders as $order)
                        <option value="{{ $order->id }}" @selected(old('order_id') == $order->id)>
                            Commande #{{ $order->id }} - {{ $order->customer_name ?? 'Client inconnu' }}
                        </option>
                    @endforeach
                </select>
                @error('order_id')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Montant -->
            <div class="mb-4">
                <label for="amount" class="block text-sm font-medium text-gray-700">Montant</label>
                <input type="text" id="amount" name="amount" value="{{ old('amount') }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                @error('amount')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Statut du paiement -->
            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700">Statut</label>
                <select id="status" name="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    @foreach ($paymentStatuses as $status)
                        <option value="{{ $status->value }}" @selected(old('status') == $status->value)>
                            {{ ucfirst(str_replace('_', ' ', $status->name)) }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Méthode de paiement -->
            <div class="mb-4">
                <label for="payment_method" class="block text-sm font-medium text-gray-700">Méthode de Paiement</label>
                <select id="payment_method" name="payment_method" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    @foreach ($paymentMethods as $method)
                        <option value="{{ $method->value }}" @selected(old('payment_method') == $method->value)>
                            {{ $method->label() }}
                        </option>
                    @endforeach
                </select>
                @error('payment_method')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-indigo-600 text-white py-2 px-4 rounded hover:bg-indigo-700">Ajouter le Paiement</button>
                <a href="{{ route('payments.index') }}" class="ml-4 text-gray-500 hover:text-gray-700">Annuler</a>
            </div>
        </form>
    </div>
@endsection
