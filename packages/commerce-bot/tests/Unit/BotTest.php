<?php

namespace Douxelia\CommerceBot\Tests\Unit;

use Douxelia\CommerceBot\Bot;
use Douxelia\CommerceBot\Support\NullDescriptionWriter;
use Douxelia\CommerceBot\Support\PassthroughImageEnhancer;
use Douxelia\CommerceBot\Telegram\Update;
use Douxelia\CommerceBot\Tests\Support\FakeCatalog;
use Douxelia\CommerceBot\Tests\Support\FakeMediaStore;
use Douxelia\CommerceBot\Tests\Support\FakeMetrics;
use Douxelia\CommerceBot\Tests\Support\FakeNewsletter;
use Douxelia\CommerceBot\Tests\Support\FakePromotions;
use Douxelia\CommerceBot\Suggestions\SuggestionEngine;
use Douxelia\CommerceBot\Tests\Support\InMemoryStore;
use Douxelia\CommerceBot\Tests\Support\SpyTelegram;
use Douxelia\CommerceBot\Tests\Support\StaticAdmins;
use PHPUnit\Framework\TestCase;

class BotTest extends TestCase
{
    private FakeCatalog $catalog;
    private SpyTelegram $telegram;
    private InMemoryStore $store;
    private FakeMediaStore $media;
    private FakeMetrics $metrics;
    private FakeNewsletter $newsletter;
    private FakePromotions $promotions;
    private Bot $bot;
    private int $updateId = 0;

    protected function setUp(): void
    {
        $this->catalog = new FakeCatalog();
        $this->telegram = new SpyTelegram();
        $this->store = new InMemoryStore();
        $this->media = new FakeMediaStore();
        $this->metrics = new FakeMetrics();
        $this->newsletter = new FakeNewsletter();
        $this->promotions = new FakePromotions();

        $this->bot = new Bot(
            $this->catalog,
            $this->media,
            $this->telegram,
            new StaticAdmins(),
            $this->store,
            new PassthroughImageEnhancer(),
            new NullDescriptionWriter(),
            $this->metrics,
            $this->newsletter,
            $this->promotions,
            new SuggestionEngine(),
        );
    }

    // --- fabriques de mises à jour ----------------------------------------

    private function text(string $text, int $userId = 42): Update
    {
        return Update::fromPayload([
            'update_id' => ++$this->updateId,
            'message' => ['chat' => ['id' => 7], 'from' => ['id' => $userId], 'text' => $text],
        ]);
    }

    private function photo(bool $compressed = true): Update
    {
        $message = ['chat' => ['id' => 7], 'from' => ['id' => 42]];

        $message += $compressed
            ? ['photo' => [['file_id' => 'petite'], ['file_id' => 'grande']]]
            : ['document' => ['file_id' => 'fichier', 'mime_type' => 'image/jpeg']];

        return Update::fromPayload(['update_id' => ++$this->updateId, 'message' => $message]);
    }

    private function button(string $data, int $userId = 42): Update
    {
        return Update::fromPayload([
            'update_id' => ++$this->updateId,
            'callback_query' => [
                'id' => 'cb-'.$this->updateId,
                'from' => ['id' => $userId],
                'data' => $data,
                'message' => ['chat' => ['id' => 7]],
            ],
        ]);
    }

