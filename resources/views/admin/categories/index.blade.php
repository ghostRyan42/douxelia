@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Liste des catégories</h2>
        <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-decoration-none hover:bg-blue-700 transition duration-300">
            Ajouter une catégorie
        </a>
    </div>

    <!-- Affichage des messages de succès -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="py-3 px-6 text-left">ID</th>
                    <th class="py-3 px-6 text-left">Nom</th>
                    <th class="py-3 px-6 text-left">Description</th>
                    <th class="py-3 px-6 text-left">Image</th>
                    <th class="py-3 px-6 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($categories as $category)
                    <tr class="hover:bg-gray-100">
                        <td class="py-4 px-6">{{ $category->id }}</td>
                        <td class="py-4 px-6 font-semibold">{{ $category->name }}</td>
                        <td class="py-4 px-6 text-gray-600">
                            {{ $category->description ?? 'Aucune description' }}
                        </td>
                        <td class="py-4 px-6">
                            @if ($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="Image" class="w-12 h-12 rounded-md object-cover">
                            @else
                                <span class="text-gray-400">Pas d'image</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 flex justify-center space-x-2">
                            <a href="{{ route('categories.show', $category->id) }}" class="bg-blue-500 text-white px-3 py-2 text-decoration-none hover:bg-blue-600 transition duration-300">
                                Voir
                            </a>
                            <a href="{{ route('categories.edit', $category->id) }}" class="bg-yellow-500 text-white px-3 py-2 text-decoration-none  hover:bg-yellow-600 transition duration-300">
                                Modifier
                            </a>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-2 rounded-md hover:bg-red-600 transition duration-300">
                                    Supprimer
                                </button>
                            </form>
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

    <!-- Pagination -->
    <div class="mt-6 flex justify-center">
        {{ $categories->links() }}
    </div>
</div>
@endsection
