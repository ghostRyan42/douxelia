@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-8 bg-white rounded-lg shadow-md">
    <!-- En-tête avec navigation retour -->
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
            <svg class="w-8 h-8 text-purple-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" />
            </svg>
            Modifier la Promotion 
        </h2>
        <a href="{{ route('promotions.index') }}" class="btn btn-dark text-white hover:text-blue-800 flex items-center gap-2 mb-4">
            <i class="fas fa-arrow-left text-lg"></i>
            <span>Retour à la liste</span>
        </a>
    </div>

    <!-- Affichage des erreurs de validation -->
    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Veuillez corriger les erreurs suivantes :</h3>
                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg overflow-hidden">
        <form action="{{ route('promotions.update', $promotion->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Section promotion principale -->
                <div class="space-y-6 md:col-span-2">
                    <div class="relative">
                        <label for="libelle" class="block text-sm font-medium text-gray-700 mb-1">Libellé de la promotion</label>
                        <input type="text" name="libelle" id="libelle" class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" value="{{ old('libelle', $promotion->libelle) }}" required>
                    </div>
                </div>

                <!-- Pourcentage de réduction -->
                <div class="relative">
                    <label for="reduction_percent" class="block text-sm font-medium text-gray-700 mb-1">Pourcentage de réduction</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="number" name="reduction_percent" id="reduction_percent" class="block w-full px-4 py-3 rounded-md border-gray-300 pr-12 focus:border-blue-500 focus:ring-blue-500 sm:text-sm" placeholder="20" value="{{ old('reduction_percent', $promotion->reduction_percent) }}" required min="1" max="100">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">%</span>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Entrez une valeur entre 1 et 100</p>
                </div>

                <!-- Date de début -->
                <div class="relative">
                    <label for="date_start" class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                    <input type="date" name="date_start" id="date_start" class="block w-full px-4 py-3 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" value="{{ old('date_start', $promotion->date_start) }}" required>
                </div>

                <!-- Date de fin -->
                <div class="relative">
                    <label for="date_end" class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                    <input type="date" name="date_end" id="date_end" class="block w-full px-4 py-3 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" value="{{ old('date_end', $promotion->date_end) }}" required>
                </div>

                <!-- Activer la promotion -->
                <div class="md:col-span-2">
                    <div class="relative flex items-center">
                        <div class="flex items-center h-5">
                            <input type="checkbox" name="is_active" id="is_active" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded" {{ old('is_active', $promotion->is_active) ? 'checked' : '' }}>
                        </div>
                        <div class="ml-3  text-sm">
                            <label for="is_active" class="fs-5 text-gray-700">Activer la promotion</label>
                            <p class="text-gray-500">Si désactivée, cette promotion ne sera pas appliquée aux produits.</p>
                        </div>
                    </div>
                </div>

                <!-- Aperçu -->
                <div class="bg-gray-50 p-4 rounded-lg md:col-span-2 border border-gray-200">
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Aperçu de la promotion</h3>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ old('is_active', $promotion->is_active) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ old('is_active', $promotion->is_active) ? 'Active' : 'Désactivée' }}
                            </span>
                            <p class="mt-1 text-sm text-gray-600">Période: <span id="display_date_range">{{ \Carbon\Carbon::parse(old('date_start', $promotion->date_start))->format('d/m/Y') }} - {{ \Carbon\Carbon::parse(old('date_end', $promotion->date_end))->format('d/m/Y') }}</span></p>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-bold text-purple-600">-<span id="display_percent">{{ old('reduction_percent', $promotion->reduction_percent) }}</span>%</span>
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
                    Mettre à jour la promotion
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Simple script pour mettre à jour l'aperçu en temps réel
    document.addEventListener('DOMContentLoaded', function() {
        const percentInput = document.getElementById('reduction_percent');
        const percentDisplay = document.getElementById('display_percent');
        const dateStartInput = document.getElementById('date_start');
        const dateEndInput = document.getElementById('date_end');
        const dateRangeDisplay = document.getElementById('display_date_range');
        const isActiveInput = document.getElementById('is_active');
        
        // Mise à jour du pourcentage en temps réel
        percentInput.addEventListener('input', function() {
            percentDisplay.textContent = this.value;
        });
        
        // Mise à jour de la période en temps réel
        function updateDateRange() {
            if (dateStartInput.value && dateEndInput.value) {
                const startDate = new Date(dateStartInput.value);
                const endDate = new Date(dateEndInput.value);
                
                const formattedStart = startDate.toLocaleDateString('fr-FR');
                const formattedEnd = endDate.toLocaleDateString('fr-FR');
                
                dateRangeDisplay.textContent = `${formattedStart} - ${formattedEnd}`;
            }
        }
        
        dateStartInput.addEventListener('change', updateDateRange);
        dateEndInput.addEventListener('change', updateDateRange);
    });
</script>
@endsection