    /**
     * Déroule une création complète jusqu'au récapitulatif.
     */
    private function fillProduct(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->photo());
        $this->bot->handle($this->text('Robe Émeraude'));
        $this->bot->handle($this->text('Robes'));
        $this->bot->handle($this->text('25000'));
        $this->bot->handle($this->text('S, M, L'));
    }

    // --- autorisation ------------------------------------------------------

    public function test_un_inconnu_ne_declenche_aucune_action(): void
    {
        $this->bot->handle($this->text('/nouveau', userId: 999));

        $this->assertTrue($this->telegram->saidSomethingContaining('réservé'));
        $this->assertNull($this->store->find(7));
    }

    public function test_un_administrateur_est_salue_par_son_nom(): void
    {
        $this->bot->handle($this->text('/aide'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Awa'));
    }

    // --- idempotence -------------------------------------------------------

    public function test_une_mise_a_jour_redelivree_est_ignoree(): void
    {
        $update = $this->text('/nouveau');

        $this->bot->handle($update);
        $this->bot->handle($update);

        $this->assertCount(1, $this->telegram->messages);
    }

    // --- parcours de création ---------------------------------------------

    public function test_la_creation_demande_d_abord_une_photo(): void
    {
        $this->bot->handle($this->text('/nouveau'));

        $this->assertTrue($this->telegram->saidSomethingContaining('photo principale'));
    }

    public function test_un_texte_a_la_place_de_la_photo_est_refuse(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->text('Robe Émeraude'));

        $this->assertTrue($this->telegram->saidSomethingContaining("J'attends une photo"));
        $this->assertSame([], $this->media->stored);
    }

    public function test_une_photo_compressee_declenche_un_avertissement(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->photo(compressed: true));

        $this->assertTrue($this->telegram->saidSomethingContaining('compressée'));
    }

    public function test_une_image_envoyee_en_fichier_ne_declenche_aucun_avertissement(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->photo(compressed: false));

        $this->assertFalse($this->telegram->saidSomethingContaining('compressée'));
    }

    public function test_les_questions_suivent_le_schema_declare_par_l_hote(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->photo());

        $this->assertTrue($this->telegram->saidSomethingContaining('Nom du produit'));

        $this->bot->handle($this->text('Robe Émeraude'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Catégorie'));
    }

    public function test_un_prix_non_numerique_est_refuse_et_la_question_reposee(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->photo());
        $this->bot->handle($this->text('Robe Émeraude'));
        $this->bot->handle($this->text('Robes'));
        $this->bot->handle($this->text('pas cher'));

        $this->assertTrue($this->telegram->saidSomethingContaining('attend un nombre'));
        $this->assertSame('price', $this->store->find(7)->currentFieldKey());
    }

    public function test_un_prix_avec_separateurs_est_accepte(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->photo());
        $this->bot->handle($this->text('Robe Émeraude'));
        $this->bot->handle($this->text('Robes'));
        $this->bot->handle($this->text('25 000'));

        $this->assertSame(25000.0, $this->store->find(7)->draft->get('price'));
    }

    public function test_un_champ_facultatif_peut_etre_saute(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->photo());
        $this->bot->handle($this->text('Robe Émeraude'));
        $this->bot->handle($this->text('Robes'));
        $this->bot->handle($this->text('25000'));
        $this->bot->handle($this->text('-'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Récapitulatif'));
    }

    public function test_un_champ_obligatoire_ne_peut_pas_etre_saute(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->photo());
        $this->bot->handle($this->text('-'));

        $this->assertTrue($this->telegram->saidSomethingContaining('obligatoire'));
        $this->assertSame('name', $this->store->find(7)->currentFieldKey());
    }

    public function test_une_categorie_est_reconnue_sans_tenir_compte_des_accents(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->photo());
        $this->bot->handle($this->text('Robe Émeraude'));
        $this->bot->handle($this->text('robes'));

        $this->assertSame('Robes', $this->store->find(7)->draft->get('category'));
    }

    public function test_une_categorie_inconnue_est_refusee(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->photo());
        $this->bot->handle($this->text('Robe Émeraude'));
        $this->bot->handle($this->text('Chaussures'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Choisissez parmi'));
    }

    public function test_une_liste_est_decoupee_sur_les_virgules(): void
    {
        $this->fillProduct();

        $this->assertSame(['S', 'M', 'L'], $this->store->find(7)->draft->get('sizes'));
    }

    // --- validation humaine ------------------------------------------------

    public function test_le_recapitulatif_propose_les_trois_choix(): void
    {
        $this->fillProduct();

        $keyboard = $this->telegram->lastKeyboard();

        $this->assertNotNull($keyboard);

        $labels = [];
        foreach ($keyboard->rows as $row) {
            foreach ($row as $button) {
                $labels[] = $button['data'];
            }
        }

        $this->assertSame(['publish', 'draft', 'cancel'], $labels);
    }

    public function test_rien_n_est_ecrit_avant_l_appui_sur_un_bouton(): void
    {
        $this->fillProduct();

        $this->assertSame([], $this->catalog->created);
    }

    public function test_garder_en_brouillon_cree_le_produit_sans_le_publier(): void
    {
        $this->fillProduct();
        $this->bot->handle($this->button('draft'));

        $this->assertCount(1, $this->catalog->created);
        $this->assertSame([], $this->catalog->published);
        $this->assertSame('Robe Émeraude', $this->catalog->created[0]['draft']->get('name'));
    }

    public function test_publier_cree_puis_publie(): void
    {
        $this->fillProduct();
        $this->bot->handle($this->button('publish'));

        $this->assertCount(1, $this->catalog->created);
        $this->assertCount(1, $this->catalog->published);
    }

    public function test_l_image_est_rattachee_au_produit(): void
    {
        $this->fillProduct();
        $this->bot->handle($this->button('publish'));

        $this->assertCount(1, $this->catalog->attached);
        $this->assertTrue($this->catalog->attached[0]->isMain);
    }

    public function test_annuler_n_ecrit_rien_et_oublie_la_saisie(): void
    {
        $this->fillProduct();
        $this->bot->handle($this->button('cancel'));

        $this->assertSame([], $this->catalog->created);
        $this->assertNull($this->store->find(7));
    }

    public function test_la_saisie_est_oubliee_apres_creation(): void
    {
        $this->fillProduct();
        $this->bot->handle($this->button('draft'));

        $this->assertNull($this->store->find(7));
    }

    public function test_la_commande_annuler_interrompt_la_saisie(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->text('/annuler'));

        $this->assertNull($this->store->find(7));
        $this->assertTrue($this->telegram->saidSomethingContaining('annulée'));
    }

    public function test_un_bouton_sur_une_saisie_expiree_est_signale(): void
    {
        $this->bot->handle($this->button('publish'));

        $this->assertContains('Cette saisie a expiré.', $this->telegram->callbackAnswers);
        $this->assertSame([], $this->catalog->created);
    }

    // --- divers -------------------------------------------------------------

    public function test_un_message_hors_conversation_renvoie_vers_l_aide(): void
    {
        $this->bot->handle($this->text('bonjour'));

        $this->assertTrue($this->telegram->saidSomethingContaining('/nouveau'));
    }

    public function test_une_commande_inconnue_est_signalee(): void
    {
        $this->bot->handle($this->text('/inventee'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Commande inconnue'));
    }

    public function test_la_recherche_sans_terme_demande_une_precision(): void
    {
        $this->bot->handle($this->text('/recherche'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Précisez'));
    }

    // --- chiffres -----------------------------------------------------------

    public function test_la_commande_chiffres_renvoie_le_recapitulatif(): void
    {
        $this->bot->handle($this->text('/chiffres'));

        $this->assertSame(30, $this->metrics->requestedDays);
        $this->assertTrue($this->telegram->saidSomethingContaining("Chiffre d'affaires"));
        $this->assertTrue($this->telegram->saidSomethingContaining('Robe Émeraude'));
    }

    public function test_la_fenetre_des_chiffres_est_reglable(): void
    {
        $this->bot->handle($this->text('/chiffres 7'));

        $this->assertSame(7, $this->metrics->requestedDays);
    }

    public function test_les_articles_qui_stagnent_sont_signales_dans_les_chiffres(): void
    {
        $this->bot->handle($this->text('/chiffres'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Sac oublié'));
        $this->assertTrue($this->telegram->saidSomethingContaining('jamais vendu'));
    }

    // --- campagnes ----------------------------------------------------------

    public function test_la_campagne_annonce_la_taille_de_l_audience_avant_d_envoyer(): void
    {
        $this->bot->handle($this->text('/campagne'));

        $this->assertTrue($this->telegram->saidSomethingContaining('12 abonné(s)'));
        $this->assertTrue($this->telegram->saidSomethingContaining('ne peut pas être rappelé'));
        $this->assertSame([], $this->newsletter->queued);
    }

    public function test_aucune_campagne_n_est_proposee_sans_abonne(): void
    {
        $this->newsletter->audience = 0;

        $this->bot->handle($this->text('/campagne'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Aucun abonné'));
    }

    public function test_la_campagne_ne_part_qu_apres_validation(): void
    {
        $this->bot->handle($this->text('/campagne'));
        $this->assertSame([], $this->newsletter->queued);

        $this->bot->handle($this->button('campaign:send'));

        $this->assertCount(1, $this->newsletter->queued);
        $this->assertSame('Awa', $this->newsletter->queued[0]['by']);
        $this->assertTrue($this->telegram->saidSomethingContaining("en cours d'envoi"));
    }

    public function test_annuler_une_campagne_n_envoie_rien(): void
    {
        $this->bot->handle($this->text('/campagne'));
        $this->bot->handle($this->button('campaign:cancel'));

        $this->assertSame([], $this->newsletter->queued);
    }

    public function test_une_campagne_impossible_est_expliquee_a_l_admin(): void
    {
        $this->newsletter->failWith = 'Aucune nouveauté à annoncer.';

        $this->bot->handle($this->text('/campagne'));
        $this->bot->handle($this->button('campaign:send'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Aucune nouveauté à annoncer.'));
    }

    public function test_un_bouton_de_campagne_expire_est_signale(): void
    {
        $this->bot->handle($this->button('campaign:send'));

        $this->assertContains('Cette proposition a expiré.', $this->telegram->callbackAnswers);
        $this->assertSame([], $this->newsletter->queued);
    }

    // --- suggestions commerciales -------------------------------------------

    public function test_les_suggestions_expliquent_ce_qu_elles_proposent(): void
    {
        $this->bot->handle($this->text('/suggestions'));

        // FakeMetrics rapporte un article jamais vendu.
        $this->assertTrue($this->telegram->saidSomethingContaining('Déstocker'));
        $this->assertTrue($this->telegram->saidSomethingContaining('Sac oublié'));
        $this->assertTrue($this->telegram->saidSomethingContaining("Rien n'est appliqué sans votre accord."));
    }

    public function test_aucune_remise_n_est_appliquee_avant_validation(): void
    {
        $this->bot->handle($this->text('/suggestions'));

        $this->assertSame([], $this->promotions->created);
    }

    public function test_valider_une_suggestion_cree_la_promotion(): void
    {
        $this->bot->handle($this->text('/suggestions'));
        $this->bot->handle($this->button('suggestion:apply'));

        $this->assertCount(1, $this->promotions->created);
        $this->assertSame([2], $this->promotions->created[0]->productIds);
        $this->assertTrue($this->telegram->saidSomethingContaining('Remise de'));
    }

    public function test_ecarter_une_suggestion_ne_cree_rien(): void
    {
        $this->bot->handle($this->text('/suggestions'));
        $this->bot->handle($this->button('suggestion:dismiss'));

        $this->assertSame([], $this->promotions->created);
    }

    public function test_apres_application_la_campagne_est_proposee_comme_suite(): void
    {
        $this->bot->handle($this->text('/suggestions'));
        $this->bot->handle($this->button('suggestion:apply'));

        $this->assertTrue($this->telegram->saidSomethingContaining('/campagne'));
    }
}
