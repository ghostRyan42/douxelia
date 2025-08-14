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
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                <svg class="w-8 h-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path
                        d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.564-.955L10 .5l2.948 5.455 6.564.955-4.756 4.635 1.122 6.545z" />
                </svg>
                Liste des Messages envoyés par les visiteurs du site
            </h2>
        </div>

        <!-- Version mobile : cards -->
        <div class="block sm:hidden space-y-4">
            @forelse ($messages as $message)
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-sm font-medium text-gray-900">{{ $message->nom }}</h3>
                        <span
                            class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($message->created_at)->format('d/m/Y H:i') }}</span>
                    </div>
                    <p class="text-sm text-gray-600 mb-2">{{ $message->message }}</p>
                    <div class="mt-4 pt-3 border-t border-gray-100 flex justify-around">
                        <form action="{{ route('messages.destroy', $message->id) }}" method="GET" class="inline-block">
                            @csrf
                            <button>
                                <i class="fas fa-eye text-lg text-black"></i>
                            </button>
                        </form>
                        <form action="{{ route('messages.destroy', $message->id) }}" method="POST" class="inline-block" onsubmit="event.preventDefault(); Swal.fire({
                                    title: 'Êtes-vous sûr ?',
                                    text: 'Cette action est irréversible !',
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
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm"><i class="fas fa-trash text-lg"></i></button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white border border-gray-200 rounded-lg p-6 text-center text-gray-500">
                    Aucun message trouvé.
                </div>
            @endforelse
        </div>

        <!-- Version desktop : table classique -->
        <div class="hidden sm:block overflow-hidden bg-white sm:rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contenu du message</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date d'envoi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($messages as $message)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $message->nom}}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $message->message }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $message->created_at}}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center gap-4">
                                    <a href="{{ route('messages.show', $message->id) }}" class="text-blue-500 hover:text-blue-700">
                                        <i class="fas fa-eye text-lg text-black"></i>
                                    </a>
                                    <form action="{{ route('messages.destroy', $message->id) }}" method="POST" onclick="event.preventDefault(); Swal.fire({
                                            title: 'Êtes-vous sûr ?',
                                            text: 'Cette action est irréversible !',
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonColor: '#3085d6',
                                            cancelButtonColor: '#d33',
                                            confirmButtonText: 'Oui, supprimer !',
                                            cancelButtonText: 'Annuler'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                this.closest('form').submit();
                                            }
                                        });">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">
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


        <!-- Pagination -->
        <div class="mt-6 flex justify-center">
            {{ $messages->links() }}
        </div>
    </div>
@endsection
