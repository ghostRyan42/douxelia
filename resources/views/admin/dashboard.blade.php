@extends('layouts.admin')

@php
    /**
     * Rendu d'une évolution : positive en vert, négative en rouge, et rien
     * plutôt qu'un pourcentage trompeur quand la période précédente est vide.
     */
    $trend = function (?float $change): array {
        if ($change === null) {
            return ['label' => 'nouveau', 'class' => 'text-blue-600 bg-blue-50'];
        }

        if (abs($change) < 0.05) {
            return ['label' => 'stable', 'class' => 'text-gray-500 bg-gray-100'];
        }

        return [
            'label' => ($change > 0 ? '+' : '').number_format($change, 1, ',', ' ').' %',
            'class' => $change > 0 ? 'text-emerald-700 bg-emerald-50' : 'text-red-700 bg-red-50',
        ];
    };

    $money = fn ($value) => number_format((float) $value, 0, ',', ' ').' F';
@endphp

@section('content')
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>

    <div class="bg-gray-50 max-w-7xl mx-auto p-4 sm:p-6">

        {{-- En-tête et sélecteur de période --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-2 gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-800">
                    Bonjour {{ Auth::user()->name ?? '' }}
                </h1>
                <p class="text-gray-500 text-sm mt-1">
                    Du {{ \Carbon\Carbon::parse($summary['period']['from'])->translatedFormat('j F') }}
                    au {{ \Carbon\Carbon::parse($summary['period']['to'])->translatedFormat('j F Y') }},
                    comparé aux {{ $summary['period']['days'] }} jours précédents.
                </p>
            </div>

            <div class="inline-flex rounded-lg border border-gray-200 bg-white overflow-hidden">
                @foreach ($periods as $value => $label)
                    <a href="{{ route('admin.dashboard', ['days' => $value]) }}"
                       class="px-3 py-2 text-sm transition-colors text-decoration-none
                              {{ $days === $value ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Aujourd'hui, rafraîchi sans recharger la page --}}
        <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 px-5 py-3 flex flex-wrap items-center gap-x-8 gap-y-2">
            <span class="text-xs font-semibold uppercase tracking-wide text-gray-400">Aujourd'hui</span>
            <span class="text-sm text-gray-600">Commandes <b id="todayOrders" class="text-gray-900">—</b></span>
            <span class="text-sm text-gray-600">Chiffre <b id="todayRevenue" class="text-gray-900">—</b></span>
            <span class="text-sm text-gray-600">Inscriptions <b id="todayUsers" class="text-gray-900">—</b></span>
            <span class="text-sm text-gray-600">En ligne <b id="onlineUsers" class="text-gray-900">—</b></span>
            <button id="refreshToday" class="ml-auto text-xs text-indigo-600 hover:text-indigo-800">Actualiser</button>
        </div>

        {{-- Indicateurs clés --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6 mb-8">
            @foreach ([
                ['Chiffre d\'affaires', $money($summary['revenue']), $summary['revenue_change'], 'Commandes annulées exclues'],
                ['Commandes', number_format($summary['orders'], 0, ',', ' '), $summary['orders_change'], null],
                ['Panier moyen', $money($summary['average_order_value']), $summary['average_order_value_change'], null],
                ['Nouveaux clients', number_format($summary['new_customers'], 0, ',', ' '), $summary['new_customers_change'], null],
            ] as [$label, $value, $change, $hint])
                @php($t = $trend($change))
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <div class="flex items-baseline gap-3 mt-2">
                        <span class="text-2xl font-bold text-gray-800">{{ $value }}</span>
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $t['class'] }}">{{ $t['label'] }}</span>
                    </div>
                    @if ($hint)
                        <p class="text-xs text-gray-400 mt-2">{{ $hint }}</p>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Indicateurs de santé --}}
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            @foreach ([
                ['Paniers abandonnés', $summary['abandoned_carts'], 'Ventes récupérables'],
                ['Taux d\'annulation', number_format($summary['cancellation_rate'], 1, ',', ' ').' %', null],
                ['Clients fidèles', number_format($summary['repeat_customer_rate'], 1, ',', ' ').' %', 'Ont commandé plusieurs fois'],
                ['Note moyenne', $summary['average_rating'] > 0 ? number_format($summary['average_rating'], 2, ',', ' ').' / 5' : '—', null],
                ['Abonnés newsletter', number_format($summary['newsletter_subscribers'], 0, ',', ' '), null],
            ] as [$label, $value, $hint])
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-xs text-gray-500">{{ $label }}</p>
                    <p class="text-lg font-semibold text-gray-800 mt-1">{{ $value }}</p>
                    @if ($hint)
                        <p class="text-xs text-gray-400 mt-1">{{ $hint }}</p>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Évolution du chiffre d'affaires --}}
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
            <h3 class="text-lg font-semibold text-gray-700 mb-1">Chiffre d'affaires et commandes</h3>
            <p class="text-sm text-gray-500 mb-4">Les colonnes donnent le chiffre d'affaires, la courbe le nombre de commandes.</p>
            <div id="revenueChart" style="width: 100%; height: 380px;"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            {{-- Répartition par catégorie --}}
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Chiffre d'affaires par catégorie</h3>
                @if (count($revenueByCategory) > 0)
                    <div id="categoryChart" style="width: 100%; height: 300px;"></div>
                @else
                    <p class="text-sm text-gray-400 py-12 text-center">Aucune vente sur la période.</p>
                @endif
            </div>

            {{-- Entonnoir des commandes --}}
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-700 mb-1">Où en sont les commandes</h3>
                <p class="text-sm text-gray-500 mb-4">Une accumulation en « En attente » signale un traitement à relancer.</p>
                <div id="funnelChart" style="width: 100%; height: 300px;"></div>
            </div>
        </div>

        {{-- Ce sur quoi agir --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 bg-amber-50">
                    <h3 class="font-semibold text-amber-900">Stock au plus bas</h3>
                    <p class="text-xs text-amber-700 mt-1">Articles en ligne à réapprovisionner</p>
                </div>
                <ul class="divide-y divide-gray-100">
                    @forelse ($lowStock as $product)
                        <li class="px-5 py-3 flex justify-between items-center">
                            <a href="{{ route('products.edit', $product['id']) }}"
                               class="text-sm text-gray-700 hover:text-indigo-600 text-decoration-none truncate">
                                {{ $product['name'] }}
                            </a>
                            <span class="text-xs px-2 py-1 rounded-full {{ $product['stock'] === 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                                {{ $product['stock'] === 0 ? 'épuisé' : $product['stock'].' restant'.($product['stock'] > 1 ? 's' : '') }}
                            </span>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-sm text-gray-400 text-center">Aucun article en tension.</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 bg-indigo-50">
                    <h3 class="font-semibold text-indigo-900">Articles qui stagnent</h3>
                    <p class="text-xs text-indigo-700 mt-1">En stock, en ligne, mais sans vente</p>
                </div>
                <ul class="divide-y divide-gray-100">
                    @forelse ($stagnantProducts as $product)
                        <li class="px-5 py-3 flex justify-between items-center">
                            <a href="{{ route('products.edit', $product['id']) }}"
                               class="text-sm text-gray-700 hover:text-indigo-600 text-decoration-none truncate">
                                {{ $product['name'] }}
                            </a>
                            <span class="text-xs text-gray-500 whitespace-nowrap ml-2">
                                {{ $product['days_since_sale'] === null ? 'jamais vendu' : 'il y a '.$product['days_since_sale'].' j' }}
                            </span>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-sm text-gray-400 text-center">Tout le catalogue tourne.</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 bg-red-50">
                    <h3 class="font-semibold text-red-900">Articles mal notés</h3>
                    <p class="text-xs text-red-700 mt-1">Moyenne inférieure à 3 sur 5</p>
                </div>
                <ul class="divide-y divide-gray-100">
                    @forelse ($poorlyRated as $product)
                        <li class="px-5 py-3 flex justify-between items-center">
                            <a href="{{ route('products.edit', $product['id']) }}"
                               class="text-sm text-gray-700 hover:text-indigo-600 text-decoration-none truncate">
                                {{ $product['name'] }}
                            </a>
                            <span class="text-xs text-gray-500 whitespace-nowrap ml-2">
                                {{ number_format($product['rating'], 1, ',', ' ') }} / 5
                                ({{ $product['reviews'] }})
                            </span>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-sm text-gray-400 text-center">Aucun avis négatif.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Meilleures ventes et dernières commandes --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Meilleures ventes</h3>
                @if (count($topProducts) > 0)
                    <div id="topProductsChart" style="width: 100%; height: 320px;"></div>
                @else
                    <p class="text-sm text-gray-400 py-12 text-center">Aucune vente sur la période.</p>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-700">Dernières commandes</h3>
                </div>
                <ul class="divide-y divide-gray-100">
                    @forelse ($recentOrders as $order)
                        <li class="px-5 py-3 flex justify-between items-center">
                            <div class="min-w-0">
                                <a href="{{ route('orders.show', $order->id) }}"
                                   class="text-sm text-gray-700 hover:text-indigo-600 text-decoration-none">
                                    #{{ $order->id }} — {{ $order->user->fullname ?? 'Client supprimé' }}
                                </a>
                                <p class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="text-right ml-3">
                                <p class="text-sm font-medium text-gray-800">{{ $money($order->total_price) }}</p>
                                <p class="text-xs text-gray-500">{{ $order->status->label() }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-sm text-gray-400 text-center">Aucune commande.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const dailyRevenue = @json($dailyRevenue);
            const revenueByCategory = @json($revenueByCategory);
            const orderFunnel = @json($orderFunnel);
            const topProducts = @json($topProducts);

            // Palette des statuts : les couleurs viennent de l'enum OrderStatus.
            const statusColours = {
                yellow: 0xf59e0b, gray: 0x9ca3af, green: 0x10b981,
                blue: 0x3b82f6, teal: 0x14b8a6, red: 0xef4444,
            };

            am5.ready(function () {
                buildRevenueChart();
                buildCategoryChart();
                buildFunnelChart();
                buildTopProductsChart();
            });

            loadToday();
            document.getElementById('refreshToday')?.addEventListener('click', loadToday);
            // Le chiffre du jour bouge pendant qu'on regarde la page.
            setInterval(loadToday, 60000);

            function loadToday() {
                fetch(@json(route('admin.dashboard.realtime-stats')), {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                })
                    .then((response) => response.ok ? response.json() : Promise.reject(response.status))
                    .then((stats) => {
                        const format = (n) => new Intl.NumberFormat('fr-FR').format(n ?? 0);

                        document.getElementById('todayOrders').textContent = format(stats.today_orders);
                        document.getElementById('todayRevenue').textContent = format(stats.today_revenue) + ' F';
                        document.getElementById('todayUsers').textContent = format(stats.today_users);
                        document.getElementById('onlineUsers').textContent = format(stats.online_users);
                    })
                    .catch(() => {
                        // Un bandeau indisponible ne doit pas gêner la lecture du reste.
                    });
            }

            function rootFor(id) {
                const root = am5.Root.new(id);
                root.setThemes([am5themes_Animated.new(root)]);
                root._logo?.dispose();
                return root;
            }

            /**
             * Chiffre d'affaires en colonnes, commandes en courbe sur un second
             * axe : les deux échelles n'ont rien à voir.
             */
            function buildRevenueChart() {
                const root = rootFor('revenueChart');

                const chart = root.container.children.push(am5xy.XYChart.new(root, {
                    panX: false, panY: false, wheelX: 'none', wheelY: 'none',
                    layout: root.verticalLayout,
                }));

                const xAxis = chart.xAxes.push(am5xy.DateAxis.new(root, {
                    baseInterval: { timeUnit: 'day', count: 1 },
                    renderer: am5xy.AxisRendererX.new(root, { minGridDistance: 50 }),
                    tooltip: am5.Tooltip.new(root, {}),
                }));

                const revenueAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
                    renderer: am5xy.AxisRendererY.new(root, {}),
                    min: 0,
                }));

                const orderAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
                    renderer: am5xy.AxisRendererY.new(root, { opposite: true }),
                    min: 0,
                    syncWithAxis: revenueAxis,
                }));

                const revenue = chart.series.push(am5xy.ColumnSeries.new(root, {
                    name: "Chiffre d'affaires",
                    xAxis, yAxis: revenueAxis,
                    valueYField: 'revenue', valueXField: 'timestamp',
                    fill: am5.color(0x4f46e5), stroke: am5.color(0x4f46e5),
                    tooltip: am5.Tooltip.new(root, { labelText: "{valueY.formatNumber('#,###')} F" }),
                }));
                revenue.columns.template.setAll({ cornerRadiusTL: 3, cornerRadiusTR: 3, width: am5.percent(60) });

                const orders = chart.series.push(am5xy.LineSeries.new(root, {
                    name: 'Commandes',
                    xAxis, yAxis: orderAxis,
                    valueYField: 'orders', valueXField: 'timestamp',
                    stroke: am5.color(0x10b981),
                    tooltip: am5.Tooltip.new(root, { labelText: '{valueY} commande(s)' }),
                }));
                orders.strokes.template.setAll({ strokeWidth: 2 });

                revenue.data.setAll(dailyRevenue);
                orders.data.setAll(dailyRevenue);

                const legend = chart.children.push(am5.Legend.new(root, { centerX: am5.p50, x: am5.p50 }));
                legend.data.setAll(chart.series.values);

                chart.set('cursor', am5xy.XYCursor.new(root, { behavior: 'none', xAxis }));
            }

            function buildCategoryChart() {
                if (!document.getElementById('categoryChart')) return;

                const root = rootFor('categoryChart');

                const chart = root.container.children.push(am5percent.PieChart.new(root, {
                    layout: root.verticalLayout,
                    innerRadius: am5.percent(55),
                }));

                const series = chart.series.push(am5percent.PieSeries.new(root, {
                    valueField: 'revenue',
                    categoryField: 'category',
                    alignLabels: false,
                }));

                series.labels.template.setAll({ text: '{category}\n{share} %', textType: 'circular', radius: 12 });
                series.slices.template.set('tooltipText', "{category} : {value.formatNumber('#,###')} F ({share} %)");
                series.data.setAll(revenueByCategory);
            }

            function buildFunnelChart() {
                const root = rootFor('funnelChart');

                const chart = root.container.children.push(am5xy.XYChart.new(root, {
                    panX: false, panY: false, wheelX: 'none', wheelY: 'none',
                }));

                const yAxis = chart.yAxes.push(am5xy.CategoryAxis.new(root, {
                    categoryField: 'label',
                    renderer: am5xy.AxisRendererY.new(root, { minGridDistance: 20 }),
                }));

                const xAxis = chart.xAxes.push(am5xy.ValueAxis.new(root, {
                    renderer: am5xy.AxisRendererX.new(root, {}),
                    min: 0,
                }));

                const series = chart.series.push(am5xy.ColumnSeries.new(root, {
                    xAxis, yAxis,
                    valueXField: 'count', categoryYField: 'label',
                    tooltip: am5.Tooltip.new(root, { labelText: '{valueX} commande(s)' }),
                }));

                series.columns.template.setAll({ cornerRadiusBR: 4, cornerRadiusTR: 4, height: am5.percent(65) });
                // Chaque statut garde la couleur que lui donne le domaine.
                series.columns.template.adapters.add('fill', (fill, target) =>
                    am5.color(statusColours[target.dataItem?.dataContext?.color] ?? 0x6b7280));

                yAxis.data.setAll(orderFunnel);
                series.data.setAll(orderFunnel);
            }

            function buildTopProductsChart() {
                if (!document.getElementById('topProductsChart')) return;

                const root = rootFor('topProductsChart');

                const chart = root.container.children.push(am5xy.XYChart.new(root, {
                    panX: false, panY: false, wheelX: 'none', wheelY: 'none',
                }));

                // Le plus vendu en haut.
                const data = [...topProducts].reverse();

                const yAxis = chart.yAxes.push(am5xy.CategoryAxis.new(root, {
                    categoryField: 'name',
                    renderer: am5xy.AxisRendererY.new(root, { minGridDistance: 15 }),
                }));
                yAxis.get('renderer').labels.template.setAll({ maxWidth: 140, oversizedBehavior: 'truncate' });

                const xAxis = chart.xAxes.push(am5xy.ValueAxis.new(root, {
                    renderer: am5xy.AxisRendererX.new(root, {}),
                    min: 0,
                }));

                const series = chart.series.push(am5xy.ColumnSeries.new(root, {
                    xAxis, yAxis,
                    valueXField: 'revenue', categoryYField: 'name',
                    fill: am5.color(0x4f46e5),
                    tooltip: am5.Tooltip.new(root, {
                        labelText: "{valueX.formatNumber('#,###')} F — {quantity} vendu(s)",
                    }),
                }));

                series.columns.template.setAll({ cornerRadiusBR: 4, cornerRadiusTR: 4, height: am5.percent(70) });

                yAxis.data.setAll(data);
                series.data.setAll(data);
            }
        })();
    </script>
@endsection
