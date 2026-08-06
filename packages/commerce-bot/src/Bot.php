<?php

namespace Douxelia\CommerceBot;

use Douxelia\CommerceBot\Contracts\AdminDirectory;
use Douxelia\CommerceBot\Contracts\CatalogPort;
use Douxelia\CommerceBot\Contracts\ConversationStore;
use Douxelia\CommerceBot\Contracts\DescriptionWriter;
use Douxelia\CommerceBot\Contracts\ImageEnhancer;
use Douxelia\CommerceBot\Contracts\MediaStorePort;
use Douxelia\CommerceBot\Contracts\MetricsPort;
use Douxelia\CommerceBot\Contracts\NewsletterPort;
use Douxelia\CommerceBot\Contracts\PromotionPort;
use Douxelia\CommerceBot\Contracts\TelegramGateway;
use Douxelia\CommerceBot\Conversation\Conversation;
use Douxelia\CommerceBot\Conversation\Step;
use Douxelia\CommerceBot\Data\IncomingImage;
use Douxelia\CommerceBot\Contracts\IntentReader;
use Douxelia\CommerceBot\Data\ProductDraft;
use Douxelia\CommerceBot\Data\PromotionDraft;
use Douxelia\CommerceBot\Intent\IntentKind;
use Douxelia\CommerceBot\Schema\CatalogSchema;
use Douxelia\CommerceBot\Schema\FieldDefinition;
use Douxelia\CommerceBot\Schema\FieldType;
use Douxelia\CommerceBot\Telegram\Keyboard;
use Douxelia\CommerceBot\Telegram\Update;
use Douxelia\CommerceBot\Suggestions\SuggestionEngine;

/**
 * Le bot : reçoit une mise à jour Telegram, décide quoi faire, répond.
 *
 * Il ne connaît de la boutique que les ports qu'on lui injecte, et du produit
 * que ce que CatalogPort::describe() lui déclare.
 */
final class Bot
{
    public function __construct(
        private readonly CatalogPort $catalog,
        private readonly MediaStorePort $mediaStore,
        private readonly TelegramGateway $telegram,
        private readonly AdminDirectory $admins,
        private readonly ConversationStore $conversations,
        private readonly ImageEnhancer $enhancer,
        private readonly DescriptionWriter $descriptions,
        private readonly MetricsPort $metrics,
        private readonly NewsletterPort $newsletter,
        private readonly PromotionPort $promotions,
        private readonly SuggestionEngine $suggestions,
        /** Absent, le bot n'accepte que les commandes explicites. */
        private readonly ?IntentReader $intents = null,
    ) {
    }

    public function handle(Update $update): void
    {
        // Telegram redélivre une mise à jour tant qu'il n'a pas reçu de 200.
        if (! $this->conversations->markUpdateHandled($update->id)) {
            return;
        }

        if (! $this->admins->isAuthorised($update->userId)) {
            $this->telegram->sendMessage(
                $update->chatId,
                "Ce bot est réservé à l'administration de la boutique.",
            );

            return;
        }

        if ($update->isCallback()) {
            $this->handleCallback($update);

            return;
        }

        if ($update->isCommand()) {
            $this->handleCommand($update);

            return;
        }

        $conversation = $this->conversations->find($update->chatId);

        if ($conversation === null) {
            $this->handleFreeText($update);

            return;
        }

        match ($conversation->step) {
            Step::AwaitingImage => $this->receiveImage($update, $conversation),
            Step::AwaitingField => $this->receiveFieldAnswer($update, $conversation),
            Step::AwaitingConfirmation => $this->telegram->sendMessage(
                $update->chatId,
                'Utilisez les boutons du récapitulatif pour publier, garder en brouillon ou annuler.',
            ),
        };
    }

    // -----------------------------------------------------------------------
    // Phrases libres
    // -----------------------------------------------------------------------

