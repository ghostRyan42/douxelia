# Architecture — douxelia/commerce-bot

Ce document est technique : il s'adresse à qui maintient le module ou
l'intègre dans une nouvelle application. Pour l'usage courant (commandes,
garanties, installation), voir [`README.md`](README.md).

## 1. Le principe : un cœur qui ne connaît pas la boutique

Le module suit une architecture hexagonale stricte : un cœur métier
(`src/`, hors `src/Laravel/`) qui ne dépend ni de Laravel, ni d'Eloquent, ni
d'aucune classe de l'application hôte — seulement de PHP. Tout ce qui touche
à *une* boutique en particulier passe par une interface (« port »), que
l'hôte réalise (« adaptateur »).

Deux tests de non-régression, côté application (`tests/Regression/
CommerceBotIsolationTest.php`), font respecter cette frontière
mécaniquement :

- aucun fichier de `src/` (hors `src/Laravel/`) ne référence `Illuminate\*`
  ni `Symfony\*` ;
- aucun fichier de `src/` ne référence `App\Models`, `App\Http`,
  `App\Enums`, `App\Services`, `App\Providers`, `App\Notifications` ni
  `App\Mail`.

Casser l'un de ces tests casse la promesse du module : qu'il puisse un jour
vivre dans son propre dépôt (§7) et servir une autre boutique sans qu'une
ligne de `src/` ne change.

```
packages/commerce-bot/
├── src/
│   ├── Contracts/       Les ports — ce que l'hôte doit fournir
│   ├── Data/             Objets de valeur immuables (DTO)
│   ├── Schema/            Le schéma produit déclaré par l'hôte
│   ├── Conversation/      La machine à états d'une saisie Telegram
│   ├── Intent/            Compréhension du langage naturel (§4)
│   ├── Suggestions/        Moteur de règles commerciales
│   ├── Telegram/           Types bruts de l'API Telegram (Update, Keyboard)
│   ├── Support/            Implémentations par défaut, utilitaires
│   ├── Bot.php              Le point d'entrée : reçoit un Update, décide, répond
│   └── Laravel/             Le SEUL pont vers Laravel (§6)
│       ├── CommerceBotServiceProvider.php
│       ├── Adapters/         Réalisations par défaut des ports génériques
│       ├── Http/WebhookController.php
│       └── Jobs/HandleTelegramUpdate.php
├── config/commerce-bot.php
└── tests/
    ├── Unit/                 Tests du cœur, sans Laravel
    └── Support/               Doubles en mémoire (Fake*, Spy*, In-Memory*)
```

## 2. Les ports, un par un

| Port | Ce qu'il expose | Qui le fournit par défaut | Qui l'implémente pour Douxelia |
| --- | --- | --- | --- |
| `CatalogPort` | `describe()`, `createDraft()`, `attachMedia()`, `publish()`, `search()` | — obligatoire | `App\CommerceBot\DouxeliaCatalogAdapter` |
| `MetricsPort` | `snapshot(int $days)` | — obligatoire | `App\CommerceBot\DouxeliaMetricsAdapter` |
| `NewsletterPort` | `audienceSize()`, `queueNewArrivals()`, `queuePromotion()` | — obligatoire | `App\CommerceBot\DouxeliaNewsletterAdapter` |
| `PromotionPort` | `create()` | — obligatoire | `App\CommerceBot\DouxeliaPromotionAdapter` |
| `DescriptionWriter` | `suggest(array $context)` | `NullDescriptionWriter` (ne suggère rien) | `App\CommerceBot\OpenRouterDescriptionWriter` |
| `ImageEnhancer` | `enhance(IncomingImage $image)` | `PassthroughImageEnhancer` (ne retouche rien) | — non lié (image telle quelle) |
| `IntentReader` | `read(string $message, CatalogSchema $schema)` | `RuleBasedIntentReader`, fourni par le module lui-même | `App\CommerceBot\OpenRouterIntentReader` (§4.4) |
| `MediaStorePort` | `store(IncomingImage $image)` | `FilesystemMediaStore` (disque Laravel) | — |
| `TelegramGateway` | `sendMessage()`, `answerCallback()`, `downloadFile()` | `HttpTelegramGateway` (client HTTP) | — |
| `AdminDirectory` | `isAuthorised()`, `nameOf()` | `ConfigAdminDirectory` (config `commerce-bot.admins`) | — |
| `ConversationStore` | `find()`, `save()`, `forget()`, `markUpdateHandled()`, `save/find/forgetPending()` | `CacheConversationStore` (cache Laravel) | — |

