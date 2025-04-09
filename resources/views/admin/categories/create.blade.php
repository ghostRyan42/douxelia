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
            <textarea name="description" rows="6" id="description" class="mt-2 block w-full px-4 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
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
        
        <div class="mb-6">
            <label for="image" class="block text-lg font-medium text-gray-700">Image</label>
            <input type="file" name="image" id="image" class="mt-2 block w-full px-4 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" name="images[]" multiple>
        </div>
        
        <div class="flex justify-end space-x-6">
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition duration-300">
                Créer
            </button>
            <a href="{{ route('categories.index') }}" class="bg-gray-600 text-decoration-none text-white px-6 py-2 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 transition duration-300">
                Annuler
            </a>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        // Variables pour suivre les états des champs
        let categoryNameFilled = false;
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
            
            if (categoryNameFilled && !generationInProgress) {
                updateGenerateButton()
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
            `).prop('disabled', true).addClass('bg-blue-300').removeClass('bg-blue-500 hover:bg-blue-600');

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
                },
                error: function(error) {
                    notifyError('Erreur lors de la génération de description')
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