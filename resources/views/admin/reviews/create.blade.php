@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto mt-10">
    <div class="bg-white sm:rounded-lg p-6">
        <h2 class="text-2xl font-semibold text-gray-700 mb-4">Ajouter un Avis</h2>

        <form action="{{ route('reviews.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="product_id" class="block text-sm font-medium text-gray-700">Produit</label>
                <select name="product_id" id="product_id" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
                @error('product_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="user_id" class="block text-sm font-medium text-gray-700">Utilisateur</label>
                <select name="user_id" id="user_id" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('user_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="rating" class="block text-sm font-medium text-gray-700">Note</label>
                <input type="number" name="rating" id="rating" value="{{ old('rating') }}" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" min="1" max="5" />
                @error('rating') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="comment" class="block text-sm font-medium text-gray-700">Commentaire</label>
                <textarea name="comment" id="comment" rows="4" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">{{ old('comment') }}</textarea>
                @error('comment') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Ajouter</button>
            </div>
        </form>
    </div>
</div>
@endsection