    /**
     * Hors conversation, un message qui n'est pas une commande est soumis au
     * lecteur d'intention. Ce qu'il comprend ne fait que *pré-remplir* : la
     * suite du parcours, la validation et le bouton final ne changent pas.
     */
    private function handleFreeText(Update $update): void
    {
        $text = trim((string) $update->text);

        $intent = $text === '' || $this->intents === null
            ? null
            : $this->intents->read($text, $this->catalog->describe());

        if ($intent === null) {
            $this->telegram->sendMessage(
                $update->chatId,
                "Envoyez /nouveau pour créer un produit, ou /aide pour la liste des commandes.",
            );

            return;
        }

        match ($intent->kind) {
            IntentKind::CreateProduct => $this->startProduct($update, $intent->values),
            IntentKind::ShowMetrics => $this->sendMetricsFor($update, $intent->days ?? 30),
            IntentKind::Search => $this->searchFor($update, (string) $intent->query),
            IntentKind::Suggestions => $this->sendSuggestions($update),
            IntentKind::Campaign => $this->proposeCampaign($update),
            IntentKind::Help => $this->sendHelp($update),
        };
    }

    // -----------------------------------------------------------------------
    // Commandes
    // -----------------------------------------------------------------------

    private function handleCommand(Update $update): void
    {
        match ($update->command()) {
            'start', 'aide', 'help' => $this->sendHelp($update),
            'nouveau' => $this->startProduct($update),
            'annuler' => $this->cancel($update),
            'recherche' => $this->search($update),
            'chiffres' => $this->sendMetrics($update),
            'suggestions' => $this->sendSuggestions($update),
            'campagne' => $this->proposeCampaign($update),
            default => $this->telegram->sendMessage(
                $update->chatId,
                "Commande inconnue. /aide pour la liste.",
            ),
        };
    }

    private function sendHelp(Update $update): void
    {
        $name = $this->admins->nameOf($update->userId);
        $greeting = $name !== null ? "Bonjour {$name}." : 'Bonjour.';

        $this->telegram->sendMessage($update->chatId, <<<TEXT
        {$greeting}

        /nouveau — créer un produit à partir d'une photo
        /chiffres — activité des 30 derniers jours
        /suggestions — propositions commerciales, à valider
        /campagne — annoncer les nouveautés aux abonnés
        /recherche <mots> — retrouver un produit
        /annuler — abandonner l'opération en cours
        /aide — ce message

        Vous pouvez aussi écrire simplement : « ajoute une robe rouge à 25 000,
        tailles S et M ». Ce qui est compris est montré avant toute écriture.

        Astuce : envoyez la photo en « fichier » plutôt qu'en « photo » pour
        conserver la résolution d'origine.
        TEXT);
    }

    /**
     * @param  array<string, mixed>  $prefilled  Champs déjà compris dans la phrase.
     */
    private function startProduct(Update $update, array $prefilled = []): void
    {
        $conversation = Conversation::start($update->chatId);

        if ($prefilled !== []) {
            $conversation = $conversation->withDraft(new ProductDraft($prefilled));
        }

        $this->conversations->save($conversation);

        if ($prefilled === []) {
            $this->telegram->sendMessage($update->chatId, 'Nouveau produit. Envoyez la photo principale.');

            return;
        }

        // Ce qui a été compris est montré tout de suite : une erreur
        // d'interprétation se voit avant d'aller plus loin, pas au moment de
        // valider.
        $recap = implode("\n", $this->recapLines($prefilled, $this->catalog->describe()));

        $this->telegram->sendMessage(
            $update->chatId,
            "Nouveau produit. J'ai retenu :\n{$recap}\n\n"
            ."Envoyez la photo principale — le reste vous sera demandé. /annuler pour repartir de zéro.",
        );
    }

    private function cancel(Update $update): void
    {
        $this->conversations->forget($update->chatId);

        $this->telegram->sendMessage($update->chatId, 'Opération annulée.');
    }

