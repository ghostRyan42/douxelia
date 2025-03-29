@extends('layouts.admin')

@section('content')
<div class="mx-auto bg-white rounded-lg p-6">
    <h2 class="text-2xl font-semibold text-decoration-underline uppercase text-center text-gray-700">Modifier la catégorie : {{ $category->name }}</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="mt-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-600">Nom de la catégorie</label>
            <input type="text" name="name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required value="{{ old('name', $category->name) }}">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-600">Description</label>
            <textarea name="description" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label for="image" class="block text-sm font-medium text-gray-600">Image actuelle</label>
            @if ($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" alt="Image" class="w-24 h-24 object-cover mt-2 rounded-lg border">
            @else
                <p class="text-gray-500">Pas d'image</p>
            @endif
        </div>

        <div class="mb-4">
            <label for="image" class="block text-sm font-medium text-gray-600">Changer l'image</label>
            <input type="file" name="image" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="flex justify-between">
            <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Mettre à jour</button>
            <a href="{{ route('categories.index') }}" class="bg-red-400 text-white px-4 py-2 text-decoration-none hover:bg-red-600">Annuler</a>
        </div>
    </form>
</div>
@endsection