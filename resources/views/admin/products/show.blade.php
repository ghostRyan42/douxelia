@extends('layouts.admin')

@section('content')
    <div class="w-full min-h-screen bg-gray-100 py-8">
        <div class="bg-white shadow-sm justify-center rounded p-4 sm:p-6 flex items-center gap-4 mb-2">
            <h2 class="text-2xl font-bold text-gray-800">Détails du produit: {{ $product->name }}</h2>
        </div>

        <div class="w-full max-w-7xl bg-white rounded-lg p-8">
            <!-- Détails du produit -->
            <div class="flex justify-between gap-6 text-lg">
                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">Prix:</strong>
                    <span class="text-gray-900 font-medium">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">Catégorie:</strong>
                    <span class="text-gray-900 font-medium">{{ $product->category->name }}</span>
                </div>

                <div class="">
                    <strong class="text-gray-600 text-lg">Description:</strong>
                    <p class="text-gray-800 mt-2">{{ $product->description }}</p>
                </div>
                <div class="">
                    <strong class="text-gray-600 text-lg">Statut:</strong>
                    <p class="text-gray-800 mt-2">{{ $product->status }}</p>
                </div>
            </div>

            <!-- Lien Retour à la liste des produits -->
            <div class="mt-8 text-right">
                <a href="{{ route('products.index') }}"
                    class="inline-block bg-gray-500 text-decoration-none text-white font-semibold px-8 py-3 rounded-lg transition duration-300 ease-in-out hover:bg-gray-600 ">
                    ⬅ Retour à la liste des produits
                </a>
            </div>
        </div>
    </div>
@endsection