    private function sendMetrics(Update $update): void
    {
        // `/chiffres 7` restreint la fenêtre ; 30 jours par défaut.
        $argument = trim(substr((string) $update->text, strlen('/chiffres')));

        $this->sendMetricsFor($update, is_numeric($argument) ? max(1, (int) $argument) : 30);
    }

    private function sendMetricsFor(Update $update, int $days): void
    {
        $this->telegram->sendMessage($update->chatId, $this->metrics->snapshot($days)->toTelegramSummary());
    }

    // -----------------------------------------------------------------------
    // Suggestions commerciales et campagnes
    // -----------------------------------------------------------------------

    private function sendSuggestions(Update $update): void
    {
        $snapshot = $this->metrics->snapshot(30);
        $suggestions = $this->suggestions->from($snapshot);

        if ($suggestions === []) {
            $this->telegram->sendMessage(
                $update->chatId,
                "Rien à signaler : l'activité progresse et le catalogue tourne.",
            );

            return;
        }

        $lines = ['Propositions à partir des 30 derniers jours :', ''];

        foreach ($suggestions as $index => $suggestion) {
            $lines[] = ($index + 1).'. '.$suggestion->title;
            $lines[] = '   '.$suggestion->rationale;

            if ($suggestion->promotion !== null) {
                $lines[] = '   → remise de '.$suggestion->promotion->discountPercent.' % sur '
                    .count($suggestion->promotion->productIds).' article(s)';
            }

            $lines[] = '';
        }

        $lines[] = 'Rien n\'est appliqué sans votre accord.';

        // La première proposition actionnable porte le bouton : proposer dix
        // boutons ne ferait qu'obscurcir la décision.
        $actionable = null;

        foreach ($suggestions as $suggestion) {
            if ($suggestion->promotion !== null) {
                $actionable = $suggestion;
                break;
            }
        }

        if ($actionable === null) {
            $this->telegram->sendMessage($update->chatId, implode("\n", $lines));

            return;
        }

        $this->conversations->savePending($update->chatId, [
            'kind' => 'promotion',
            'promotion' => $actionable->promotion->toArray(),
        ]);

        $this->telegram->sendMessage(
            $update->chatId,
            implode("\n", $lines),
            Keyboard::make([[
                ['text' => '✅ Appliquer la remise', 'data' => 'suggestion:apply'],
                ['text' => '❌ Laisser', 'data' => 'suggestion:dismiss'],
            ]]),
        );
    }

    private function proposeCampaign(Update $update): void
    {
        $audience = $this->newsletter->audienceSize();

        if ($audience === 0) {
            $this->telegram->sendMessage($update->chatId, 'Aucun abonné : il n\'y a personne à qui écrire.');

            return;
        }

        $this->conversations->savePending($update->chatId, ['kind' => 'campaign']);

        $this->telegram->sendMessage(
            $update->chatId,
            "Annoncer les nouveautés à {$audience} abonné(s) ?\n\n"
            ."L'envoi est progressif et ne peut pas être rappelé une fois lancé.",
            Keyboard::make([[
                ['text' => '✅ Envoyer', 'data' => 'campaign:send'],
                ['text' => '❌ Annuler', 'data' => 'campaign:cancel'],
            ]]),
        );
    }

    private function applySuggestion(Update $update, array $pending): void
    {
        $draft = PromotionDraft::fromArray($pending['promotion']);

        $promotionId = $this->promotions->create($draft, 'tg-promo-'.$update->chatId.'-'.$update->id);

        $this->conversations->forgetPending($update->chatId);
        $this->telegram->answerCallback((string) $update->callbackId, 'Remise appliquée.');

        $this->telegram->sendMessage(
            $update->chatId,
            "Remise de {$draft->discountPercent} % appliquée à ".count($draft->productIds)." article(s).\n"
            .'Utilisez /campagne pour l\'annoncer aux abonnés.',
        );
    }

