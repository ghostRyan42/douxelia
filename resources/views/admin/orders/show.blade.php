@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white rounded-lg p-6">
    <h2 class="text-2xl font-semibold text-gray-700">Détails de la commande #{{ $order->id }}</h2>

    <div class="mt-6">
        <label class="block text-sm font-medium text-gray-600">Nom de l'utilisateur</label>
        <p class="text-gray-800">{{ $order->user->name }}</p>
    </div>

    <div class="mt-4">
        <label class="block text-sm font-medium text-gray-600">Statut</label>
        <p class="text-gray-800">{{ $order->status }}</p>
    </div>

    <div class="mt-4">
        <label class="block text-sm font-medium text-gray-600">Total</label>
        <p class="text-gray-800">{{ $order->total_price }} €</p>
    </div>

    <div class="mt-4">
        <label class="block text-sm font-medium text-gray-600">Articles de la commande</label>
        <ul class="list-disc ml-6">
            @foreach ($order->orderItems as $item)
                <li class="text-gray-800">{{ $item->product->name }} ({{ $item->quantity }} x {{ $item->price }} €)</li>
            @endforeach
        </ul>
    </div>

    <div class="mt-4">
        <label class="block text-sm font-medium text-gray-600">Paiement</label>
        <p class="text-gray-800">{{ $order->payment ? 'Payé' : 'Non payé' }}</p>
    </div>

    <div class="mt-6">
        <a href="{{ route('orders.index') }}" class="bg-gray-500 text-white px-4 py-2 hover:bg-gray-600">Retour à la liste des commandes</a>
    </div>
</div>
@endsection
