@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 bg-white rounded-lg p-6 shadow-sm">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 flex items-center">
                Commande #{{ $order->id }}
                <span class="ml-3 px-3 py-1 text-xs font-semibold rounded-full bg-{{ $order->status->getColor() }}-200">
                    {{ $order->status->label() }}
                </span>
            </h2>
            <p class="text-sm text-gray-500 mt-1">Créée le {{ $order->created_at->format('d/m/Y à H:i') }}</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-2 mt-4 sm:mt-0">
            <a href="{{ route('orders.edit', $order->id) }}" class="inline-flex items-center justify-center px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Modifier
            </a>
            <a href="{{ route('orders.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-400">
                <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                </svg>
                Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informations client (1ère colonne sur desktop) -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm p-6 h-full">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Informations client
                </h3>

                <div class="flex items-center mb-4">
                    <div class="h-12 w-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-lg mr-3">
                        {{ substr($order->user->name, 0, 1) }}
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800">{{ $order->user->name }} {{ $order->user->last_name ?? '' }}</h4>
                        <p class="text-sm text-gray-500">{{ $order->user->email }}</p>
                    </div>
                </div>

                <div class="space-y-3 mt-6">
                    <!-- Téléphone -->
                    @if (isset($order->user->phone))
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-gray-500 mr-3 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <div>
                            <p class="text-xs text-gray-500">Téléphone</p>
                            <p class="text-gray-800">{{ $order->user->phone }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Adresse -->
                    @if (isset($order->user->address))
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-gray-500 mr-3 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <div>
                            <p class="text-xs text-gray-500">Adresse de livraison</p>
                            <p class="text-gray-800">{{ $order->user->address }}</p>
                            @if(isset($order->user->city) && isset($order->user->postal_code))
                                <p class="text-gray-800">{{ $order->user->postal_code }} {{ $order->user->city }}</p>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Client depuis -->
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-gray-500 mr-3 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <div>
                            <p class="text-xs text-gray-500">Client depuis le</p>
                            <p class="text-gray-800">{{\Carbon\Carbon::parse($order->user->created_at)->locale('fr')->isoFormat('LL à HH:mm') }}</p>
                        </div>
                    </div>

                    <!-- Nombre de commandes -->
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-gray-500 mr-3 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <div>
                            <p class="text-xs text-gray-500">Nombre de commandes</p>
                            <p class="text-gray-800">{{ $order->user->orders->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Détails de la commande (2e et 3e colonnes sur desktop) -->
        <div class="lg:col-span-2">
            <!-- Résumé de la commande -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Résumé de la commande
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mb-6">
                    <!-- Date de commande -->
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500">Date de commande</p>
                        <p class="text-gray-800 font-medium">{{ \Carbon\Carbon::parse($order->created_at)->locale('fr')->isoFormat('LL à HH:mm') }}</p>
                    </div>

                    <!-- Statut -->
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500">Statut</p>
                        <p class="mt-1">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-{{ $order->status->getColor() }}-200">
                                {{ $order->status->label() }}
                            </span>
                        </p>
                    </div>

                    <!-- Stock : retiré à la validation, rendu à l'annulation -->
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500">Stock</p>
                        <p class="text-gray-800 font-medium">
                            @if ($order->stock_applied_at)
                                Retiré le {{ $order->stock_applied_at->locale('fr')->isoFormat('LL à HH:mm') }}
                            @else
                                Pas encore retiré du catalogue
                            @endif
                        </p>
                    </div>

                    <!-- Méthode de paiement -->
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500">Méthode de paiement</p>
                        <p class="text-gray-800 font-medium">
                            {{ $order->payment->method ?? 'Non renseigné' }}
                        </p>
                    </div>

                    <!-- Date de livraison (si disponible) -->
                    @if (isset($order->delivery_date))
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500">Date de livraison</p>
                        <p class="text-gray-800 font-medium">{{ $order->delivery_date->format('d/m/Y') }}</p>
                    </div>
                    @endif

                    <!-- Nombre d'articles -->
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500">Nombre d'articles</p>
                        <p class="text-gray-800 font-medium">{{ $order->orderItems->count() }}</p>
                    </div>

                    <!-- Total -->
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500">Total</p>
                        <p class="text-gray-800 font-semibold">{{ number_format($order->total_price, 0, ',', ' ') }} FCFA</p>
                    </div>
                </div>

                <!-- Notes (si disponible) -->
                @if (isset($order->notes))
                <div class="mt-4 p-4 bg-yellow-50 rounded-lg border border-yellow-100">
                    <h4 class="text-sm font-medium text-yellow-800 mb-2 flex items-center">
                        <svg class="w-4 h-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Notes
                    </h4>
                    <p class="text-sm text-yellow-700">{{ $order->notes }}</p>
                </div>
                @endif
            </div>

            <!-- Liste des produits -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Produits commandés ({{ $order->orderItems->count() }})
                </h3>

                <!-- Version mobile: cartes -->
                <div class="sm:hidden space-y-4">
                    @foreach ($order->orderItems as $item)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-start space-x-3">
                            <!-- Image du produit -->
                            <div class="h-16 w-16 bg-gray-100 rounded-md flex items-center justify-center overflow-hidden">
                                @if(isset($item->product->image_url))
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                                @else
                                    <svg class="h-8 w-8 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                @endif
                            </div>

                            <div class="flex-1">
                                <h4 class="font-medium text-gray-800">{{ $item->product->name }}</h4>
                                <div class="text-sm text-gray-500">
                                    <p>Quantité: {{ $item->quantity }}</p>
                                    <p>Prix unitaire: {{ number_format($item->price, 0, ',', ' ') }} FCFA</p>
                                    <p class="font-medium text-gray-700 mt-1">
                                        Sous-total: {{ number_format($item->price * $item->quantity, 0, ',', ' ') }} FCFA
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Version desktop: tableau -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix unitaire</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sous-total</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($order->orderItems as $item)
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-12 w-12 bg-gray-100 rounded-md flex items-center justify-center overflow-hidden mr-3">
                                            @if(isset($item->product->image_url))
                                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                                            @else
                                                <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $item->product->name }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                Réf: {{ $item->product->code ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ number_format($item->price, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ number_format($item->price * $item->quantity, 0, ',', ' ') }} FCFA
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right text-sm font-medium text-gray-700">Sous-total:</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                    {{ number_format($order->orderItems->sum(function($item) { return $item->price * $item->quantity; }), 0, ',', ' ') }} FCFA
                                </td>
                            </tr>
                            @if(isset($order->shipping_cost) && $order->shipping_cost > 0)
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right text-sm font-medium text-gray-700">Frais de livraison:</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                    {{ number_format($order->shipping_cost, 0, ',', ' ') }} FCFA
                                </td>
                            </tr>
                            @endif
                            @if(isset($order->discount) && $order->discount > 0)
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right text-sm font-medium text-gray-700">Remise:</td>
                                <td class="px-4 py-3 text-sm font-medium text-green-600">
                                    -{{ number_format($order->discount, 0, ',', ' ') }} FCFA
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right text-sm font-bold text-gray-900">Total:</td>
                                <td class="px-4 py-3 text-sm font-bold text-gray-900">
                                    {{ number_format($order->total_price, 0, ',', ' ') }} FCFA
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Récapitulatif des prix (visible uniquement sur mobile) -->
                <div class="sm:hidden mt-6 border-t pt-4 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Sous-total:</span>
                        <span class="font-medium">
                            {{ number_format($order->orderItems->sum(function($item) { return $item->price * $item->quantity; }), 0, ',', ' ') }} FCFA
                        </span>
                    </div>
                    @if(isset($order->shipping_cost) && $order->shipping_cost > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Frais de livraison:</span>
                        <span class="font-medium">{{ number_format($order->shipping_cost, 0, ',', ' ') }} FCFA</span>
                    </div>
                    @endif
                    @if(isset($order->discount) && $order->discount > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Remise:</span>
                        <span class="font-medium text-green-600">-{{ number_format($order->discount, 0, ',', ' ') }} FCFA</span>
                    </div>
                    @endif
                    <div class="flex justify-between pt-2 border-t border-gray-200">
                        <span class="font-bold">Total:</span>
                        <span class="font-bold">{{ number_format($order->total_price, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Historique des statuts -->
    @if(isset($order->statusHistory) && $order->statusHistory->count() > 0)
    <div class="mt-6 bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Historique des statuts
        </h3>

        <div class="overflow-hidden">
            <ul class="relative border-l border-gray-200 ml-3 mt-3 space-y-6">
                @foreach($order->statusHistory as $history)
                <li class="ml-6">
                    <span class="absolute flex items-center justify-center w-6 h-6 bg-blue-100 rounded-full -left-3 ring-8 ring-white">
                        <svg class="w-3 h-3 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <h4 class="text-base font-semibold text-gray-900">
                        {{ $history->status }}
                    </h4>
                    <time class="block mb-2 text-sm font-normal leading-none text-gray-400">
                        {{ $history->created_at->format('d/m/Y à H:i') }}
                    </time>
                    @if($history->comment)
                    <p class="text-sm text-gray-500">
                        {{ $history->comment }}
                    </p>
                    @endif
                </li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif
</div>
@endsection