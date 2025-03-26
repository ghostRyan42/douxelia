@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto mt-10">
    <div class="bg-white sm:rounded-lg p-6">
        <h2 class="text-2xl font-semibold text-gray-700 mb-4">Détails de l'Avis</h2>

        <div class="space-y-4">
            <div>
                <strong class="text-gray-700">Produit:</strong> {{ $review->product->name }}
            </div>
            <div>
                <strong class="text-gray-700">Utilisateur:</strong> {{ $review->user->name }}
            </div>
            <div>
                <strong class="text-gray-700">Note:</strong> {{ $review->rating }}
            </div>
            <div>
                <strong class="text-gray-700">Commentaire:</strong> {{ $review->comment }}
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('reviews.index') }}" class="bg-yellow-500 text-white px-4 py-2 text-decoration-none hover:bg-yellow-600">Retour à la liste des avis</a>
        </div>
    </div>
</div>
@endsection
