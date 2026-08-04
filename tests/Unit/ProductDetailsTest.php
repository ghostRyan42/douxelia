<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\ProductDetails;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProductDetailsTest extends TestCase
{
    use RefreshDatabase;

    private function details(array $attributes = []): ProductDetails
    {
        return ProductDetails::create(array_merge([
            'product_id' => Product::factory()->create()->id,
            'about' => 'Coupe droite',
        ], $attributes));
    }

    public function test_une_liste_est_relue_telle_quelle(): void
    {
        $details = $this->details(['sizes' => ['S', 'M'], 'colors' => ['Rouge']]);

        $this->assertSame(['S', 'M'], $details->fresh()->sizes);
        $this->assertSame(['Rouge'], $details->fresh()->colors);
    }

    public function test_la_valeur_stockee_n_est_encodee_qu_une_fois(): void
    {
        $details = $this->details(['sizes' => ['S', 'M']]);

        $stocke = DB::table('product_details')->find($details->id)->sizes;

        $this->assertSame('["S","M"]', $stocke);
    }

    public function test_une_chaine_json_fournie_par_erreur_est_normalisee(): void
    {
        $details = $this->details(['sizes' => json_encode(['S', 'M'])]);

        $this->assertSame(['S', 'M'], $details->fresh()->sizes);
        $this->assertSame('["S","M"]', DB::table('product_details')->find($details->id)->sizes);
    }

    public function test_les_anciennes_lignes_doublement_encodees_restent_lisibles(): void
    {
        $details = $this->details(['sizes' => ['S']]);

        // Ce que l'ancien code écrivait : json_encode() par-dessus le cast.
        DB::table('product_details')
            ->where('id', $details->id)
            ->update(['sizes' => json_encode(json_encode(['S', 'M', 'L']))]);

        $this->assertSame(['S', 'M', 'L'], $details->fresh()->sizes);
    }

    public function test_une_valeur_absente_donne_une_liste_vide(): void
    {
        $details = $this->details();

        $this->assertSame([], $details->fresh()->sizes);
        $this->assertSame([], $details->fresh()->colors);
    }

    public function test_les_accents_sont_conserves_lisibles_en_base(): void
    {
        $details = $this->details(['colors' => ['Écru', 'Bleu marine']]);

        $this->assertSame('["Écru","Bleu marine"]', DB::table('product_details')->find($details->id)->colors);
        $this->assertSame(['Écru', 'Bleu marine'], $details->fresh()->colors);
    }
}
