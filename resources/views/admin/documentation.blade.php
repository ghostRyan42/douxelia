@extends('layouts.admin')

@php
    /**
     * Les sections de la page, dans l'ordre : sert à la fois au sommaire
     * latéral et aux ancres. Une seule liste, pas deux à tenir à jour.
     */
    $sommaire = [
        'apercu' => "Vue d'ensemble",
        'articles' => 'Les articles et leurs statuts',
        'promotions' => 'Les promotions',
        'commandes' => "Le cycle d'une commande",
        'filtres' => 'Les filtres du catalogue',
        'tableau-de-bord' => 'Le tableau de bord',
        'ia' => "L'assistance par l'IA",
        'bot' => 'Le bot Telegram',
        'newsletter' => 'La newsletter',
        'boutique' => "L'apparence de la boutique",
        'acces' => 'Accès et sécurité',
    ];

    $nombre = fn ($valeur) => number_format((float) $valeur, 0, ',', ' ');
@endphp

@section('title', "Mode d'emploi")

@section('content')
{{--
    Bootstrap colore les liens par une règle sans couche, qui l'emporte donc sur
    les utilitaires Tailwind (rangés dans @layer). D'où ces quelques règles
    locales plutôt qu'une classe de couleur qui ne prendrait pas.
--}}
<style>
    #doc-toc a { color: #4b5563; }
    #doc-toc a:hover, #doc-toc a.est-actif { color: #4338ca; }
    .doc-lien { color: #4f46e5; }
    .doc-lien:hover { color: #3730a3; text-decoration: underline; }
</style>

<div class="bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        {{-- En-tête --}}
        <header class="rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-6 sm:p-8 mb-6 shadow-sm">
            <p class="uppercase tracking-widest text-xs text-indigo-200 mb-2">Mode d'emploi</p>
            <h1 class="text-2xl sm:text-3xl font-bold mb-3">Comment fonctionne votre boutique</h1>
            <p class="text-indigo-100 max-w-3xl leading-relaxed">
                Chaque réglage du back-office produit un effet précis en vitrine. Cette page décrit
                ces effets, un à un, et affiche à côté de chaque règle ce qu'il en est
                <strong class="text-white">aujourd'hui, dans votre boutique</strong>.
            </p>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6">
                @foreach ([
                    ['Articles en ligne', $etat['produits_actifs'], $etat['produits'].' au total'],
                    ['Remises en cours', $etat['promotions_en_cours'], $etat['articles_remises'].' article(s) remisé(s)'],
                    ['Filtres actifs', $etat['filtres_actifs'] ?: count($filtresActifs), $etat['filtres_enregistres'] ? 'configurés' : 'configuration par défaut'],
                    ['Abonnés newsletter', $etat['abonnes'], $newsletterRate.' e-mails/minute'],
                ] as [$titre, $valeur, $detail])
                    <div class="bg-white/10 backdrop-blur rounded-xl p-4">
                        <p class="text-xs text-indigo-100">{{ $titre }}</p>
                        <p class="text-2xl font-bold mt-1">{{ $nombre($valeur) }}</p>
                        <p class="text-[11px] text-indigo-200 mt-1">{{ $detail }}</p>
                    </div>
                @endforeach
            </div>
        </header>

        <div class="lg:grid lg:grid-cols-[220px_minmax(0,1fr)] lg:gap-8">

            {{-- Sommaire --}}
            <nav class="hidden lg:block" aria-label="Sommaire">
                <div class="sticky top-6">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-3">Sommaire</p>
                    <ul class="space-y-1" id="doc-toc">
                        @foreach ($sommaire as $ancre => $titre)
                            <li>
                                <a href="#{{ $ancre }}"
                                   class="doc-toc-link block px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-white hover:text-indigo-700 transition no-underline"
                                   data-target="{{ $ancre }}">{{ $titre }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </nav>

            <div class="space-y-6 min-w-0">

                {{-- ============================== VUE D'ENSEMBLE ============ --}}
                <section id="apercu" class="doc-section bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Vue d'ensemble</h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Tout part du catalogue. Ce que vous y enregistrez alimente la vitrine ; ce que
                        les clients y font remonte au tableau de bord. Entre les deux, trois réglages
                        décident de ce qui est visible : le <strong>statut</strong> de l'article, son
                        <strong>stock</strong>, et la <strong>promotion</strong> éventuelle.
                    </p>

                    <div class="overflow-x-auto -mx-2 px-2">
                        <svg viewBox="0 0 880 220" class="w-full min-w-[680px] h-auto" role="img"
                             aria-label="Du catalogue à la commande : catalogue, vitrine, panier, commande, tableau de bord">
                            <defs>
                                <marker id="doc-arrow" markerWidth="9" markerHeight="9" refX="8" refY="4.5" orient="auto">
                                    <path d="M0,0 L9,4.5 L0,9 z" fill="#a5b4fc" />
                                </marker>
                            </defs>

                            @foreach ([
                                ['x' => 10,  'titre' => 'Catalogue',      'sous' => 'articles, catégories', 'fill' => '#eef2ff', 'stroke' => '#c7d2fe', 'text' => '#3730a3'],
                                ['x' => 185, 'titre' => 'Vitrine',        'sous' => 'accueil et catalogue', 'fill' => '#f5f3ff', 'stroke' => '#ddd6fe', 'text' => '#5b21b6'],
                                ['x' => 360, 'titre' => 'Panier',         'sous' => 'stock vérifié',        'fill' => '#ecfdf5', 'stroke' => '#a7f3d0', 'text' => '#065f46'],
                                ['x' => 535, 'titre' => 'Commande',       'sous' => 'statuts, notifications','fill' => '#fff7ed', 'stroke' => '#fed7aa', 'text' => '#9a3412'],
                                ['x' => 710, 'titre' => 'Tableau de bord','sous' => 'chiffres, alertes',    'fill' => '#eff6ff', 'stroke' => '#bfdbfe', 'text' => '#1e40af'],
                            ] as $i => $etape)
                                <rect x="{{ $etape['x'] }}" y="60" width="160" height="72" rx="14"
                                      fill="{{ $etape['fill'] }}" stroke="{{ $etape['stroke'] }}" />
                                <text x="{{ $etape['x'] + 80 }}" y="90" text-anchor="middle"
                                      font-size="15" font-weight="600" fill="{{ $etape['text'] }}">{{ $etape['titre'] }}</text>
                                <text x="{{ $etape['x'] + 80 }}" y="111" text-anchor="middle"
                                      font-size="11.5" fill="#6b7280">{{ $etape['sous'] }}</text>
                                @if ($i < 4)
                                    <line x1="{{ $etape['x'] + 162 }}" y1="96" x2="{{ $etape['x'] + 181 }}" y2="96"
                                          stroke="#a5b4fc" stroke-width="2" marker-end="url(#doc-arrow)" />
                                @endif
                            @endforeach

                            <text x="90"  y="40" text-anchor="middle" font-size="11" fill="#9ca3af">statut · stock · promotion</text>
                            <text x="265" y="40" text-anchor="middle" font-size="11" fill="#9ca3af">filtres du catalogue</text>
                            <text x="615" y="40" text-anchor="middle" font-size="11" fill="#9ca3af">cloche du client</text>

                            <line x1="790" y1="134" x2="790" y2="170" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="4 4" />
                            <line x1="90"  y1="170" x2="790" y2="170" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="4 4" />
                            <line x1="90"  y1="170" x2="90"  y2="136" stroke="#cbd5e1" stroke-width="2"
                                  stroke-dasharray="4 4" marker-end="url(#doc-arrow)" />
                            <text x="440" y="190" text-anchor="middle" font-size="11.5" fill="#94a3b8">
                                les chiffres vous disent quoi corriger dans le catalogue
                            </text>
                        </svg>
                    </div>
                </section>

                {{-- ============================== ARTICLES ================== --}}
                <section id="articles" class="doc-section bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Les articles et leurs statuts</h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Un article porte <strong>deux notions différentes</strong> qu'on confond
                        facilement : son statut de publication (en ligne ou non) et sa mise en avant
                        (nouveauté, tendance…). Le premier décide si l'article existe pour le client ;
                        le second, dans quelle section de l'accueil il apparaît.
                    </p>

                    <div class="grid md:grid-cols-2 gap-4 mb-6">
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="font-semibold text-gray-800 mb-1">Statut de publication</p>
                            <p class="text-sm text-gray-600 mb-3">Champ « Statut » du formulaire produit.</p>
                            <ul class="text-sm space-y-2">
                                <li class="flex gap-2">
                                    <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-800 text-xs h-fit">Actif</span>
                                    <span class="text-gray-600">Visible en vitrine, dans le catalogue et par la recherche.</span>
                                </li>
                                <li class="flex gap-2">
                                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs h-fit">Inactif</span>
                                    <span class="text-gray-600">
                                        Retiré de l'accueil et du catalogue. Il reste atteignable par
                                        son lien direct : ne diffusez pas l'adresse d'un brouillon.
                                    </span>
                                </li>
                            </ul>
                            <p class="text-xs text-gray-500 mt-3">
                                Un article créé — depuis le back-office comme depuis Telegram — naît
                                <strong>inactif</strong>. Rien ne part en vitrine sans un geste de votre part.
                            </p>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="font-semibold text-gray-800 mb-1">Mise en avant</p>
                            <p class="text-sm text-gray-600 mb-3">Champ « Statut du produit ». Un seul à la fois.</p>
                            <ul class="text-sm space-y-2">
                                @foreach ([
                                    'new_arrival' => "Section « Nouveautés » de l'accueil",
                                    'trending' => 'Section « Tendances »',
                                    'featured' => 'Section « En vedette »',
                                    'sales' => "Encart « Affaire du moment »",
                                ] as $valeur => $effet)
                                    @php($statut = collect($productStatuses)->firstWhere('value', $valeur))
                                    <li class="flex gap-2">
                                        <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-xs h-fit whitespace-nowrap">
                                            {{ $statut?->label() ?? $valeur }}
                                        </span>
                                        <span class="text-gray-600">{{ $effet }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <p class="text-xs text-gray-500 mt-3">
                                Sans effet tant que l'article est inactif : la mise en avant range,
                                elle ne publie pas.
                            </p>
                        </div>
                    </div>

                    {{-- Simulateur --}}
                    <div class="rounded-xl border-2 border-dashed border-indigo-200 bg-indigo-50/40 p-5">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Essayez</span>
                            <span class="text-sm text-gray-600">— réglez, et voyez ce que le client verrait.</span>
                        </div>

                        <div class="grid lg:grid-cols-2 gap-5">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1" for="sim-statut">Statut</label>
                                    <select id="sim-statut" class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                                        <option value="active">Actif</option>
                                        <option value="inactive">Inactif</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1" for="sim-stock">
                                        Stock : <span id="sim-stock-valeur" class="font-semibold text-indigo-700">5</span>
                                    </label>
                                    <input type="range" id="sim-stock" min="0" max="20" value="5" class="w-full accent-indigo-600">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1" for="sim-avant">Mise en avant</label>
                                    <select id="sim-avant" class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                                        @foreach ($productStatuses as $statut)
                                            <option value="{{ $statut->value }}">{{ $statut->label() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1" for="sim-promo">
                                        Remise en cours : <span id="sim-promo-valeur" class="font-semibold text-indigo-700">0 %</span>
                                    </label>
                                    <input type="range" id="sim-promo" min="0" max="70" step="5" value="0" class="w-full accent-indigo-600">
                                </div>
                            </div>

                            <div>
                                {{-- Carte produit telle qu'elle apparaîtrait --}}
                                <div id="sim-carte" class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm transition">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="font-semibold text-gray-800">Robe Émeraude</p>
                                            <p class="text-xs text-gray-500">Robes</p>
                                        </div>
                                        <span id="sim-badge" class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[11px]">Nouveau</span>
                                    </div>
                                    <div class="mt-3 flex items-baseline gap-2">
                                        <span id="sim-prix" class="text-lg font-bold text-gray-900">25 000 F</span>
                                        <span id="sim-prix-barre" class="text-sm text-gray-400 line-through hidden">25 000 F</span>
                                        <span id="sim-remise" class="text-xs px-2 py-0.5 rounded-full bg-red-50 text-red-700 hidden">-20 %</span>
                                    </div>
                                    <p id="sim-dispo" class="mt-2 text-xs text-emerald-700">En stock — 5 disponible(s)</p>
                                </div>

                                <ul id="sim-effets" class="mt-4 space-y-2 text-sm"></ul>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 rounded-lg bg-amber-50 border border-amber-200 p-4">
                        <p class="text-sm text-amber-900">
                            <strong>À retenir :</strong> le stock est retiré quand
                            <em>vous validez</em> la commande, pas quand le client la passe — une
                            commande en attente n'immobilise rien. Il est vérifié à l'ajout au panier,
                            de nouveau au moment de commander, et une dernière fois à la validation :
                            si la marchandise manque, le statut ne change pas. Une annulation rend
                            le stock au catalogue.
                            @if ($etat['ruptures'] > 0)
                                <span class="block mt-1">
                                    Actuellement, {{ $nombre($etat['ruptures']) }} article(s) en ligne
                                    affiche(nt) un stock nul.
                                </span>
                            @endif
                        </p>
                    </div>
                </section>

                {{-- ============================== PROMOTIONS ================ --}}
                <section id="promotions" class="doc-section bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Les promotions</h2>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        Une promotion est un pourcentage assorti d'une période. Vous y rattachez des
                        articles ; le prix remisé est <strong>calculé à l'affichage</strong>, jamais
                        écrit dans la fiche produit. Quand la période se termine, le prix d'origine
                        revient seul — rien à défaire.
                    </p>

                    <div class="grid md:grid-cols-3 gap-4 mb-5">
                        @foreach ([
                            ['1', 'Trois conditions', "La promotion doit être active, avoir commencé, et ne pas être terminée. Les trois, sinon le prix reste plein."],
                            ['2', 'Un article, une promotion', "Un article ne peut être rattaché qu'à une seule promotion. Les remises ne se cumulent pas."],
                            ['3', 'Effet immédiat', "Le prix barré apparaît en vitrine, l'article entre dans le filtre « Promotions », et le panier retient le prix remisé."],
                        ] as [$numero, $titre, $texte])
                            <div class="rounded-lg border border-gray-200 p-4">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-purple-100 text-purple-700 font-bold text-sm mb-2">{{ $numero }}</span>
                                <p class="font-semibold text-gray-800 text-sm mb-1">{{ $titre }}</p>
                                <p class="text-sm text-gray-600">{{ $texte }}</p>
                            </div>
                        @endforeach
                    </div>

                    {{-- Frise de la période --}}
                    <div class="overflow-x-auto -mx-2 px-2 mb-5">
                        <svg viewBox="0 0 820 130" class="w-full min-w-[620px] h-auto" role="img"
                             aria-label="Le prix remisé ne s'applique qu'entre la date de début et la date de fin">
                            <line x1="30" y1="70" x2="790" y2="70" stroke="#e5e7eb" stroke-width="3" />
                            <rect x="270" y="52" width="280" height="36" rx="8" fill="#f3e8ff" stroke="#d8b4fe" />

                            <line x1="270" y1="40" x2="270" y2="100" stroke="#a855f7" stroke-width="2" />
                            <line x1="550" y1="40" x2="550" y2="100" stroke="#a855f7" stroke-width="2" />

                            <text x="270" y="32" text-anchor="middle" font-size="12" fill="#7e22ce">début</text>
                            <text x="550" y="32" text-anchor="middle" font-size="12" fill="#7e22ce">fin</text>
                            <text x="410" y="76" text-anchor="middle" font-size="13" font-weight="600" fill="#6b21a8">prix remisé</text>

                            <text x="150" y="76" text-anchor="middle" font-size="13" fill="#9ca3af">prix normal</text>
                            <text x="670" y="76" text-anchor="middle" font-size="13" fill="#9ca3af">prix normal</text>

                            <text x="150" y="112" text-anchor="middle" font-size="11" fill="#9ca3af">promotion programmée</text>
                            <text x="670" y="112" text-anchor="middle" font-size="11" fill="#9ca3af">retour automatique</text>
                        </svg>
                    </div>

                    <div class="rounded-xl border-2 border-dashed border-purple-200 bg-purple-50/40 p-5">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-xs font-semibold uppercase tracking-wider text-purple-600">Essayez</span>
                            <span class="text-sm text-gray-600">— ce que verra le client, au franc près.</span>
                        </div>
                        <div class="grid sm:grid-cols-3 gap-4 items-end">
                            <div>
                                <label for="promo-prix" class="block text-sm font-medium text-gray-700 mb-1">Prix de l'article</label>
                                <input type="number" id="promo-prix" value="25000" min="0" step="500"
                                       class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                            </div>
                            <div>
                                <label for="promo-pourcent" class="block text-sm font-medium text-gray-700 mb-1">Remise (%)</label>
                                <input type="number" id="promo-pourcent" value="20" min="1" max="100"
                                       class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                            </div>
                            <div class="rounded-lg bg-white border border-purple-200 p-3 text-center">
                                <p class="text-xs text-gray-500">Prix affiché</p>
                                <p id="promo-resultat" class="text-xl font-bold text-purple-700">20 000 F</p>
                                <p id="promo-economie" class="text-[11px] text-gray-500">soit 5 000 F d'économie</p>
                            </div>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 mt-5">
                        @if ($etat['promotions_en_cours'] > 0)
                            {{ $nombre($etat['promotions_en_cours']) }} promotion(s) court(ent) en ce moment,
                            sur {{ $nombre($etat['articles_remises']) }} article(s).
                        @else
                            Aucune promotion ne court en ce moment.
                        @endif
                        @if ($etat['promotions_programmees'] > 0)
                            {{ $nombre($etat['promotions_programmees']) }} promotion(s) sont programmée(s) pour plus tard.
                        @endif
                        <a href="{{ route('promotions.index') }}" class="doc-lien ml-1">Gérer les promotions →</a>
                    </p>
                </section>

                {{-- ============================== COMMANDES ================= --}}
                <section id="commandes" class="doc-section bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Le cycle d'une commande</h2>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        Le statut d'une commande n'est pas qu'une étiquette : chaque changement
                        prévient le client dans son espace. Cliquez sur une étape pour voir ce
                        qu'elle déclenche.
                    </p>

                    <div class="flex flex-wrap gap-2 mb-4" id="commande-etapes">
                        @foreach ($orderStatuses as $statut)
                            <button type="button"
                                    class="etape-commande px-3 py-2 rounded-lg border text-sm transition
                                           border-gray-200 text-gray-700 hover:border-indigo-300 hover:bg-indigo-50"
                                    data-statut="{{ $statut->value }}">
                                {{ $statut->label() }}
                            </button>
                        @endforeach
                    </div>

                    <div id="commande-detail" class="rounded-lg bg-gray-50 border border-gray-200 p-5 min-h-[132px]"></div>

                    <div class="grid md:grid-cols-2 gap-4 mt-5">
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="font-semibold text-gray-800 text-sm mb-2">Ce que reçoit le client</p>
                            <p class="text-sm text-gray-600">
                                Une notification dans son espace, visible sous la cloche. Le passage à
                                <strong>Validée</strong> annonce la validation ; tout autre changement
                                annonce une mise à jour.
                            </p>
                            <p class="text-xs text-gray-500 mt-2">
                                Ces notifications ne partent pas par e-mail : la voie e-mail est
                                volontairement fermée pour les commandes, seules les campagnes
                                newsletter sortent de la boutique.
                            </p>
                        </div>
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="font-semibold text-gray-800 text-sm mb-2">Ce que vous recevez</p>
                            <p class="text-sm text-gray-600">
                                Chaque commande passée notifie tous les comptes administrateurs.
                                Le compteur de la cloche du back-office s'incrémente en direct.
                            </p>
                            <p class="text-xs text-gray-500 mt-2">
                                Une commande annulée porte son motif, saisi au moment de l'annulation.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- ============================== FILTRES =================== --}}
                <section id="filtres" class="doc-section bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Les filtres du catalogue</h2>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        Les filtres de la page catalogue ne sont pas figés dans le code. Vous décidez
                        lesquels afficher, dans quel ordre et sous quel libellé ; leurs
                        <strong>valeurs</strong>, elles, sont recalculées à chaque visite à partir des
                        articles réellement en ligne. Une couleur qui disparaît du catalogue disparaît
                        du filtre, sans intervention.
                    </p>

                    <div class="rounded-lg bg-blue-50 border border-blue-200 p-4 mb-5">
                        <p class="text-sm text-blue-900">
                            <strong>La règle qui surprend :</strong> un filtre proposant moins de deux
                            valeurs est masqué automatiquement. Filtrer par couleur quand tout le
                            catalogue est noir n'aide personne — le filtre reviendra dès qu'un
                            deuxième choix existera.
                        </p>
                    </div>

                    <div class="overflow-x-auto mb-5">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-xs uppercase text-gray-500 border-b border-gray-200">
                                    <th class="py-2 pr-4">Source</th>
                                    <th class="py-2 pr-4">D'où viennent les valeurs</th>
                                    <th class="py-2">Affiché comme</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ([
                                    'color' => ['Les couleurs saisies dans la fiche de chaque article', 'Liste à cocher'],
                                    'size' => ['Les tailles saisies dans la fiche de chaque article', 'Liste à cocher'],
                                    'price' => ['Le prix le plus bas et le plus haut du catalogue', 'Curseur'],
                                    'availability' => ['Le stock : en stock ou épuisé', 'Liste à cocher'],
                                    'promotion' => ['Les articles dont une remise court', 'Interrupteur'],
                                    'rating' => ['La moyenne des avis clients', 'Étoiles'],
                                    'product_status' => ['La mise en avant : nouveauté, tendance…', 'Liste à cocher'],
                                    'custom' => ['Les valeurs que vous saisissez vous-même', 'Liste à cocher'],
                                ] as $cle => [$origine, $rendu])
                                    <tr>
                                        <td class="py-2 pr-4 font-medium text-gray-800">{{ $filterSources[$cle]['label'] ?? $cle }}</td>
                                        <td class="py-2 pr-4 text-gray-600">{{ $origine }}</td>
                                        <td class="py-2 text-gray-500">{{ $rendu }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <p class="text-sm text-gray-600 mb-4">
                        Un filtre personnalisé retient un article si le texte saisi apparaît dans son
                        nom ou sa description : pratique pour une matière ou une occasion, sans avoir
                        à créer un champ dans la fiche produit.
                    </p>

                    <div class="rounded-lg border border-gray-200 p-4">
                        <p class="font-semibold text-gray-800 text-sm mb-2">Ce que voit le client en ce moment</p>
                        @if (count($filtresActifs) === 0)
                            <p class="text-sm text-gray-600">Aucun filtre actif : la colonne de gauche du catalogue est vide.</p>
                        @else
                            <div class="flex flex-wrap gap-2">
                                @foreach ($filtresActifs as $filtre)
                                    <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs">
                                        {{ $filtre['label'] }}
                                    </span>
                                @endforeach
                            </div>
                            @if ($etat['filtres_enregistres'] === 0)
                                <p class="text-xs text-gray-500 mt-3">
                                    Configuration par défaut : vous n'avez encore rien enregistré. Le
                                    premier filtre que vous créez remplace entièrement cette liste.
                                </p>
                            @endif
                        @endif
                        <a href="{{ route('catalog-filters.index') }}"
                           class="doc-lien inline-block mt-3 text-sm">Configurer les filtres →</a>
                    </div>
                </section>

                {{-- ============================== TABLEAU DE BORD =========== --}}
                <section id="tableau-de-bord" class="doc-section bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Le tableau de bord</h2>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        Tous les chiffres portent sur la période choisie en haut de page, et sont
                        comparés à la <strong>période précédente de même durée</strong> : 30 jours se
                        comparent aux 30 jours d'avant. Quand la période précédente est vide, aucun
                        pourcentage n'est affiché — « nouveau » plutôt qu'une hausse de 100 % qui ne
                        veut rien dire.
                    </p>

                    <div class="grid sm:grid-cols-2 gap-3 mb-5">
                        @foreach ([
                            ["Chiffre d'affaires", "La somme des commandes de la période, hors commandes annulées."],
                            ['Panier moyen', "Le chiffre d'affaires divisé par le nombre de commandes retenues."],
                            ["Taux d'annulation", 'La part des commandes annulées. Il monte souvent quand le stock affiché est faux.'],
                            ['Clients fidèles', "La part des clients qui ont commandé plus d'une fois."],
                            ['Paniers abandonnés', "Les paniers remplis mais jamais commandés — des clients déjà décidés."],
                            ['Où en sont les commandes', "La répartition par statut : les commandes bloquées en attente s'y voient."],
                        ] as [$titre, $texte])
                            <div class="rounded-lg border border-gray-200 p-3">
                                <p class="font-semibold text-gray-800 text-sm">{{ $titre }}</p>
                                <p class="text-sm text-gray-600 mt-1">{{ $texte }}</p>
                            </div>
                        @endforeach
                    </div>

                    <p class="font-semibold text-gray-800 text-sm mb-2">Les trois listes d'alerte</p>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div class="rounded-lg bg-amber-50 border border-amber-200 p-3">
                            <p class="font-semibold text-amber-900 text-sm">Stock au plus bas</p>
                            <p class="text-sm text-amber-800 mt-1">Articles en ligne dont le stock est au plus bas : à réapprovisionner avant rupture.</p>
                        </div>
                        <div class="rounded-lg bg-indigo-50 border border-indigo-200 p-3">
                            <p class="font-semibold text-indigo-900 text-sm">Articles qui stagnent</p>
                            <p class="text-sm text-indigo-800 mt-1">En ligne, en stock, et pourtant jamais vendus sur la période. Candidats à une remise.</p>
                        </div>
                        <div class="rounded-lg bg-red-50 border border-red-200 p-3">
                            <p class="font-semibold text-red-900 text-sm">Articles mal notés</p>
                            <p class="text-sm text-red-800 mt-1">Note moyenne basse sur un nombre d'avis suffisant : photo, description ou qualité à revoir.</p>
                        </div>
                    </div>

                    <a href="{{ route('admin.dashboard') }}" class="doc-lien inline-block mt-4 text-sm">
                        Ouvrir le tableau de bord →
                    </a>
                </section>

                {{-- ============================== IA ======================== --}}
                <section id="ia" class="doc-section bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">L'assistance par l'IA</h2>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        L'IA n'intervient qu'à trois endroits, et <strong>toujours pour proposer,
                        jamais pour décider</strong>. Aucun texte n'est enregistré et aucun article
                        n'est publié sans que vous ayez validé.
                    </p>

                    <div class="space-y-3 mb-5">
                        @foreach ([
                            ['Rédaction des descriptions', "Dans le formulaire d'un article ou d'une catégorie, un bouton propose une description à partir du nom et des caractéristiques. Le texte arrive dans le champ : vous le corrigez, ou vous l'effacez."],
                            ['Suggestions du bot Telegram', "Pendant une création par Telegram, une description est proposée avant la question. Répondre « ok » l'accepte, tout autre texte la remplace."],
                            ['Compréhension des phrases', "Le bot comprend « ajoute une robe rouge à 25 000 » avec des règles écrites, gratuites et hors ligne. Un modèle de langage ne prend le relais que si vous l'activez explicitement."],
                        ] as $i => [$titre, $texte])
                            <div class="flex gap-4 rounded-lg border border-gray-200 p-4">
                                <span class="shrink-0 inline-flex items-center justify-center w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 font-bold text-sm">{{ $i + 1 }}</span>
                                <div>
                                    <p class="font-semibold text-gray-800 text-sm">{{ $titre }}</p>
                                    <p class="text-sm text-gray-600 mt-1">{{ $texte }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3">
                        <div class="rounded-lg p-4 {{ $etat['ia_configuree'] ? 'bg-emerald-50 border border-emerald-200' : 'bg-gray-50 border border-gray-200' }}">
                            <p class="text-sm font-semibold {{ $etat['ia_configuree'] ? 'text-emerald-900' : 'text-gray-700' }}">
                                Rédaction assistée : {{ $etat['ia_configuree'] ? 'active' : 'non configurée' }}
                            </p>
                            <p class="text-xs mt-1 {{ $etat['ia_configuree'] ? 'text-emerald-800' : 'text-gray-600' }}">
                                @if ($etat['ia_configuree'])
                                    Modèle utilisé : {{ $etat['ia_modele'] ?: 'valeur par défaut' }}.
                                @else
                                    Sans clé d'API renseignée, le bouton ne propose rien. Le reste de la boutique fonctionne normalement.
                                @endif
                            </p>
                        </div>
                        <div class="rounded-lg p-4 {{ $etat['phrases_modele'] ? 'bg-amber-50 border border-amber-200' : 'bg-gray-50 border border-gray-200' }}">
                            <p class="text-sm font-semibold {{ $etat['phrases_modele'] ? 'text-amber-900' : 'text-gray-700' }}">
                                Phrases libres : {{ $etat['phrases_libres'] ? 'comprises par les règles' : 'désactivées' }}
                            </p>
                            <p class="text-xs mt-1 {{ $etat['phrases_modele'] ? 'text-amber-800' : 'text-gray-600' }}">
                                {{ $etat['phrases_modele']
                                    ? "Un modèle de langage reprend les phrases que les règles ne comprennent pas : ces appels sont facturés."
                                    : "Aucun appel facturé : ce que les règles ne comprennent pas renvoie vers les commandes." }}
                            </p>
                        </div>
                    </div>
                </section>

                {{-- ============================== BOT ======================= --}}
                <section id="bot" class="doc-section bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Le bot Telegram</h2>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        Un mini back-office dans votre poche : envoyez une photo, répondez à quelques
                        questions, validez. L'article est créé <strong>en brouillon</strong> et
                        n'apparaît en vitrine que si vous appuyez sur « Publier ».
                    </p>

                    <div class="grid md:grid-cols-2 gap-5">
                        <div>
                            <p class="font-semibold text-gray-800 text-sm mb-2">Les commandes</p>
                            <dl class="text-sm divide-y divide-gray-100">
                                @foreach ([
                                    '/nouveau' => 'Créer un article à partir d\'une photo',
                                    '/chiffres [jours]' => "L'activité de la période, 30 jours par défaut",
                                    '/suggestions' => 'Des propositions commerciales, chacune justifiée',
                                    '/campagne' => 'Annoncer les nouveautés aux abonnés',
                                    '/recherche <mots>' => 'Retrouver un article',
                                    '/annuler' => 'Abandonner la saisie en cours',
                                    '/aide' => 'Le rappel des commandes',
                                ] as $commande => $effet)
                                    <div class="flex gap-3 py-2">
                                        <code class="shrink-0 text-xs bg-gray-100 text-gray-800 px-2 py-0.5 rounded h-fit">{{ $commande }}</code>
                                        <span class="text-gray-600">{{ $effet }}</span>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm mb-2">Les garde-fous</p>
                            <ul class="text-sm space-y-2 text-gray-600">
                                <li class="flex gap-2"><span class="text-emerald-600">✓</span> Rien n'est écrit en base avant l'appui sur un bouton.</li>
                                <li class="flex gap-2"><span class="text-emerald-600">✓</span> Un article créé est inactif tant qu'il n'est pas publié.</li>
                                <li class="flex gap-2"><span class="text-emerald-600">✓</span> Seuls les identifiants Telegram déclarés sont obéis — un bot est trouvable par n'importe qui.</li>
                                <li class="flex gap-2"><span class="text-emerald-600">✓</span> Un double appui, ou un message redélivré par Telegram, ne crée pas deux articles.</li>
                                <li class="flex gap-2"><span class="text-emerald-600">✓</span> Une campagne n'est jamais expédiée par le bot : il déclenche l'envoi de la boutique.</li>
                            </ul>

                            <div class="mt-4 rounded-lg p-3 {{ $etat['bot_configure'] ? 'bg-emerald-50 border border-emerald-200' : 'bg-gray-50 border border-gray-200' }}">
                                <p class="text-sm {{ $etat['bot_configure'] ? 'text-emerald-900' : 'text-gray-700' }}">
                                    @if ($etat['bot_configure'])
                                        Bot connecté, {{ $nombre($etat['bot_admins']) }} administrateur(s) autorisé(s).
                                    @else
                                        Bot non configuré : aucun jeton Telegram n'est renseigné.
                                    @endif
                                </p>
                            </div>

                            <p class="text-xs text-gray-500 mt-3">
                                Astuce : envoyez la photo en « fichier » plutôt qu'en « photo » pour
                                garder la résolution d'origine.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- ============================== NEWSLETTER ================ --}}
                <section id="newsletter" class="doc-section bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">La newsletter</h2>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        Deux campagnes existent : l'annonce des <strong>nouveautés</strong> et
                        l'annonce d'une <strong>promotion</strong>. Les destinataires sont les
                        abonnés du formulaire public et les clients qui ont accepté de recevoir des
                        nouvelles.
                    </p>

                    <div class="grid sm:grid-cols-3 gap-3 mb-5">
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="font-semibold text-gray-800 text-sm mb-1">Envoi progressif</p>
                            <p class="text-sm text-gray-600">
                                Les e-mails partent à raison de {{ $nombre($newsletterRate) }} par
                                minute. Un envoi massif d'un coup abîmerait la réputation du domaine
                                et finirait en indésirables.
                            </p>
                        </div>
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="font-semibold text-gray-800 text-sm mb-1">Désinscription</p>
                            <p class="text-sm text-gray-600">
                                Chaque message porte un lien personnel de désinscription. Le lien
                                fonctionne sans que le destinataire ait à se connecter.
                            </p>
                        </div>
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="font-semibold text-gray-800 text-sm mb-1">Une fois lancé…</p>
                            <p class="text-sm text-gray-600">
                                Un envoi ne se rappelle pas. La confirmation demandée avant le départ
                                est le dernier moment pour renoncer.
                            </p>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600">
                        {{ $nombre($etat['abonnes']) }} destinataire(s) recevraient une campagne lancée maintenant.
                    </p>
                </section>

                {{-- ============================== BOUTIQUE ================== --}}
                <section id="boutique" class="doc-section bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">L'apparence de la boutique</h2>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        La page <em>Configurations</em> ne change pas les données de la boutique :
                        elle choisit, section par section, <strong>quelle variante d'affichage</strong>
                        est utilisée en vitrine, et le texte qui l'accompagne. Le bandeau d'accueil,
                        la présentation des dernières nouveautés ou l'écran d'attente ont chacun
                        plusieurs styles au choix.
                    </p>

                    <div class="rounded-lg bg-gray-50 border border-gray-200 p-4 mb-4">
                        <p class="text-sm text-gray-700">
                            Chaque section retient <strong>un numéro de style</strong> et
                            <strong>un texte</strong>. Le changement est visible dès le rechargement
                            de la page publique — il n'y a rien à publier.
                        </p>
                    </div>

                    <p class="text-sm text-gray-600">
                        {{ $nombre($etat['sections_configurees']) }} section(s) configurable(s) sont enregistrée(s).
                        <a href="{{ route('configurations.index') }}" class="doc-lien ml-1">Ouvrir les configurations →</a>
                    </p>
                </section>

                {{-- ============================== ACCÈS ===================== --}}
                <section id="acces" class="doc-section bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Accès et sécurité</h2>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="font-semibold text-gray-800 text-sm mb-2">Qui entre dans le back-office</p>
                            <p class="text-sm text-gray-600">
                                Seuls les comptes marqués administrateurs. Un client connecté qui
                                tape une adresse du back-office est renvoyé vers la boutique — les
                                deux espaces partagent la connexion, pas les droits.
                            </p>
                        </div>
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="font-semibold text-gray-800 text-sm mb-2">Les trois portes d'entrée</p>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li>• Le back-office, protégé par mot de passe.</li>
                                <li>• Le bot Telegram, restreint à une liste d'identifiants.</li>
                                <li>• Le webhook Telegram, qui refuse tout appel sans son secret.</li>
                            </ul>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-4">
                        Une déconnexion depuis le back-office ferme aussi la session côté boutique :
                        c'est la même session.
                    </p>
                </section>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    'use strict';

    // --- Sommaire : surligne la section à l'écran -------------------------
    const liens = Array.from(document.querySelectorAll('.doc-toc-link'));
    const sections = Array.from(document.querySelectorAll('.doc-section'));

    function activer(id) {
        liens.forEach(lien => {
            const actif = lien.dataset.target === id;
            lien.classList.toggle('bg-white', actif);
            lien.classList.toggle('est-actif', actif);
            lien.classList.toggle('font-semibold', actif);
            lien.classList.toggle('shadow-sm', actif);
        });
    }

    if ('IntersectionObserver' in window && sections.length) {
        const observateur = new IntersectionObserver(entrees => {
            const visible = entrees
                .filter(entree => entree.isIntersecting)
                .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top)[0];

            if (visible) {
                activer(visible.target.id);
            }
        }, { rootMargin: '-80px 0px -60% 0px' });

        sections.forEach(section => observateur.observe(section));
    }

    activer(sections.length ? sections[0].id : null);

    // --- Simulateur d'article --------------------------------------------
    const sim = {
        statut: document.getElementById('sim-statut'),
        stock: document.getElementById('sim-stock'),
        stockValeur: document.getElementById('sim-stock-valeur'),
        avant: document.getElementById('sim-avant'),
        promo: document.getElementById('sim-promo'),
        promoValeur: document.getElementById('sim-promo-valeur'),
        carte: document.getElementById('sim-carte'),
        badge: document.getElementById('sim-badge'),
        prix: document.getElementById('sim-prix'),
        prixBarre: document.getElementById('sim-prix-barre'),
        remise: document.getElementById('sim-remise'),
        dispo: document.getElementById('sim-dispo'),
        effets: document.getElementById('sim-effets'),
    };

    const PRIX_DEMO = 25000;

    const SECTIONS = {
        new_arrival: '« Nouveautés »',
        trending: '« Tendances »',
        featured: '« En vedette »',
        sales: "l'encart « Affaire du moment »",
    };

    const francs = valeur => new Intl.NumberFormat('fr-FR').format(Math.round(valeur)) + ' F';

    function ligne(texte, ton) {
        const couleurs = {
            ok: 'text-emerald-700',
            attention: 'text-amber-700',
            stop: 'text-red-700',
            neutre: 'text-gray-600',
        };
        const puces = { ok: '✓', attention: '!', stop: '✕', neutre: '·' };

        return `<li class="flex gap-2 ${couleurs[ton]}">
                    <span class="font-bold">${puces[ton]}</span><span>${texte}</span>
                </li>`;
    }

    function rendreSimulateur() {
        if (!sim.carte) return;

        const actif = sim.statut.value === 'active';
        const stock = Number(sim.stock.value);
        const remise = Number(sim.promo.value);
        const prix = remise > 0 ? PRIX_DEMO * (1 - remise / 100) : PRIX_DEMO;

        sim.stockValeur.textContent = stock;
        sim.promoValeur.textContent = remise + ' %';

        // La carte s'efface quand l'article ne serait pas affiché.
        sim.carte.classList.toggle('opacity-40', !actif);
        sim.carte.classList.toggle('grayscale', !actif);

        sim.badge.textContent = sim.avant.selectedOptions[0].textContent.trim();
        sim.prix.textContent = francs(prix);
        sim.prixBarre.textContent = francs(PRIX_DEMO);
        sim.prixBarre.classList.toggle('hidden', remise === 0);
        sim.remise.textContent = '-' + remise + ' %';
        sim.remise.classList.toggle('hidden', remise === 0);

        sim.dispo.textContent = stock > 0
            ? 'En stock — ' + stock + ' disponible(s)'
            : 'Épuisé';
        sim.dispo.className = 'mt-2 text-xs ' + (stock > 0 ? 'text-emerald-700' : 'text-red-600');

        const effets = [];

        if (actif) {
            effets.push(ligne('Visible dans le catalogue et par la recherche.', 'ok'));
            effets.push(ligne('Apparaît dans la section ' + SECTIONS[sim.avant.value] + " de l'accueil.", 'ok'));
        } else {
            effets.push(ligne("Absent de l'accueil et du catalogue.", 'stop'));
            effets.push(ligne('Reste atteignable par son lien direct.', 'attention'));
            effets.push(ligne("La mise en avant choisie n'a aucun effet tant que l'article est inactif.", 'neutre'));
        }

        if (stock === 0) {
            effets.push(ligne('Compté comme « Épuisé » par le filtre Disponibilité ; le panier refuse l\'ajout.', 'attention'));
        }

        if (remise > 0 && actif) {
            effets.push(ligne('Prix barré en vitrine, et l\'article entre dans le filtre « Promotions ».', 'ok'));
            effets.push(ligne('Le panier retient ' + francs(prix) + ', pas ' + francs(PRIX_DEMO) + '.', 'neutre'));
        } else if (remise > 0) {
            effets.push(ligne('La remise est bien enregistrée, mais personne ne la voit tant que l\'article est hors ligne.', 'neutre'));
        }

        if (actif && stock > 0 && remise === 0) {
            effets.push(ligne('Compté dans « articles qui stagnent » du tableau de bord s\'il ne se vend pas.', 'neutre'));
        }

        sim.effets.innerHTML = effets.join('');
    }

    ['statut', 'stock', 'avant', 'promo'].forEach(champ => {
        if (sim[champ]) {
            sim[champ].addEventListener('input', rendreSimulateur);
            sim[champ].addEventListener('change', rendreSimulateur);
        }
    });

    rendreSimulateur();

    // --- Calcul d'une remise ---------------------------------------------
    const promoPrix = document.getElementById('promo-prix');
    const promoPourcent = document.getElementById('promo-pourcent');
    const promoResultat = document.getElementById('promo-resultat');
    const promoEconomie = document.getElementById('promo-economie');

    function rendrePromotion() {
        if (!promoResultat) return;

        const prix = Math.max(0, Number(promoPrix.value) || 0);
        const pourcent = Math.min(100, Math.max(0, Number(promoPourcent.value) || 0));
        const remise = Math.round((prix * pourcent) / 100 * 100) / 100;

        promoResultat.textContent = francs(prix - remise);
        promoEconomie.textContent = 'soit ' + francs(remise) + " d'économie";
    }

    [promoPrix, promoPourcent].forEach(champ => champ && champ.addEventListener('input', rendrePromotion));
    rendrePromotion();

    // --- Cycle d'une commande --------------------------------------------
    const ETAPES = {
        pending: {
            titre: 'En attente',
            resume: "La commande vient d'être passée. C'est l'état de départ de toute commande client.",
            effets: [
                'Tous les administrateurs reçoivent une notification.',
                "Le client voit sa commande dans son espace, en attente de votre validation.",
                "Aucun stock n'est retiré : une commande en attente n'immobilise rien.",
            ],
        },
        processing: {
            titre: 'Validée',
            resume: 'Vous confirmez la commande. C\'est le seul changement qui annonce explicitement une validation au client.',
            effets: [
                'Le client reçoit « votre commande a été validée » sous sa cloche.',
                'Le stock des articles commandés est retiré du catalogue.',
                'Si la marchandise manque, la validation est refusée et le statut ne bouge pas.',
                'La commande entre dans le chiffre d\'affaires du tableau de bord.',
            ],
        },
        paid: {
            titre: 'Payée',
            resume: 'Le règlement est constaté. Le mode de paiement est celui choisi par le client à la commande.',
            effets: [
                'Le client reçoit une notification de mise à jour.',
                'La commande reste comptée dans le chiffre d\'affaires.',
            ],
        },
        shipped: {
            titre: 'Expédiée',
            resume: 'La commande est partie. Le stock a déjà été retiré à la validation.',
            effets: [
                'Le client reçoit une notification de mise à jour.',
                'Le tableau de bord la compte toujours comme honorée.',
            ],
        },
        delivered: {
            titre: 'Livrée',
            resume: 'Le client a reçu sa commande. Le cycle est terminé.',
            effets: [
                'Le client reçoit une notification de mise à jour.',
                'Un deuxième achat du même client le fera compter comme client fidèle.',
            ],
        },
        canceled: {
            titre: 'Annulée',
            resume: 'La commande ne sera pas honorée. Un motif est enregistré au moment de l\'annulation.',
            effets: [
                'Elle sort du chiffre d\'affaires : les annulations ne sont jamais comptées.',
                'Le stock retiré revient au catalogue.',
                'Elle alimente le taux d\'annulation du tableau de bord.',
                'Un taux qui monte signale souvent un stock affiché faux.',
            ],
        },
    };

    const boutons = Array.from(document.querySelectorAll('.etape-commande'));
    const detail = document.getElementById('commande-detail');

    function montrerEtape(cle) {
        const etape = ETAPES[cle];
        if (!etape || !detail) return;

        boutons.forEach(bouton => {
            const actif = bouton.dataset.statut === cle;
            bouton.classList.toggle('border-indigo-500', actif);
            bouton.classList.toggle('bg-indigo-50', actif);
            bouton.classList.toggle('text-indigo-800', actif);
            bouton.classList.toggle('font-semibold', actif);
        });

        detail.innerHTML = `
            <p class="font-semibold text-gray-800 mb-1">${etape.titre}</p>
            <p class="text-sm text-gray-600 mb-3">${etape.resume}</p>
            <ul class="space-y-1.5 text-sm text-gray-700">
                ${etape.effets.map(effet => `<li class="flex gap-2"><span class="text-indigo-400">→</span><span>${effet}</span></li>`).join('')}
            </ul>`;
    }

    boutons.forEach(bouton => bouton.addEventListener('click', () => montrerEtape(bouton.dataset.statut)));

    if (boutons.length) {
        montrerEtape(boutons[0].dataset.statut);
    }
})();
</script>
@endsection
