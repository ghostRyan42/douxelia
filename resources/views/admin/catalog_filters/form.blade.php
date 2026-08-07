@extends('layouts.admin')

@section('content')
    @php($isEdit = $filter->exists)

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-1">
                {{ $isEdit ? 'Modifier le filtre' : 'Ajouter un filtre' }}
            </h2>
            <p class="text-sm text-gray-500 mb-6">
                Les valeurs affichées aux clients sont recalculées à chaque visite à partir des produits :
                un filtre sans au moins deux valeurs disponibles est automatiquement masqué.
            </p>

            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 p-4 text-red-800">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ $isEdit ? route('catalog-filters.update', $filter) : route('catalog-filters.store') }}">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="mb-4">
                    <label for="label" class="block text-sm font-medium text-gray-700 mb-1">Libellé affiché</label>
                    <input type="text" name="label" id="label" required
                           value="{{ old('label', $filter->label) }}"
                           class="w-full rounded-md border-gray-300 shadow-sm"
                           placeholder="Couleur">
                </div>

                <div class="mb-4">
                    <label for="key" class="block text-sm font-medium text-gray-700 mb-1">Clé technique</label>
                    <input type="text" name="key" id="key" required
                           value="{{ old('key', $filter->key) }}"
                           class="w-full rounded-md border-gray-300 shadow-sm"
                           placeholder="couleur">
                    <p class="text-xs text-gray-500 mt-1">Minuscules, chiffres, tirets et underscores uniquement.</p>
                </div>

                <div class="mb-4">
                    <label for="source" class="block text-sm font-medium text-gray-700 mb-1">Source des valeurs</label>
                    <select name="source" id="source" class="w-full rounded-md border-gray-300 shadow-sm">
                        @foreach ($sources as $value => $source)
                            <option value="{{ $value }}" @selected(old('source', $filter->source) === $value)>
                                {{ $source['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4" id="custom-options-wrapper">
                    <label for="options" class="block text-sm font-medium text-gray-700 mb-1">
                        Valeurs personnalisées (une par ligne)
                    </label>
                    <textarea name="options" id="options" rows="5"
                              class="w-full rounded-md border-gray-300 shadow-sm"
                              placeholder="Coton&#10;Lin&#10;Soie">{{ old('options', implode("\n", $filter->options ?? [])) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">
                        Utilisé uniquement pour la source « Liste de valeurs personnalisée ».
                        Un article correspond si le texte apparaît dans son nom ou sa description.
                    </p>
                </div>

                <div class="mb-4">
                    <label for="position" class="block text-sm font-medium text-gray-700 mb-1">Ordre d'affichage</label>
                    <input type="number" name="position" id="position" min="0"
                           value="{{ old('position', $filter->position ?? 0) }}"
                           class="w-32 rounded-md border-gray-300 shadow-sm">
                </div>

                {{-- Les champs cachés donnent une valeur à la case décochée : sans eux,
                     une erreur de validation ferait réapparaître la case cochée. --}}
                <div class="mb-4 flex items-center gap-2" id="multiple-wrapper">
                    <input type="hidden" name="is_multiple" value="0">
                    <input type="checkbox" name="is_multiple" id="is_multiple" value="1"
                           @checked(old('is_multiple', $filter->is_multiple ?? true))
                           class="rounded border-gray-300">
                    <label for="is_multiple" class="text-sm text-gray-700">
                        Autoriser la sélection de plusieurs valeurs
                    </label>
                </div>

                <div class="mb-6 flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           @checked(old('is_active', $filter->is_active ?? true))
                           class="rounded border-gray-300">
                    <label for="is_active" class="text-sm text-gray-700">Filtre actif dans la boutique</label>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        {{ $isEdit ? 'Enregistrer' : 'Ajouter' }}
                    </button>
                    <a href="{{ route('catalog-filters.index') }}"
                       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 text-decoration-none">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            // Le type de rendu découle de la source : c'est lui qui décide des
            // réglages qui ont un sens. Une fourchette de prix ne se coche pas.
            const types = @json(collect($sources)->map(fn ($source) => $source['type']));

            const source = document.getElementById('source');
            const options = document.getElementById('custom-options-wrapper');
            const multiple = document.getElementById('multiple-wrapper');

            function sync() {
                options.style.display = source.value === 'custom' ? '' : 'none';
                multiple.style.display = types[source.value] === 'options' ? '' : 'none';
            }

            source.addEventListener('change', sync);
            sync();
        })();
    </script>
@endsection
