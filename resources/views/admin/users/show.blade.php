@extends('layouts.admin')

@section('content')
    <div class="w-full min-h-screen bg-gray-100 py-8">
        <div class="bg-white shadow-sm justify-center rounded p-4 sm:p-6 flex items-center gap-4 mb-2">
            <h2 class="text-2xl font-bold text-gray-800">Détails de l'utilisateur: {{ $user->name }}</h2>
        </div>

        <div class="w-full max-w-7xl bg-white rounded-lg p-8">
            <!-- Détails de l'utilisateur -->
<<<<<<< HEAD
            <div class="flex justify-between gap-6 text-lg">
=======
            <div class="flex flex-col justify-between gap-6 text-lg">
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">Nom:</strong>
                    <span class="text-gray-900 font-medium">{{ $user->name }}</span>
                </div>
                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">Email:</strong>
                    <span class="text-gray-900 font-medium">{{ $user->email }}</span>
                </div>
                <div class="flex items-center space-x-3">
                    <strong class="text-gray-600 w-40">Rôle:</strong>
                    <span class="text-gray-900 font-medium">{{ $user->is_admin ? 'Administrateur' : 'Utilisateur' }}</span>
                </div>
            </div>

            <!-- Lien Retour à la liste des utilisateurs -->
            <div class="mt-8 text-right">
                <a href="{{ route('users.index') }}"
                    class="inline-block bg-gray-500 text-decoration-none text-white font-semibold px-8 py-3 rounded-lg transition duration-300 ease-in-out hover:bg-gray-600">
                    ⬅ Retour à la liste des utilisateurs
                </a>
            </div>
        </div>
    </div>
@endsection
