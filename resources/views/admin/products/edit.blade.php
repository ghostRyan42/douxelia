@extends('layouts.admin')

@section('content')
    <div class=" mx-auto  bg-white rounded-lg p-6">

        <h2 class="text-2xl font-semibold uppercase text-center text-decoration-underline text-gray-800 mb-6">Modifier le
            Produit</h2>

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
                <input type="text" id="name" name="name"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="{{ old('name', $product->name) }}" required>
            </div>

            <!-- Catégorie -->
            <div class="mb-4 relative">
                <label for="category_id" class="block text-sm font-medium text-gray-600">Catégorie</label>
                <select id="category_id" name="category_id"
                    class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-md appearance-none focus:outline-none focus:border-blue-500">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 top-6 flex items-center px-2 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-600">Description</label>
                <textarea id="description" name="description"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="4">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Prix -->
            <div class="mb-4">
                <label for="price" class="block text-sm font-medium text-gray-600">Prix</label>
                <input type="number" step="0.01" id="price" name="price"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="{{ old('price', $product->price) }}" required>
            </div>

            <!-- Stock -->
            <div class="mb-4">
                <label for="stock" class="block text-sm font-medium text-gray-600">Stock</label>
                <input type="number" id="stock" name="stock"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="{{ old('stock', $product->stock) }}" required>
            </div>

            <!-- Statut -->
            <div class="mb-4 relative">
                <label for="status" class="block text-sm font-medium text-gray-600">Statut</label>
                <select id="status" name="status" required
                    class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-md appearance-none focus:outline-none focus:border-blue-500">
                    <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Actif
                    </option>
                    <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactif
                    </option>
                </select>

                <div class="absolute inset-y-0 right-0 top-6 flex items-center px-2 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
            </div>

            <!-- Product Status -->
            <div class="mb-4 relative">
                <label for="product_status" class="block text-sm font-medium text-gray-600">Statut du Produit</label>
                <select id="product_status" name="product_status" required
                    class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-md appearance-none focus:outline-none focus:border-blue-500">
                    @foreach(App\Enums\Product_status::cases() as $status)
                        <option value="{{ $status->value }}" {{ old('product_status', $product->product_status) == $status->value ? 'selected' : '' }}>
                            {{ $status->name }}
                        </option>
                    @endforeach
                </select>

                <div class="absolute inset-y-0 right-0 top-6 flex items-center px-2 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
            </div>

            <!-- Image actuelle -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-600">Image Actuelle</label>
                <div class="flex items-center space-x-4">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="Image du produit"
                            class="w-32 h-32 object-cover rounded-lg">
                    @else
                        <p>Aucune image disponible</p>
                    @endif
                </div>
            </div>

            <!-- Nouvelle Image -->
            <div class="mb-4">
                <label for="image" class="block text-sm font-medium text-gray-600">Nouvelle Image</label>
                <input type="file" id="image" name="image"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    accept="image/*">
            </div>

            <!-- Bouton de soumission -->
            <div class="flex justify-between items-center space-x-4">
                <button type="submit" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">Mettre à
                    jour</button>
                <a href="{{ route('products.index') }}"
                    class="bg-red-400 text-white px-6 py-2 text-decoration-none hover:bg-red-600">Annuler</a>
            </div>
        </form>

    </div>
@endsection
