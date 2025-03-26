@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6 bg-white rounded-lg">
    <h2 class="text-2xl font-semibold text-gray-800 mb-10">Ajouter une nouvelle catégorie</h2>

    <!-- Affichage des erreurs -->
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label for="name" class="block text-lg font-medium text-gray-700">Nom de la catégorie</label>
            <input type="text" name="name" id="name" class="mt-2 block w-full px-4 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required value="{{ old('name') }}">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-lg font-medium text-gray-700">Description</label>
            <textarea name="description" id="description" class="mt-2 block w-full px-4 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
        </div>

        <div class="mb-6">
            <label for="image" class="block text-lg font-medium text-gray-700">Image</label>
            <input type="file" name="image" id="image" class="mt-2 block w-full px-4 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div class="flex justify-end space-x-6">
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition duration-300">
                Créer
            </button>
            <a href="{{ route('categories.index') }}" class="bg-gray-600 text-decoration-none text-white px-6 py-2  hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 transition duration-300">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
