@extends('layouts.admin')  
@section('content') 
<div class="container mx-auto p-8 bg-white rounded-lg shadow-md">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Modifier la catégorie : {{ $category->name }}</h2>
        <a href="{{ route('categories.index') }}" class="btn btn-dark rounded d-inline flex items-center text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left w-5 h-5 mr-1"></i>
            Retour aux catégories
        </a>
    </div>
    
    <!-- Affichage des erreurs -->
    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md">
            <div class="flex items-center">
                <svg class="h-5 w-5 mr-2 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <p class="font-medium">Veuillez corriger les erreurs suivantes :</p>
            </div>
            <ul class="mt-2 ml-5 list-disc text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        <!-- Nom de la catégorie -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label for="name" class="block text-lg font-medium text-gray-700 mb-2">Nom de la catégorie</label>
            <input type="text" 
                   name="name" 
                   id="name" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150" 
                   required 
                   value="{{ old('name', $category->name) }}"
                   placeholder="Ex: Vêtements, Électronique, Alimentation...">
            <p class="mt-2 text-sm text-gray-500">Le nom sera affiché dans le menu et sur les pages de la boutique.</p>
        </div>
        
        <!-- Description -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <div class="flex justify-between items-center mb-2">
                <label for="description" class="block text-lg font-medium text-gray-700">Description</label>
                <div id="generate-description-container" class="hidden">
                    <button type="button" id="generate-description-btn" 
                            class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 mx-3 rounded py-2 rounded-lg hover:from-blue-600 hover:to-indigo-700 shadow-sm transition duration-300 flex items-center">
                        <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        Générer avec IA
                    </button>
                </div>
            </div>
            <textarea name="description" 
                      rows="6" 
                      id="description" 
                      class="w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                      placeholder="Décrivez cette catégorie pour aider vos clients à comprendre ce qu'ils y trouveront...">{{ old('description', $category->description) }}</textarea>
            <p class="mt-2 text-sm text-gray-500">Une description complète améliore le référencement et aide vos clients à trouver vos produits.</p>
        </div>
        
        <!-- Image -->
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
            <label class="block text-lg font-medium text-gray-700 mb-4">Image de la catégorie</label>
            
            <!-- Image actuelle -->
            @if ($category->image)
                <div class="mb-4">
                    <p class="text-sm font-medium text-gray-500 mb-2">Image actuelle :</p>
                    <div class="w-40 h-40 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center border border-gray-200">
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="max-w-full max-h-full object-contain">
                    </div>
                </div>
            @else
                <p class="text-gray-500 mb-4">Aucune image n'est actuellement associée à cette catégorie.</p>
            @endif
            
            <div class="flex items-center gap-8 mb-4">
                <div class="flex items-center">
                    <input type="radio" id="upload_image" name="image_method" value="upload" checked class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                    <label for="upload_image" class="ml-2 text-sm font-medium text-gray-700">Télécharger depuis votre ordinateur</label>
                </div>
                <div class="flex items-center">
                    <input type="radio" id="url_image" name="image_method" value="url" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                    <label for="url_image" class="ml-2 text-sm font-medium text-gray-700">Utiliser une URL externe</label>
                </div>
            </div>
            
            <div id="image_upload_section" class="mb-2">
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:bg-gray-50 transition duration-150">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600">
                            <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                <span>Sélectionner un fichier</span>
                                <input id="image" name="image" type="file" class="sr-only" accept="image/*">
                            </label>
                            <p class="pl-1">ou glisser-déposer</p>
                        </div>
                        <p class="text-xs text-gray-500">PNG, JPG, GIF jusqu'à 5MB</p>
                    </div>
                </div>
                <div id="image_preview" class="mt-3 hidden">
                    <p class="text-sm font-medium text-gray-500 mb-1">Aperçu :</p>
                    <div class="w-40 h-40 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                        <img id="preview_img" src="#" alt="Aperçu" class="max-w-full max-h-full object-contain">
                    </div>
                </div>
            </div>

            <div id="image_url_section" class="hidden">
                <div class="d-flex">
                    <input type="url"
                        class="flex-grow w-3/4 px-4 py-3 border border-gray-300 rounded-l-md focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                        id="image_url" name="image_url" placeholder="https://exemple.com/image.jpg">
                    <button type="button" id="preview_url_btn" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-r-md border border-l-0 border-gray-300 hover:bg-gray-200 transition duration-150">
                        Aperçu
                    </button>
                </div>
                <div id="url_image_preview" class="mt-3 hidden">
                    <p class="text-sm font-medium text-gray-500 mb-1">Aperçu de l'URL :</p>
                    <div class="w-40 h-40 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                        <img id="url_preview_img" src="#" alt="Aperçu" class="max-w-full max-h-full object-contain">
                    </div>
                </div>
            </div>
            <p class="mt-2 text-sm text-gray-500">Une image attrayante améliore la visibilité de la catégorie dans votre boutique.</p>
        </div>
        
        <!-- Boutons d'action -->
        <div class="flex justify-end space-x-4 pt-4">
            <a href="{{ route('categories.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-300">
                Annuler
            </a>
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:from-green-600 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 shadow-sm transition duration-300 font-medium">
                Mettre à jour
            </button>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        // Gestion de l'affichage des sections d'upload d'image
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
        
        // Prévisualisation de l'image uploadée
        $('#image').change(function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#preview_img').attr('src', e.target.result);
                    $('#image_preview').removeClass('hidden');
                }
                reader.readAsDataURL(file);
            }
        });
        
        // Prévisualisation de l'image URL
        $('#preview_url_btn').click(function() {
            const imageUrl = $('#image_url').val();
            if (imageUrl) {
                $('#url_preview_img').attr('src', imageUrl);
                $('#url_image_preview').removeClass('hidden');
            }
        });
        
        // Variables pour suivre les états des champs
        let categoryNameFilled = false;
        let generationInProgress = false;
        let generationTimeout;

        checkAndGenerateDescription();

        // Ajout de l'icône de chargement au DOM (initialement cachée)
        $('body').append(`
            <div id="ai-generation-icon" style="display: none; position: fixed; z-index: 1000; pointer-events: none;">
                <div class="flex items-center bg-indigo-100 text-indigo-700 px-4 py-2 rounded-lg shadow-lg">
                    <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="font-medium">Génération en cours...</span>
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
            categoryNameFilled = $(this).val().trim() !== '';
            updateGenerateButton();
        });

        $('#generate-description-btn').on('click', function() {
            if (categoryNameFilled && !generationInProgress) {
                generateDescription();
            }
        });

        function updateGenerateButton() {
            if (categoryNameFilled && !generationInProgress) {
                $('#generate-description-container').removeClass('hidden');
            } else {
                $('#generate-description-container').addClass('hidden');
            }
        }

        function checkAndGenerateDescription() {
            categoryNameFilled = $('#name').val().trim() !== '';
            if (categoryNameFilled && !generationInProgress) {
                updateGenerateButton();
            }
        }

        function generateDescription() {
            const categoryName = $('#name').val().trim();
            
            if (!categoryName) return;
            
            generationInProgress = true;

            $('#generate-description-btn').html(`
                <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Génération en cours...
            `).prop('disabled', true)
              .removeClass('bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700')
              .addClass('bg-gray-400');

            const icon = $('#ai-generation-icon');
            icon.css({
                top: $(window).height() / 2 - icon.height() / 2,
                left: $(window).width() / 2 - icon.width() / 2
            }).show();
            moveIcon();
            
            $.ajax({
                url: "{{ Route('ai.categ_desc') }}",
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: {
                    category_name: categoryName
                },
                success: function(response) {
                    $('#description').val(response.description);
                    finishGeneration();
                    
                    // Notification de succès
                    $('body').append(`
                        <div id="success-notification" class="fixed bottom-4 right-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-md" style="transition: all 0.5s ease-in-out; opacity: 0; transform: translateY(20px);">
                            <div class="flex items-center">
                                <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <p>Description générée avec succès !</p>
                            </div>
                        </div>
                    `);
                    
                    setTimeout(() => {
                        $('#success-notification').css({ 'opacity': '1', 'transform': 'translateY(0)' });
                    }, 100);
                    
                    setTimeout(() => {
                        $('#success-notification').css({ 'opacity': '0', 'transform': 'translateY(20px)' });
                        setTimeout(() => {
                            $('#success-notification').remove();
                        }, 500);
                    }, 3000);
                },
                error: function(error) {
                    notifyError('Erreur lors de la génération de description');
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
                Générer avec IA
            `).prop('disabled', false)
              .addClass('bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700')
              .removeClass('bg-gray-400');
            
            // Réinitialiser l'état de génération
            generationInProgress = false;
        }
        
        function notifyError(message) {
            $('body').append(`
                <div id="error-notification" class="fixed bottom-4 right-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-md" style="transition: all 0.5s ease-in-out; opacity: 0; transform: translateY(20px);">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                        <p>${message}</p>
                    </div>
                </div>
            `);
            
            setTimeout(() => {
                $('#error-notification').css({ 'opacity': '1', 'transform': 'translateY(0)' });
            }, 100);
            
            setTimeout(() => {
                $('#error-notification').css({ 'opacity': '0', 'transform': 'translateY(20px)' });
                setTimeout(() => {
                    $('#error-notification').remove();
                }, 500);
            }, 3000);
        }
    });
</script>
@endsection