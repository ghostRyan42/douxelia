@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    @if (session('success'))
        <div class="bg-green-100 border-t-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg">
            <p class="font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    <div class="flex justify-center items-center mb-6 bg-white shadow-sm rounded-lg p-4 sm:p-6">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-800 flex items-center gap-3">
            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.564-.955L10 .5l2.948 5.455 6.564.955-4.756 4.635 1.122 6.545z"/>
            </svg>
            Avis des clients
        </h2>
    </div>
    
    <!-- Vue desktop - Table classique -->
    <div class="hidden lg:block overflow-hidden bg-white sm:rounded-lg border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Commentaire</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($reviews as $review)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}{{ strtoupper(substr($review->user->last_name, 0, 1)) }}
                                    </div>
                                    <div class="text-sm font-medium text-gray-900">{{ $review->user->name }}</div>
                                </div>
                            </td>                       
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset($review->product->image_url) }}" alt="{{ $review->product->name }}" class="w-10 h-10 object-cover rounded" />
                                    <span class="text-sm text-gray-900">{{ Str::limit($review->product->name, 30) }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-1">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                    <span class="ml-2 text-sm text-gray-600">({{ $review->rating }}/5)</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-500 max-w-xs">
                                    {{ Str::limit($review->comment, 60) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $review->created_at ? $review->created_at->format('d/m/Y') : 'Non défini' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <form id="delete-review-{{ $review->id }}" action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick='confirmDelete("{{ $review->id }}")' class="text-red-500 hover:text-red-700 transition-colors duration-200">
                                        <i class="fas fa-trash text-lg"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Vue mobile/tablette - Cards -->
    <div class="lg:hidden space-y-4">
        @foreach ($reviews as $review)
            <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
                <!-- En-tête de la card -->
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-sm">
                            {{ strtoupper(substr($review->user->name, 0, 1)) }}{{ strtoupper(substr($review->user->last_name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-medium text-gray-900 text-sm">{{ $review->user->name }}</div>
                            <div class="text-xs text-gray-500">
                                {{ $review->created_at ? $review->created_at->format('d/m/Y') : 'Non défini' }}
                            </div>
                        </div>
                    </div>
                    <form id="delete-review-{{ $review->id }}" action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick='confirmDelete("{{ $review->id }}")' class="text-red-500 hover:text-red-700 transition-colors duration-200">
                            <i class="fas fa-trash text-lg"></i>
                        </button>
                    </form>
                </div>

                <!-- Produit -->
                <div class="flex items-center gap-3 mb-3 p-2 bg-gray-50 rounded-lg">
                    <img src="{{ asset($review->product->image_url) }}" alt="{{ $review->product->name }}" class="w-12 h-12 object-cover rounded" />
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-900 truncate">{{ $review->product->name }}</div>
                        <div class="text-xs text-gray-500">Produit évalué</div>
                    </div>
                </div>

                <!-- Note -->
                <div class="mb-3">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-sm font-medium text-gray-700">Note:</span>
                        <div class="flex items-center gap-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                            <span class="ml-1 text-sm text-gray-600">({{ $review->rating }}/5)</span>
                        </div>
                    </div>
                </div>

                <!-- Commentaire -->
                @if($review->comment)
                    <div class="mb-3">
                        <div class="text-sm font-medium text-gray-700 mb-1">Commentaire:</div>
                        <div class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">
                            "{{ $review->comment }}"
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Pagination responsive -->
    <div class="mt-6 bg-white border-t border-gray-200 px-4 py-3 sm:px-6 rounded-lg">
        <!-- Info mobile -->
        <div class="flex justify-between items-center sm:hidden">
            <div class="text-sm text-gray-700">
                {{ $reviews->firstItem() }}-{{ $reviews->lastItem() }} de {{ $reviews->total() }}
            </div>
            <div class="flex gap-2">
                @if ($reviews->onFirstPage())
                    <span class="px-3 py-1 text-sm bg-gray-100 text-gray-400 rounded">Précédent</span>
                @else
                    <a href="{{ $reviews->previousPageUrl() }}" class="px-3 py-1 text-sm bg-blue-500 text-white rounded hover:bg-blue-600">Précédent</a>
                @endif
                
                @if ($reviews->hasMorePages())
                    <a href="{{ $reviews->nextPageUrl() }}" class="px-3 py-1 text-sm bg-blue-500 text-white rounded hover:bg-blue-600">Suivant</a>
                @else
                    <span class="px-3 py-1 text-sm bg-gray-100 text-gray-400 rounded">Suivant</span>
                @endif
            </div>
        </div>

        <!-- Info desktop -->
        <div class="hidden sm:flex sm:items-center sm:justify-between">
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

<style>
@media (max-width: 640px) {
    .max-w-7xl {
        max-width: 100%;
    }
    
    .px-4 {
        padding-left: 1rem;
        padding-right: 1rem;
    }
}

/* Amélioration des transitions */
.transition-colors {
    transition-property: color, background-color, border-color;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}

/* Style pour les étoiles */
.text-yellow-400 {
    color: #fbbf24;
}

/* Amélioration du hover sur les cards mobiles */
@media (max-width: 1023px) {
    .bg-white:hover {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        transition: box-shadow 0.2s ease-in-out;
    }
}

/* Amélioration de la lisibilité sur petits écrans */
@media (max-width: 480px) {
    .text-xl {
        font-size: 1.125rem;
        line-height: 1.75rem;
    }
    
    .gap-3 {
        gap: 0.5rem;
    }
    
    .p-4 {
        padding: 0.75rem;
    }
}
</style>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Êtes-vous sûr ?',
            text: "Cette action est irréversible.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-review-${id}`).submit();
            }
        });
    }
</script>

@endsection

