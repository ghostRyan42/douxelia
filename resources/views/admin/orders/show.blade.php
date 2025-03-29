@extends('layouts.admin')

@section('content')
<div class="w-full min-h-screen bg-gray-100 py-8">
    <div class="bg-white shadow-sm justify-center rounded p-4 sm:p-6 flex items-center gap-4 mb-2">
        <h2 class="text-2xl font-bold text-gray-800">Détails de la commande #{{ $order->id }}</h2>
    </div>

    <div class="w-full max-w-7xl bg-white rounded-lg p-8">
        <div class="flex justify-between gap-6 text-lg">
            <div class="flex items-center space-x-3">
                <strong class="text-gray-600 w-40">Nom de l'utilisateur:</strong>
                <span class="text-gray-900 font-medium">{{ $order->user->name }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <strong class="text-gray-600 w-40">Statut:</strong>
                <span class="text-gray-900 font-medium">{{ $order->status }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <strong class="text-gray-600 w-40">Total:</strong>
                <span class="text-gray-900 font-medium">{{ $order->total_price }} €</span>
            </div>
        </div>

        <div class=" flex justify-between  items-center mt-6">
            <strong class="text-gray-600 text-lg">Articles de la commande:</strong>
            <ul class="list-disc ml-6 mt-2">
                @foreach ($order->orderItems as $item)
                    <li class="text-gray-800">{{ $item->product->name }} ({{ $item->quantity }} x {{ $item->price }} €)</li>
                @endforeach
            </ul>
            <div class=" flex items-center gap-1 justify-center">
                <strong class="text-gray-600 text-lg">Paiement:</strong>
                <p class="text-gray-800 pt-3">{{ $order->payment ? 'Payé' : 'Non payé' }}</p>
            </div>
        </div>


        <div class="mt-8 text-right">
            <a href="{{ route('orders.index') }}" 
               class="inline-block bg-gray-500 text-decoration-none text-white font-semibold px-8 py-3 rounded-lg transition duration-300 ease-in-out hover:bg-gray-600 shadow-md">
                ⬅ Retour à la liste des commandes
            </a>
        </div>
    </div>
</div>
@endsection
