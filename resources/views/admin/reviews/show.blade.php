@extends('layouts.admin')

@section('content')
<div class="w-full min-h-screen bg-gray-100  py-8">
    <div class="bg-white shadow-sm justify-center rounded p-4 sm:p-6 flex items-center gap-4 mb-2">
    
        <h2 class="text-2xl font-bold text-gray-800">Détails avis</h2>
    </div>
    
        <div class="w-full max-w-7xl bg-white rounded-lg p-8 ">

        <div class="flex justify-between items-center gap-6 text-lg">
            <div class="flex items-center space-x-3">
                <strong class="text-gray-600 w-40"> Produit:</strong>
                <span class="text-gray-900 font-medium">{{ $review->product->name }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <strong class="text-gray-600 w-40">👤 Utilisateur:</strong>
                <span class="text-gray-900 font-medium">{{ $review->user->name }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <strong class="text-gray-600 w-40"> Note:</strong>
                <span class="text-yellow-500 text-2xl font-bold">{{ $review->rating }} / 5</span>
            </div>
        </div>

        <div class="mt-6">
            <strong class="text-gray-600 text-lg">💬 Commentaire:</strong>
            <p class="text-gray-800 bg-gray-50 p-5 rounded-lg border border-gray-200 mt-2">
                {{ $review->comment }}
            </p>
        </div>

        <div class="mt-8 text-right">
            <a href="{{ route('reviews.index') }}" 
               class="inline-block bg-gray-500 text-decoration-none text-white font-semibold px-8 py-3 rounded-lg transition duration-300 ease-in-out hover:bg-gray-600 shadow-md">
                ⬅ Retour à la liste des avis
            </a>
        </div>
    </div>
</div>
@endsection
