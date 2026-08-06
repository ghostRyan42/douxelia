<?php

namespace App\CommerceBot;

use App\Enums\Product_status;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\ProductImage;
use Douxelia\CommerceBot\Contracts\CatalogPort;
use Douxelia\CommerceBot\Data\MediaRef;
use Douxelia\CommerceBot\Data\ProductDraft;
use Douxelia\CommerceBot\Data\ProductRef;
use Douxelia\CommerceBot\Schema\CatalogSchema;
use Douxelia\CommerceBot\Schema\FieldDefinition;
use Douxelia\CommerceBot\Schema\FieldType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Implémentation du contrat du bot pour le catalogue de Douxelia.
 *
 * C'est le seul endroit qui connaît à la fois le bot et les modèles de la
 * boutique. Une autre application fournirait sa propre version : le package
 * n'a pas à changer.
 */
class DouxeliaCatalogAdapter implements CatalogPort
{
    public function describe(): CatalogSchema
    {
        $categories = Category::orderBy('name')->pluck('name')->all();

        return new CatalogSchema(
            fields: [
                new FieldDefinition(
                    key: 'name',
                    label: 'Nom du produit',
                    type: FieldType::Text,
                    required: true,
                ),
                new FieldDefinition(
                    key: 'category',
                    label: 'Catégorie',
                    type: FieldType::Choice,
                    required: true,
                    options: $categories !== [] ? $categories : ['Non classé'],
                ),
                new FieldDefinition(
                    key: 'price',
                    label: 'Prix',
                    type: FieldType::Number,
                    required: true,
                    hint: 'En francs CFA, sans le sigle.',
                ),
                new FieldDefinition(
                    key: 'stock',
                    label: 'Quantité en stock',
                    type: FieldType::Number,
                    required: true,
                ),
                new FieldDefinition(
                    key: 'description',
                    label: 'Description',
                    type: FieldType::Text,
                ),
                new FieldDefinition(
                    key: 'sizes',
                    label: 'Tailles disponibles',
                    type: FieldType::ValueList,
                    hint: 'Exemple : S, M, L',
                    knownValues: $this->knownValues('sizes'),
                ),
                new FieldDefinition(
                    key: 'colors',
                    label: 'Couleurs disponibles',
                    type: FieldType::ValueList,
                    hint: 'Exemple : Rouge, Bleu marine',
                    knownValues: $this->knownValues('colors'),
                ),
            ],
            // Défaut de la table `products` : un produit créé n'est pas visible.
            draftStatus: 'inactive',
        );
    }

    public function createDraft(ProductDraft $draft, string $idempotencyKey): ProductRef
    {
        // Rejouer la même clé ne doit pas créer un second produit : Telegram
        // redélivre, et l'admin peut appuyer deux fois sur le bouton.
        $existing = Product::where('code', $this->codeFor($idempotencyKey))->first();

        if ($existing !== null) {
            return $this->toRef($existing);
        }

        return DB::transaction(function () use ($draft, $idempotencyKey): ProductRef {
            $product = new Product();
            $product->name = (string) $draft->get('name');
            $product->description = $draft->get('description');
            $product->price = (float) $draft->get('price', 0);
            $product->stock = (int) $draft->get('stock', 0);
            $product->category_id = $this->categoryId($draft->get('category'));
            $product->status = $this->describe()->draftStatus;
            $product->product_status = Product_status::NEW_ARRIVAL->value;
            $product->code = $this->codeFor($idempotencyKey);

            $main = $draft->mainMedia();

            if ($main !== null) {
                $product->image = $main->path;
            }

            // Le slug — unique même en cas d'homonymie — est posé par le modèle.
            $product->save();

            $this->saveDetails($product, $draft);

            return $this->toRef($product);
        });
    }

    public function attachMedia(ProductRef $product, MediaRef $media): void
    {
        ProductImage::firstOrCreate([
            'product_id' => $product->id,
            'image_path' => $media->path,
        ], [
            'is_main' => $media->isMain,
        ]);
    }

    public function publish(ProductRef $product): void
    {
        Product::whereKey($product->id)->update(['status' => 'active']);
    }

    public function search(string $query, int $limit = 10): array
    {
        return Product::where('name', 'like', '%'.$query.'%')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(fn (Product $product): ProductRef => $this->toRef($product))
            ->all();
    }

    /**
     * Les tailles et couleurs déjà employées dans la boutique.
     *
     * Elles ne restreignent pas la saisie : elles servent d'indice au moment
     * de comprendre une phrase comme « robe rouge, tailles S et M » — sans
     * elles, rien ne distingue une taille d'un mot voisin.
     *
     * @return list<string>
     */
    private function knownValues(string $attribute): array
    {
        $values = [];

        foreach (ProductDetails::query()->pluck($attribute) as $stored) {
            foreach (ProductDetails::toList($stored) as $value) {
                $value = is_array($value) ? ($value['name'] ?? $value['label'] ?? reset($value)) : $value;
                $value = trim((string) $value);

                if ($value !== '') {
                    $values[mb_strtolower($value)] = $value;
                }
            }
        }

        ksort($values);

        // Au-delà, la liste n'est plus un indice mais un inventaire : elle
        // alourdirait chaque interprétation sans rien préciser.
        return array_slice(array_values($values), 0, 80);
    }

    private function saveDetails(Product $product, ProductDraft $draft): void
    {
        $sizes = $draft->get('sizes', []);
        $colors = $draft->get('colors', []);

        if ($sizes === [] && $colors === []) {
            return;
        }

        ProductDetails::updateOrCreate(
            ['product_id' => $product->id],
            ['sizes' => $sizes, 'colors' => $colors],
        );
    }

    private function categoryId(?string $name): int
    {
        $category = $name !== null ? Category::where('name', $name)->first() : null;

        if ($category !== null) {
            return $category->id;
        }

        // La catégorie a pu disparaître entre describe() et la validation.
        return Category::firstOrCreate(
            ['slug' => Str::slug($name ?? 'non-classe')],
            ['name' => $name ?? 'Non classé', 'description' => null],
        )->id;
    }

    /**
     * `products.code` est unique : il porte la clé d'idempotence.
     */
    private function codeFor(string $idempotencyKey): string
    {
        return 'TG-'.strtoupper(substr(hash('sha256', $idempotencyKey), 0, 12));
    }

    private function toRef(Product $product): ProductRef
    {
        return new ProductRef(
            id: $product->id,
            name: $product->name,
            adminUrl: url('/admin/products/'.$product->id.'/edit'),
        );
    }
}
