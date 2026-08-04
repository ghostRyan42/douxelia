<?php

namespace Douxelia\CommerceBot;

use Douxelia\CommerceBot\Contracts\AdminDirectory;
use Douxelia\CommerceBot\Contracts\CatalogPort;
use Douxelia\CommerceBot\Contracts\ConversationStore;
use Douxelia\CommerceBot\Contracts\DescriptionWriter;
use Douxelia\CommerceBot\Contracts\ImageEnhancer;
use Douxelia\CommerceBot\Contracts\MediaStorePort;
use Douxelia\CommerceBot\Contracts\MetricsPort;
use Douxelia\CommerceBot\Contracts\TelegramGateway;
use Douxelia\CommerceBot\Conversation\Conversation;
use Douxelia\CommerceBot\Conversation\Step;
use Douxelia\CommerceBot\Data\IncomingImage;
use Douxelia\CommerceBot\Schema\CatalogSchema;
use Douxelia\CommerceBot\Schema\FieldDefinition;
use Douxelia\CommerceBot\Schema\FieldType;
use Douxelia\CommerceBot\Telegram\Keyboard;
use Douxelia\CommerceBot\Telegram\Update;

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
            $this->telegram->sendMessage(
                $update->chatId,
                "Envoyez /nouveau pour créer un produit, ou /aide pour la liste des commandes.",
            );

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
        /recherche <mots> — retrouver un produit
        /annuler — abandonner l'opération en cours
        /aide — ce message

        Astuce : envoyez la photo en « fichier » plutôt qu'en « photo » pour
        conserver la résolution d'origine.
        TEXT);
    }

    private function startProduct(Update $update): void
    {
        $this->conversations->save(Conversation::start($update->chatId));

        $this->telegram->sendMessage(
            $update->chatId,
            "Nouveau produit. Envoyez la photo principale.",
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
        $days = is_numeric($argument) ? max(1, (int) $argument) : 30;

        $this->telegram->sendMessage($update->chatId, $this->metrics->snapshot($days)->toTelegramSummary());
    }

    private function search(Update $update): void
    {
        $query = trim(substr((string) $update->text, strlen('/recherche')));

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
        $conversation = $conversation
            ->withDraft($conversation->draft->withMedia($media))
            ->askFields(array_map(
                static fn (FieldDefinition $field): string => $field->key,
                $schema->fields,
            ));

        if ($update->fileIsCompressed) {
            $this->telegram->sendMessage(
                $update->chatId,
                "Photo reçue. Elle a été compressée par Telegram — pour une qualité optimale, envoyez-la en « fichier ».",
            );
        } else {
            $this->telegram->sendMessage($update->chatId, 'Photo reçue.');
        }

        $this->conversations->save($conversation);
        $this->askCurrentField($conversation, $schema);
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

        foreach ($schema->fields as $field) {
            if (! $conversation->draft->has($field->key)) {
                continue;
            }

            $value = $conversation->draft->get($field->key);
            $lines[] = $field->label.' : '.(is_array($value) ? implode(', ', $value) : $value);
        }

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
        $conversation = $this->conversations->find($update->chatId);
        $data = (string) $update->callbackData;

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
