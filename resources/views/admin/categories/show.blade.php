@extends('layouts.admin')

@section('content')
<div class="w-full min-h-screen bg-gray-100 py-8">
    <div class="bg-white shadow-sm justify-center rounded p-4 sm:p-6 flex items-center gap-4 mb-2">
        <h2 class="text-2xl font-bold text-gray-800">Détails de la catégorie : {{ $category->name }}</h2>
    </div>
    
    <div class="w-full max-w-7xl bg-white rounded-lg p-8">

        <div class="flex justify-between items-center gap-6 text-lg">
            <div class="flex items-center space-x-3">
                <strong class="text-gray-600 w-40">Nom de la catégorie:</strong>
                <span class="text-gray-900 font-medium">{{ $category->name }}</span>
            </div>
        </div>

        <div class="mt-6">
            <strong class="text-gray-600 text-lg">Description:</strong>
            <p class="text-gray-800 bg-gray-50 p-5 rounded-lg border border-gray-200 mt-2">
                {{ $category->description ?? 'Aucune description disponible' }}
            </p>
        </div>

        <div class="mt-6">
            <strong class="text-gray-600 text-lg">Image actuelle:</strong>
            <div class="mt-2">
                @if ($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}" alt="Image" class="w-24 h-24 object-cover rounded-lg border">
                @else
                    <p class="text-gray-500">Pas d'image</p>
                @endif
            </div>
        </div>

        <div class="mt-8 text-right">
            <a href="{{ route('categories.index') }}" 
               class="inline-block bg-gray-500 text-decoration-none text-white font-semibold px-8 py-3 rounded-lg transition duration-300 ease-in-out hover:bg-gray-600 shadow-md">
                ⬅ Retour à la liste des catégories
            </a>
        </div>
    </div>
</div>
@endsection
