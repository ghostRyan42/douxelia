@extends('layouts.admin')

@section('content')
    <div class="container mx-auto py-6">
        <h1 class="text-2xl font-semibold text-gray-900 mb-4">Détails du Paiement</h1>

        <div class="bg-white shadow-md rounded-lg p-6">
            <p><strong>ID :</strong> {{ $payment->id }}</p>
            <p><strong>Montant :</strong> {{ $payment->amount }} €</p>
            <p><strong>Statut :</strong> {{ $payment->status }}</p>
            <p><strong>Date :</strong> {{ $payment->created_at->format('d/m/Y H:i') }}</p>
            <p><strong>Méthode de Paiement :</strong> {{ $payment->payment_method }}</p>
        </div>

        <div class="mt-4">
            <a href="{{ route('payments.index') }}" class="bg-indigo-600 text-white py-2 px-4 rounded hover:bg-indigo-700">Retour à la liste</a>
        </div>
    </div>
@endsection
