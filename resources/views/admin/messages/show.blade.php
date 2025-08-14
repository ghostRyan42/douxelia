@extends('layouts.admin')

@section('content')
    <div class="max-w-4xl mx-auto mt-10">

        <!-- Bouton retour -->
        <div class="mb-6">
            <a href="{{ route('messages.index') }}"
                class=" btn btn-dark text-decoration-none text-white font-semibold px-8 py-2 rounded-lg transition duration-300 ease-in-out hover:bg-gray-600 shadow-md">
                ⬅ Retour à la liste des messages
            </a>
        </div>

        <!-- Carte du message -->
        <div class="bg-white shadow-lg rounded-lg p-6 border border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Détails du message</h2>

            <div class="mb-4">
                <span class="text-sm font-medium text-gray-500">Nom de l'expéditeur</span>
                <p class="text-lg text-gray-800">{{ $message->nom }}</p>
            </div>

            <div class="mb-4">
                <span class="text-sm font-medium text-gray-500">Message</span>
                <p class="text-gray-700 whitespace-pre-line">{{ $message->message }}</p>
            </div>

            <div class="mb-4">
                <span class="text-sm font-medium text-gray-500">Date d'envoi</span>
                <p class="text-gray-700">{{ $message->created_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="flex gap-3 mt-6">
                @if($message->user_id)
                    <a href="{{ route('users.show', $message->user_id) }}" class="text-blue-500 hover:text-blue-700">
                        <i class="fas fa-eye text-lg text-black"></i>
                    </a>
                @endif

                <!-- Bouton Supprimer -->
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
        </div>

    </div>
@endsection
