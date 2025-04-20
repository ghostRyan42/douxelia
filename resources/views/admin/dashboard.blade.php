@extends('layouts.admin')

@section('content')
<div class="bg-gray-50 max-w-7xl mx-auto p-4 sm:p-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
<<<<<<< HEAD
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Bienvenue de nouveau, {{ Auth::user()->name ?? '' }}!</h1>
=======
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Bienvenue de nouveau, {{ Auth::user()->name }}!</h1>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    </div>
    
    <p class="text-gray-600 mb-6">Voici ce qui se passe dans votre boutique aujourd'hui.</p>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8">
        
        <!-- Total Revenue -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Revenue</p>
                    <h3 class="text-xl sm:text-2xl font-bold mt-1">{{ number_format($totalRevenue) }} F CFA</h3>
                </div>
                <div class="text-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Pour ce mois : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
        
        <!-- Total Utilisateurs -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Utilisateurs</p>
                    <h3 class="text-xl sm:text-2xl font-bold mt-1">{{$totalUsers}}</h3>
                </div>
                <div class="text-indigo-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Pour ce mois : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
        
        <!-- Total Commande -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Commandes</p>
                    <h3 class="text-xl sm:text-2xl font-bold mt-1">{{ number_format($totalDeals) }}</h3>
                </div>
                <div class="text-green-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Pour ce mois : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
        
        <!-- Total Categories -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Catégories</p>
                    <h3 class="text-xl sm:text-2xl font-bold mt-1">{{ number_format($totalCategories) }}</h3>
                </div>
                <div class="text-yellow-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                </div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Pour ce mois : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
        
        <!-- Total Produits -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Produits</p>
                    <h3 class="text-xl sm:text-2xl font-bold mt-1">{{ number_format($totalProducts) }}</h3>
                </div>
                <div class="text-purple-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Pour ce mois : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
        
        <!-- Total Avis -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Avis</p>
                    <h3 class="text-xl sm:text-2xl font-bold mt-1">{{ number_format($totalReviews) }}</h3>
                </div>
                <div class="text-red-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                    </svg>
                </div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Pour ce mois : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
    </div>
    
    <!-- Earnings Chart -->
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 mb-8 hover:shadow-md transition-shadow">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Gains</h3>
        <div class="h-64">
            <!-- Graphique réel ici -->
            <canvas id="monthlyEarningsChart"></canvas>
        </div>
    </div>

    <!-- Top Selling Products -->
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-700">Top produits</h3>
            <div class="text-sm">
                <a href="{{ route('products.index') }}" class="btn btn-dark text-white hover:text-blue-700">Voir tous</a>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catégorie</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Description</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">Code</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center">
                                <div class="ml-0">
                                    <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                    <div class="text-sm text-gray-500">{{ number_format($product->price) }} F CFA</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $product->category->name }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            <div class="text-sm text-gray-900 max-w-xs truncate hover:whitespace-normal hover:overflow-visible">
                                {{ Str::limit($product->description, 100) }}
                                @if(strlen($product->description) > 100)
                                <button class="text-blue-500 hover:text-blue-700 text-xs ml-1 focus:outline-none" 
                                        onclick="toggleDescription(this, '{{ addslashes($product->description) }}')">
                                    Voir plus
                                </button>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if($product->stock > 10)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    En stock ({{ $product->stock }})
                                </span>
                            @elseif($product->stock > 0)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Stock bas ({{ $product->stock }})
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Rupture de stock
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 hidden sm:table-cell">{{ $product->code }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 hidden lg:table-cell">
                            <div class="flex flex-col">
                                <span>{{ $product->created_at->format('d/m/Y') }}</span>
                                <span class="text-xs">{{ $product->created_at->format('H:i') }}</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination si nécessaire -->
        <div class="mt-4">
            @if(method_exists($products, 'links'))
                {{ $products->links() }}
            @endif
        </div>
    </div>
</div>

<!-- Script pour gérer les descriptions longues -->
<script>
function toggleDescription(button, fullDescription) {
    const container = button.parentElement;
    
    // Si le texte complet est déjà affiché
    if (button.textContent === 'Voir moins') {
        container.querySelector('.full-description').remove();
        button.textContent = 'Voir plus';
    } else {
        // Afficher le texte complet
        const fullTextElement = document.createElement('div');
        fullTextElement.className = 'full-description mt-2 text-sm text-gray-800 bg-gray-50 p-3 rounded';
        fullTextElement.textContent = fullDescription;
        container.appendChild(fullTextElement);
        button.textContent = 'Voir moins';
    }
}
</script>
@endsection