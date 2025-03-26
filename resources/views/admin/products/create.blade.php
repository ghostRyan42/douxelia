@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white shadow-lg rounded-lg p-6">

    <h2 class="text-2xl font-semibold text-gray-700 mb-6">Ajouter un Produit</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Nom du produit -->
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-600">Nom du Produit</label>
            <input type="text" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" id="name" name="name" required value="{{ old('name') }}">
        </div>

        <!-- Catégorie -->
        <div class="mb-4">
            <label for="category_id" class="block text-sm font-medium text-gray-600">Catégorie</label>
            <select class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" id="category_id" name="category_id" required>
                <option value="">Sélectionner une catégorie</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-600">Description</label>
            <textarea class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" id="description" name="description" rows="4">{{ old('description') }}</textarea>
        </div>

        <!-- Prix -->
        <div class="mb-4">
            <label for="price" class="block text-sm font-medium text-gray-600">Prix</label>
            <input type="number" step="0.01" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" id="price" name="price" required value="{{ old('price') }}">
        </div>

        <!-- Stock -->
        <div class="mb-4">
            <label for="stock" class="block text-sm font-medium text-gray-600">Stock</label>
            <input type="number" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" id="stock" name="stock" required value="{{ old('stock') }}">
        </div>

        <!-- Statut -->
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-600">Statut</label>
            <select class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" id="status" name="status">
                <option value="disponible" selected>Disponible</option>
                <option value="indisponible">Indisponible</option>
            </select>
        </div>

        <!-- Image -->
        <div class="mb-4">
            <label for="image" class="block text-sm font-medium text-gray-600">Image du Produit</label>
            <input type="file" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" id="image" name="image" accept="image/*">
        </div>

        <!-- Bouton de soumission -->
        <div class="flex justify-end">
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">Ajouter Produit</button>
        </div>
    </form>

</div>
@endsection
