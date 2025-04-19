@extends('layouts.app')

@section('content')
<div class="bg-gray-50">
    <!-- En-tête de la page -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="border-b border-gray-200 pb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Résultats de recherche</h1>
            <p class="mt-2 text-sm text-gray-500">
                {{ $totalResults }} résultats trouvés pour "<span class="font-medium text-gray-900">{{ $searchQuery }}</span>"
            </p>
        </div>
        
        <!-- Barre de recherche améliorée -->
        <div class="mt-6 mb-8">
            <form action="{{ route('integralsearch') }}" method="GET">
                <div class="flex rounded-lg shadow-sm">
                    <input
                        type="text"
                        name="q"
                        class="form-control block w-full pl-5 pr-12 py-3 border border-gray-300 rounded-l-lg focus:ring-primary focus:border-primary"
                        placeholder="Rechercher un produit, une catégorie..."
                        value="{{ $searchQuery }}"
                        autofocus
                    />
                    <button type="submit" class="px-6 bg-primary hover:bg-primary-dark text-white rounded-r-lg transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Système de filtres amélioré -->
        <div class="flex flex-wrap items-center gap-3 mb-8">
            <span class="text-sm font-medium text-gray-700">Filtrer par:</span>
            <div class="flex flex-wrap gap-2">
                <button class="inline-flex items-center px-4 py-2 rounded-full bg-primary text-white text-sm font-medium" id="filter-all">
                    Tous
                </button>
                <button class="inline-flex items-center px-4 py-2 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-medium transition-colors" id="filter-products">
                    Produits ({{ count($products) }})
                </button>
                <button class="inline-flex items-center px-4 py-2 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-medium transition-colors" id="filter-categories">
                    Catégories ({{ count($categories) }})
                </button>
                <button class="inline-flex items-center px-4 py-2 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-medium transition-colors" id="filter-comments">
                    Commentaires ({{ count($comments) }})
                </button>
            </div>
        </div>
        
        <!-- Aucun résultat - Design amélioré -->
        @if($totalResults == 0)
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 py-16 flex flex-col items-center justify-center text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-300 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h2 class="text-xl font-medium text-gray-900 mb-2">Aucun résultat trouvé</h2>
            <p class="text-gray-500 max-w-md mx-auto">
                Nous n'avons trouvé aucun résultat pour "{{ $searchQuery }}". Essayez avec d'autres termes ou vérifiez l'orthographe.
            </p>
            <a href="{{ route('home') }}" class="mt-6 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                Retour à l'accueil
            </a>
        </div>
        @else
            
            <!-- Section Produits - Design amélioré -->
            @if(count($products) > 0)
            <section id="products" class="mb-12">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Produits</h2>
                    <span class="text-sm text-gray-500">{{ count($products) }} produits trouvés</span>
                </div>
                
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-6 gap-y-8">
                    @foreach($products as $product)
                    <div class="group relative bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition duration-300">
                        <div class="aspect-w-1 aspect-h-1 rounded-lg overflow-hidden bg-gray-100">
                            <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="object-center object-cover w-full h-full group-hover:opacity-90 transition-opacity">
                            @if($product->is_sale)
                            <div class="absolute top-2 left-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Promo
                                </span>
                            </div>
                            @endif
                        </div>
                        <div class="mt-4">
                            <div class="text-xs text-primary mb-1">{{ $product->category->name ?? '' }}</div>
                            <h3 class="text-sm font-medium text-gray-900 group-hover:text-primary transition-colors">
                                <a href="{{ route('product.detail', $product->slug) }}">
                                    <span aria-hidden="true" class="absolute inset-0"></span>
                                    {{ $product->title }}
                                </a>
                            </h3>
                        </div>
                        <div class="mt-2 flex items-center">
                            @if($product->rating)
                            <div class="flex items-center mr-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 {{ $i <= $product->rating ? 'text-yellow-400' : 'text-gray-300' }}" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                @endfor
                            </div>
                            @endif
                        </div>
                        <div class="mt-2 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-bold text-primary">{{ number_format($product->reduce_price, 0, 'decimals: ,', ' ') }} F</p>
                                @if($product->activePromotion)
                                <p class="text-xs text-gray-500 line-through">{{ number_format($product->price, 0, ',', ' ') }} F</p>
                                @endif
                            </div>
                            <button class="p-2 rounded-full bg-gray-100 hover:bg-primary hover:text-white transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </button>
                        </div>
                        @if($product->description)
                        <p class="mt-2 text-sm text-gray-500 line-clamp-2">{{ $product->description }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
                
                @if(count($products) > 12)
                <div class="mt-8 text-center">
                    <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        Voir plus de produits
                        <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </div>
                @endif
            </section>
            @endif
            
            <!-- Section Catégories - Design amélioré -->
            @if(count($categories) > 0)
            <section id="categories" class="mb-12">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Catégories</h2>
                    <span class="text-sm text-gray-500">{{ count($categories) }} catégories trouvées</span>
                </div>
                
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($categories as $category)
                    <a href="{{ route('product.byCategory')}}#{{ $category->slug }}" class="flex items-center p-4 rounded-lg shadow-sm border border-gray-100 bg-white hover:shadow-md hover:border-primary transition-all duration-200">
                        <div class="flex-shrink-0 h-12 w-12 bg-primary bg-opacity-10 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-base font-medium text-gray-900 group-hover:text-primary transition-colors">{{ $category->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $category->product_count }} produits</p>
                        </div>
                        <div class="ml-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>
            @endif
            
            <!-- Section Commentaires - Design amélioré -->
            @if(count($comments) > 0)
            <section id="comments" class="mb-12">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Commentaires</h2>
                    <span class="text-sm text-gray-500">{{ count($comments) }} commentaires trouvés</span>
                </div>
                
                <div class="mt-6 space-y-6">
                    @foreach($comments as $comment)
                    <div class="bg-white border border-gray-100 rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-200">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center mb-4">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-r from-primary to-primary-dark flex items-center justify-center text-white">
                                        <span class="text-sm font-medium">{{ substr($comment->author, 0, 1) }}</span>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">{{ $comment->author }}</p>
                                    <div class="flex items-center">
                                        <div class="flex items-center text-yellow-400">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 {{ $i <= $comment->rating ? 'text-yellow-400' : 'text-gray-300' }}" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endfor
                                        </div>
                                        <span class="text-xs text-gray-500 ml-2">{{ $comment->created_at->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600">{{ $comment->content }}</p>
                            
                            <div class="mt-4 flex items-center p-3 bg-gray-50 rounded-lg">
                                <div class="flex-shrink-0 h-12 w-12 bg-white rounded overflow-hidden border">
                                    <img src="{{ $comment->product_image }}" alt="{{ $comment->product_name }}" class="h-full w-full object-cover" />
                                </div>
                                <div class="ml-3">
                                    <a href="{{ route('product.detail', $comment->product_slug) }}" class="text-sm font-medium text-gray-900 hover:text-primary hover:underline transition-colors">{{ $comment->product_name }}</a>
                                    <p class="text-sm font-medium text-primary">{{ number_format($comment->product_price, 0, ',', ' ') }} F</p>
                                </div>
                                <a href="{{ route('product.detail', $comment->product_slug) }}" class="ml-auto bg-white border border-gray-200 rounded-lg px-3 py-1 text-xs font-medium text-gray-700 hover:bg-primary hover:text-white hover:border-primary transition-colors">
                                    Voir le produit
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Pagination des commentaires -->
                @if(count($comments) > 5)
                <div class="mt-6 flex justify-center">
                    <nav class="inline-flex rounded-md shadow-sm" aria-label="Pagination">
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <span class="sr-only">Précédent</span>
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#" aria-current="page" class="z-10 bg-primary border-primary text-white relative inline-flex items-center px-4 py-2 border text-sm font-medium">1</a>
                        <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">2</a>
                        <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">3</a>
                        <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700">...</span>
                        <a href="#" class="bg-white border-gray-300 text-gray-500 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium">8</a>
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <span class="sr-only">Suivant</span>
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </nav>
                </div>
                @endif
            </section>
            @endif
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Gestion des onglets de filtrage
        const filterButtons = document.querySelectorAll('[id^="filter-"]');
        const sections = {
            'filter-all': ['products', 'categories', 'comments'],
            'filter-products': ['products'],
            'filter-categories': ['categories'],
            'filter-comments': ['comments']
        };

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Réinitialiser tous les boutons
                filterButtons.forEach(btn => {
                    btn.classList.remove('bg-primary', 'text-white');
                    btn.classList.add('bg-gray-100', 'text-gray-800');
                });
                
                // Activer le bouton cliqué
                this.classList.remove('bg-gray-100', 'text-gray-800');
                this.classList.add('bg-primary', 'text-white');
                
                // Afficher/masquer les sections
                const allSections = ['products', 'categories', 'comments'];
                allSections.forEach(section => {
                    const sectionElement = document.getElementById(section);
                    if (sectionElement) {
                        if (sections[this.id].includes(section)) {
                            sectionElement.style.display = 'block';
                        } else {
                            sectionElement.style.display = 'none';
                        }
                    }
                });
            });
        });
        
        // Gestion du tri
        const sortSelect = document.querySelector('select');
        if (sortSelect) {
            sortSelect.addEventListener('change', function() {
                // Logique de tri à implémenter
                console.log('Tri sélectionné:', this.value);
            });
        }
    });
</script>
@endsection