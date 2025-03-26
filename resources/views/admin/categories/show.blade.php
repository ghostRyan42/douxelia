@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white rounded-lg p-6">
    <h2 class="text-2xl font-semibold text-gray-700">Détails de la catégorie : {{ $category->name }}</h2>

    <div class="mt-6">
        <label class="block text-sm font-medium text-gray-600">Nom de la catégorie</label>
        <p class="text-gray-800">{{ $category->name }}</p>
    </div>

    <div class="mt-4">
        <label class="block text-sm font-medium text-gray-600">Description</label>
        <p class="text-gray-800">{{ $category->description ?? 'Aucune description disponible' }}</p>
    </div>

    <div class="mt-4">
        <label class="block text-sm font-medium text-gray-600">Image actuelle</label>
        @if ($category->image)
            <img src="{{ asset('storage/' . $category->image) }}" alt="Image" class="w-24 h-24 object-cover mt-2 rounded-lg border">
        @else
            <p class="text-gray-500">Pas d'image</p>
        @endif
    </div>

    <div class="mt-6">
        <a href="{{ route('categories.index') }}" class="bg-gray-500 text-white px-4 py-2 hover:bg-gray-600">Retour à la liste des catégories</a>
    </div>
</div>
@endsection
