@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto mt-10">
    @if (session('success'))
        <div class="bg-green-100 border-t-4 border-green-500 text-green-700 p-4 mb-6">
            <p class="font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-semibold text-gray-700">Liste des Avis</h2>
        <div class="mt-6 mb-4">
            <a href="{{ route('reviews.create') }}" class="bg-blue-500 text-white px-4 py-2 text-decoration-none hover:bg-blue-600">Ajouter un avis</a>
        </div>
    </div>

    <div class="overflow-hidden bg-white sm:rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Commentaire</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($reviews as $review)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $review->product->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $review->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $review->rating }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ Str::limit($review->comment, 50) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <!-- Voir -->
                                <a href="{{ route('reviews.show', $review->id) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-500 text-decoration-none border border-transparent  hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Voir
                                </a>

                                <!-- Modifier -->
                                <a href="{{ route('reviews.edit', $review->id) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-green-500 border text-decoration-none border-transparent hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    Modifier
                                </a>

                                <!-- Supprimer -->
                                <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-red-500 border border-transparent rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                        Supprimer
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
@endsection