Les quatre premiers (`CatalogPort`, `MetricsPort`, `NewsletterPort`,
`PromotionPort`) sont les seuls que Laravel ne peut pas deviner : ils
dépendent entièrement du domaine de la boutique. `CommerceBotServiceProvider`
lève une `RuntimeException` explicite à la résolution de `Bot::class` si
l'un manque — plutôt qu'un échec silencieux au premier message reçu.

Le contrat de chaque port est documenté dans son fichier
(`src/Contracts/*.php`) : la raison d'être de la méthode, pas seulement sa
signature. C'est la lecture à faire avant d'écrire un nouvel adaptateur.

## 3. Le questionnaire piloté par le schéma

Le bot ne connaît à l'avance aucun champ produit. `CatalogPort::describe()`
renvoie un `CatalogSchema` — une liste de `FieldDefinition` (`key`, `label`,
`type`, `required`, `options`, `hint`, `knownValues`) et le statut dans
lequel un brouillon doit naître. `Bot::receiveImage()` construit la file de
questions à partir de cette liste ; `FieldDefinition::parse()` interprète la
réponse brute selon le `FieldType` (`Text`, `Number`, `ValueList`, `Choice`)
et renvoie `null` si elle est inexploitable — c'est le bot qui redemande.

C'est ce mécanisme qui rend le module portable : une boutique de
prêt-à-porter qui déclare `sizes`/`colors` et une épicerie qui déclare
`volume`/`date_limite` sont servies par le même code. Le champ
`knownValues` d'un `FieldDefinition` de type `ValueList` — les valeurs déjà
employées dans le catalogue — n'est pas utilisé par le questionnaire guidé ;
il sert d'indice au lecteur d'intention (§4.3).

## 4. Comprendre une phrase libre

C'est la partie « IA » au sens strict du module : interpréter ce que
l'admin tape en une phrase plutôt qu'en répondant question par question.
Elle est conçue en deux étages délibérément asymétriques — un lecteur par
règles, gratuit et déterministe, et un lecteur par modèle de langage,
optionnel et payant, qui ne reprend que ce que le premier a raté.

### 4.1 Le contrat

```php
interface IntentReader
{
    public function read(string $message, CatalogSchema $schema): ?Intent;
}
```

