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
                <svg class="w-8 h-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path
                        d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.564-.955L10 .5l2.948 5.455 6.564.955-4.756 4.635 1.122 6.545z" />
                </svg>
                Liste des Utilisateurs
            </h2>
            {{-- <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-decoration-none hover:bg-blue-700 transition duration-300">
            Créer un utilisateur
        </a> --}}
        </div>

        <!-- Version mobile : cards -->
        <div class="block sm:hidden space-y-4">
            @forelse ($users as $user)
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-sm font-medium text-gray-900">{{ $user->name }} {{ $user->last_name }}</h3>
                        <span class="text-xs text-gray-500">{{ $user->email }}</span>
                    </div>

                    <div class="mb-2">
                        <form action="{{ route('users.toggleStatus', $user->id) }}" method="POST" onsubmit="event.preventDefault(); Swal.fire({
                                    title: 'Êtes-vous sûr ?',
                                    text: 'Voulez-vous vraiment {{ $user->is_active ? 'désactiver' : 'activer' }} cet utilisateur ?',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Oui, confirmer',
                                    cancelButtonText: 'Annuler'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        this.submit();
                                    }
                                });">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="{{ $user->is_active ? 'bg-blue-500' : 'bg-red-500' }} text-white px-2 py-1 rounded text-sm">
                                {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                            </button>
                        </form>
                    </div>

                    <div class="mt-4 pt-3 border-t border-gray-100 flex justify-around">

                        <a href="{{ route('users.show', $user->id) }}" class="text-blue-500 hover:text-blue-700">
                            <i class="fas fa-eye text-lg text-black"></i>
                        </a>
                        <a href="{{ route('users.edit', $user->id) }}" class="text-yellow-500 hover:text-yellow-700">
                            <i class="fas fa-pencil-alt text-lg text-black"></i>
                        </a>

                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onclick="event.preventDefault(); Swal.fire({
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
                </div>
            @empty
                <div class="bg-white border border-gray-200 rounded-lg p-6 text-center text-gray-500">
                    Aucun utilisateur trouvé.
                </div>
            @endforelse
        </div>

        <!-- Version desktop : table classique -->
        <div class="hidden sm:block overflow-hidden bg-white sm:rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activer/Désactiver</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($users as $user)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->name }} {{ $user->last_name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <form action="{{ route('users.toggleStatus', $user->id) }}" method="POST" onsubmit="event.preventDefault(); Swal.fire({
                                            title: 'Êtes-vous sûr ?',
                                            text: 'Voulez-vous vraiment {{ $user->is_active ? 'désactiver' : 'activer' }} cet utilisateur ?',
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonColor: '#3085d6',
                                            cancelButtonColor: '#d33',
                                            confirmButtonText: 'Oui, confirmer',
                                            cancelButtonText: 'Annuler'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                this.submit();
                                            }
                                        });">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="{{ $user->is_active ? 'bg-blue-500' : 'bg-red-500' }} text-white px-2 py-1 rounded">
                                        {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center gap-4">
                                    <a href="{{ route('users.show', $user->id) }}" class="text-blue-500 hover:text-blue-700">
                                        <i class="fas fa-eye text-lg text-black"></i>
                                    </a>
                                    <a href="{{ route('users.edit', $user->id) }}" class="text-yellow-500 hover:text-yellow-700">
                                        <i class="fas fa-pencil-alt text-lg text-black"></i>
                                    </a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" onclick="event.preventDefault(); Swal.fire({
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
            {{ $users->links() }}
        </div>

    </div>
@endsection
