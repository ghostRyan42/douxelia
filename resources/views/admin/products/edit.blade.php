@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white rounded-lg p-6">

    <h2 class="text-2xl font-semibold text-gray-700 mb-6">Modifier le Produit</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Nom du produit -->
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-600">Nom du Produit</label>
            <input type="text" id="name" name="name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('name', $product->name) }}" required>
        </div>

        <!-- Catégorie -->
        <div class="mb-4">
            <label for="category_id" class="block text-sm font-medium text-gray-600">Catégorie</label>
            <select id="category_id" name="category_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-600">Description</label>
            <textarea id="description" name="description" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="4">{{ old('description', $product->description) }}</textarea>
        </div>

        <!-- Prix -->
        <div class="mb-4">
            <label for="price" class="block text-sm font-medium text-gray-600">Prix</label>
            <input type="number" step="0.01" id="price" name="price" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('price', $product->price) }}" required>
        </div>

        <!-- Stock -->
        <div class="mb-4">
            <label for="stock" class="block text-sm font-medium text-gray-600">Stock</label>
            <input type="number" id="stock" name="stock" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('stock', $product->stock) }}" required>
        </div>

        <!-- Statut -->
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-600">Statut</label>
            <select id="status" name="status" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="disponible" {{ $product->status == 'disponible' ? 'selected' : '' }}>Disponible</option>
                <option value="indisponible" {{ $product->status == 'indisponible' ? 'selected' : '' }}>Indisponible</option>
            </select>
        </div>

        <!-- Image actuelle -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-600">Image Actuelle</label>
            <div class="flex items-center space-x-4">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Image du produit" class="w-32 h-32 object-cover rounded-lg">
                @else
                    <p>Aucune image disponible</p>
                @endif
            </div>
        </div>

        <!-- Nouvelle Image -->
        <div class="mb-4">
            <label for="image" class="block text-sm font-medium text-gray-600">Nouvelle Image</label>
            <input type="file" id="image" name="image" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" accept="image/*">
        </div>

        <!-- Bouton de soumission -->
        <div class="flex justify-end space-x-4">
            <a href="{{ route('products.index') }}" class="bg-gray-500 text-white px-6 py-2 text-decoration-none hover:bg-gray-600">Annuler</a>
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">Mettre à jour</button>
        </div>
    </form>

</div>
@endsection
