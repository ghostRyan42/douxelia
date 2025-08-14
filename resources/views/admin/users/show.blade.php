@extends('layouts.admin')

@section('content')
    <div class="w-full min-h-screen bg-gray-50 py-10 px-4 sm:px-8 lg:px-12">
        <!-- Entête avec navigation rapide -->
        <div class="mt-1 mb-4 text-right">
            <a href="{{ url()->previous() }}"
                class="d-inline btn btn-dark  text-decoration-none text-white font-semibold px-8 py-2 rounded-lg transition duration-300 ease-in-out hover:bg-gray-600 shadow-md">
                ⬅ Retour 
            </a>
        </div>

        <!-- En-tête avec boutons d'action -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-3 rounded-full mr-4 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                        {{ $user->fullname }}
                        @if($user->is_admin)
                            <span class="ml-3 text-xs font-semibold bg-blue-600 text-white py-1 px-3 rounded-full shadow-sm">Admin</span>
                        @endif
                        @if(!$user->is_active)
                            <span class="ml-3 text-xs font-semibold bg-red-600 text-white py-1 px-3 rounded-full shadow-sm">Inactif</span>
                        @endif
                    </h1>
                    <p class="text-gray-500 text-sm mt-1">Membre depuis {{ $user->created_at->format('d/m/Y') }}</p>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                    <svg xmlns="http://www.w3.org/2000/svg" class="-ml-0.5 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Modifier
                </a>
                <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                    onclick="event.preventDefault(); Swal.fire({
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
                    <button type="submit" class="inline-flex items-center px-4 py-2.5 border border-transparent rounded shadow-sm text-sm font-medium text-white bg-red-500 hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" class="-ml-0.5 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Supprimer
                    </button>
                </form>
            </div>
        </div>

        <!-- Contenu principal divisé en sections -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Carte d'informations personnelles -->
            <div class="md:col-span-2 space-y-8">
                <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                        <h2 class="text-lg font-semibold text-gray-900">Informations personnelles</h2>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="group transition-all duration-300 ease-in-out">
                            <h3 class="text-sm font-medium text-gray-500 group-hover:text-blue-600">Nom complet</h3>
                            <p class="mt-2 text-base font-medium text-gray-900">{{ $user->fullname }}</p>
                        </div>
                        <div class="group transition-all duration-300 ease-in-out">
                            <h3 class="text-sm font-medium text-gray-500 group-hover:text-blue-600">Email</h3>
                            <p class="mt-2 text-base font-medium text-gray-900">{{ $user->email }}</p>
                        </div>
                        <div class="group transition-all duration-300 ease-in-out">
                            <h3 class="text-sm font-medium text-gray-500 group-hover:text-blue-600">Rôle</h3>
                            <p class="mt-2 text-base font-medium text-gray-900">
                                {{ $user->is_admin ? 'Administrateur' : 'Utilisateur' }}
                            </p>
                        </div>
                        <div class="group transition-all duration-300 ease-in-out">
                            <h3 class="text-sm font-medium text-gray-500 group-hover:text-blue-600">Statut</h3>
                            <div class="mt-2">
                                @if($user->is_active)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 border border-green-200">
                                        <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                                        Actif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 border border-red-200">
                                        <span class="w-2 h-2 bg-red-600 rounded-full mr-2"></span>
                                        Inactif
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="group transition-all duration-300 ease-in-out">
                            <h3 class="text-sm font-medium text-gray-500 group-hover:text-blue-600">Inscrit le</h3>
                            <p class="mt-2 text-base font-medium text-gray-900">{{ \Carbon\Carbon::parse($user->created_at)->locale('fr')->isoFormat('LL') }}</p>
                        </div>
                        <div class="group transition-all duration-300 ease-in-out">
                            <h3 class="text-sm font-medium text-gray-500 group-hover:text-blue-600">Dernière mise à jour</h3>
                            <p class="mt-2 text-base font-medium text-gray-900">{{ \Carbon\Carbon::parse($user->update_at)->locale('fr')->isoFormat('LL à HH:mm') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Détails utilisateur -->
                @if($user->details)
                <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <h2 class="text-lg font-semibold text-gray-900">Coordonnées</h2>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                        @if($user->details->company_name)
                        <div class="group transition-all duration-300 ease-in-out">
                            <h3 class="text-sm font-medium text-gray-500 group-hover:text-blue-600">Entreprise</h3>
                            <p class="mt-2 text-base font-medium text-gray-900">{{ $user->details->company_name }}</p>
                        </div>
                        @endif
                        @if($user->details->phone)
                        <div class="group transition-all duration-300 ease-in-out">
                            <h3 class="text-sm font-medium text-gray-500 group-hover:text-blue-600">Téléphone</h3>
                            <p class="mt-2 text-base font-medium text-gray-900">{{ $user->details->phone }}</p>
                        </div>
                        @endif
                        <div class="md:col-span-2 group transition-all duration-300 ease-in-out">
                            <h3 class="text-sm font-medium text-gray-500 group-hover:text-blue-600">Adresse</h3>
                            <div class="mt-2 p-4 bg-gray-50 rounded-lg border border-gray-100">
                                <p class="text-base font-medium text-gray-900">
                                    {{ $user->details->address_line1 }}<br>
                                    @if($user->details->address_line2)
                                        {{ $user->details->address_line2 }}<br>
                                    @endif
                                    @if($user->details->city || $user->details->country)
                                        {{ $user->details->city ? $user->details->city.', ' : '' }}{{ $user->details->country }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        @if($user->details->order_notes)
                        <div class="md:col-span-2 group transition-all duration-300 ease-in-out">
                            <h3 class="text-sm font-medium text-gray-500 group-hover:text-blue-600">Notes</h3>
                            <div class="mt-2 p-4 bg-gray-50 rounded-lg border border-gray-100">
                                <p class="text-base font-medium text-gray-900">{{ $user->details->order_notes }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @else
                <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <h2 class="text-lg font-semibold text-gray-900">Coordonnées</h2>
                    </div>
                    <div class="p-10 text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-50 rounded-full mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="text-gray-600 mb-4">Aucun détail supplémentaire disponible pour cet utilisateur.</p>
                        <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Ajouter des informations
                        </a>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar avec statistiques et activités -->
            <div class="md:col-span-1 space-y-8">
                <!-- Statistiques utilisateur -->
                <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <h2 class="text-lg font-semibold text-gray-900">Statistiques</h2>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="flex items-center justify-between bg-gradient-to-r from-blue-50 to-white p-4 rounded-lg border border-blue-100 transition-all duration-300 hover:shadow-md">
                            <div class="flex items-center">
                                <div class="rounded-md bg-blue-100 p-3 mr-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Commandes</p>
                                    <p class="text-xl font-semibold text-gray-900">{{ $user->orders->count() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between bg-gradient-to-r from-pink-50 to-white p-4 rounded-lg border border-pink-100 transition-all duration-300 hover:shadow-md">
                            <div class="flex items-center">
                                <div class="rounded-md bg-pink-100 p-3 mr-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Favoris</p>
                                    <p class="text-xl font-semibold text-gray-900">{{ $user->favorites->count() }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between bg-gradient-to-r from-green-50 to-white p-4 rounded-lg border border-green-100 transition-all duration-300 hover:shadow-md">
                            <div class="flex items-center">
                                <div class="rounded-md bg-green-100 p-3 mr-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Produits au panier</p>
                                    <p class="text-xl font-semibold text-gray-900">{{ $user->cart->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions rapides -->
                <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <h2 class="text-lg font-semibold text-gray-900">Actions rapides</h2>
                    </div>
                    <div class="p-3">
                        <ul class="divide-y divide-gray-100">
                            <li class="py-2.5 px-3 hover:bg-blue-50 rounded-lg transition-colors duration-150">
                                <a href="{{ route('users.edit', $user->id) }}" class="flex items-center text-gray-700 hover:text-blue-700 transition-colors duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span class="font-medium">Modifier le profil</span>
                                </a>
                            </li>
                            <li class="py-2.5 px-3 hover:bg-blue-50 rounded-lg transition-colors duration-150">
                                <a href="javascript:;" onclick="openUserOrdersModal()" class="flex items-center text-gray-700 hover:text-blue-700 transition-colors duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <span class="font-medium">Voir les commandes</span>
                                </a>
                            </li>
                            <li class="py-2.5 px-3 hover:bg-blue-50 rounded-lg transition-colors duration-150">
                                <form action="{{ route('users.toggleStatus', $user->id) }}" method="POST"
                                    onsubmit="event.preventDefault(); Swal.fire({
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
                                    @if($user->is_active)
                                       <div class="d-inline-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                            </svg>
                                            <button type="submit" class="font-medium">Désactiver le compte</button>
                                       </div>
                                    @else
                                        <div class="d-inline-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <button type="submit" class="font-medium">Activer le compte</button>
                                        </div>
                                    @endif
                                </form>
                            </li>
                            <!-- <li class="py-2.5 px-3 hover:bg-blue-50 rounded-lg transition-colors duration-150">
                                <form action="" method="POST" class="flex items-center text-gray-700 hover:text-blue-700 transition-colors duration-150 cursor-pointer" onsubmit="return confirm('Êtes-vous sûr de vouloir réinitialiser le mot de passe?');">
                                    @csrf
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                    </svg>
                                    <button type="submit" class="font-medium">Réinitialiser le mot de passe</button>
                                </form>
                            </li> -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation et boutons d'action -->
        <!-- <div class="mt-10 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ route('users.index') }}"
                class="group inline-flex items-center px-4 py-2.5 bg-white border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500 group-hover:text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour à la liste des utilisateurs
            </a>

            <div class="mt-4 sm:mt-0 flex space-x-2">
                <a href="" class="inline-flex items-center px-4 py-2.5 bg-white border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Exporter les données
                </a>
                <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                    <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Modifier le profil
                </a>
            </div>
        </div> -->
    </div>
    <div id="userOrdersModal" class="fixed inset-0 z-50 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Fond gris semi-transparent -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeUserOrdersModal()"></div>

            <!-- Centrer le modal -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Contenu du modal -->
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
                <!-- En-tête du modal -->
                <div class="bg-gradient-to-r from-blue-50 to-white px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-2 rounded-full mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            Commandes de {{ $user->fullname }}
                        </h3>
                    </div>
                    <button type="button" class="text-gray-400 hover:text-gray-500 focus:outline-none" onclick="closeUserOrdersModal()">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Corps du modal -->
                <div class="bg-white px-4 py-5 sm:p-6 max-h-[70vh] overflow-y-auto">
                    @if($user->orders->count() > 0)
                        <div class="space-y-6">
                            @foreach($user->orders as $key=>$order)
                                <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                                    <div class="px-4 py-4 sm:px-6 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="bg-blue-100 rounded-full p-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <h3 class="text-sm font-medium text-gray-900">
                                                        Commande #{{ $key + 1 }}
                                                    </h3>
                                                    <p class="text-xs text-gray-500">
                                                        {{ \Carbon\Carbon::parse($order->created_at)->locale('fr')->isoFormat('LL à HH:mm') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div>
                                                <!-- Badge statut de la commande -->
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    {{$order->status->label() ?? ''}}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-4 py-4 sm:px-6 border-b border-gray-100">
                                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500">Montant total</dt>
                                                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ number_format($order->total_price, 2) }} fcfa</dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500">Articles</dt>
                                                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $order->orderItems->count() }}</dd>
                                            </div>
                                            <div>
                                                <dt class="text-xs font-medium text-gray-500">Mode de paiement</dt>
                                                <dd class="mt-1 text-sm font-semibold text-gray-900">{{ isset($ $order->payment_method) ? $order->payment_method->label() : '' }}</dd>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-4 py-3 sm:px-6 bg-gray-50 text-right">
                                        <a href="{{ route('orders.show', $order->id) }}" class="d-inline btn btn-dark items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-dark-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                                            <i class="fas fa-eye -ml-0.5 mr-2"></i>
                                            Détails
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-50 rounded-full mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune commande</h3>
                            <p class="text-gray-500 max-w-md mx-auto">
                                Cet utilisateur n'a pas encore effectué de commande sur votre plateforme.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Pied du modal -->
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm" onclick="closeUserOrdersModal()">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        function openUserOrdersModal() {
            document.getElementById('userOrdersModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeUserOrdersModal() {
            document.getElementById('userOrdersModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Fermer le modal avec la touche Echap
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeUserOrdersModal();
            }
        });
    </script>
@endsection
