@extends('layouts.admin')
@section('content')
    <div class="w-full min-h-screen  py-6">
        <div class="bg-gray-50 px-6 py-4 flex items-center justify-between">
            <a href="{{ route('products.index') }}"
                class="btn btn-dark rounded d-inline flex items-center text-gray-600 hover:text-gray-900">
                <i class="fas fa-arrow-left w-5 h-5 mr-1"></i>
                Retour à la liste des produits
            </a>

        </div>
        <!-- En-tête avec navigation rapide -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 mb-6">
            <div class="bg-white shadow rounded-lg p-4 sm:p-6 flex justify-between items-center">
                <h1 class="text-2xl d-none d-md-block font-bold text-gray-800">Détails du produit</h1>
                <h4 class="d-inline d-sm-none">Détails du produit</h4>
                <div class="flex space-x-2">
                    <a href="{{ route('products.edit', $product->id) }}" class="px-4 py-2 bg-indigo-600 fs-6 text-white rounded-md hover:bg-indigo-700 transition">
                        <i class="fas fa-edit mr-1"></i> <span class="d-md-inline d-none">Modifier</span>
                    </a>
                    <button type="button" onclick="confirmDelete()" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                        <i class="fas fa-trash mr-1"></i> <span class="d-md-inline d-none">Supprimer</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <!-- Informations principales -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Image du produit -->
                    <div class="md:col-span-1 p-6 border-b md:border-r md:border-b-0 border-gray-200">
                        <div class="mb-4">
                            <h2 class="text-lg font-semibold text-gray-700 mb-3">Image du produit</h2>
                            <div id="productImagesCarousel" class="carousel slide border border-gray-200 rounded-lg overflow-hidden" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="{{ $product->image_url }}" class="d-block w-100 object-cover" style="height: 300px;">
                                        <div class="carousel-caption d-none d-md-block">
                                            <span class="px-3 py-1 bg-indigo-600 text-white text-sm font-semibold rounded">Photo principale</span>
                                        </div>
                                    </div>
                                    @foreach($product->images as $index => $image)
                                        <div class="carousel-item ">
                                            <img src="{{ $image->image_url }}" alt="{{ $product->name }} - Image {{ $index + 1 }}" class="d-block w-100 object-cover" style="height: 300px;">
                                        </div>
                                    @endforeach
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#productImagesCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#productImagesCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h4 class="text-lg font-semibold text-gray-700 mb-3">Informations rapides</h4>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Code:</span>
                                    <span class="font-medium">{{ $product->code }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Stock:</span>
                                    <span class="font-medium {{ $product->stock < 10 ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $product->stock }} unités
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Statut:</span>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $product->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Mise en avant:</span>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $product->product_status == 'featured' ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $product->product_status == 'featured' ? 'En vedette' : 'Standard' }}
                                    </span>
                                </div>
                            </div>
                            @if (isset($product->details->about))
                                <div class="mt-4">
                                    <label for="about" class="block text-sm font-medium text-gray-700 mb-1">Informations supplémentaires</label>
                                    <div class="prose prose-sm max-w-none bg-gray-50 p-4 rounded-lg">
                                        {!! nl2br(e($product->details->about)) !!}
                                    </div>
                                </div>
                            @endif
                            <!-- Section pour les tailles et couleurs -->
                            <div class="mt-6">
                                @if(isset($product->details->sizes) && !empty($product->details->sizes))
                                    <div class="mb-4">
                                        <h5 class="text-lg font-semibold text-gray-700 mb-2">Tailles disponibles</h5>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach(json_decode($product->details->sizes, true) as $size)
                                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">
                                                    {{ $size }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if(isset($product->details->colors) && !empty($product->details->colors))
                                    <div class="mb-4">
                                        <h5 class="text-lg font-semibold text-gray-700 mb-2">Couleurs disponibles</h5>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach(json_decode($product->details->colors) as $colorName)
                                                <div class="flex items-center">
                                                    <span class="w-6 h-6 rounded-full mr-2 border border-gray-300"
                                                        style="background-color: {{ $colorName }};"></span>
                                                    <span class="text-sm text-gray-700">{{ $colorName }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Détails du produit -->
                    <div class="md:col-span-2 p-6">
                        <div class="mb-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $product->name }}</h2>
                            <div class="flex items-center space-x-4">
                                <a href="{{ route('categories.show', $product->category->id) }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                                    <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full">{{ $product->category->name }}</span>
                                </a>
                                <span class="text-gray-500 text-sm">ID: {{ $product->id }}</span>
                                <span class="text-gray-500 text-sm">Slug: {{ $product->slug }}</span>
                            </div>
                        </div>

                        <div class="mb-6">
                            <div class="flex items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-700 mr-4">Prix</h3>
                                <div class="flex items-center">
                                    @if($product->activePromotion)
                                    <div class="flex flex-col">
                                        <div class="flex items-center">
                                            <span class="text-2xl font-bold text-gray-900 text-sm md:text-2xl">{{ number_format($product->reduce_price, 2, ',', ' ') }} FCFA</span>
                                            <span class="ml-2 px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded">
                                                -{{ $product->activePromotion->reduction_percent }}%
                                            </span>
                                        </div>
                                        <span class="text-gray-500 text-sm md:text-2xl line-through">{{ number_format($product->price, 2, ',', ' ') }} FCFA</span>
                                    </div>
                                    @else
                                    <span class="text-2xl font-bold text-sm md:text-2xl text-gray-900">{{ number_format($product->price, 2, ',', ' ') }} FCFA</span>
                                    @endif
                                </div>
                            </div>

                            @if($product->activePromotion)
                            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                                <div class="flex items-center">
                                    <div class="mr-2">
                                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-yellow-700">
                                            Promotion active: <span class="font-semibold">{{ $product->activePromotion->libelle }}</span>
                                        </p>
                                        <p class="text-xs text-yellow-600 mt-1">
                                            Période: {{ date('d/m/Y', strtotime($product->activePromotion->date_start)) }} - {{ date('d/m/Y', strtotime($product->activePromotion->date_end)) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Description</h3>
                            <div class="prose prose-sm max-w-none bg-gray-50 p-4 rounded-lg">
                                {!! nl2br(e($product->description)) !!}
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-700 mb-2">Dates</h3>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Créé le:</span>
                                        <span>{{ date('d/m/Y H:i', strtotime($product->created_at)) }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Dernière mise à jour:</span>
                                        <span>{{ date('d/m/Y H:i', strtotime($product->updated_at)) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions footer -->
            </div>
        </div>
    </div>

    <!-- Script pour la confirmation de suppression -->
    <script>
    function confirmDelete() {
        Swal.fire({
            title: 'Êtes-vous sûr ?',
            text: "Cette action est irréversible !",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                // Créer un formulaire pour la suppression
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("products.destroy", $product->id) }}';
                form.style.display = 'none';

                // Ajouter le token CSRF
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';

                // Ajouter la méthode DELETE
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';

                // Assembler et soumettre le formulaire
                form.appendChild(csrfToken);
                form.appendChild(methodInput);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
    </script>
@endsection
