<?php

namespace Douxelia\CommerceBot\Tests\Unit;

use Douxelia\CommerceBot\Bot;
use Douxelia\CommerceBot\Intent\RuleBasedIntentReader;
use Douxelia\CommerceBot\Schema\CatalogSchema;
use Douxelia\CommerceBot\Schema\FieldDefinition;
use Douxelia\CommerceBot\Schema\FieldType;
use Douxelia\CommerceBot\Suggestions\SuggestionEngine;
use Douxelia\CommerceBot\Support\NullDescriptionWriter;
use Douxelia\CommerceBot\Support\PassthroughImageEnhancer;
use Douxelia\CommerceBot\Telegram\Update;
use Douxelia\CommerceBot\Tests\Support\FakeCatalog;
use Douxelia\CommerceBot\Tests\Support\FakeMediaStore;
use Douxelia\CommerceBot\Tests\Support\FakeMetrics;
use Douxelia\CommerceBot\Tests\Support\FakeNewsletter;
use Douxelia\CommerceBot\Tests\Support\FakePromotions;
use Douxelia\CommerceBot\Tests\Support\InMemoryStore;
use Douxelia\CommerceBot\Tests\Support\SpyTelegram;
use Douxelia\CommerceBot\Tests\Support\StaticAdmins;
use PHPUnit\Framework\TestCase;

/**
 * Le bot quand on lui parle en français plutôt qu'en commandes.
 *
 * Ce que la phrase apporte ne fait que pré-remplir : le parcours, la
 * validation et le bouton final restent ceux du questionnaire guidé.
 */
class BotNaturalLanguageTest extends TestCase
{
    private FakeCatalog $catalog;
    private SpyTelegram $telegram;
    private InMemoryStore $store;
    private FakeMetrics $metrics;
    private Bot $bot;
    private int $updateId = 0;

    protected function setUp(): void
    {
        $this->catalog = new FakeCatalog();
        $this->catalog->useSchema(new CatalogSchema(
            fields: [
                new FieldDefinition('name', 'Nom du produit', FieldType::Text, required: true),
                new FieldDefinition('category', 'Catégorie', FieldType::Choice, required: true, options: ['Robes', 'Sacs']),
                new FieldDefinition('price', 'Prix', FieldType::Number, required: true),
                new FieldDefinition('sizes', 'Tailles', FieldType::ValueList, knownValues: ['S', 'M', 'L']),
            ],
            draftStatus: 'inactive',
        ));

        $this->telegram = new SpyTelegram();
        $this->store = new InMemoryStore();
        $this->metrics = new FakeMetrics();

        $this->bot = new Bot(
            $this->catalog,
            new FakeMediaStore(),
            $this->telegram,
            new StaticAdmins(),
            $this->store,
            new PassthroughImageEnhancer(),
            new NullDescriptionWriter(),
            $this->metrics,
            new FakeNewsletter(),
            new FakePromotions(),
            new SuggestionEngine(),
            new RuleBasedIntentReader(),
        );
    }

    private function text(string $text): Update
    {
        return Update::fromPayload([
            'update_id' => ++$this->updateId,
            'message' => ['chat' => ['id' => 7], 'from' => ['id' => 42], 'text' => $text],
        ]);
    }

    private function photo(): Update
    {
        return Update::fromPayload([
            'update_id' => ++$this->updateId,
            'message' => [
                'chat' => ['id' => 7],
                'from' => ['id' => 42],
                'document' => ['file_id' => 'fichier', 'mime_type' => 'image/jpeg'],
            ],
        ]);
    }

    private function button(string $data): Update
    {
        return Update::fromPayload([
            'update_id' => ++$this->updateId,
            'callback_query' => [
                'id' => 'cb-'.$this->updateId,
                'from' => ['id' => 42],
                'data' => $data,
                'message' => ['chat' => ['id' => 7]],
            ],
        ]);
    }

    // --- ouverture d'une création -------------------------------------------

    public function test_une_phrase_ouvre_la_creation_et_montre_ce_qui_a_ete_compris(): void
    {
        $this->bot->handle($this->text('ajoute une robe rouge à 25 000, tailles S et M'));

        $this->assertTrue($this->telegram->saidSomethingContaining("J'ai retenu"));
        $this->assertTrue($this->telegram->saidSomethingContaining('Nom du produit : robe rouge'));
        $this->assertTrue($this->telegram->saidSomethingContaining('Prix : 25000'));
        $this->assertTrue($this->telegram->saidSomethingContaining('photo principale'));

        $draft = $this->store->find(7)->draft;

        $this->assertSame('robe rouge', $draft->get('name'));
        $this->assertSame('Robes', $draft->get('category'));
        $this->assertSame(25000.0, $draft->get('price'));
        $this->assertSame(['S', 'M'], $draft->get('sizes'));
    }

