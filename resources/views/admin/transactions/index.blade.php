@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto mt-10">

    <!-- Message de succès -->
    @if (session('success'))
        <div class="bg-green-100 border-t-4 border-green-500 text-green-700 p-4 mb-6">
            <p class="font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Section de titre avec bouton d'ajout -->
    <div class="flex justify-between items-center mb-6 bg-white shadow-sm rounded-lg p-6">
        <h2 class="text-2xl font-semibold text-gray-700">Liste des Transactions</h2>
        <!-- <a href="" class="bg-blue-500 text-decoration-none text-white px-4 py-2 rounded-md hover:bg-blue-600 transition duration-300">
            Créer une nouvelle transaction
        </a> -->
    </div>
    
    <!-- Table des transactions -->
    <div class="overflow-hidden bg-white sm:rounded-lg border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paiement ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($transactions as $transaction)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $transaction->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaction->payment->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaction->amount }} €</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaction->status }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap flex items-center gap-3 text-sm font-medium">
                            <!-- Bouton Voir -->
                            <a href="{{ route('transactions.show', $transaction->id) }}" class="text-blue-500 hover:text-blue-700">
<<<<<<< HEAD
                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12m0 0a3 3 0 11-6 0 3 3 0 016 0zm-9 0a9 9 0 0118 0m-9 9a9 9 0 01-9-9"></path>
                                </svg>
=======
                                <i class="fas fa-eye text-lg text-black"></i>

>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                            </a>

                            <!-- Bouton Modifier -->
                            <a href="{{ route('transactions.edit', $transaction->id) }}" class="text-yellow-500 hover:text-yellow-700">
<<<<<<< HEAD
                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 3l4 4m0 0l-2 9H5l-2-9 4-4h10z"></path>
                                </svg>
=======
                                <i class="fas fa-pencil-alt text-lg text-black"></i>

>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                            </a>

                            <!-- Bouton Supprimer -->
                            <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette transaction ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
<<<<<<< HEAD
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
=======
                                    <i class="fas fa-trash text-lg"></i>

>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-center">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
