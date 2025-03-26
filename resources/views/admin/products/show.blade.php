@extends('layouts.admin')

@section('content')
<div class="container mx-auto mt-10 px-4">

    <h2 class="text-3xl font-semibold text-gray-800 mb-6">{{ $product->name }}</h2>

    <!-- Affichage des détails du produit -->
    <div class="bg-white shadow-lg rounded-lg p-6 mb-6">
        <p class="text-lg text-gray-700"><strong>Prix :</strong> {{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
        <p class="text-lg text-gray-700"><strong>Catégorie :</strong> {{ $product->category->name }}</p>
        <p class="text-lg text-gray-700"><strong>Description :</strong> {{ $product->description }}</p>
    </div>

    <!-- Lien Retour à la liste des produits -->
    <a href="{{ route('products.index') }}" class="bg-gray-500 text-white px-6 py-2 text-decoration-none rounded-md hover:bg-gray-600 inline-block">Retour à la liste</a>
</div>
@endsection
