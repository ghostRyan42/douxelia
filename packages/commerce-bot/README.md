# douxelia/commerce-bot

Administration d'une boutique depuis Telegram : l'admin envoie une photo,
répond à quelques questions, et valide. Le produit est créé en brouillon.

Ce document couvre l'usage courant. Pour l'architecture du module, le détail
des ports, et le fonctionnement interne de la compréhension du langage
naturel, voir [`ARCHITECTURE.md`](ARCHITECTURE.md).

## Ce que le module sait — et ce qu'il ignore

Le bot ne connaît **rien** du schéma de la boutique. Il appelle
`CatalogPort::describe()` au début de chaque création, et construit son
questionnaire à partir de ce que l'hôte déclare. Une boutique de prêt-à-porter
qui expose « tailles » et « couleurs » et une épicerie qui expose « contenance »
et « date limite » utilisent le même code.

C'est la seule chose à retenir pour l'intégrer ailleurs : implémenter
`CatalogPort`.

## Installation dans une application Laravel

Le service provider est découvert automatiquement. Tout est fourni par défaut
sauf le catalogue, que l'hôte doit lier :

```php
// AppServiceProvider::register()
$this->app->bind(CatalogPort::class, MonAdaptateurCatalogue::class);

// Facultatif : rédaction assistée, retouche des images
$this->app->bind(DescriptionWriter::class, MonRedacteur::class);
$this->app->bind(ImageEnhancer::class, MonDetourage::class);
```

Sans liaison de `CatalogPort`, la résolution du bot lève une exception
explicite plutôt que d'échouer plus loin.

### Configuration

```dotenv
TELEGRAM_BOT_TOKEN=…
TELEGRAM_WEBHOOK_SECRET=…              # chaîne aléatoire de votre choix
TELEGRAM_ADMINS=123456:Awa,987654:Bilal
```

Puis déclarer le webhook auprès de Telegram :

```bash
curl -X POST "https://api.telegram.org/bot<TOKEN>/setWebhook" \
  -d "url=https://votre-domaine/commerce-bot/telegram" \
  -d "secret_token=<TELEGRAM_WEBHOOK_SECRET>"
```

Telegram renvoie ce secret dans l'en-tête `X-Telegram-Bot-Api-Secret-Token` à
chaque appel : c'est la seule chose qui le distingue d'un inconnu ayant trouvé
l'URL. Sans secret configuré, le webhook refuse tout.

## Commandes

| Commande | Effet |
| --- | --- |
| `/nouveau` | Démarre une création de produit |
| `/chiffres [jours]` | Activité de la période, 30 jours par défaut |
| `/suggestions` | Propositions commerciales, chacune justifiée |
| `/campagne` | Annonce les nouveautés aux abonnés |
| `/recherche <mots>` | Retrouve un produit |
| `/annuler` | Abandonne la saisie en cours |
| `/aide` | Rappel des commandes |

Pendant la saisie, `-` passe un champ facultatif.

## Écrire au lieu de commander

L'admin peut aussi décrire son produit en une phrase :

> ajoute une robe rouge à 25 000, tailles S et M, couleurs rouge et noir

Ce qui est compris est **affiché immédiatement**, puis pré-remplit le
brouillon ; le reste est demandé comme d'habitude. Rien ne change au parcours :
même photo, même récapitulatif, même bouton. Les autres intentions sont
reconnues de la même façon — « combien j'ai vendu cette semaine ? »,
« préviens les abonnés », « cherche la robe en lin ».

Le vocabulaire n'est pas codé en dur : un champ se désigne par le premier mot
de son intitulé et par sa clé. Une épicerie qui déclare « Contenance »
comprend « contenance 50 » sans que le module connaisse les épiceries.

Un champ `ValueList` peut déclarer ses `knownValues` — les valeurs déjà
employées dans la boutique. Elles ne restreignent pas la saisie : elles
distinguent une taille d'un mot voisin dans « tailles S et livraison demain ».

### Et un modèle de langage ?

Par défaut, **aucun** : des règles écrites, gratuites, hors ligne et
identiques d'un appel à l'autre. Une phrase incomprise renvoie vers les
commandes plutôt que d'appeler un fournisseur.

