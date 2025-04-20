@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto">
    @if (session('success'))
        <div class="bg-green-100 border-t-4 border-green-500 text-green-700 p-4 mb-6">
            <p class="font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    <div class="flex justify-center items-center mb-6 bg-white shadow-sm rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
            <svg class="w-8 h-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.564-.955L10 .5l2.948 5.455 6.564.955-4.756 4.635 1.122 6.545z"/>
            </svg>
            Avis des clients
        </h2>
    </div>
    
    <div class="overflow-hidden bg-white sm:rounded-lg border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
<<<<<<< HEAD
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
=======
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Commentaire</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($reviews as $review)
                    <tr>
<<<<<<< HEAD
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $review->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $review->product->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $review->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $review->rating }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $review->comment }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $review->created_at->format('m-d-Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="flex items-center gap-4">
                                <!-- Bouton Voir -->
                                <a href="{{ route('reviews.show', $review->id) }}" class="text-blue-500 hover:text-blue-700">
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12m0 0a3 3 0 11-6 0 3 3 0 016 0zm-9 0a9 9 0 0118 0m-9 9a9 9 0 01-9-9"></path>
                                    </svg>
                                </a>
=======
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-800 flex items-center justify-center font-bold uppercase">
                                {{ strtoupper(substr($review->user->name, 0, 1)) }}{{ strtoupper(substr($review->user->last_name, 0, 1)) }}
                            </div>
                        </td>                       
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset($review->product->image_url) }}" alt="{{ $review->product->name }}" class="w-10 h-10 object-cover rounded" />
                                <span>{{ $review->product->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $review->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $review->rating }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $review->comment }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $review->created_at ? $review->created_at->format('d-m-Y') : 'Non défini' }}
                        </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div class="flex items-center gap-4">
                                {{-- <!-- Bouton Voir -->
                                <a href="{{ route('reviews.show', $review->id) }}" class="text-blue-500 hover:text-blue-700">
                                    <i class="fas fa-eye text-lg text-black"></i>

                                </a> --}}
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                                
                                <!-- Bouton Supprimer -->
                                <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cet avis ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">
<<<<<<< HEAD
                                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
=======
                                        <i class="fas fa-trash text-lg"></i>

>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between mt-4 px-4 py-3 bg-white border-t border-gray-200 sm:px-6">
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-700">
                    Affichage
                    <span class="font-medium">{{ $reviews->firstItem() }}</span>
                    à
                    <span class="font-medium">{{ $reviews->lastItem() }}</span>
                    de
                    <span class="font-medium">{{ $reviews->total() }}</span>
                    résultats
                </p>
            </div>
            <div>
                {{ $reviews->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
