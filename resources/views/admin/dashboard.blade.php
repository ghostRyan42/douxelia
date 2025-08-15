@extends('layouts.admin')

@section('content')
    <!-- AmCharts Resources -->
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>

    <!-- Chart.js pour le graphique des gains -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="bg-gray-50 max-w-7xl mx-auto p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Bienvenue de nouveau, {{ Auth::user()->name ?? '' }}!
            </h1>
            <div class="mt-4 sm:mt-0">
                <button id="refreshStats"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                        </path>
                    </svg>
                    Actualiser
                </button>
            </div>
        </div>

        <p class="text-gray-600 mb-6">Voici ce qui se passe dans votre boutique aujourd'hui.</p>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8">

            <!-- Total Revenue -->
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Revenue</p>
                        <h3 class="text-xl sm:text-2xl font-bold mt-1" id="totalRevenue">{{ number_format($totalRevenue) }}
                            F CFA</h3>
                    </div>
                    <div class="text-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-gray-400 text-xs mt-2">Pour ce mois : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
            </div>

            <!-- Total Utilisateurs -->
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Utilisateurs</p>
                        <h3 class="text-xl sm:text-2xl font-bold mt-1" id="totalUsers">{{$totalUsers}}</h3>
                    </div>
                    <div class="text-indigo-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-gray-400 text-xs mt-2">Pour ce mois : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
            </div>

            <!-- Total Commande -->
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Commandes</p>
                        <h3 class="text-xl sm:text-2xl font-bold mt-1" id="totalDeals">{{ number_format($totalDeals) }}</h3>
                    </div>
                    <div class="text-green-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                </div>
                <p class="text-gray-400 text-xs mt-2">Pour ce mois : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
            </div>

            <!-- Total Categories -->
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Catégories</p>
                        <h3 class="text-xl sm:text-2xl font-bold mt-1">{{ number_format($totalCategories) }}</h3>
                    </div>
                    <div class="text-yellow-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                </div>
                <p class="text-gray-400 text-xs mt-2">Pour ce mois : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
            </div>

            <!-- Total Produits -->
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Produits</p>
                        <h3 class="text-xl sm:text-2xl font-bold mt-1">{{ number_format($totalProducts) }}</h3>
                    </div>
                    <div class="text-purple-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
                <p class="text-gray-400 text-xs mt-2">Pour ce mois : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
            </div>

            <!-- Total Avis -->
            <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Avis</p>
                        <h3 class="text-xl sm:text-2xl font-bold mt-1">{{ number_format($totalReviews) }}</h3>
                    </div>
                    <div class="text-red-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                </div>
                <p class="text-gray-400 text-xs mt-2">Pour ce mois : {{ now()->locale('fr')->isoFormat('MMMM YYYY') }}</p>
            </div>
        </div>

        <!-- Graphique des inscriptions, commandes et revenus -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 mb-8 hover:shadow-md transition-shadow">
            <div class="md:flex sm:grid sm:grid-cols-1 justify-between items-center mb-4">
                <h3 class="text-lg sm:text-sm font-semibold text-gray-700">Inscriptions et Commandes</h3>
                <div class="flex gap-2 space-x-2">
                    <select id="monthSelector"
                        class="text-sm border border-gray-300 rounded px-3 py-1 focus:outline-none focus:border-blue-500">
                        <option value="0">Toute l'année</option>
                        <option value="1">Janvier</option>
                        <option value="2">Février</option>
                        <option value="3">Mars</option>
                        <option value="4">Avril</option>
                        <option value="5">Mai</option>
                        <option value="6">Juin</option>
                        <option value="7">Juillet</option>
                        <option value="8">Août</option>
                        <option value="9">Septembre</option>
                        <option value="10">Octobre</option>
                        <option value="11">Novembre</option>
                        <option value="12">Décembre</option>
                    </select>
                    <button id="toggleChartType"
                        class="text-sm bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded transition-colors">
                        Vue journalière
                    </button>
                </div>
            </div>
            <div id="chartdiv" style="width: 100%; height: 500px;"></div>
            <div class="mt-4 text-xs text-gray-500 flex justify-center space-x-6">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                    <span>Inscriptions</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                    <span>Commandes</span>
                </div>
                {{-- <div class="flex items-center">
                    <div class="w-3 h-3 bg-orange-500 rounded-full mr-2"></div>
                    <span>Revenus (F CFA)</span>
                </div> --}}
            </div>
        </div>

        <!-- Earnings Chart avec Chart.js -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 mb-8 hover:shadow-md transition-shadow">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Évolution des Gains Mensuels</h3>
            <div class="h-64">
                <canvas id="monthlyEarningsChart"></canvas>
            </div>
        </div>

        <!-- Top Selling Products -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-700">Top produits</h3>
                <div class="text-sm">
                    <a href="{{ route('products.index') }}" class="btn btn-dark text-white hover:text-blue-700">Voir
                        tous</a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Produit</th>
                            <th scope="col"
                                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Catégorie</th>
                            <th scope="col"
                                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">
                                Description</th>
                            <th scope="col"
                                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock
                            </th>
                            <th scope="col"
                                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">
                                Code</th>
                            <th scope="col"
                                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell">
                                Date</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($products as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <div class="ml-0">
                                            <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                            <div class="text-sm text-gray-500">{{ number_format($product->price) }} F CFA</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $product->category->name }}</td>
                                <td class="px-4 py-3 hidden md:table-cell">
                                    <div
                                        class="text-sm text-gray-900 max-w-xs truncate hover:whitespace-normal hover:overflow-visible">
                                        {{ Str::limit($product->description, 100) }}
                                        @if(strlen($product->description) > 100)
                                            <button class="text-blue-500 hover:text-blue-700 text-xs ml-1 focus:outline-none"
                                                onclick="toggleDescription(this, '{{ addslashes($product->description) }}')">
                                                Voir plus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    @if($product->stock > 10)
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            En stock ({{ $product->stock }})
                                        </span>
                                    @elseif($product->stock > 0)
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Stock bas ({{ $product->stock }})
                                        </span>
                                    @else
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Rupture de stock
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-900 hidden sm:table-cell">{{ $product->code }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500 hidden lg:table-cell">
                                    <div class="flex flex-col">
                                        <span>{{ $product->created_at->format('d/m/Y') }}</span>
                                        <span class="text-xs">{{ $product->created_at->format('H:i') }}</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Variables globales
        let mainChart = null;
        let chartData = {!! json_encode($chartData) !!};
        let monthlyEarnings = {!! json_encode($monthlyEarnings) !!};
        let currentViewType = 'yearly'; // 'yearly' ou 'daily'

        // Fonction pour basculer la description
        function toggleDescription(button, fullDescription) {
            const container = button.parentElement;
            if (button.textContent === 'Voir moins') {
                container.querySelector('.full-description').remove();
                button.textContent = 'Voir plus';
            } else {
                const fullTextElement = document.createElement('div');
                fullTextElement.className = 'full-description mt-2 text-sm text-gray-800 bg-gray-50 p-3 rounded';
                fullTextElement.textContent = fullDescription;
                container.appendChild(fullTextElement);
                button.textContent = 'Voir moins';
            }
        }

        // Initialisation d'amCharts
        am5.ready(function () {
            createMainChart();
            createEarningsChart();
            setupEventListeners();
        });

        function createMainChart() {
            var root = am5.Root.new("chartdiv");
            root.setThemes([am5themes_Animated.new(root)]);

            var chart = root.container.children.push(am5xy.XYChart.new(root, {
                panX: true,
                panY: true,
                wheelX: "panX",
                wheelY: "zoomX",
                pinchZoomX: true,
                paddingLeft: 0
            }));

            var cursor = chart.set("cursor", am5xy.XYCursor.new(root, { behavior: "none" }));
            cursor.lineY.set("visible", false);

            var xAxis = chart.xAxes.push(am5xy.DateAxis.new(root, {
                maxDeviation: 0.5,
                baseInterval: { timeUnit: "day", count: 1 },
                renderer: am5xy.AxisRendererX.new(root, {
                    minGridDistance: 80,
                    minorGridEnabled: true
                }),
                tooltip: am5.Tooltip.new(root, {})
            }));

            var yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
                maxDeviation: 1,
                renderer: am5xy.AxisRendererY.new(root, {})
            }));

            // Série Inscriptions
            var seriesInscriptions = chart.series.push(am5xy.SmoothedXLineSeries.new(root, {
                name: "Inscriptions",
                xAxis: xAxis,
                yAxis: yAxis,
                valueYField: "inscriptions",
                valueXField: "date",
                sequencedInterpolation: true,
                tooltip: am5.Tooltip.new(root, {
                    labelText: "Inscriptions: {valueY}"
                })
            }));
            seriesInscriptions.set("stroke", am5.color("#3B82F6"));

            // Série Commandes
            var seriesCommandes = chart.series.push(am5xy.SmoothedXLineSeries.new(root, {
                name: "Commandes",
                xAxis: xAxis,
                yAxis: yAxis,
                valueYField: "commandes",
                valueXField: "date",
                sequencedInterpolation: true,
                tooltip: am5.Tooltip.new(root, {
                    labelText: "Commandes: {valueY}"
                })
            }));
            seriesCommandes.set("stroke", am5.color("#10B981"));

            // Série Revenus (axe Y secondaire)
            // var yAxisRevenue = chart.yAxes.push(am5xy.ValueAxis.new(root, {
            //     renderer: am5xy.AxisRendererY.new(root, {
            //         opposite: true
            //     })
            // }));

            // var seriesRevenue = chart.series.push(am5xy.SmoothedXLineSeries.new(root, {
            //     name: "Revenus",
            //     xAxis: xAxis,
            //     yAxis: yAxisRevenue,
            //     valueYField: "revenue",
            //     valueXField: "date",
            //     sequencedInterpolation: true,
            //     tooltip: am5.Tooltip.new(root, {
            //         labelText: "Revenus: {valueY} F CFA"
            //     })
            // }));
            // seriesRevenue.set("stroke", am5.color("#F59E0B"));

            // Charger les données
            seriesInscriptions.data.setAll(chartData);
            seriesCommandes.data.setAll(chartData);
            // seriesRevenue.data.setAll(chartData);

            // Animations
            seriesInscriptions.appear(1000);
            seriesCommandes.appear(1000);
            // seriesRevenue.appear(1000);
            chart.appear(1000, 100);

            // Stocker la référence
            mainChart = {
                root: root,
                chart: chart,
                seriesInscriptions: seriesInscriptions,
                seriesCommandes: seriesCommandes,
                // seriesRevenue: seriesRevenue
            };
        }

        function createEarningsChart() {
            const ctx = document.getElementById('monthlyEarningsChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
                    datasets: [{
                        label: 'Gains (F CFA)',
                        data: monthlyEarnings,
                        borderColor: '#8B5CF6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return new Intl.NumberFormat('fr-FR').format(value) + ' F';
                                }
                            }
                        }
                    }
                }
            });
        }

        function setupEventListeners() {
            // Sélecteur de mois
            document.getElementById('monthSelector').addEventListener('change', function () {
                const selectedMonth = parseInt(this.value);
                if (selectedMonth === 0) {
                    // Afficher les données annuelles
                    updateChart(chartData);
                    currentViewType = 'yearly';
                } else {
                    // Charger les données journalières
                    loadDailyData(selectedMonth);
                }
            });

            // Bouton bascule type de vue
            document.getElementById('toggleChartType').addEventListener('click', function () {
                const monthSelect = document.getElementById('monthSelector');
                if (currentViewType === 'yearly') {
                    monthSelect.value = new Date().getMonth() + 1;
                    loadDailyData(new Date().getMonth() + 1);
                } else {
                    monthSelect.value = 0;
                    updateChart(chartData);
                    currentViewType = 'yearly';
                    this.textContent = 'Vue journalière';
                }
            });

            // Bouton actualiser
            document.getElementById('refreshStats').addEventListener('click', function () {
                refreshRealTimeStats();
            });
        }

        function loadDailyData(month) {
            fetch(`/admin/dashboard/daily-data/${month}`)
                .then(response => response.json())
                .then(data => {
                    updateChart(data);
                    currentViewType = 'daily';
                    document.getElementById('toggleChartType').textContent = 'Vue annuelle';
                })
                .catch(error => {
                    console.error('Erreur lors du chargement des données journalières:', error);
                    alert('Erreur lors du chargement des données');
                });
        }

        function updateChart(data) {
            if (mainChart) {
                mainChart.seriesInscriptions.data.setAll(data);
                mainChart.seriesCommandes.data.setAll(data);
                // mainChart.seriesRevenue.data.setAll(data);
            }
        }

        function refreshRealTimeStats() {
            fetch('/admin/dashboard/realtime-stats')
                .then(response => response.json())
                .then(data => {
                    // Mettre à jour les statistiques en temps réel
                    console.log('Stats temps réel:', data);
                    // Ici tu peux mettre à jour les cards avec les nouvelles données
                })
                .catch(error => {
                    console.error('Erreur lors de l\'actualisation:', error);
                });
        }
    </script>
@endsection
