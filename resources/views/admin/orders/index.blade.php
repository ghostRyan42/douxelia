@extends('layouts.admin')

@section('content')
<<<<<<< HEAD
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- En-tête -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 bg-white shadow-sm rounded-lg p-4 md:p-6">
        <h2 class="text-xl md:text-2xl font-bold text-gray-800 flex items-center gap-2 mb-4 md:mb-0">
            <svg class="w-6 h-6 md:w-7 md:h-7 text-blue-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M3 3h14v14H3V3zm2 2v10h10V5H5zm3 2h4v2H8V7zm0 4h4v2H8v-2z"/>
            </svg>
            Liste des commandes
        </h2>
        
        <!-- Filtres et recherche -->
        <div class="w-full md:w-auto flex flex-col sm:flex-row gap-3">
            <div class="relative">
                <input type="text" placeholder="Rechercher..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <svg class="w-5 h-5 text-gray-400 absolute right-3 top-2.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                </svg>
            </div>
            
            <select class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <option value="">Tous les statuts</option>
                @foreach (App\Enums\OrderStatus::cases() as $statut)
                    <option value="{{ $statut->value }}">{{ $statut->label() }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Cartes pour mobile et tablette (<md) -->
    <div class="md:hidden space-y-4">
        @foreach ($orders as $order)
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                <div class="flex justify-between items-center mb-3">
                    <span class="font-semibold text-gray-700">Commande #{{ $order->id }}</span>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $order->status->getColor() }}">
                        {{ $order->status }}
                    </span>
                </div>
                
                <div class="space-y-2 text-sm text-gray-600">
                    <div class="flex justify-between">
                        <span>Client:</span>
                        <span class="font-medium">{{ $order->user->name }} {{ $order->user->last_name ?? ''}}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Montant:</span>
                        <span class="font-medium">{{ number_format($order->total_price, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Date:</span>
                        <span>{{ $order->created_at->format('d/m/Y') }}</span>
                    </div>
                    
                    <!-- Méthode de paiement (info supplémentaire) -->
                    @if(isset($order->payment))
                    <div class="flex justify-between">
                        <span>Paiement:</span>
                        <span>{{ $order->payment->method }}</span>
                    </div>
                    @endif
                    
                    <!-- Nombre d'articles (info supplémentaire) -->
                    <div class="flex justify-between">
                        <span>Articles:</span>
                        <span>{{ $order->orderItems->count() }}</span>
                    </div>
                </div>
                
                <div class="mt-4 pt-3 border-t border-gray-100 flex justify-around">
                    <a href="{{ route('orders.show', $order->id) }}" class="flex items-center gap-1 text-blue-500">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <span class="d-none d-md-block">Voir</spancl>
                    </a>
                    
                    <a href="{{ route('orders.edit', $order->id) }}" class="flex items-center gap-1 text-yellow-500">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span class="d-none d-md-block">Modifier</span>
                    </a>
                    
                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="inline" 
                          onsubmit="return confirm('Voulez-vous vraiment supprimer cette commande ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="flex items-center gap-1 text-red-500">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span class="d-none d-md-block">Supprimer</span>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Tableau pour desktop (md+) -->
    <div class="hidden md:block overflow-hidden bg-white rounded-lg border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Articles</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paiement</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $order->id }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 mr-2">
                                        {{ substr($order->user->name, 0, 1) }}
                                    </div>
                                    {{ $order->user->name }} {{ $order->user->last_name ?? ''}}
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 font-medium">
                                {{ number_format($order->total_price, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                {{ $order->orderItems->count() }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $order->status->getColor() }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                {{ isset($order->payment_method) ? $order->payment_method->label() : 'Non renseigné' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('orders.show', $order->id) }}" class="text-blue-500 hover:text-blue-700 p-1 rounded hover:bg-blue-50" title="Voir la commande">
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>

                                    <a href="{{ route('orders.edit', $order->id) }}" class="text-yellow-500 hover:text-yellow-700 p-1 rounded hover:bg-yellow-50" title="Modifier la commande">
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="inline" 
                                          onsubmit="event.preventDefault(); Swal.fire({
=======
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- En-tête -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 bg-white shadow-sm rounded-lg p-4 md:p-6">
            <h2 class="text-xl md:text-2xl font-bold text-gray-800 flex items-center gap-2 mb-4 md:mb-0">
                <svg class="w-6 h-6 md:w-7 md:h-7 text-blue-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path d="M3 3h14v14H3V3zm2 2v10h10V5H5zm3 2h4v2H8V7zm0 4h4v2H8v-2z" />
                </svg>
                Liste des commandes
            </h2>

            <!-- Filtres et recherche -->
            <div class="w-full md:w-auto flex flex-col sm:flex-row gap-3">
                <div class="relative">
                    <input type="text" placeholder="Rechercher..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <svg class="w-5 h-5 text-gray-400 absolute right-3 top-2.5" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                            clip-rule="evenodd" />
                    </svg>
                </div>

                <select class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tous les statuts</option>
                    @foreach (App\Enums\OrderStatus::cases() as $statut)
                        <option value="{{ $statut->value }}">{{ $statut->label() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Cartes pour mobile et tablette (<md) -->
        <div class="md:hidden space-y-4">
            @foreach ($orders as $order)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                    <div class="flex justify-between items-center mb-3">
                        <span class="font-semibold text-gray-700">Commande #{{ $order->id }}</span>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $order->status->getColor() }}">
                            {{ $order->status }}
                        </span>
                    </div>

                    <div class="space-y-2 text-sm text-gray-600">
                        <div class="flex justify-between">
                            <span>Client:</span>
                            <span class="font-medium">{{ $order->user->name }} {{ $order->user->last_name ?? '' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Montant:</span>
                            <span class="font-medium">{{ number_format($order->total_price, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Date:</span>
                            <span>{{ $order->created_at->format('d/m/Y') }}</span>
                        </div>

                        <!-- Méthode de paiement (info supplémentaire) -->
                        @if (isset($order->payment))
                            <div class="flex justify-between">
                                <span>Paiement:</span>
                                <span>{{ $order->payment->method }}</span>
                            </div>
                        @endif

                        <!-- Nombre d'articles (info supplémentaire) -->
                        <div class="flex justify-between">
                            <span>Articles:</span>
                            <span>{{ $order->orderItems->count() }}</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-gray-100 flex justify-around">
                        <a href="{{ route('orders.show', $order->id) }}" class="flex items-center gap-1 text-blue-500">
                            <i class="fas fa-eye text-lg text-black"></i>

                        </a>

                        <a href="{{ route('orders.edit', $order->id) }}" class="flex items-center gap-1 text-yellow-500">
                            <i class="fas fa-pencil-alt text-lg text-black"></i>


                        </a>

                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="inline"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette commande ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex items-center gap-1 text-red-500">
                                <i class="fas fa-trash text-lg"></i>

                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Tableau pour desktop (md+) -->
        <div class="hidden md:block overflow-hidden bg-white rounded-lg border border-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Client</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Articles</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Statut</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Paiement</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #{{ $order->id }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                    <div class="flex items-center">
                                        <div
                                            class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 mr-2">
                                            {{ substr($order->user->name, 0, 1) }}
                                        </div>
                                        {{ $order->user->name }} {{ $order->user->last_name ?? '' }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 font-medium">
                                    {{ number_format($order->total_price, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                    {{ $order->orderItems->count() }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm">
                                    <span
                                        class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $order->status->getColor() }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                    {{ isset($order->payment_method) ? $order->payment_method->label() : 'Non renseigné' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                    {{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('orders.show', $order->id) }}"
                                            class="text-blue-500 hover:text-blue-700 p-1 rounded hover:bg-blue-50"
                                            title="Voir la commande">
                                            <i class="fas fa-eye text-lg text-black"></i>

                                        </a>

                                        <a href="{{ route('orders.edit', $order->id) }}"
                                            class="text-yellow-500 hover:text-yellow-700 p-1 rounded hover:bg-yellow-50"
                                            title="Modifier la commande">
                                            <i class="fas fa-pencil-alt text-lg text-black"></i>

                                        </a>

                                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST"
                                            class="inline"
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
                                        <button type="submit" class="text-red-500 hover:text-red-700 p-1 rounded hover:bg-red-50" title="Supprimer la commande">
                                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-center items-center">
        {{ $orders->links() }}
    </div>
</div>
@endsection
=======
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-500 hover:text-red-700 p-1 rounded hover:bg-red-50"
                                                title="Supprimer la commande">
                                                <i class="fas fa-trash text-lg"></i>

                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-center items-center">
            {{ $orders->links() }}
        </div>
    </div>
@endsection
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
