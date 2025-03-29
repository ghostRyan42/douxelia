@extends('layouts.admin')

@section('content')
<div class="bg-gray-50 p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Bienvenue de nouveau, {{ Auth::user()->name }}!</h1>
    </div>
    
    <p class="text-gray-600 mb-8">Voici ce qui se passe dans votre boutique aujourd'hui.

    </p>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <!-- Total Revenue -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Revenue</p>
                    <h3 class="text-2xl font-bold mt-1">{{ number_format($totalRevenue) }} F CFA</h3>
                </div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Pour ce mois :  {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
        <!-- Total Utilisateurs -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Utilisateurs</p>
                    <h3 class="text-2xl font-bold mt-1">{{$totalUsers}}</h3>
                </div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Pour ce mois :  {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
        
        <!-- Total Commande -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Commandes</p>
                    <h3 class="text-2xl font-bold mt-1">{{ number_format($totalDeals) }}</h3>
                </div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Pour ce mois :  {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
        <!-- Total Categories -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Catégories</p>
                    <h3 class="text-2xl font-bold mt-1">{{ number_format($totalCategories) }}</h3>
                </div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Pour ce mois :  {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
        <!-- Total Produits -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Produits</p>
                    <h3 class="text-2xl font-bold mt-1">{{ number_format($totalProducts) }}</h3>
                </div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Pour ce mois :  {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
        <!-- Total Avis -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Avis</p>
                    <h3 class="text-2xl font-bold mt-1">{{ number_format($totalReviews) }}</h3>
                </div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Pour ce mois :  {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
        </div>
    </div>
    
    {{-- <!-- Earnings Chart -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Earnings</h3>
        <div class="h-64">
            <!-- Placeholder for chart - you would replace this with a real chart library -->
            <div class="flex items-end h-48 border-b border-l border-gray-200">
                <div class="flex-1 flex justify-around items-end">
                    <div class="w-6 bg-blue-500 rounded-t" style="height: 20%"></div>
                    <div class="w-6 bg-blue-500 rounded-t" style="height: 40%"></div>
                    <div class="w-6 bg-blue-500 rounded-t" style="height: 60%"></div>
                    <div class="w-6 bg-blue-500 rounded-t" style="height: 80%"></div>
                    <div class="w-6 bg-blue-500 rounded-t" style="height: 100%"></div>
                    <div class="w-6 bg-blue-500 rounded-t" style="height: 70%"></div>
                    <div class="w-6 bg-blue-500 rounded-t" style="height: 50%"></div>
                    <div class="w-6 bg-blue-500 rounded-t" style="height: 30%"></div>
                    <div class="w-6 bg-blue-500 rounded-t" style="height: 10%"></div>
                    <div class="w-6 bg-blue-500 rounded-t" style="height: 40%"></div>
                    <div class="w-6 bg-blue-500 rounded-t" style="height: 60%"></div>
                </div>
            </div>
            <div class="flex justify-between text-xs text-gray-500 mt-2 px-2">
                <span>JAN</span>
                <span>FEB</span>
                <span>MAR</span>
                <span>APR</span>
                <span>MAY</span>
                <span>JUN</span>
                <span>JUL</span>
                <span>AUG</span>
                <span>SEP</span>
                <span>OCT</span>
                <span>NOV</span>
                <span>DEC</span>
            </div>
        </div>
    </div> --}}
    <!-- Earnings Chart -->
<div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
    <h3 class="text-lg font-semibold text-gray-700 mb-4">Gains</h3>
    <div class="h-64">
        <!-- Graphique réel ici -->
        <canvas id="monthlyEarningsChart"></canvas>
    </div>
</div>

   
        <!-- Top Selling Products -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 lg:col-span-2">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-700">Top produits</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom Produit</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categorie</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($products as $product)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $product->price }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $product->category->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $product->description }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">{{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $product->code }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                <div class="flex items-center">
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $product->created_at->format('Y-m-d') }} <!-- Date -->
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $product->created_at->format('H:i:s') }} <!-- Heure -->
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
       
        
       
</div>
@endsection
