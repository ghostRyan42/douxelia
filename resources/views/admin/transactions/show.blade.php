@extends('layouts.admin')

@section('content')
    <div class="w-full min-h-screen bg-gray-100 py-8">
        <div class="bg-white shadow-sm justify-center rounded p-4 sm:p-6 flex items-center gap-4 mb-2">
            <h2 class="text-2xl font-bold text-gray-800">Détails de la Transaction #{{ $transaction->id }}</h2>
        </div>

        <div class="w-full max-w-7xl bg-white rounded-lg p-8">
            <!-- Détails de la transaction -->
<<<<<<< HEAD
            <div class="flex justify-between gap-6 text-lg">
                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">Utilisateur:</strong>
                    <span class="text-gray-900 font-medium">{{ $transaction->payment->user }}</span>
                </div>
=======
            <div class="flex flex-col justify-between gap-6 text-lg">
    
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">Montant:</strong>
                    <span class="text-gray-900 font-medium">{{ number_format($transaction->amount, 0, ',', ' ') }} €</span>
                </div>
                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">Statut:</strong>
                    <span class="text-gray-900 font-medium">{{ $transaction->status }}</span>
                </div>
                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">Metadata:</strong>
                    <span class="text-gray-900 font-medium">{{ json_encode($transaction->metadata) }}</span>
                </div>
            </div>

            <!-- Lien Retour à la liste des transactions -->
            <div class="mt-8 text-right">
                <a href="{{ route('transactions.index') }}"
                    class="inline-block bg-gray-500 text-decoration-none text-white font-semibold px-8 py-3 rounded-lg transition duration-300 ease-in-out hover:bg-gray-600 ">
                    ⬅ Retour à la liste des transactions
                </a>
            </div>
        </div>
    </div>
@endsection
