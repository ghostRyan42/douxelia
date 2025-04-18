@extends('layouts.admin')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Message de succès -->
        @if (session('success'))
            <div class="bg-green-100 border-t-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Section de titre avec bouton d'ajout -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 bg-white shadow-sm rounded-lg p-4 sm:p-6">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 flex items-center gap-2 sm:gap-3">
                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.564-.955L10 .5l2.948 5.455 6.564.955-4.756 4.635 1.122 6.545z" />
                </svg>
                Liste des Produits
            </h2>
            <a href="{{ route('products.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-md text-decoration-none hover:bg-blue-700 transition duration-300 w-full sm:w-auto text-center">
                Ajouter un produit
            </a>
        </div>

        <!-- Affichage mobile - Cards -->
        <div class="block sm:hidden">
            <div class="space-y-4">
                @foreach ($products as $product)
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-lg font-medium text-gray-900">{{ $product->name }}</h3>
                                <span class="px-2 py-1 text-xs rounded-full {{ $product->product_status->label() === 'Actif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $product->product_status->label() }}
                                </span>
                            </div>
                            
                            <div class="flex items-center mb-3">
                                @if ($product->image)
                                    <img src="{{ $product->image_url }}" alt="Image" class="w-16 h-16 rounded-md object-cover mr-4">
                                @else
                                    <div class="w-16 h-16 bg-gray-100 rounded-md flex items-center justify-center mr-4">
                                        <span class="text-gray-400 text-xs">Pas d'image</span>
                                    </div>
                                @endif
                                
                                <div>
                                    <p class="text-gray-500 text-sm mb-1">Catégorie: <span class="font-medium">{{ $product->category->name }}</span></p>
                                    <p class="text-gray-900 font-bold">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
                                </div>
                            </div>
                            
                            <div class="flex justify-end space-x-4 pt-2 border-t border-gray-100">
                                <!-- Bouton Voir -->
                                <a href="{{ route('products.show', $product->id) }}" class="text-blue-500">
                                    <i class="fas fa-eye text-lg"></i>
                                </a>
                                
                                <!-- Bouton Modifier -->
                                <a href="{{ route('products.edit', $product->id) }}" class="text-yellow-500">
                                    <i class="fas fa-pencil-alt text-lg"></i>
                                </a>
                                
                                <!-- Bouton Supprimer -->
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                    onsubmit="event.preventDefault(); Swal.fire({
                                        title: 'Êtes-vous sûr ?',
                                        text: 'Vous ne pourrez pas revenir en arrière !',
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#d33',
                                        confirmButtonText: 'Oui, supprimer !',
                                        cancelButtonText: 'Annuler'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            this.submit();
                                        }
                                    });">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500">
                                        <i class="fas fa-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Affichage desktop - Table -->
        <div class="hidden sm:block overflow-hidden bg-white rounded-lg border border-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catégorie</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($products as $product)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $product->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ number_format($product->price, 0, ',', ' ') }} FCFA</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $product->category->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if ($product->image)
                                    <img src="{{ $product->image_url }}" alt="Image" class="w-12 h-12 rounded-md object-cover">
                                    @else
                                        <span class="text-gray-400">Pas d'image</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $product->product_status->label() }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="flex items-center gap-4">
                                        <!-- Bouton Voir -->
                                        <a href="{{ route('products.show', $product->id) }}" class="text-blue-500 hover:text-blue-700" title="Voir détails">
                                            <i class="fas fa-eye text-lg text-black"></i>
                                        </a>

                                        <!-- Bouton Modifier -->
                                        <a href="{{ route('products.edit', $product->id) }}" class="text-yellow-500 hover:text-yellow-700">
                                            <i  class="fas fa-pencil-alt text-lg text-black "></i>
                                        </a>

                                        <!-- Bouton Supprimer -->
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                            onsubmit="event.preventDefault(); Swal.fire({
                                                title: 'Êtes-vous sûr ?',
                                                text: 'Vous ne pourrez pas revenir en arrière !',
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#3085d6',
                                                cancelButtonColor: '#d33',
                                                confirmButtonText: 'Oui, supprimer !',
                                                cancelButtonText: 'Annuler'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    this.submit();
                                                }
                                            });">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">
                                                <i class="fas fa-trash text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-center items-center">
            <div class="space-x-2">
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection