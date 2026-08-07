<?php

namespace App\Http\Controllers;

use App\Models\CatalogFilter;
use App\Models\Product;
use App\Services\CatalogFilterService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Administration des filtres du catalogue (panel Blade).
 */
class CatalogFilterController extends Controller
{
    public function index(CatalogFilterService $catalogFilters)
    {
        $filters = CatalogFilter::orderBy('position')->orderBy('id')->get();
        $sources = CatalogFilter::sources();

        // Ce que la boutique afficherait à l'instant. Un filtre actif peut
        // rester invisible faute de valeurs : sans cet aperçu, l'admin n'a
        // aucun moyen de faire la différence avec une configuration ratée.
        $preview = collect($catalogFilters->build($this->visibleProducts()))->keyBy('key');

        return view('admin.catalog_filters.index', compact('filters', 'sources', 'preview'));
    }

    /**
     * Les produits que le catalogue montre réellement.
     */
    private function visibleProducts(): Collection
    {
        return Product::with(['details', 'reviews', 'activePromotion'])
            ->where('status', 'active')
            ->get();
    }

    public function create()
    {
        return view('admin.catalog_filters.form', [
            'filter' => new CatalogFilter(['is_active' => true, 'is_multiple' => true, 'position' => 0]),
            'sources' => CatalogFilter::sources(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        CatalogFilter::create($data);

        return redirect()->route('catalog-filters.index')
            ->with('success', 'Filtre ajouté avec succès.');
    }

    public function edit(CatalogFilter $catalogFilter)
    {
        return view('admin.catalog_filters.form', [
            'filter' => $catalogFilter,
            'sources' => CatalogFilter::sources(),
        ]);
    }

    public function update(Request $request, CatalogFilter $catalogFilter)
    {
        $catalogFilter->update($this->validated($request, $catalogFilter));

        return redirect()->route('catalog-filters.index')
            ->with('success', 'Filtre mis à jour avec succès.');
    }

    public function destroy(CatalogFilter $catalogFilter)
    {
        $catalogFilter->delete();

        return redirect()->route('catalog-filters.index')
            ->with('success', 'Filtre supprimé.');
    }

    /**
     * Active / désactive un filtre sans passer par le formulaire.
     */
    public function toggle(CatalogFilter $catalogFilter)
    {
        $catalogFilter->update(['is_active' => ! $catalogFilter->is_active]);

        return redirect()->route('catalog-filters.index')
            ->with('success', $catalogFilter->is_active ? 'Filtre activé.' : 'Filtre désactivé.');
    }

    /**
     * Réinstalle la configuration par défaut, adaptée à la boutique
     * (couleur, taille, prix, disponibilité, promotions, note).
     */
    public function restoreDefaults()
    {
        foreach (CatalogFilter::defaults() as $default) {
            CatalogFilter::updateOrCreate(['key' => $default['key']], $default + ['is_active' => true]);
        }

        return redirect()->route('catalog-filters.index')
            ->with('success', 'Filtres par défaut restaurés.');
    }

    private function validated(Request $request, ?CatalogFilter $filter = null): array
    {
        $data = $request->validate([
            'key' => [
                'required', 'string', 'max:60', 'regex:/^[a-z0-9_-]+$/',
                Rule::unique('catalog_filters', 'key')->ignore($filter?->id),
            ],
            'label' => ['required', 'string', 'max:120'],
            'source' => ['required', Rule::in(array_keys(CatalogFilter::sources()))],
            'options' => ['nullable', 'string'],
            'position' => ['nullable', 'integer', 'min:0'],
        ], [
            'key.regex' => 'La clé ne peut contenir que des minuscules, chiffres, tirets et underscores.',
        ]);

        return [
            'key' => $data['key'],
            'label' => $data['label'],
            'source' => $data['source'],
            // Le type découle de la source : c'est elle qui détermine le rendu.
            'type' => CatalogFilter::sources()[$data['source']]['type'],
            'options' => $data['source'] === CatalogFilter::SOURCE_CUSTOM
                ? $this->parseOptions($data['options'] ?? '')
                : null,
            'is_active' => $request->boolean('is_active'),
            'is_multiple' => $request->boolean('is_multiple'),
            'position' => (int) ($data['position'] ?? 0),
        ];
    }

    /**
     * Une valeur par ligne dans le textarea de l'admin.
     */
    private function parseOptions(string $raw): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $raw))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
