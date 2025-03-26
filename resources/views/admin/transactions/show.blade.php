@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white rounded-lg p-6">
    <h2 class="text-2xl font-semibold text-gray-700">Détails de la Transaction #{{ $transaction->id }}</h2>

    <div class="mt-6">
        <p class="text-sm text-gray-600"><strong>Utilisateur :</strong> {{ $transaction->payment->user->name }}</p>
        <p class="text-sm text-gray-600"><strong>Montant :</strong> {{ $transaction->amount }} €</p>
        <p class="text-sm text-gray-600"><strong>Statut :</strong> {{ $transaction->status }}</p>
        <p class="text-sm text-gray-600"><strong>Metadata :</strong> {{ json_encode($transaction->metadata) }}</p>
    </div>

    <div class="mt-6">
        <a href="{{ route('transactions.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Retour à la liste</a>
    </div>
</div>
@endsection
