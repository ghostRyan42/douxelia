@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white rounded-lg p-6">
    <h2 class="text-2xl font-semibold text-gray-700">Détails de l'utilisateur</h2>

    <div class="mt-6">
        <p><strong>Nom :</strong> {{ $user->name }}</p>
        <p><strong>Email :</strong> {{ $user->email }}</p>
        <p><strong>Rôle :</strong> {{ $user->is_admin ? 'Administrateur' : 'Utilisateur' }}</p>
    </div>

    <div class="mt-6 flex justify-between items-center">
        <a href="{{ route('users.edit', $user->id) }}" class="bg-yellow-500  text-decoration-none text-white px-4 py-2  hover:bg-yellow-600">Modifier</a>
        <a href="{{ route('users.index') }}" class="text-gray-500 text-decoration-none hover:text-gray-700">Retour à la liste</a>
    </div>
</div>
@endsection
