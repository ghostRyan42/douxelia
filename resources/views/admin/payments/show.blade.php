@extends('layouts.admin')

@section('content')
<<<<<<< HEAD
    <div class="w-full min-h-screen bg-gray-100 py-8">
        <div class="bg-white shadow-sm justify-center rounded p-4 sm:p-6 flex items-center gap-4 mb-2">
            <h2 class="text-2xl font-bold text-gray-800">Détails du Paiement</h2>
        </div>

        <div class="w-full max-w-7xl bg-white rounded-lg p-8">
            <!-- Détails du paiement -->
            <div class="flex justify-between gap-6 text-lg">
                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">ID:</strong>
                    <span class="text-gray-900 font-medium">{{ $payment->id }}</span>
                </div>
                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">Montant:</strong>
                    <span class="text-gray-900 font-medium">{{ number_format($payment->amount, 0, ',', ' ') }} €</span>
                </div>

                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">Statut:</strong>
                    <span class="text-gray-900 font-medium">{{ $payment->status }}</span>
                </div>

                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">Date:</strong>
                    <span class="text-gray-900 font-medium">{{ $payment->created_at->format('d/m/Y H:i') }}</span>
                </div>

            </div>
            <div class="flex items-center my-5  space-x-3">
                <strong class="text-gray-600 w-40">Méthode de Paiement:</strong>
                <span class="text-gray-900 font-medium">{{ $payment->payment_method }}</span>
            </div>

            <!-- Lien Retour à la liste des paiements -->
            <div class="mt-8 text-right">
                <a href="{{ route('payments.index') }}" 
                    class="inline-block bg-gray-500 text-decoration-none text-white font-semibold px-8 py-3 rounded-lg transition duration-300 ease-in-out hover:bg-gray-600">
                    ⬅ Retour à la liste des paiements
                </a>
            </div>
        </div>
    </div>
=======
<div class="w-full min-h-screen bg-gray-100 py-8">
    <div class="bg-white shadow-sm justify-center rounded p-4 sm:p-6 flex items-center gap-4 mb-2">
        <h2 class="text-2xl font-bold text-gray-800">Détails du Paiement</h2>
    </div>
    
    <div class="w-full max-w-7xl bg-white rounded-lg p-8">
        <div class="flex flex-col justify-between gap-6 text-lg flex-wrap">
            <div class="flex items-center space-x-3">
                <strong class="text-gray-600 w-40">ID:</strong>
                <span class="text-gray-900 font-medium">{{ $payment->id }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <strong class="text-gray-600 w-40">Montant:</strong>
                <span class="text-gray-900 font-medium">{{ number_format($payment->amount, 0, ',', ' ') }} €</span>
            </div>
            <div class="flex items-center space-x-3">
                <strong class="text-gray-600 w-40">Statut:</strong>
                <span class="text-gray-900 font-medium">{{ $payment->status }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <strong class="text-gray-600 w-40">Date:</strong>
                <span class="text-gray-900 font-medium">{{ $payment->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        <div class="mt-6">
            <strong class="text-gray-600 text-lg">Méthode de Paiement :</strong>
            <p class="text-gray-800 bg-gray-50 p-5 rounded-lg border border-gray-200 mt-2">
                {{ $payment->payment_method ?? 'Non spécifiée' }}
            </p>
        </div>

        <div class="mt-8 text-right">
            <a href="{{ route('payments.index') }}" 
               class="inline-block bg-gray-500 text-white font-semibold px-8 py-3 rounded-lg transition duration-300 ease-in-out hover:bg-gray-600 shadow-md">
                ⬅ Retour à la liste des paiements
            </a>
        </div>
    </div>
</div>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
@endsection