    private function sendCampaign(Update $update): void
    {
        try {
            $campaign = $this->newsletter->queueNewArrivals(
                $this->admins->nameOf($update->userId) ?? 'Administrateur',
                'tg-campaign-'.$update->chatId.'-'.$update->id,
            );
        } catch (\RuntimeException $e) {
            $this->conversations->forgetPending($update->chatId);
            $this->telegram->answerCallback((string) $update->callbackId, 'Envoi impossible.');
            $this->telegram->sendMessage($update->chatId, $e->getMessage());

            return;
        }

        $this->conversations->forgetPending($update->chatId);
        $this->telegram->answerCallback((string) $update->callbackId, 'Campagne lancée.');

        $this->telegram->sendMessage(
            $update->chatId,
            "Campagne « {$campaign->subject} » en cours d'envoi vers {$campaign->recipients} abonné(s).\n"
            .'Les e-mails partent progressivement pour ménager la réputation du domaine.',
        );
    }

    private function search(Update $update): void
    {
        $this->searchFor($update, trim(substr((string) $update->text, strlen('/recherche'))));
    }

    private function searchFor(Update $update, string $query): void
    {
        $query = trim($query);

        if ($query === '') {
            $this->telegram->sendMessage($update->chatId, 'Précisez ce que vous cherchez : /recherche robe rouge');

            return;
        }

        $results = $this->catalog->search($query);

        if ($results === []) {
            $this->telegram->sendMessage($update->chatId, "Aucun produit ne correspond à « {$query} ».");

            return;
        }

        $lines = array_map(
            static fn ($product): string => "• {$product->name} (#{$product->id})",
            $results,
        );

        $this->telegram->sendMessage($update->chatId, implode("\n", $lines));
    }

    // -----------------------------------------------------------------------
    // Étapes de la création
    // -----------------------------------------------------------------------

    private function receiveImage(Update $update, Conversation $conversation): void
    {
        if (! $update->hasFile()) {
            $this->telegram->sendMessage($update->chatId, "J'attends une photo du produit.");

            return;
        }

        $image = new IncomingImage(
            contents: $this->telegram->downloadFile((string) $update->fileId),
            filename: 'produit-'.$update->id.'.jpg',
            compressed: $update->fileIsCompressed,
        );

        $media = $this->mediaStore->store($this->enhancer->enhance($image))->asMain();

        $schema = $this->catalog->describe();
        $conversation = $conversation->withDraft($conversation->draft->withMedia($media));

        // Ce que la phrase d'ouverture a déjà renseigné n'est pas redemandé.
        $remaining = array_values(array_filter(
            array_map(static fn (FieldDefinition $field): string => $field->key, $schema->fields),
            static fn (string $key): bool => ! $conversation->draft->has($key),
        ));

        $conversation = $remaining === []
            ? $conversation->awaitConfirmation()
            : $conversation->askFields($remaining);

        if ($update->fileIsCompressed) {
            $this->telegram->sendMessage(
                $update->chatId,
                "Photo reçue. Elle a été compressée par Telegram — pour une qualité optimale, envoyez-la en « fichier ».",
            );
        } else {
            $this->telegram->sendMessage($update->chatId, 'Photo reçue.');
        }

        $this->advance($conversation, $schema);
    }

    private function receiveFieldAnswer(Update $update, Conversation $conversation): void
    {
        $schema = $this->catalog->describe();
        $key = $conversation->currentFieldKey();
        $field = $key !== null ? $schema->field($key) : null;

        if ($field === null) {
            // Le schéma de l'hôte a changé pendant la conversation.
            $this->conversations->forget($update->chatId);
            $this->telegram->sendMessage($update->chatId, "Le catalogue a changé, la saisie est annulée. Reprenez avec /nouveau.");

            return;
        }

        $answer = trim((string) $update->text);

        // « - » saute un champ facultatif.
        if ($answer === '-') {
            if ($field->required) {
                $this->telegram->sendMessage($update->chatId, "« {$field->label} » est obligatoire.");
                $this->askCurrentField($conversation, $schema);

                return;
            }

            $conversation = $conversation->skipCurrentField();
            $this->advance($conversation, $schema);

            return;
        }

        $value = $field->parse($answer);

        if ($value === null) {
            $this->telegram->sendMessage($update->chatId, $this->rejectionMessage($field));
            $this->askCurrentField($conversation, $schema);

            return;
        }

        $conversation = $conversation->answerCurrentField($value);
        $this->advance($conversation, $schema);
    }

