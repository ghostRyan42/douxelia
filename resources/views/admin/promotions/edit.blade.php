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
                            <input type="checkbox" value="1" name="is_active" id="is_active" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded" {{ old('is_active', $promotion->is_active) ? 'checked' : '' }}>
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

            <!-- Nouvelle section: Gestion des produits liés à la promotion -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M11 17a1 1 0 001.447.894l4-2A1 1 0 0017 15V9.236a1 1 0 00-1.447-.894l-4 2a1 1 0 00-.553.894V17zM15.211 6.276a1 1 0 000-1.788l-4.764-2.382a1 1 0 00-.894 0L4.789 4.488a1 1 0 000 1.788l4.764 2.382a1 1 0 00.894 0l4.764-2.382zM4.447 8.342A1 1 0 003 9.236V15a1 1 0 00.553.894l4 2A1 1 0 009 17v-5.764a1 1 0 00-.553-.894l-4-2z" />
                    </svg>
                    Produits associés à cette promotion
                </h3>

                <!-- Liste des produits associés -->
                <div class="bg-gray-50 p-4 rounded-lg mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-sm font-medium text-gray-700">{{ $promotion->products->count() }} produits associés</h4>
                        
                        <!-- Bouton pour ouvrir la modal d'ajout de produits -->
                        <button type="button" id="openProductModal" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                            <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Ajouter des produits
                        </button>
                    </div>

                    @if($promotion->products->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom du Produit</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix Original</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix Promo</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($promotion->products as $product)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($product->image_url)
                                                    <img src="{{ $product->image_url}}" alt="{{ $product->nom }}" class="h-10 w-10 rounded-md object-cover">
                                                @else
                                                    <div class="h-10 w-10 rounded-md bg-gray-200 flex items-center justify-center">
                                                        <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $product->code }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ number_format($product->price, 2, ',', ' ') }} fcfa</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-green-600">
                                                    {{ number_format($product->price - ($product->price * $promotion->reduction_percent / 100), 2, ',', ' ') }} fcfa
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <button type="button" 
                                                        class="remove-product text-red-600 hover:text-red-900"
                                                        data-product-id="{{ $product->id }}"
                                                        data-product-name="{{ $product->nom }}">
                                                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="bg-white py-6 px-4 text-center border border-gray-200 rounded-md">
                            <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun produit associé</h3>
                            <p class="mt-1 text-sm text-gray-500">Ajoutez des produits pour appliquer cette promotion.</p>
                        </div>
                    @endif
                </div>

                <!-- Champ caché pour stocker les IDs des produits à supprimer -->
                <input type="hidden" name="products_to_remove" id="products_to_remove" value="">
                <!-- Champ caché pour stocker les IDs des produits à ajouter -->
                <input type="hidden" name="products_to_add" id="products_to_add" value="">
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
    document.addEventListener('DOMContentLoaded', function() {
        // Code existant pour l'aperçu en temps réel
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

        // Variables pour le suivi des produits à ajouter/supprimer
        let productsToRemove = [];
        let productsToAdd = [];
        
        // Gestion des inputs cachés
        const productsToRemoveInput = document.getElementById('products_to_remove');
        const productsToAddInput = document.getElementById('products_to_add');
        
        // Remplacer le modal d'ajout par SweetAlert
        document.getElementById('openProductModal').addEventListener('click', function() {
            showProductSelectionModal();
        });
        
        // Gérer les clics sur les boutons de suppression de produits
        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-product')) {
                const button = e.target.closest('.remove-product');
                const productId = button.getAttribute('data-product-id');
                const productName = button.getAttribute('data-product-name');
                
                Swal.fire({
                    title: 'Retirer le produit',
                    html: `Êtes-vous sûr de vouloir retirer <strong>${productName}</strong> de cette promotion?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Retirer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Ajouter le produit à la liste des produits à supprimer
                        productsToRemove.push(productId);
                        productsToRemoveInput.value = JSON.stringify(productsToRemove);
                        
                        // Cacher visuellement la ligne
                        const row = button.closest('tr');
                        row.style.display = 'none';
                        
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Produit retiré de la promotion, mettre à jour pour sauvegarder',
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }
                });
            }
        });
        
        // Fonction pour afficher le modal de sélection des produits
        function showProductSelectionModal() {
            Swal.fire({
                title: 'Ajouter des produits à la promotion',
                html: createProductSelectionHTML(),
                width: '80%',
                showCancelButton: true,
                showConfirmButton: true,
                confirmButtonText: 'Ajouter à la promotion',
                cancelButtonText: 'Annuler',
                didOpen: () => {
                    loadAvailableProducts();
                    
                    // Gestionnaire de recherche
                    document.getElementById('swal-product-search').addEventListener('input', function() {
                        const searchTerm = this.value.toLowerCase();
                        filterProducts(searchTerm);
                    });
                    
                    // Gestionnaire pour "Tout sélectionner"
                    document.getElementById('swal-select-all').addEventListener('change', function() {
                        const checkboxes = document.querySelectorAll('#swal-available-products input[type="checkbox"]');
                        checkboxes.forEach(checkbox => {
                            checkbox.checked = this.checked;
                        });
                        updateSelectedCount();
                    });
                },
                preConfirm: () => {
                    const selectedCheckboxes = document.querySelectorAll('#swal-available-products input[type="checkbox"]:checked');
                    const selectedProductIds = Array.from(selectedCheckboxes).map(checkbox => checkbox.value);
                    
                    if (selectedProductIds.length === 0) {
                        Swal.showValidationMessage('Veuillez sélectionner au moins un produit');
                        return false;
                    }
                    
                    return selectedProductIds;
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    const selectedProductIds = result.value;
                    productsToAdd = [...productsToAdd, ...selectedProductIds];
                    productsToAddInput.value = JSON.stringify(productsToAdd);
                    
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: `${selectedProductIds.length} produit(s) ajouté(s) à la promotion`,
                        text: 'Enregistrez les modifications pour les voir apparaître',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            });
        }
        
        // Créer le HTML pour le modal de sélection des produits
        function createProductSelectionHTML() {
            return `
                <div class="mb-4">
                    <input type="text" id="swal-product-search" class="block w-full px-4 py-2 border border-gray-300 rounded-md" placeholder="Rechercher un produit...">
                </div>
                <div class="overflow-x-auto" style="max-height: 400px; overflow-y: auto;">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 sticky top-0">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    <input type="checkbox" id="swal-select-all" class="rounded">
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prix</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                            </tr>
                        </thead>
                        <tbody id="swal-available-products" class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Chargement des produits...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 text-sm text-gray-500">
                    <span id="swal-selected-count">0</span> produits sélectionnés
                </div>
            `;
        }
        
        // Fonction pour charger les produits disponibles
        function loadAvailableProducts() {
            // En situation réelle, vous feriez un appel AJAX ici
            // Utilisation de la variable $allProducts qui est censée être disponible
            const availableProductsContainer = document.getElementById('swal-available-products');
            availableProductsContainer.innerHTML = '';
            
            const allProducts = @json($allProducts);
            const productsData = allProducts ?? [];
            if (productsData.length === 0) {
                availableProductsContainer.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                            Aucun produit disponible à ajouter
                        </td>
                    </tr>
                `;
                return;
            }
            
            productsData.forEach(product => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" value="${product.id}" class="product-checkbox rounded" ${productsToAdd.includes(product.id.toString()) ? 'checked' : ''}>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap" data-product-name="${product.name}" data-product-ref="${product.code}">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                ${product.image_url ? 
                                    `<img class="h-10 w-10 rounded-md object-cover" src="${product.image_url}" alt="${product.name}">` : 
                                    `<div class="h-10 w-10 rounded-md bg-gray-200 flex items-center justify-center">
                                        <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>`
                                }
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">${product.name}</div>
                                <div class="text-sm text-gray-500">Réf: ${product.code}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${product.category.name || 'Non catégorisé'}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${product.price} fcfa</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${product.stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                            ${product.stock > 0 ? `${product.stock} en stock` : 'Épuisé'}
                        </span>
                    </td>
                `;
                availableProductsContainer.appendChild(row);
                
                // Ajouter l'écouteur d'événements pour mettre à jour le compteur
                const checkbox = row.querySelector('.product-checkbox');
                checkbox.addEventListener('change', updateSelectedCount);
            });
        }
        
        // Fonction pour filtrer les produits
        function filterProducts(searchTerm) {
            const rows = document.querySelectorAll('#swal-available-products tr');
            
            rows.forEach(row => {
                const productName = row.querySelector('[data-product-name]')?.getAttribute('data-product-name')?.toLowerCase() || '';
                const productRef = row.querySelector('[data-product-ref]')?.getAttribute('data-product-ref')?.toLowerCase() || '';
                
                if (!productName && !productRef) return; // Skip header or empty rows
                
                if (productName.includes(searchTerm) || productRef.includes(searchTerm)) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
        }
        
        // Fonction pour mettre à jour le compteur de produits sélectionnés
        function updateSelectedCount() {
            const selectedCheckboxes = document.querySelectorAll('#swal-available-products input[type="checkbox"]:checked');
            const countElement = document.getElementById('swal-selected-count');
            if (countElement) {
                countElement.textContent = selectedCheckboxes.length;
            }
        }
});
</script>
@endsection