`Intent` porte un `IntentKind` (`CreateProduct`, `ShowMetrics`, `Search`,
`Suggestions`, `Campaign`, `Help`), un tableau `values` (clés du schéma de
l'hôte), une `query` optionnelle et un nombre de `days` optionnel. Le
docblock de `Intent` fixe la règle qui gouverne tout le reste :

> `values` ne fait que **pré-remplir** : ce qui manque est demandé par le
> questionnaire guidé, et la validation finale reste identique.

Aucun lecteur — règles ou modèle — n'écrit jamais directement en base. Un
`Intent` alimente `Conversation::$draft` exactement comme les réponses
tapées une à une (`Bot::startProduct()`) ; le récapitulatif et le bouton de
validation sont sur le même chemin quel que soit l'input.

### 4.2 `RuleBasedIntentReader` — le lecteur par défaut

Actif par défaut (`commerce-bot.intent.enabled`, `true`), sans dépendance
réseau, testé exhaustivement (`tests/Unit/RuleBasedIntentReaderTest.php`).
Son algorithme, dans l'ordre :

1. **Tokenisation** (`Support/Words::tokenise()`) — découpe la phrase en
   `Token` (`raw`, `norm` sans accent/casse/élision, `breaksAfter` pour la
   ponctuation de fin de groupe). `Support/Words::split()` sépare en plus un
   montant de son sigle monétaire collé (`25000FCFA` → `25000` + `FCFA`).
2. **Reconnaissance de l'intention** — un lexique par `IntentKind`
   (`CAMPAIGN`, `SUGGESTIONS`, `METRICS`, `CREATE`, `SEARCH`) comparé au
   singulier normalisé de chaque token. L'ordre de vérification est
   délibéré : « crée une campagne » porte un verbe de création sans être un
   produit, donc `CAMPAIGN` est vérifié avant `CREATE`.
3. **Fenêtre temporelle** (`ShowMetrics`) — reconnaît « semaine », « mois »,
   « les 15 derniers jours », etc. via une table `PERIODS` (mot → jours) et
   remonte au nombre qui précède si besoin.
4. **Extraction des champs** (`CreateProduct` uniquement), *déduite du
   schéma de l'hôte*, sans aucun nom de champ codé en dur :
   - `markersOf(FieldDefinition)` — le mot qui *désigne* un champ dans la
     phrase est le premier mot de son `label`, ou sa `key` (« prix »,
     « tailles », « contenance »…).
   - `readChoice()` — cherche dans la phrase la séquence de mots de chaque
     `option` déclarée.
   - `readNumber()` — un nombre nommé (« stock 4 ») l'emporte toujours sur
     un montant nu ; un montant nu (« à 25 000 », « 9500 F ») ne peut
     alimenter qu'un champ dont le marqueur appartient à `PRICE_WORDS`
     (« prix », « tarif »…) — jamais un stock, pour ne rien inventer.
   - `readList()` — si le champ déclare des `knownValues`, seuls les mots
     qui y figurent entrent dans la liste (« tailles S et livraison
     demain » retient `S`, pas `livraison`) ; sans `knownValues`, tout ce
     qui suit le marqueur est pris jusqu'à la rupture.
   - `readName()` — ce qui reste après le verbe, jusqu'au premier indice
     appartenant à un autre champ.

Le vocabulaire vient entièrement du schéma : c'est ce qui permet à une
épicerie de comprendre « contenance 50 » sans qu'une seule ligne du fichier
ne connaisse les épiceries (voir le test
`test_it_speaks_the_vocabulary_of_the_host_not_of_a_boutique` dans
`tests/Unit/RuleBasedIntentReaderTest.php`).

### 4.3 `ChainedIntentReader` — l'orchestration

```php
new ChainedIntentReader($rules, $modele)
```

Essaie chaque lecteur dans l'ordre, retient le premier `Intent` non nul. Un
lecteur qui échoue — exception réseau, quota épuisé côté modèle — ne fait
pas tomber le bot : `OpenRouterIntentReader` capture ses erreurs et renvoie
`null`, la chaîne continue, et en dernier recours le bot renvoie vers les
commandes explicites.

### 4.4 `OpenRouterIntentReader` — le lecteur de secours

Vit **côté application** (`app/CommerceBot/OpenRouterIntentReader.php`),
pas dans le package : c'est un choix de fournisseur, propre à Douxelia, pas
une dépendance du module. Il n'est câblé que si `CommerceBotServiceProvider`
trouve les deux conditions réunies :

```php
// packages/commerce-bot/src/Laravel/CommerceBotServiceProvider.php
private function intentReader(mixed $app): ?IntentReader
{
    if (! config('commerce-bot.intent.enabled', true)) {
        return null;
    }

    $rules = $app->make(RuleBasedIntentReader::class);

    if (! config('commerce-bot.intent.model_fallback', false) || ! $app->bound(IntentReader::class)) {
        return $rules;                        // les règles seules
    }

    return new ChainedIntentReader($rules, $app->make(IntentReader::class));
}
```

`commerce-bot.intent.model_fallback` vaut **`false` par défaut**
(`COMMERCE_BOT_INTENT_MODEL`) : sans ce drapeau explicite, la liaison
`IntentReader::class → OpenRouterIntentReader::class` posée dans
`AppServiceProvider` est tout simplement ignorée, et aucun appel réseau
n'est jamais déclenché par une phrase d'administrateur. Un test de
non-régression (`CommerceBotIsolationTest::
test_le_recours_a_un_modele_de_langage_est_desactive_par_defaut`) verrouille
cette valeur, et un test d'intégration
(`NaturalLanguageFlowTest::test_aucun_appel_au_modele_n_est_declenche_par_defaut`)
vérifie qu'aucune requête HTTP ne part par défaut sur une phrase que les
règles ne comprennent pas.

Quand il est actif, `OpenRouterIntentReader` :

1. envoie au modèle le schéma courant (clés, libellés, options, exemples de
   `knownValues`) sous forme d'instructions système, et demande un objet
   JSON `{intent, values, query, days}` ;
2. **ne fait confiance à rien de brut** : `kind` doit correspondre à un
   `IntentKind::tryFrom()` valide, et chaque valeur de `values` repasse par
   `FieldDefinition::parse()` du champ correspondant — une catégorie
   inexistante, un prix non numérique ou une clé que le schéma ne connaît
   pas sont silencieusement écartés (`NaturalLanguageFlowTest::
   test_une_valeur_refusee_par_le_schema_est_ecartee`) ;
3. capture toute exception réseau et renvoie `null` — le bot répond alors
   comme si la phrase n'avait pas été comprise, jamais une erreur brute.

### 4.5 Où ça se branche

`Bot::handleFreeText()` est le seul point d'entrée : un message hors
conversation, qui n'est pas une commande, est soumis au lecteur (si
`commerce-bot.intent.enabled`), et l'`Intent` obtenu route vers
`startProduct()`, `sendMetricsFor()`, `searchFor()`, `sendSuggestions()`,
`proposeCampaign()` ou `sendHelp()` selon son `kind`. `startProduct()`
pré-remplit le brouillon avec `Intent::$values` et affiche immédiatement ce
qui a été compris (« J'ai retenu : … ») avant de demander la photo — une
mauvaise interprétation se corrige avant d'aller plus loin, pas au moment
de valider.

## 5. Le reste de l'assistance par IA

Deux autres points, tous deux à la même règle : **suggérer, jamais
décider**.

- **`DescriptionWriter`** — `App\CommerceBot\OpenRouterDescriptionWriter`
  (host) interroge le même fournisseur que le back-office
  (`config('services.openrouter.*')`, jamais `env()` — voir
  `ConfigurationIntegrityTest`). La suggestion est affichée à l'admin
  (« Envoyez "ok" pour l'accepter, ou votre propre texte ») ; rien n'est
  écrit avant.
- **`ImageEnhancer`** — pour l'instant `PassthroughImageEnhancer`
  (passe-plat). Le point d'extension existe pour la retouche différée
  décidée pour ce projet (détourage, léger Ken Burns généré côté client sur
  l'image principale) sans que le contrat du bot n'ait à bouger.

Les suggestions commerciales (`/suggestions`), elles, ne sont **pas** un
modèle de langage : `Suggestions/SuggestionEngine` applique des règles
explicites et bornées par la configuration (`suggestions.minimum_discount`,
`suggestions.maximum_discount`). C'est délibéré — voir la justification
dans le `README.md` : l'admin doit pouvoir contester une proposition, ce qui
suppose de savoir d'où elle sort.

## 6. Le pont Laravel

`src/Laravel/` est le seul endroit du module qui a le droit de dépendre de
Laravel. `CommerceBotServiceProvider` :

- lie les ports génériques à leurs adaptateurs par défaut
  (`CacheConversationStore`, `FilesystemMediaStore`, `HttpTelegramGateway`,
  `ConfigAdminDirectory`), remplaçables par l'hôte via `bindIf`/`bind` ;
- construit le lecteur d'intention effectif (§4.4) et l'injecte dans
  `Bot::class`, en 12ᵉ position du constructeur — `?IntentReader $intents =
  null` : un `Bot` instancié sans lecteur (comme dans les tests unitaires du
  cœur) n'accepte que les commandes explicites, sans régression ;
- déclare la route du webhook **toujours**, hors des groupes `web`/`api` :
  la table de routage ne doit pas dépendre de l'environnement, et Telegram
  s'authentifie par un en-tête secret, pas par une session.

`WebhookController` vérifie `X-Telegram-Bot-Api-Secret-Token` par
comparaison à temps constant (`hash_equals`) avant toute chose, met la
mise à jour en file (`HandleTelegramUpdate`, sauf si
`commerce-bot.queue=false`) et répond toujours 200 dès que le jeton est
valide — une erreur applicative ne doit pas faire redélivrer indéfiniment
la même mise à jour.

L'idempotence tient à deux niveaux, tous deux dans
`CacheConversationStore` :

- `markUpdateHandled(int $updateId)` — `Cache::add()` est atomique : la
  mise à jour redélivrée par Telegram est écartée dès l'entrée de
  `Bot::handle()` ;
- la clé passée à `CatalogPort::createDraft()` / `PromotionPort::create()`
  / `NewsletterPort::queue*()` (`'tg-'.$chatId.'-'.$updateId`) — un second
  filet côté hôte, pour le cas où l'admin double-tape un bouton avant que
  Telegram ne redélivre.

## 7. Écrire un adaptateur pour un nouvel hôte

Les quatre adaptateurs obligatoires de Douxelia
(`app/CommerceBot/DouxeliaCatalogAdapter.php` et consorts) sont le
meilleur exemple à suivre : chacun est le seul fichier de l'application qui
connaît à la fois ses propres modèles Eloquent et le contrat du module.
Pour intégrer le bot ailleurs :

1. Implémenter les quatre ports obligatoires (§2), en s'appuyant sur les
   docblocks des interfaces — ils précisent l'obligation, pas seulement la
   signature (ex. l'idempotence de `createDraft()`).
2. Les lier dans un `ServiceProvider` de l'hôte (voir
   `app/Providers/AppServiceProvider.php::register()`).
3. Publier `config/commerce-bot.php`
   (`php artisan vendor:publish --tag=commerce-bot-config`), renseigner le
   jeton Telegram et la liste d'administrateurs.
4. Optionnel : lier `DescriptionWriter`, `ImageEnhancer`, `IntentReader`
   selon les besoins — sans eux, le module tourne avec ses implémentations
   passe-plat.

Aucune de ces étapes ne touche à `packages/commerce-bot/src/` : c'est la
mesure de la portabilité du module.

## 8. Extraction vers un dépôt séparé

Prévue dès la conception (voir `README.md`, section « Extraction future ») :

```bash
git subtree split --prefix=packages/commerce-bot -b commerce-bot
```

puis remplacer le dépôt `path` de `composer.json` racine par un dépôt
`vcs`. Le `composer.json` du package (`require: {"php": "^8.2"}` — aucune
dépendance Laravel), ses namespaces et ses tests partent tels quels.

## 9. Tests

```bash
# Le cœur, sans Laravel — ~20 ms pour toute la suite
./vendor/bin/phpunit -c packages/commerce-bot/phpunit.xml

# Le pont Laravel et les adaptateurs Douxelia
php artisan test --filter=CommerceBot
php artisan test tests/Regression/CommerceBotIsolationTest.php
```

Le cœur se double intégralement en mémoire (`tests/Support/Fake*`,
`Spy*`, `InMemoryStore`) : aucune base de données, aucun appel réseau. Les
tests d'intégration (`tests/Feature/CommerceBot/`, côté application) font
tourner le vrai `AppServiceProvider`, les vrais modèles Eloquent et une
base SQLite en mémoire — seul `TelegramGateway` y reste doublé
(`SpyTelegram`) : personne dans cette base de code n'a encore parlé à la
véritable API Telegram.
