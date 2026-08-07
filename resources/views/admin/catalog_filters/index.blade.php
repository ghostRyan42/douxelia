@extends('layouts.admin')

@section('title', 'Filtres du catalogue')

@section('content')
{{-- Bootstrap colore les liens hors couche : les utilitaires Tailwind ne
     l'emportent pas. Une règle locale, comme sur le mode d'emploi. --}}
<style>
    .doc-lien { color: #4f46e5; }
    .doc-lien:hover { color: #3730a3; text-decoration: underline; }
</style>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 bg-white shadow-sm rounded-lg p-4 sm:p-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-800 flex items-center gap-2 sm:gap-3">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-purple-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd" />
                    </svg>
                    Filtres du catalogue
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    Les valeurs proposées aux clients sont calculées automatiquement à partir des produits.
                    Vous choisissez ici <strong>quels filtres afficher</strong>, dans quel ordre et sous quel libellé.
                    Un filtre proposant moins de deux valeurs est masqué automatiquement —
                    la colonne « Dans la boutique » indique ce que le client voit à l'instant.
                    <a href="{{ route('admin.documentation') }}#filtres" class="doc-lien">En savoir plus</a>.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto shrink-0 whitespace-nowrap">
                <form action="{{ route('catalog-filters.restore-defaults') }}" method="POST" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition duration-300 w-full">
                        Restaurer les filtres par défaut
                    </button>
                </form>
                <a href="{{ route('catalog-filters.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-decoration-none hover:bg-blue-700 transition duration-300 w-full sm:w-auto text-center">
                    Ajouter un filtre
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-md bg-green-50 p-4 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-md bg-red-50 p-4 text-red-800">{{ session('error') }}</div>
        @endif

        @if ($filters->isEmpty())
            <div class="bg-white shadow-sm rounded-lg p-6">
                <p class="text-gray-800 font-medium mb-1">Aucun filtre enregistré : la configuration par défaut s'applique.</p>
                <p class="text-sm text-gray-600 mb-4">
                    Voici ce que la boutique propose en ce moment. Pour modifier un libellé, un ordre
                    ou retirer un filtre, enregistrez d'abord cette configuration avec
                    <strong>« Restaurer les filtres par défaut »</strong> : chaque ligne devient alors modifiable.
                </p>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-xs uppercase text-gray-500 border-b border-gray-200">
                                <th class="py-2 pr-4">Filtre</th>
                                <th class="py-2 pr-4">Source des valeurs</th>
                                <th class="py-2">Dans la boutique</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach (\App\Models\CatalogFilter::defaults() as $default)
                                @php($rendu = $preview->get($default['key']))
                                <tr>
                                    <td class="py-2 pr-4 font-medium text-gray-800">{{ $default['label'] }}</td>
                                    <td class="py-2 pr-4 text-gray-600">{{ $sources[$default['source']]['label'] ?? $default['source'] }}</td>
                                    <td class="py-2">
                                        @if ($rendu === null)
                                            <span class="text-amber-700">Masqué</span>
                                            <span class="text-xs text-gray-400">— moins de deux valeurs</span>
                                        @else
                                            <span class="text-green-700">Affiché</span>
                                            @if (isset($rendu['options']))
                                                <span class="text-xs text-gray-400">— {{ count($rendu['options']) }} valeur(s)</span>
                                            @elseif ($default['type'] === 'range')
                                                <span class="text-xs text-gray-400">
                                                    — de {{ number_format($rendu['min'], 0, ',', ' ') }}
                                                    à {{ number_format($rendu['max'], 0, ',', ' ') }} F
                                                </span>
                                            @elseif (isset($rendu['count']))
                                                <span class="text-xs text-gray-400">— {{ $rendu['count'] }} article(s)</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ordre</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Libellé</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Clé</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Source des valeurs</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sélection</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">État</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dans la boutique</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($filters as $filter)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $filter->position }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $filter->label }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500"><code>{{ $filter->key }}</code></td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $sources[$filter->source]['label'] ?? $filter->source }}
                                        @if ($filter->source === \App\Models\CatalogFilter::SOURCE_CUSTOM)
                                            <span class="block text-xs text-gray-400">
                                                {{ count($filter->options ?? []) }} valeur(s)
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $filter->type === 'options' ? ($filter->is_multiple ? 'Multiple' : 'Unique') : ucfirst($filter->type) }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $filter->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $filter->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @php($rendu = $preview->get($filter->key))
                                        @if (! $filter->is_active)
                                            <span class="text-gray-400">—</span>
                                        @elseif ($rendu === null)
                                            <span class="text-amber-700">Masqué</span>
                                            <span class="block text-xs text-gray-400">moins de deux valeurs</span>
                                        @else
                                            <span class="text-green-700">Affiché</span>
                                            <span class="block text-xs text-gray-400">
                                                @if (isset($rendu['options']))
                                                    {{ count($rendu['options']) }} valeur(s)
                                                @elseif ($filter->type === 'range')
                                                    de {{ number_format($rendu['min'], 0, ',', ' ') }}
                                                    à {{ number_format($rendu['max'], 0, ',', ' ') }} F
                                                @else
                                                    {{ $rendu['count'] ?? '' }} article(s)
                                                @endif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('catalog-filters.edit', $filter) }}"
                                               class="px-3 py-1 rounded text-sm text-white bg-blue-500 hover:bg-blue-600 text-decoration-none">
                                                Modifier
                                            </a>
                                            <form action="{{ route('catalog-filters.toggle', $filter) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 rounded text-sm text-white bg-amber-500 hover:bg-amber-600">
                                                    {{ $filter->is_active ? 'Désactiver' : 'Activer' }}
                                                </button>
                                            </form>
                                            <form action="{{ route('catalog-filters.destroy', $filter) }}" method="POST"
                                                  onsubmit="return confirm('Supprimer ce filtre ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 rounded text-sm text-white bg-red-500 hover:bg-red-600">
                                                    Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
