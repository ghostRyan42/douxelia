<?php

namespace Douxelia\CommerceBot\Tests\Unit;

use Douxelia\CommerceBot\Intent\IntentKind;
use Douxelia\CommerceBot\Intent\RuleBasedIntentReader;
use Douxelia\CommerceBot\Schema\CatalogSchema;
use Douxelia\CommerceBot\Schema\FieldDefinition;
use Douxelia\CommerceBot\Schema\FieldType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RuleBasedIntentReaderTest extends TestCase
{
    private RuleBasedIntentReader $reader;

    protected function setUp(): void
    {
        $this->reader = new RuleBasedIntentReader();
    }

    private function schema(): CatalogSchema
    {
        return new CatalogSchema(
            fields: [
                new FieldDefinition('name', 'Nom du produit', FieldType::Text, required: true),
                new FieldDefinition('category', 'Catégorie', FieldType::Choice, required: true, options: ['Robes', 'Sacs à main']),
                new FieldDefinition('price', 'Prix', FieldType::Number, required: true),
                new FieldDefinition('stock', 'Quantité en stock', FieldType::Number, required: true),
                new FieldDefinition('description', 'Description', FieldType::Text),
                new FieldDefinition('sizes', 'Tailles disponibles', FieldType::ValueList, knownValues: ['S', 'M', 'L', '38', '40']),
                new FieldDefinition('colors', 'Couleurs disponibles', FieldType::ValueList, knownValues: ['Rouge', 'Noir', 'Bleu marine']),
            ],
            draftStatus: 'inactive',
        );
    }

    private function read(string $message): ?object
    {
        return $this->reader->read($message, $this->schema());
    }

    // --- reconnaissance de l'intention -------------------------------------

    #[DataProvider('phrases')]
    public function test_it_recognises_the_intention(string $message, IntentKind $expected): void
    {
        $intent = $this->read($message);

        $this->assertNotNull($intent, "« {$message} » n'a pas été compris.");
        $this->assertSame($expected, $intent->kind);
    }

    public static function phrases(): array
    {
        return [
            'création' => ['ajoute une robe rouge', IntentKind::CreateProduct],
            'création au futur' => ['je voudrais créer un nouveau sac', IntentKind::CreateProduct],
            'chiffres' => ['quels sont les chiffres du mois ?', IntentKind::ShowMetrics],
            'ventes' => ['combien j\'ai vendu cette semaine', IntentKind::ShowMetrics],
            'recherche' => ['cherche la robe en lin', IntentKind::Search],
            'suggestions' => ['des idées pour relancer les ventes ?', IntentKind::Suggestions],
            'campagne' => ['lance une campagne', IntentKind::Campaign],
            'newsletter' => ['préviens les abonnés', IntentKind::Campaign],
            'aide' => ['aide', IntentKind::Help],
            'aide indirecte' => ['tu sais faire quoi ?', IntentKind::Help],
        ];
    }

    public function test_a_creation_verb_does_not_shadow_a_campaign(): void
    {
        // « crée une campagne » porte un verbe de création, sans être un produit.
        $this->assertSame(IntentKind::Campaign, $this->read('crée une campagne pour les nouveautés')->kind);
    }

    public function test_it_gives_up_on_a_sentence_it_does_not_understand(): void
    {
        $this->assertNull($this->read('bonjour, il fait beau aujourd\'hui'));
        $this->assertNull($this->read(''));
    }

    // --- fenêtre demandée ---------------------------------------------------

    #[DataProvider('periods')]
    public function test_it_reads_the_period(string $message, ?int $days): void
    {
        $this->assertSame($days, $this->read($message)->days);
    }

    public static function periods(): array
    {
        return [
            ['les chiffres', null],
            ['les chiffres du jour', 1],
            ['les chiffres de la semaine', 7],
            ['les chiffres de ce mois-ci', 30],
            ['les chiffres des 15 derniers jours', 15],
            ['les chiffres sur 3 mois', 90],
            ['bilan de l\'année', 365],
        ];
    }

    // --- pré-remplissage ----------------------------------------------------

    public function test_it_fills_what_the_sentence_states(): void
    {
        $intent = $this->read('ajoute une robe rouge à 25 000, tailles S et M, couleurs rouge et noir');

        $this->assertSame(IntentKind::CreateProduct, $intent->kind);
        $this->assertSame('robe rouge', $intent->values['name']);
        $this->assertSame('Robes', $intent->values['category']);
        $this->assertSame(25000.0, $intent->values['price']);
        $this->assertSame(['S', 'M'], $intent->values['sizes']);
        $this->assertSame(['rouge', 'noir'], $intent->values['colors']);
        $this->assertArrayNotHasKey('stock', $intent->values, 'Le stock n\'est pas dans la phrase.');
    }

    public function test_a_named_field_wins_over_the_bare_amount_rule(): void
    {
        $intent = $this->read('nouveau sac en cuir, prix 15000, stock 4');

        $this->assertSame('sac en cuir', $intent->values['name']);
        $this->assertSame(15000.0, $intent->values['price']);
        $this->assertSame(4.0, $intent->values['stock']);
    }

    public function test_a_bare_number_never_becomes_a_stock(): void
    {
        // « 12 » n'est pas nommé : l'attribuer au stock serait une invention.
        $intent = $this->read('ajoute un foulard 12');

        $this->assertArrayNotHasKey('stock', $intent->values);
        $this->assertArrayNotHasKey('price', $intent->values);
    }

    public function test_an_amount_can_carry_its_currency(): void
    {
        $this->assertSame(9500.0, $this->read('ajoute une ceinture 9500 FCFA')->values['price']);
        $this->assertSame(9500.0, $this->read('ajoute une ceinture 9 500 F')->values['price']);
    }

    public function test_multi_word_categories_are_recognised(): void
    {
        $intent = $this->read('ajoute un sac à main en cuir à 30 000');

        $this->assertSame('Sacs à main', $intent->values['category']);
    }

    public function test_known_values_stop_a_list_from_swallowing_the_sentence(): void
    {
        $intent = $this->read('ajoute une jupe, tailles S et livraison demain');

        $this->assertSame(['S'], $intent->values['sizes']);
    }

    public function test_a_list_without_known_values_takes_what_it_is_given(): void
    {
        $schema = new CatalogSchema(
            fields: [
                new FieldDefinition('name', 'Nom', FieldType::Text, required: true),
                new FieldDefinition('flavours', 'Parfums', FieldType::ValueList),
            ],
            draftStatus: 'draft',
        );

        $intent = $this->reader->read('ajoute un sirop, parfums menthe et citron', $schema);

        $this->assertSame(['menthe', 'citron'], $intent->values['flavours']);
    }

    public function test_it_speaks_the_vocabulary_of_the_host_not_of_a_boutique(): void
    {
        // Une épicerie déclare d'autres champs : le lecteur les comprend sans
        // qu'une seule ligne du module ne connaisse les épiceries.
        $schema = new CatalogSchema(
            fields: [
                new FieldDefinition('name', 'Nom', FieldType::Text, required: true),
                new FieldDefinition('volume', 'Contenance', FieldType::Number),
            ],
            draftStatus: 'draft',
        );

        $intent = $this->reader->read('enregistre une bouteille d\'huile, contenance 5', $schema);

        $this->assertSame(5.0, $intent->values['volume']);
    }

    public function test_a_creation_without_details_still_starts_a_creation(): void
    {
        $intent = $this->read('je veux ajouter un produit');

        $this->assertSame(IntentKind::CreateProduct, $intent->kind);
        $this->assertFalse($intent->hasValues());
    }

    public function test_it_keeps_the_search_words(): void
    {
        $this->assertSame('robe en lin', $this->read('cherche la robe en lin')->query);
        $this->assertSame('sac rouge', $this->read('trouve moi un sac rouge, s\'il te plaît')->query);
    }
}
