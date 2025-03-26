@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white rounded-lg p-6">
    <h2 class="text-2xl font-semibold text-gray-700">Modifier la Transaction #{{ $transaction->id }}</h2>

    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST" class="mt-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="payment_id" class="block text-sm font-medium text-gray-600">Paiement</label>
            <select name="payment_id" id="payment_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="{{ $transaction->payment_id }}" selected>{{ $transaction->payment->id }} - {{ $transaction->payment->user->name }}</option>
                @foreach ($payments as $payment)
                    <option value="{{ $payment->id }}">{{ $payment->id }} - {{ $payment->user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="amount" class="block text-sm font-medium text-gray-600">Montant</label>
            <input type="number" name="amount" id="amount" value="{{ $transaction->amount }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-600">Statut</label>
            <select name="status" id="status" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="pending" @if($transaction->status == 'pending') selected @endif>En attente</option>
                <option value="completed" @if($transaction->status == 'completed') selected @endif>Complétée</option>
                <option value="canceled" @if($transaction->status == 'canceled') selected @endif>Annulée</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="metadata" class="block text-sm font-medium text-gray-600">Données supplémentaires</label>
            <textarea name="metadata" id="metadata" rows="4" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ json_encode($transaction->metadata) }}</textarea>
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Mettre à jour la Transaction</button>
            <a href="{{ route('transactions.index') }}" class="text-gray-500 hover:text-gray-700">Annuler</a>
        </div>
    </form>
</div>
@endsection
