@extends('layouts.admin')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Message de succès -->


        <!-- Section de titre avec bouton d'ajout -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 bg-white shadow-sm rounded-lg p-4 sm:p-6">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 flex items-center gap-2 sm:gap-3">
                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.564-.955L10 .5l2.948 5.455 6.564.955-4.756 4.635 1.122 6.545z"/>
                </svg>
                Liste des Catégories
            </h2>
            <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-decoration-none hover:bg-blue-700 transition duration-300 w-full sm:w-auto text-center">
                Ajouter une catégorie
            </a>
        </div>

        <!-- Affichage mobile - Cards -->
        <div class="block sm:hidden">
            <div class="space-y-4">
                @forelse($categories as $category)
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                        <div class="p-4">
                            <div class="flex items-center mb-3">
                                @if ($category->image)
                                    <img src="{{ $category->image_url }}" alt="Image" class="w-16 h-16 rounded-md object-cover mr-4">
                                @else
                                    <div class="w-16 h-16 bg-gray-100 rounded-md flex items-center justify-center mr-4">
                                        <span class="text-gray-400 text-xs">Pas d'image</span>
                                    </div>
                                @endif

                                <div>
                                    <h5 class="text-lg font-medium text-gray-900 mb-1">{{ $category->name }}</h5>
                                    <p class="text-sm text-gray-500">{{ str($category->description)->limit(100, '...') ?? 'Aucune description' }}</p>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t border-gray-100 flex justify-around">
                                <!-- Bouton Voir -->
                                <a href="{{ route('categories.show', $category->id) }}" class="text-blue-500">
                                    <i class="fas fa-eye text-lg text-black"></i>
                                </a>

                                <!-- Bouton Modifier -->
                                <a href="{{ route('categories.edit', $category->id) }}" class="text-yellow-500">
                                    <i class="fas fa-pencil-alt text-lg text-black"></i>
                                </a>

                                <!-- Bouton Supprimer -->
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500">
                                        <i class="fas fa-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-gray-200 rounded-lg p-6 text-center text-gray-500">
                        Aucune catégorie trouvée.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Affichage desktop - Table -->
        <div class="hidden sm:block overflow-hidden bg-white rounded-lg border border-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($categories as $category)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if ($category->image)
                                        <img src="{{ $category->image_url }}" alt="Image" class="w-12 h-12 rounded-md object-cover">
                                    @else
                                        <span class="text-gray-400">Pas d'image</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $category->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $category->description ?? 'Aucune description' }}</td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="flex items-center gap-4">
                                        <!-- Bouton Voir -->
                                        <a href="{{ route('categories.show', $category->id) }}" class="text-blue-500 hover:text-blue-700">
                                            <i class="fas fa-eye text-lg text-black"></i>
                                        </a>

                                        <!-- Bouton Modifier -->
                                        <a href="{{ route('categories.edit', $category->id) }}" class="text-yellow-500 hover:text-yellow-700">
                                            <i class="fas fa-pencil-alt text-lg text-black"></i>
                                        </a>

                                        <!-- Bouton Supprimer -->
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">
                                                <i class="fas fa-trash text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 px-6 text-center text-gray-500">Aucune catégorie trouvée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-center">
            {{ $categories->links() }}
        </div>
    </div>
@endsection
