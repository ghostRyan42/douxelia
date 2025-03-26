@extends('layouts.admin')

@section('content')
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
@endsection
