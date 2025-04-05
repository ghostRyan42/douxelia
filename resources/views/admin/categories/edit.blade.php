@extends('layouts.admin')

@section('content')
<div class="mx-auto bg-white rounded-lg p-6">
    <h2 class="text-2xl font-semibold text-decoration-underline uppercase text-center text-gray-700">Modifier la catégorie : {{ $category->name }}</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="mt-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-600">Nom de la catégorie</label>
            <input type="text" name="name" id="name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required value="{{ old('name', $category->name) }}">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-600">Description</label>
            <textarea name="description" id="description" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $category->description) }}</textarea>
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

        <div class="mb-4">
            <label for="image" class="block text-sm font-medium text-gray-600">Image actuelle</label>
            @if ($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" alt="Image" class="w-24 h-24 object-cover mt-2 rounded-lg border">
            @else
                <p class="text-gray-500">Pas d'image</p>
            @endif
        </div>

        <div class="mb-4">
            <label for="image" class="block text-sm font-medium text-gray-600">Changer l'image</label>
            <input type="file" name="image" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="flex justify-between">
            <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Mettre à jour</button>
            <a href="{{ route('categories.index') }}" class="bg-red-400 text-white px-4 py-2 text-decoration-none hover:bg-red-600">Annuler</a>
        </div>
    </form>
</div>
<script>
    $(document).ready(function() {
        // Variables pour suivre les états des champs
        let categoryNameFilled = false;
        let generationInProgress = false;
        let generationTimeout;

        checkAndGenerateDescription();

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
            categoryNameFilled = $('#name').val().trim() !== ''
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