    private function advance(Conversation $conversation, CatalogSchema $schema): void
    {
        $this->conversations->save($conversation);

        if ($conversation->step === Step::AwaitingConfirmation) {
            $this->sendSummary($conversation, $schema);

            return;
        }

        $this->askCurrentField($conversation, $schema);
    }

    private function askCurrentField(Conversation $conversation, CatalogSchema $schema): void
    {
        $key = $conversation->currentFieldKey();
        $field = $key !== null ? $schema->field($key) : null;

        if ($field === null) {
            return;
        }

        $this->telegram->sendMessage(
            $conversation->chatId,
            $this->questionFor($field, $conversation),
            $field->type === FieldType::Choice ? Keyboard::choices($field->options, 'field:'.$field->key) : null,
        );
    }

    private function questionFor(FieldDefinition $field, Conversation $conversation): string
    {
        $question = $field->label;
        $question .= $field->required ? ' *' : ' (facultatif — « - » pour passer)';

        if ($field->hint !== null) {
            $question .= "\n".$field->hint;
        }

        if ($field->type === FieldType::ValueList) {
            $question .= "\nSéparez les valeurs par des virgules.";
        }

        // Une description est proposée dès que le contexte est assez fourni.
        if ($field->key === 'description' && $conversation->draft->has('name')) {
            $suggestion = $this->descriptions->suggest($conversation->draft->values);

            if ($suggestion !== null) {
                $question .= "\n\nProposition :\n{$suggestion}\n\nEnvoyez « ok » pour l'accepter, ou votre propre texte.";
            }
        }

        return $question;
    }

    /**
     * Les valeurs d'un brouillon, dans l'ordre déclaré par l'hôte.
     *
     * @param  array<string, mixed>  $values
     * @return list<string>
     */
    private function recapLines(array $values, CatalogSchema $schema): array
    {
        $lines = [];

        foreach ($schema->fields as $field) {
            if (! array_key_exists($field->key, $values) || $values[$field->key] === null) {
                continue;
            }

            $value = $values[$field->key];
            $lines[] = $field->label.' : '.(is_array($value) ? implode(', ', $value) : $value);
        }

        return $lines;
    }

    private function rejectionMessage(FieldDefinition $field): string
    {
        return match ($field->type) {
            FieldType::Number => "« {$field->label} » attend un nombre.",
            FieldType::Choice => "Choisissez parmi : ".implode(', ', $field->options),
            default => "Réponse non comprise pour « {$field->label} ».",
        };
    }

    private function sendSummary(Conversation $conversation, CatalogSchema $schema): void
    {
        $lines = ['Récapitulatif :', ''];
        $lines = [...$lines, ...$this->recapLines($conversation->draft->values, $schema)];

        $lines[] = '';
        $lines[] = 'Le produit sera créé en brouillon. Publier le rend visible dans la boutique.';

        $this->telegram->sendMessage(
            $conversation->chatId,
            implode("\n", $lines),
            Keyboard::confirmation(),
        );
    }

    // -----------------------------------------------------------------------
    // Boutons
    // -----------------------------------------------------------------------

