@extends('layouts.admin')

@section('content')
    <div class="container mx-auto bg-white rounded-lg shadow-md p-8">

        <h2 class="text-3xl text-center font-bold text-gray-800 border-b pb-4 mb-8">
            <span class="border-b-2 border-blue-500 pb-2">Modifier un Produit</span>
        </h2>

<<<<<<< HEAD
=======
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Colonne gauche -->
                <div class="space-y-6">
                    <!-- Informations de base -->
                    <div class="bg-gray-50 p-6 rounded-lg shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4 border-l-4 border-blue-500 pl-3">Informations de base</h3>
                        
                        <!-- Nom du produit -->
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom du Produit*</label>
                            <input type="text"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                id="name" name="name" required value="{{ old('name', $product->name) }}">
                        </div>

                        <!-- Catégorie -->
                        <div class="mb-4 relative">
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Catégorie*</label>
                            <div class="relative">
                                <select
                                    class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-lg appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    id="category_id" name="category_id" required>
                                    <option value="">Sélectionner une catégorie</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Prix -->
                        <div class="mb-4">
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Prix*</label>
                            <div class="relative">
                                <input type="number" step="0.01"
                                    class="w-full pl-10 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    id="price" placeholder="fcfa" name="price" required value="{{ old('price', $product->price) }}">
                            </div>
                        </div>

                        <!-- Stock -->
                        <div class="mb-4">
                            <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stock*</label>
                            <input type="number"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                id="stock" name="stock" required value="{{ old('stock', $product->stock) }}">
                        </div>
                    </div>

                    <!-- Statuts -->
                    <div class="bg-gray-50 p-6 rounded-lg shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4 border-l-4 border-blue-500 pl-3">Statuts du produit</h3>
                        
                        <!-- Statut de visibilité -->
                        <div class="mb-4 relative">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Visibilité</label>
                            <div class="relative">
                                <select
                                    class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-lg appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    id="status" name="status" required>
                                    <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Actif</option>
                                    <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactif</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Product Status (nouveau, promotion, etc.) -->
                        <div class="mb-4">
                            <label for="product_status" class="block text-sm font-medium text-gray-700 mb-1">Statut commercial</label>
                            <div class="relative">
                                <select id="product_status" name="product_status"
                                    class="block w-full px-4 py-2 pr-8 text-gray-700 bg-white border border-gray-300 rounded-lg appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="" disabled>Choisir un statut</option>
                                    @foreach (App\Enums\Product_status::cases() as $status)
                                        <option value="{{ $status->value }}"
<<<<<<< HEAD
                                            {{ $product->product_status->value === $status->value ? 'selected' : '' }}>