    public function test_ce_qui_est_compris_n_est_plus_demande(): void
    {
        $this->bot->handle($this->text('ajoute une robe rouge à 25 000'));
        $this->bot->handle($this->photo());

        // Nom, catégorie et prix sont acquis : reste les tailles.
        $this->assertSame('sizes', $this->store->find(7)->currentFieldKey());
        $this->assertTrue($this->telegram->saidSomethingContaining('Tailles'));
        $this->assertFalse($this->telegram->saidSomethingContaining('Nom du produit *'));
    }

    public function test_une_phrase_complete_mene_directement_au_recapitulatif(): void
    {
        $this->bot->handle($this->text('ajoute une robe rouge à 25 000, tailles S et M'));
        $this->bot->handle($this->photo());

        $this->assertTrue($this->telegram->saidSomethingContaining('Récapitulatif'));
        $this->assertSame([], $this->catalog->created, 'Rien ne doit être écrit avant le bouton.');
    }

    public function test_la_validation_humaine_reste_le_seul_chemin_vers_la_base(): void
    {
        $this->bot->handle($this->text('ajoute une robe rouge à 25 000, tailles S et M'));
        $this->bot->handle($this->photo());
        $this->bot->handle($this->button('draft'));

        $this->assertCount(1, $this->catalog->created);
        $this->assertSame([], $this->catalog->published);
        $this->assertSame('robe rouge', $this->catalog->created[0]['draft']->get('name'));
    }

    public function test_une_phrase_partielle_retombe_sur_le_questionnaire(): void
    {
        $this->bot->handle($this->text('je veux ajouter un produit'));
        $this->bot->handle($this->photo());

        $this->assertSame('name', $this->store->find(7)->currentFieldKey());
        $this->assertFalse($this->telegram->saidSomethingContaining("J'ai retenu"));
    }

    public function test_un_champ_mal_compris_peut_etre_repris_en_annulant(): void
    {
        $this->bot->handle($this->text('ajoute une robe rouge à 25 000'));
        $this->bot->handle($this->text('/annuler'));

        $this->assertNull($this->store->find(7));
        $this->assertSame([], $this->catalog->created);
    }

    // --- autres intentions ---------------------------------------------------

    public function test_une_question_sur_l_activite_renvoie_les_chiffres(): void
    {
        $this->bot->handle($this->text('combien j\'ai vendu cette semaine ?'));

        $this->assertSame(7, $this->metrics->requestedDays);
        $this->assertTrue($this->telegram->saidSomethingContaining("Chiffre d'affaires"));
    }

    public function test_une_demande_de_chiffres_sans_periode_garde_le_defaut(): void
    {
        $this->bot->handle($this->text('donne-moi les chiffres'));

        $this->assertSame(30, $this->metrics->requestedDays);
    }

    public function test_une_recherche_formulee_en_francais_interroge_le_catalogue(): void
    {
        $this->bot->handle($this->text('cherche la robe émeraude'));

        $this->assertTrue($this->telegram->saidSomethingContaining('robe émeraude'));
    }

    public function test_une_demande_de_campagne_passe_par_la_confirmation(): void
    {
        $this->bot->handle($this->text('préviens les abonnés des nouveautés'));

        $this->assertTrue($this->telegram->saidSomethingContaining('abonné(s)'));
        $this->assertNotNull($this->telegram->lastKeyboard());
    }

    public function test_une_phrase_incomprise_renvoie_vers_les_commandes(): void
    {
        $this->bot->handle($this->text('merci beaucoup, bonne journée'));

        $this->assertTrue($this->telegram->saidSomethingContaining('/nouveau'));
        $this->assertNull($this->store->find(7));
    }

    public function test_une_phrase_pendant_une_saisie_reste_une_reponse_a_la_question(): void
    {
        // En pleine conversation, « ajoute » est un nom de produit comme un
        // autre : l'interprétation ne doit pas doubler le questionnaire.
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->photo());
        $this->bot->handle($this->text('ajoute'));

        $this->assertSame('ajoute', $this->store->find(7)->draft->get('name'));
    }
}
