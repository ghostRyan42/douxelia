@extends('layouts.admin')

@section('content')
<<<<<<< HEAD
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Section de titre avec bouton d'ajout -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 bg-white shadow-sm rounded-lg p-4 sm:p-6">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-800 flex items-center gap-2 sm:gap-3">
            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-purple-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" />
            </svg>
            Gestion des Promotions
        </h2>
        <a href="{{ route('promotions.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-decoration-none hover:bg-blue-700 transition duration-300 w-full sm:w-auto text-center flex items-center justify-center gap-2">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Ajouter une Promotion
        </a>
    </div>

    <!-- Affichage mobile - Cards -->
    <div class="block sm:hidden">
        <div class="space-y-4">
            @forelse($promotions as $promotion)
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-lg font-medium text-gray-900">{{ $promotion->libelle }}</h3>
                            <span class="px-2 py-1 text-xs rounded-full {{ $promotion->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $promotion->is_active ? 'Active' : 'Désactivée' }}
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-2 mb-3">
                            <div class="bg-gray-50 p-2 rounded">
                                <p class="text-xs text-gray-500">Réduction</p>
                                <p class="text-lg font-bold text-purple-600">{{ $promotion->reduction_percent }}%</p>
                            </div>
                            <div class="bg-gray-50 p-2 rounded">
                                <p class="text-xs text-gray-500">Période</p>
                                <p class="text-sm font-medium">{{ \Carbon\Carbon::parse($promotion->date_start)->format('d/m/Y') }}</p>
                                <p class="text-sm font-medium">{{ \Carbon\Carbon::parse($promotion->date_end)->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-100 pt-3">
                            <form action="{{ route('admin.promotions.toggle', $promotion->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-2 px-3 rounded text-sm font-medium text-white {{ $promotion->is_active ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} transition-colors duration-200">
                                    {{ $promotion->is_active ? 'Désactiver' : 'Activer' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white border border-gray-200 rounded-lg p-6 text-center text-gray-500">
                    Aucune promotion trouvée.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Affichage desktop - Table améliorée -->
    <div class="hidden sm:block overflow-hidden bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Libellé</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Réduction</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date de début</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date de fin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($promotions as $promotion)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <div class="flex items-center">
                                    <span class="h-8 w-8 rounded-full bg-purple-100 text-purple-500 flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" />
                                        </svg>
                                    </span>
                                    {{ $promotion->libelle }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-bold text-purple-600">{{ $promotion->reduction_percent }}%</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($promotion->date_start)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($promotion->date_end)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full font-medium {{ $promotion->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $promotion->is_active ? 'Active' : 'Désactivée' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex items-center gap-2">
                                    <form action="{{ route('admin.promotions.toggle', $promotion->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded text-sm font-medium text-white {{ $promotion->is_active ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} transition-colors duration-200">
                                            {{ $promotion->is_active ? 'Désactiver' : 'Activer' }}
                                        </button>
                                    </form>
                                    
                                    <a href="{{ route('promotions.edit', $promotion->id) }}" class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors duration-200 text-sm font-medium">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('promotions.destroy', $promotion->id) }}" method="POST"
                                        onsubmit="event.preventDefault(); Swal.fire({
=======
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section de titre avec bouton d'ajout -->
        <div
            class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 bg-white shadow-sm rounded-lg p-4 sm:p-6">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 flex items-center gap-2 sm:gap-3">
                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-purple-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path
                        d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" />
                </svg>
                Gestion des Promotions
            </h2>
            <a href="{{ route('promotions.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-md text-decoration-none hover:bg-blue-700 transition duration-300 w-full sm:w-auto text-center flex items-center justify-center gap-2">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                        clip-rule="evenodd" />
                </svg>
                Ajouter une Promotion
            </a>
        </div>

        <!-- Affichage mobile - Cards -->
        <div class="block sm:hidden">
            <div class="space-y-4">
                @forelse($promotions as $promotion)
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                        <div class="p-4">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-lg font-medium text-gray-900">{{ $promotion->libelle }}</h3>
                                <span
                                    class="px-2 py-1 text-xs rounded-full {{ $promotion->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $promotion->is_active ? 'Active' : 'Désactivée' }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 mb-3">
                                <div class="bg-gray-50 p-2 rounded">
                                    <p class="text-xs text-gray-500">Réduction</p>
                                    <p class="text-lg font-bold text-purple-600">{{ $promotion->reduction_percent }}%</p>
                                </div>
                                <div class="bg-gray-50 p-2 rounded">
                                    <p class="text-xs text-gray-500">Période</p>
                                    <p class="text-sm font-medium">
                                        {{ \Carbon\Carbon::parse($promotion->date_start)->format('d/m/Y') }}</p>
                                    <p class="text-sm font-medium">
                                        {{ \Carbon\Carbon::parse($promotion->date_end)->format('d/m/Y') }}</p>
                                </div>
                            </div>

                            <div class="border-t border-gray-100 pt-3">
                                <form action="{{ route('admin.promotions.toggle', $promotion->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-2 px-3 rounded text-sm font-medium text-white {{ $promotion->is_active ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} transition-colors duration-200">
                                        {{ $promotion->is_active ? 'Désactiver' : 'Activer' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-gray-200 rounded-lg p-6 text-center text-gray-500">
                        Aucune promotion trouvée.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Affichage desktop - Table améliorée -->
        <div class="hidden sm:block overflow-hidden bg-white rounded-lg border border-gray-200 shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Libellé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Réduction</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date
                                de début</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date
                                de fin</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($promotions as $promotion)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <div class="flex items-center">
                                        <span
                                            class="h-8 w-8 rounded-full bg-purple-100 text-purple-500 flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path
                                                    d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" />
                                            </svg>
                                        </span>
                                        {{ $promotion->libelle }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="text-sm font-bold text-purple-600">{{ $promotion->reduction_percent }}%</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($promotion->date_start)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($promotion->date_end)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 py-1 text-xs rounded-full font-medium {{ $promotion->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $promotion->is_active ? 'Active' : 'Désactivée' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('admin.promotions.toggle', $promotion->id) }}"
                                            method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded text-sm font-medium text-white {{ $promotion->is_active ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} transition-colors duration-200">
                                                {{ $promotion->is_active ? 'Désactiver' : 'Activer' }}
                                            </button>
                                        </form>

                                        <a href="{{ route('promotions.edit', $promotion->id) }}"
                                            class="px-3 py-1.5 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors duration-200 text-sm font-medium">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('promotions.destroy', $promotion->id) }}" method="POST"
                                            onsubmit="event.preventDefault(); Swal.fire({
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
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
<<<<<<< HEAD
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 px-3 py-1.5 bg-red-500 text-white rounded hover:bg-red-600">
                                            <i class="fas fa-trash text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 px-6 text-center text-gray-500">Aucune promotion trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-center">
        {{ $promotions->links() }}
    </div>
</div>
@endsection
=======
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-500 px-3 py-1.5 bg-red-500 text-white rounded hover:bg-red-600">
                                                <i class="fas fa-trash text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 px-6 text-center text-gray-500">Aucune promotion trouvée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
       

        <div class="py-8">
    
            <table class="min-w-full table-auto bg-white border-collapse shadow-md rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-4 text-left text-sm font-medium text-gray-700">Image</th>
                        <th class="py-2 px-4 text-left text-sm font-medium text-gray-700">Produit en promotion</th>
                        <th class="py-2 px-4 text-left text-sm font-medium text-gray-700">Prix (F CFA)</th>
                        <th class="py-2 px-4 text-left text-sm font-medium text-gray-700">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($promotion->products as $produit)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2 px-4">
                                <img src="{{ asset($produit->image_url) }}" alt="{{ $produit->name }}" class="w-16 h-16 object-cover rounded">
                            </td>
                            <td class="py-3 px-4 text-sm text-gray-800">{{ $produit->name }}</td>
                            <td class="py-3 px-4 text-sm text-gray-800">{{ $produit->price }} F CFA</td>
                            <td class="py-3 px-4 text-sm text-gray-800">
                                @if ($produit->is_active)
                                    <span class="text-green-500">Actif</span>
                                @else
                                    <span class="text-red-500">Inactif</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-center">
            {{ $promotions->links() }}
        </div>
    </div>
@endsection
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