L'hôte peut fournir un lecteur de secours, consulté **seulement** si les
règles échouent :

```php
$this->app->bind(IntentReader::class, MonLecteurParModele::class);
```

```dotenv
COMMERCE_BOT_INTENT_MODEL=true   # false par défaut
```

Sans cette autorisation explicite, la liaison est ignorée : personne ne se met
à payer des appels d'inférence — ni à en dépendre — sans l'avoir décidé. Ce
que le modèle renvoie repasse par le schéma, et ce qui n'y entre pas est jeté.
Il interprète une phrase ; la création reste suspendue au bouton de l'admin.

`COMMERCE_BOT_INTENT=false` désactive entièrement la lecture des phrases : le
bot n'accepte alors que les commandes.

## Garanties

- **Aucune publication automatique.** Le produit est créé dans le statut de
  brouillon déclaré par l'hôte. La mise en ligne demande un appui explicite.
- **Rien n'est écrit avant validation.** Tant que l'admin n'a pas appuyé sur un
  bouton du récapitulatif, la base n'est pas touchée.
- **Liste d'autorisation obligatoire.** Un bot Telegram est trouvable : hors de
  `TELEGRAM_ADMINS`, aucune commande n'est exécutée.
- **Idempotence.** Telegram redélivre les mises à jour et les admins
  double-tapent : chaque écriture porte une clé, et les mises à jour déjà
  traitées sont écartées.
- **Un modèle de langage n'écrit jamais en base.** Ce qu'il comprend d'une
  phrase pré-remplit un brouillon, passe par le filtre du schéma, et s'affiche
  avant tout enregistrement.
- **Les campagnes ne sont jamais expédiées par le bot.** Il déclenche le flux
  de l'hôte, qui conserve gabarits, jetons de désinscription et cadence.

## Suggestions commerciales

`/suggestions` s'appuie sur des **règles explicites**, pas sur un modèle de
langage : l'admin doit pouvoir contester une proposition, ce qui suppose de
savoir d'où elle sort. Chaque proposition porte sa justification.

| Déclencheur | Proposition |
| --- | --- |
| Articles en stock sans vente | Remise, d'autant plus forte que l'article dort |
| Activité qui ne progresse pas | Campagne « nouveautés » |
| Paniers abandonnés (≥ 3) | Relance des clients déjà décidés |
| Chiffre en recul de plus de 15 % | Signalement, sans action automatique |
| Articles en ligne épuisés | Réapprovisionnement |

Un modèle de langage viendra rédiger les messages — pas décider.

## Ports

| Port | Fourni par défaut | Rôle |
| --- | --- | --- |
| `CatalogPort` | — *(à implémenter)* | Décrire et écrire le catalogue |
| `MetricsPort` | — *(à implémenter)* | Rapporter l'activité |
| `NewsletterPort` | — *(à implémenter)* | Déclencher les campagnes |
| `PromotionPort` | — *(à implémenter)* | Créer les promotions |
| `MediaStorePort` | disque Laravel | Ranger les images |
| `TelegramGateway` | client HTTP | Parler à Telegram |
| `AdminDirectory` | configuration | Qui a le droit |
| `ConversationStore` | cache | État entre deux messages |
| `ImageEnhancer` | passe-plat | Retouche des photos |
| `DescriptionWriter` | aucun | Suggestion de description |
| `IntentReader` | règles écrites | Comprendre une phrase libre |

## Tests

Le cœur se teste sans Laravel, avec des doubles en mémoire — c'est ce qui
garantit qu'il reste extractible :

```bash
./vendor/bin/phpunit -c packages/commerce-bot/phpunit.xml
```

Le pont Laravel et l'adaptateur de l'hôte sont couverts par la suite de
l'application (`tests/Feature/CommerceBot`).

## Extraction future

Le package est prévu pour vivre dans son propre dépôt une fois le contrat
stabilisé — typiquement au moment de l'intégrer à une seconde boutique :

```bash
git subtree split --prefix=packages/commerce-bot -b commerce-bot
```

Puis remplacer le dépôt `path` du `composer.json` racine par un dépôt `vcs`.
Le `composer.json` du package, ses namespaces et ses tests partent tels quels.
