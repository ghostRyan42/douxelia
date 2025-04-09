@extends('layouts.admin')

@section('content')
    <div class="mx-auto bg-white rounded-lg p-6">

        <h2 class="text-2xl text-center uppercase font-semibold text-gray-800 text-decoration-underline mb-2 mb-6">Ajouter un
            Produit</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Nom du produit -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-600">Nom du Produit</label>
                <input type="text"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    id="name" name="name" required value="{{ old('name') }}">
            </div>

            <!-- Catégorie -->
            <div class="mb-4 relative">
                <label for="category_id" class="block text-sm font-medium text-gray-600">Catégorie</label>
                <select
                    class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-md appearance-none focus:outline-none focus:border-blue-500"
                    id="category_id" name="category_id" required>
                    <option value="">Sélectionner une catégorie</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 top-6 flex items-center px-2 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-600">Description</label>
                <textarea class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    id="description" name="description" rows="12">{{ old('description') }}</textarea>
            </div>
            <div id="generate-description-container" class="mb-4 hidden">
                <button type="button" id="generate-description-btn" 
                        class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 flex items-center">
                    <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    Générer une description
                </button>
            </div>

            <!-- Prix -->
            <div class="mb-4">
                <label for="price" class="block text-sm font-medium text-gray-600">Prix</label>
                <input type="number" step="0.01"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    id="price" name="price" required value="{{ old('price') }}">
            </div>

            <!-- Stock -->
            <div class="mb-4">
                <label for="stock" class="block text-sm font-medium text-gray-600">Stock</label>
                <input type="number"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    id="stock" name="stock" required value="{{ old('stock') }}">
            </div>

            <!-- Statut -->
            <div class="mb-4 relative">
                <label for="status" class="block text-sm font-medium text-gray-600">Statut</label>
                <select
                    class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-md appearance-none focus:outline-none focus:border-blue-500"
                    id="status" name="status" required>
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Actif</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                </select>
                <div class="absolute inset-y-0 right-0 top-6 flex items-center px-2 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                        fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
            </div>

            <!-- Product Status -->
            <div class="mb-4">
                <label for="product_status" class="block text-sm font-medium text-gray-600">Statut du produit</label>
                <select id="product_status" name="product_status"
                    class="block w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md appearance-none focus:outline-none focus:border-blue-500">
                    <option value="" disabled selected>Choisir un statut</option>
                    @foreach (App\Enums\Product_status::cases() as $status)
                        <option value="{{ $status->value }}"
                            {{ old('product_status') == $status->value ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>


            <!-- Choix de l'image ou URL -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-600">Choisir une méthode pour l'image</label>
                <div class="flex items-center gap-4">
                    <div class="flex items-center">
                        <input type="radio" id="upload_image" name="image_method" value="upload" checked class="mr-2">
                        <label for="upload_image" class="text-sm">Télécharger une image</label>
                    </div>
                    <div class="flex items-center">
                        <input type="radio" id="url_image" name="image_method" value="url" class="mr-2">
                        <label for="url_image" class="text-sm">Fournir une URL</label>
                    </div>
                </div>
            </div>

            <!-- Image ou URL de l'image (en fonction du choix) -->
            <div id="image_upload_section" class="mb-4">
                <label for="images" class="block text-sm font-medium text-gray-600">Images du Produit</label>
                <input type="file"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    id="images" name="images[]" accept="image/*" multiple>
            </div>

            <div id="image_url_section" class="mb-4 hidden">
                <label for="image_url" class="block text-sm font-medium text-gray-600">URL de l'Image</label>
                <input type="url"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    id="image_url" name="image_url" placeholder="https://exemple.com/image.jpg">
            </div>

            <!-- Bouton de soumission -->
            <div class="flex justify-between items-center">
                <button type="submit" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">Ajouter
                    Produit</button>
                <button type="button" class="bg-red-400 text-white px-6 py-2 rounded-lg hover:bg-red-600"
                    onclick="window.history.back()">Annuler</button>
            </div>
        </form>

    </div>

    <script>
        // Fonction pour gérer l'affichage dynamique
        document.querySelectorAll('input[name="image_method"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                const uploadSection = document.getElementById('image_upload_section');
                const urlSection = document.getElementById('image_url_section');

                if (document.getElementById('upload_image').checked) {
                    uploadSection.classList.remove('hidden');
                    urlSection.classList.add('hidden');
                } else {
                    uploadSection.classList.add('hidden');
                    urlSection.classList.remove('hidden');
                }
            });
        });

        // Ajoutez ce code après le script existant à la fin de votre fichier

    $(document).ready(function() {
        // Variables pour suivre les états des champs
        let productNameFilled = false;
        let categorySelected = false;
        let generationInProgress = false;
        let generationTimeout;

        // Ajout de l'icône de chargement au DOM (initialement cachée)
        $('body').append(`
            <div id="ai-generation-icon" style="display: none; position: fixed; z-index: 1000; pointer-events: none;">
                <div class="flex items-center bg-blue-100 text-blue-700 px-4 py-2 rounded-lg shadow-lg">
                    <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Génération de description en cours...</span>
                </div>
            </div>
        `);

        // Animation de l'icône flottante
        function moveIcon() {
            const icon = $('#ai-generation-icon');
            const maxX = $(window).width() - icon.width();
            const maxY = $(window).height() - icon.height();
            
            let newX = Math.random() * maxX;
            let newY = Math.random() * maxY;
            
            icon.animate({
                left: newX,
                top: newY
            }, 3000, 'swing', moveIcon);
        }

        $('#name').on('input', function() {
            productNameFilled = $(this).val().trim() !== '';
            updateGenerateButton();
        });


        $('#category_id').on('change', function() {
            categorySelected = $(this).val() !== '';
            updateGenerateButton();
        });

        $('#generate-description-btn').on('click', function() {
            if (productNameFilled && categorySelected && !generationInProgress) {
                generateDescription();
            }
        });

        function updateGenerateButton() {
            if (productNameFilled && categorySelected && !generationInProgress) {
                $('#generate-description-container').removeClass('hidden');
            } else {
                $('#generate-description-container').addClass('hidden');
            }
        }

        function checkAndGenerateDescription() {
            // Effacer tout timeout en attente
            clearTimeout(generationTimeout);
            
            // Si les deux champs sont remplis et aucune génération n'est en cours
            if (productNameFilled && categorySelected && !generationInProgress) {
                // Attendre 1 seconde après la dernière saisie avant de déclencher la génération
                generationTimeout = setTimeout(function() {
                    generateDescription();
                }, 1000);
            }
        }

        function generateDescription() {
            const productName = $('#name').val().trim();
            const categoryId = $('#category_id').val();
            const categoryText = $('#category_id option:selected').text();
            
            if (!productName || !categoryId) return;
            
            generationInProgress = true;

            $('#generate-description-btn').html(`
                <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Génération en cours...
            `).prop('disabled', true).addClass('bg-blue-300').removeClass('bg-blue-500 hover:bg-blue-600');

            const icon = $('#ai-generation-icon');
            icon.css({
                top: $(window).height() / 2 - icon.height() / 2,
                left: $(window).width() / 2 - icon.width() / 2
            }).show();
            moveIcon();
            
            $.ajax({
                url: "{{ Route('ai.prod_desc') }}",
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: {
                    product_name: productName,
                    category: categoryText
                },
                success: function(response) {
                    $('#description').val(response.description);
                    
                    // Terminer la génération
                    finishGeneration();
                },
                error: function(error) {
                    notifyError('Erreur lors de la génération de description')
                    
                    // Terminer la génération
                    finishGeneration();
                }
            });
        }
        
        function finishGeneration() {
            $('#ai-generation-icon').stop().hide();

            $('#generate-description-btn').html(`
                <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Générer une description
            `).prop('disabled', false).removeClass('bg-blue-300').addClass('bg-blue-500 hover:bg-blue-600');
            
            // Réinitialiser l'état de génération
            generationInProgress = false;
        }
    });
    
    </script>

@endsection
