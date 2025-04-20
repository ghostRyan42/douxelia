@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto mt-10">

    <!-- Message de succès -->
    @if(session('success'))
        <div class="bg-green-100 border-t-4 border-green-500 text-green-700 p-4 mb-6">
            <p class="font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Section de titre avec bouton d'ajout -->
    <div class="flex justify-between items-center mb-6 bg-white shadow-sm rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
            <svg class="w-8 h-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.564-.955L10 .5l2.948 5.455 6.564.955-4.756 4.635 1.122 6.545z"/>
            </svg>
            Liste des Paiements
        </h2>
        <a href="{{ route('payments.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-decoration-none hover:bg-blue-700 transition duration-300">
            Ajouter un paiement
        </a>
    </div>

    <!-- Table des paiements -->
    <div class="overflow-hidden bg-white sm:rounded-lg border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($payments as $payment)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $payment->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $payment->amount }} €</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $payment->status }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $payment->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-4">
                                <a href="{{ route('payments.show', $payment->id) }}" class="text-blue-500 hover:text-blue-700">
<<<<<<< HEAD
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12m0 0a3 3 0 11-6 0 3 3 0 016 0zm-9 0a9 9 0 0118 0m-9 9a9 9 0 01-9-9"></path>
                                    </svg>
                                </a>

                                <a href="{{ route('payments.edit', $payment->id) }}" class="text-yellow-500 hover:text-yellow-700">
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 3l4 4m0 0l-2 9H5l-2-9 4-4h10z"></path>
                                    </svg>
=======
                                    <i class="fas fa-eye text-lg text-black"></i>

                                </a>

                                <a href="{{ route('payments.edit', $payment->id) }}" class="text-yellow-500 hover:text-yellow-700">
                                    <i class="fas fa-pencil-alt text-lg text-black"></i>

>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                                </a>

                                <form action="{{ route('payments.destroy', $payment->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?');">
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
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-center">
        {{ $payments->links() }}
    </div>
</div>
@endsection