=======
                                            {{ old('product_status', $product->product_status) == $status->value ? 'selected' : '' }}>
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
                                            {{ $status->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Caractéristiques spécifiques -->
                    <div class="bg-gray-50 p-6 rounded-lg shadow-sm" id="specific-features">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4 border-l-4 border-blue-500 pl-3">Caractéristiques spécifiques</h3>
                        
                        <!-- About (Informations supplémentaires) -->
                        <div class="mb-4">
                            <label for="about" class="block text-sm font-medium text-gray-700 mb-1">Informations supplémentaires</label>
                            <textarea class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                id="about" name="about" rows="3">{{ old('about', $product->details->about ?? '') }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Ex: Matériaux, conseils d'entretien, etc.</p>
                        </div>

                        <div class="mb-4 flex align-items-center">
                            <input type="checkbox" class="me-3" id="more_option" value="1" {{ isset($product->details) && ( $product->details->sizes || $product->details->colors ) ? 'checked' : '' }}>
                            <p class="d-inline text-sm fs-6 text-gray-700 mb-1" for="more_option">Ajouter des informations sur tailles & couleurs</p>
                        </div>

                        <!-- Tailles (Array) -->
                        <div class="mb-4 {{ $product->sizes ? '' : 'd-none' }} more-info">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tailles disponibles</label>
                            <div class="size-selector grid grid-cols-4 gap-2">
                                @php
                                $shoesSizes = ["35", "36", "37", "38", "39", "40", "41", "42", "43", "44", "45", "46", "47", "48"];
                                $oldSizes = old('sizes', isset($product->details) && $product->details->sizes ? json_decode($product->details->sizes) : []);
                                @endphp
                                
                                @foreach($shoesSizes as $size)
                                <div class="flex items-center">
                                    <input type="checkbox" id="size-{{ $size }}" name="sizes[]" value="{{ $size }}"
                                        class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                        {{ in_array($size, $oldSizes) ? 'checked' : '' }}>
                                    <label for="size-{{ $size }}" class="ml-2 block text-sm text-gray-700">{{ $size }}</label>
                                </div>
                                @endforeach
                            </div>
                            <div class="mt-2">
                                <label for="custom_size" class="block text-sm font-medium text-gray-700 mb-1">Ajouter une taille personnalisée</label>
                                <div class="flex">
                                    <input type="text" id="custom_size" 
                                        class="flex-1 px-4 py-2 border w-2/4 border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="Ex: XS, S, M, L, XL">
                                    <button type="button" id="add_custom_size"
                                        class="bg-blue-500 rounded mx-2 text-white px-4 py-2 rounded-r-lg hover:bg-blue-600">
                                        Ajouter
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Couleurs (Array) -->
                        <div class="mb-4 {{ isset($product->details) && $product->details->colors ? '' : 'd-none' }} more-info">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Couleurs disponibles</label>
                            <div class="color-selector flex flex-wrap gap-2 mb-2">
                                @php
                                $colorOptions = [
                                    "black" => "Noir", 
                                    "white" => "Blanc", 
                                    "red" => "Rouge", 
                                    "blue" => "Bleu", 
                                    "green" => "Vert",
                                    "yellow" => "Jaune",
                                    "purple" => "Violet",
                                    "pink" => "Rose",
                                    "gray" => "Gris",
                                    "brown" => "Marron"
                                ];
                                $oldColors = old('colors', isset($product->details) && $product->details->colors ? json_decode($product->details->colors) : []);
                                @endphp
                                
                                @foreach($colorOptions as $colorValue => $colorName)
                                <div class="color-option">
                                    <input type="checkbox" id="color-{{ $colorValue }}" name="colors[]" value="{{ $colorValue }}"
                                        class="sr-only"
                                        {{ in_array($colorValue, $oldColors) ? 'checked' : '' }}>
                                    <label for="color-{{ $colorValue }}" 
                                        class="inline-flex items-center justify-center w-10 h-10 rounded-full cursor-pointer border-2"
                                        style="background-color: {{ $colorValue }}; border-color: {{ in_array($colorValue, $oldColors) ? '#3B82F6' : '#E5E7EB' }}; 
                                              {{ in_array(['white', 'yellow'], [$colorValue]) ? 'color: #333;' : 'color: white;' }}">
                                        <span class="check-mark {{ in_array($colorValue, $oldColors) ? 'opacity-100' : 'opacity-0' }}">✓</span>
                                        <span class="sr-only">{{ $colorName }}</span>
                                    </label>
                                    <p class="text-xs text-center mt-1">{{ $colorName }}</p>
                                </div>
                                @endforeach
                            </div>
                            <div class="mt-2">
                                <label for="custom_color" class="block text-sm font-medium text-gray-700 mb-1">Ajouter une couleur personnalisée</label>
                                <div class="flex flex-wrap gap-2">
                                    <input type="text" id="custom_color_name" 
                                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="Nom de la couleur">
                                    <input type="color" id="custom_color_value" 
                                        class="h-10 w-16 cursor-pointer border border-gray-300 rounded-lg">
                                    <button type="button" id="add_custom_color"
                                        class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                                        Ajouter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Colonne droite -->
                <div class="space-y-6">
                    <!-- Description -->
                    <div class="bg-gray-50 p-6 rounded-lg shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4 border-l-4 border-blue-500 pl-3">Description</h3>
                        
                        <div class="mb-2 flex justify-end">
                            <button type="button" id="generate-description-btn" 
                                class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 flex items-center transition-all">
                                <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                Générer une description
                            </button>
                        </div>
                        
                        <div class="mb-4">
                            <textarea class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                id="description" name="description" rows="15">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>

                    <!-- Images -->
                    <div class="bg-gray-50 p-6 rounded-lg shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4 border-l-4 border-blue-500 pl-3">Images du produit</h3>
                        
                        <!-- Images actuelles -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Images actuelles</label>
                            <div class="flex flex-wrap gap-3">
                                
                                @if ($product->images && count($product->images) > 0)
                                    @foreach($product->images as $image)
                                    <div class="relative group">
                                        <img src="{{ $image->image_url }}" alt="Image du produit" class="w-24 h-24 object-cover rounded-lg">
                                    </div>
                                    @endforeach
                                @elseif ($product->image)
                                    <div class="relative group">
                                        <img src="{{ $product->image_url }}" alt="Image du produit" class="w-24 h-24 object-cover rounded-lg">
                                    </div>
                                @else
                                    <p class="text-gray-500 italic">Aucune image disponible</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Choix de l'image ou URL -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ajouter de nouvelles images</label>
                            <div class="flex flex-col sm:flex-row gap-4">
                                <div class="flex items-center p-3 bg-white rounded-lg border border-gray-300">
                                    <input type="radio" id="upload_image" name="image_method" value="upload" checked class="h-4 w-4 text-blue-600">
                                    <label for="upload_image" class="ml-2 text-sm font-medium text-gray-700">Télécharger des images</label>
                                </div>
                                <div class="flex items-center p-3 bg-white rounded-lg border border-gray-300">
                                    <input type="radio" id="url_image" name="image_method" value="url" class="h-4 w-4 text-blue-600">
                                    <label for="url_image" class="ml-2 text-sm font-medium text-gray-700">Utiliser une URL</label>
                                </div>
                            </div>
                        </div>

                        <!-- Upload d'images -->
                        <div id="image_upload_section" class="mb-4">
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                                <input type="file" id="images" name="images[]" accept="image/*" multiple class="hidden" 
                                    onchange="displayFileNames()">
                                
                                <label for="images" class="cursor-pointer flex flex-col items-center justify-center">
                                    <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="text-gray-700 font-medium">Cliquez ici pour sélectionner des images</p>
                                    <p class="text-gray-500 text-sm">(ou glissez et déposez)</p>
                                </label>
                                
                                <div id="file_names_container" class="mt-4 text-left hidden">
                                    <p class="font-medium text-gray-700 mb-2">Images sélectionnées :</p>
                                    <ul id="file_names_list" class="list-disc list-inside text-sm text-gray-600"></ul>
                                </div>
                            </div>
                        </div>

                        <!-- URL d'image -->
                        <div id="image_url_section" class="mb-4 hidden">
                            <label for="image_url" class="block text-sm font-medium text-gray-700 mb-1">URL de l'Image</label>
                            <input type="url"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                id="image_url" name="image_url" placeholder="https://exemple.com/image.jpg">
                        </div>
                        
                        <p class="text-sm text-gray-500 italic">Formats acceptés : JPG, PNG, GIF. Taille maximale : 5 MB par image.</p>
                    </div>
                </div>
            </div>

            <!-- Champs cachés pour stocker les images à supprimer -->
            <input type="hidden" name="images_to_delete" id="images_to_delete" value="">

            <!-- Boutons de soumission -->
            <div class="flex justify-between items-center mt-8">
                <a href="{{ route('products.index') }}" 
                    class="bg-gray-200 text-dark px-6 py-3 rounded-lg hover:bg-yellow-300 transition-colors font-medium">
                    Annuler
                </a>
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded hover:bg-blue-700 transition-colors font-medium">
                    Mettre à jour
                </button>
            </div>
        </form>

    </div>

    <script>
        // Gestion de l'affichage du chargement des images
        function displayFileNames() {
            const input = document.getElementById('images');
            const container = document.getElementById('file_names_container');
            const list = document.getElementById('file_names_list');
            
            if (input.files.length > 0) {
                container.classList.remove('hidden');
                list.innerHTML = '';
                
                for (let i = 0; i < input.files.length; i++) {
                    const file = input.files[i];
                    const item = document.createElement('li');
                    item.textContent = file.name;
                    list.appendChild(item);
                }
            } else {
                container.classList.add('hidden');
            }
        }

        // Passage d'upload à URL pour les images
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

        // Gestion des couleurs personnalisées
        document.getElementById('add_custom_color').addEventListener('click', function() {
            const colorName = document.getElementById('custom_color_name').value.trim();
            const colorValue = document.getElementById('custom_color_value').value;
            
            if (colorName) {
                addCustomColor(colorName, colorValue);
                document.getElementById('custom_color_name').value = '';
            }
        });

        function addCustomColor(name, value) {
            const colorSelector = document.querySelector('.color-selector');
            const colorId = name.toLowerCase().replace(/\s+/g, '-');
            
            // Créer l'élément HTML pour la couleur personnalisée
            const colorDiv = document.createElement('div');
            colorDiv.className = 'color-option';
            colorDiv.innerHTML = `
                <input type="checkbox" id="color-${colorId}" name="colors[]" value="${colorId}" class="sr-only" checked>
                <label for="color-${colorId}" 
                    class="inline-flex items-center justify-center w-10 h-10 rounded-full cursor-pointer border-2 border-blue-500"
                    style="background-color: ${value}; color: white;">
                    <span class="check-mark opacity-100">✓</span>
                    <span class="sr-only">${name}</span>
                </label>
                <p class="text-xs text-center mt-1">${name}</p>
            `;
            
            colorSelector.appendChild(colorDiv);
            
            // Ajouter un écouteur d'événement pour le clic sur cette nouvelle couleur
            colorDiv.querySelector('input[type="checkbox"]').addEventListener('change', function() {
                toggleColorSelection(this);
            });
        }

        // Gestion des tailles personnalisées
        document.getElementById('add_custom_size').addEventListener('click', function() {
            const customSize = document.getElementById('custom_size').value.trim();
            
            if (customSize) {
                addCustomSize(customSize);
                document.getElementById('custom_size').value = '';
            }
        });

        function addCustomSize(size) {
            const sizeSelector = document.querySelector('.size-selector');
            const sizeId = size.toLowerCase().replace(/\s+/g, '-');
            
            // Créer l'élément HTML pour la taille personnalisée
            const sizeDiv = document.createElement('div');
            sizeDiv.className = 'flex items-center';
            sizeDiv.innerHTML = `
                <input type="checkbox" id="size-${sizeId}" name="sizes[]" value="${size}"
                    class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                <label for="size-${sizeId}" class="ml-2 block text-sm text-gray-700">${size}</label>
            `;
            
            sizeSelector.appendChild(sizeDiv);
        }

        // Toggle pour les couleurs
        document.querySelectorAll('.color-option input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                toggleColorSelection(this);
            });
        });

        function toggleColorSelection(checkbox) {
            const label = document.querySelector(`label[for="${checkbox.id}"]`);
            const checkMark = label.querySelector('.check-mark');
            
            if (checkbox.checked) {
                label.style.borderColor = '#3B82F6';
                checkMark.classList.remove('opacity-0');
                checkMark.classList.add('opacity-100');
            } else {
                label.style.borderColor = '#E5E7EB';
                checkMark.classList.remove('opacity-100');
                checkMark.classList.add('opacity-0');
            }
        }

        document.getElementById('more_option').addEventListener('change', function() {
            const moreInfoElements = document.querySelectorAll('.more-info');
            
            moreInfoElements.forEach(element => {
                if (this.checked) {
                    element.classList.remove('d-none');
                } else {
                    element.classList.add('d-none');
                }
            });
        });

    // Fonction pour supprimer une image
    let imagesToDelete = [];

    function deleteImage(imagePath, button) {
        if (confirm('Êtes-vous sûr de vouloir supprimer cette image ?')) {
            // Ajouter l'image à la liste des images à supprimer
            imagesToDelete.push(imagePath);
            document.getElementById('images_to_delete').value = JSON.stringify(imagesToDelete);
            
            // Supprimer l'élément de l'interface
            const imageContainer = button.closest('.relative');
            imageContainer.remove();
        }
    }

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
        
        // Afficher/masquer les caractéristiques spécifiques selon la catégorie
        const selectedCategory = $(this).find('option:selected').text().toLowerCase();
        if (selectedCategory.includes('chaussure') || selectedCategory.includes('vêtement')) {
            $('#specific-features').removeClass('hidden');
        } else {
            $('#specific-features').removeClass('hidden'); // Toujours visible par défaut, peut être modifié selon vos besoins
        }
    });

    $('#generate-description-btn').on('click', function() {
        if (productNameFilled && categorySelected && !generationInProgress) {
            generateDescription();
        }
    });

    function updateGenerateButton() {
        if (productNameFilled && categorySelected && !generationInProgress) {
            $('#generate-description-btn').removeClass('opacity-50 cursor-not-allowed');
            $('#generate-description-btn').prop('disabled', false);
        } else {
            $('#generate-description-btn').addClass('opacity-50 cursor-not-allowed');
            $('#generate-description-btn').prop('disabled', true);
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
        
        // Récupérer les couleurs et tailles sélectionnées pour améliorer la description
        const selectedColors = [];
        $('input[name="colors[]"]:checked').each(function() {
            selectedColors.push($(this).closest('.color-option').find('p').text());
        });
        
        const selectedSizes = [];
        $('input[name="sizes[]"]:checked').each(function() {
            selectedSizes.push($(this).val());
        });
        
        const about = $('#about').val();
        
        $.ajax({
            url: "{{ Route('ai.prod_desc') }}",
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: {
                product_name: productName,
                category: categoryText,
                colors: selectedColors.join(','),
                sizes: selectedSizes.join(','),
                about: about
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

    function checkAndGenerateDescription() {
        productNameFilled = $('#name').val().trim() !== '';
        categorySelected = $('#category_id').val() !== '';
        if (productNameFilled && categorySelected && !generationInProgress) {
            updateGenerateButton();
        }
    }

    // Initialisation - afficher/masquer les options supplémentaires au chargement
    document.addEventListener('DOMContentLoaded', function() {

        checkAndGenerateDescription();

        const moreOption = document.getElementById('more_option');
        const moreInfoElements = document.querySelectorAll('.more-info');
        
        moreInfoElements.forEach(element => {
            if (!moreOption.checked) {
                element.classList.add('d-none');
            }else{
                element.classList.remove('d-none');
            }
        });
    });
</script>
@endsection