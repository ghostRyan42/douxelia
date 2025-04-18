@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-8 bg-white rounded-lg shadow-md">
    <!-- En-tête avec navigation retour -->
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
            <svg class="w-8 h-8 text-purple-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"></svg>
                <path d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" />
            </svg>
            Ajouter une Promotion
        </h2>
        <a href="{{ route('promotions.index') }}" class="btn btn-dark text-white hover:text-blue-800 flex items-center gap-2 mb-4">
            <i class="fas fa-arrow-left text-lg"></i>
            <span>Retour à la liste</span>
        </a>
    </div>

    <div class="bg-white rounded-lg overflow-hidden">
        <form action="{{ route('promotions.store') }}" method="POST" class="p-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Libellé de la promotion -->
                <div class="space-y-6 md:col-span-2">
                    <div class="relative">
                        <label for="libelle" class="block text-sm font-medium text-gray-700 mb-1">Libellé de la promotion</label>
                        <input type="text" name="libelle" id="libelle" class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" value="{{ old('libelle') }}" required>
                    </div>
                </div>

                <!-- Pourcentage de réduction -->
                <div class="relative">
                    <label for="reduction_percent" class="block text-sm font-medium text-gray-700 mb-1">Pourcentage de réduction</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="number" name="reduction_percent" id="reduction_percent" class="block w-full px-4 py-3 rounded-md border-gray-300 pr-12 focus:border-blue-500 focus:ring-blue-500 sm:text-sm" placeholder="20" value="{{ old('reduction_percent') }}" required min="1" max="100">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">%</span>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Entrez une valeur entre 1 et 100</p>
                </div>

                <!-- Date de début -->
                <div class="relative">
                    <label for="date_start" class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                    <input type="date" name="date_start" id="date_start" class="block w-full px-4 py-3 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" value="{{ old('date_start') }}" required>
                </div>

                <!-- Date de fin -->
                <div class="relative">
                    <label for="date_end" class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                    <input type="date" name="date_end" id="date_end" class="block w-full px-4 py-3 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" value="{{ old('date_end') }}" required>
                </div>

                <!-- Activer la promotion -->
                <div class="md:col-span-2">
                    <div class="relative flex items-center">
                        <div class="flex items-center h-5">
                            <input type="checkbox" name="is_active" id="is_active" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded" {{ old('is_active') ? 'checked' : '' }}>
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="is_active" class="fs-5 text-gray-700">Activer la promotion</label>
                            <p class="text-gray-500">Si désactivée, cette promotion ne sera pas appliquée aux produits.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-6 mt-6 border-t border-gray-200">
                <a href="{{ route('promotions.index') }}" class="py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:order-1 text-center">
                    Annuler
                </a>
                <button type="submit" class="py-2 px-4 rounded border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:order-2">
                    Ajouter la promotion
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