    private function handleCallback(Update $update): void
    {
        $data = (string) $update->callbackData;

        // Les décisions ponctuelles (remise, campagne) ne passent pas par une
        // conversation de saisie : elles sont traitées avant.
        if (str_starts_with($data, 'suggestion:') || str_starts_with($data, 'campaign:')) {
            $this->handleDecision($update, $data);

            return;
        }

        $conversation = $this->conversations->find($update->chatId);

        if ($conversation === null) {
            $this->telegram->answerCallback((string) $update->callbackId, 'Cette saisie a expiré.');

            return;
        }

        if (str_starts_with($data, 'field:')) {
            $this->handleChoiceButton($update, $conversation, $data);

            return;
        }

        match ($data) {
            'publish' => $this->finish($update, $conversation, publish: true),
            'draft' => $this->finish($update, $conversation, publish: false),
            'cancel' => $this->cancelFromButton($update),
            default => $this->telegram->answerCallback((string) $update->callbackId),
        };
    }

    private function handleDecision(Update $update, string $data): void
    {
        $pending = $this->conversations->findPending($update->chatId);

        if ($pending === null) {
            $this->telegram->answerCallback((string) $update->callbackId, 'Cette proposition a expiré.');

            return;
        }

        match ($data) {
            'suggestion:apply' => $this->applySuggestion($update, $pending),
            'campaign:send' => $this->sendCampaign($update),
            default => $this->dismissDecision($update),
        };
    }

    private function dismissDecision(Update $update): void
    {
        $this->conversations->forgetPending($update->chatId);
        $this->telegram->answerCallback((string) $update->callbackId, 'Laissé de côté.');
    }

    private function handleChoiceButton(Update $update, Conversation $conversation, string $data): void
    {
        $schema = $this->catalog->describe();
        [, $key, $index] = array_pad(explode(':', $data, 3), 3, null);

        $field = $key !== null ? $schema->field($key) : null;

        if ($field === null || $conversation->currentFieldKey() !== $key) {
            $this->telegram->answerCallback((string) $update->callbackId);

            return;
        }

        $option = $field->options[(int) $index] ?? null;

        if ($option === null) {
            $this->telegram->answerCallback((string) $update->callbackId, 'Choix inconnu.');

            return;
        }

        $this->telegram->answerCallback((string) $update->callbackId, $option);
        $this->advance($conversation->answerCurrentField($option), $schema);
    }

    private function cancelFromButton(Update $update): void
    {
        $this->conversations->forget($update->chatId);
        $this->telegram->answerCallback((string) $update->callbackId, 'Annulé.');
        $this->telegram->sendMessage($update->chatId, 'Produit abandonné.');
    }

    private function finish(Update $update, Conversation $conversation, bool $publish): void
    {
        $schema = $this->catalog->describe();
        $missing = $schema->missingRequiredKeys($conversation->draft->values);

        if ($missing !== []) {
            $labels = array_map(
                static fn (string $key): string => $schema->field($key)?->label ?? $key,
                $missing,
            );

            $this->telegram->answerCallback((string) $update->callbackId, 'Il manque des informations.');
            $this->telegram->sendMessage(
                $update->chatId,
                'Champs obligatoires non renseignés : '.implode(', ', $labels).'. Reprenez avec /nouveau.',
            );

            return;
        }

        // La clé d'idempotence lie l'écriture à l'appui sur le bouton : si
        // Telegram redélivre, l'hôte reconnaît la même opération.
        $product = $this->catalog->createDraft(
            $conversation->draft,
            'tg-'.$conversation->chatId.'-'.$update->id,
        );

        foreach ($conversation->draft->media as $media) {
            $this->catalog->attachMedia($product, $media);
        }

        if ($publish) {
            $this->catalog->publish($product);
        }

        $this->conversations->forget($update->chatId);
        $this->telegram->answerCallback((string) $update->callbackId, $publish ? 'Publié.' : 'Enregistré en brouillon.');

        $message = $publish
            ? "« {$product->name} » est en ligne."
            : "« {$product->name} » est enregistré en brouillon.";

        if ($product->adminUrl !== null) {
            $message .= "\n{$product->adminUrl}";
        }

        $this->telegram->sendMessage($update->chatId, $message);
    }
}
