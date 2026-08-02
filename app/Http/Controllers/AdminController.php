<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\Category;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Compter les éléments de chaque table pour ce mois
        $totalProducts = Product::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $totalUsers = User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $totalCategories = Category::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $totalReviews = Review::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Récupérer les 10 derniers produits
        $products = Product::latest()->limit(10)->get();

        // Somme des prix des commandes pour ce mois
        $totalRevenue = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');

        // Gains mensuels pour l'année en cours
        $monthlyEarnings = [];
        for ($month = 1; $month <= 12; $month++) {
            $earnings = Order::whereMonth('created_at', $month)
                ->whereYear('created_at', now()->year)
                ->sum('total_price');

            $monthlyEarnings[] = $earnings ?: 0;
        }

        // Nombre total de commandes pour ce mois
        $totalDeals = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Récupérer les 5 dernières commandes triées par date de création
        $recentOrders = Order::orderBy('created_at', 'desc')->take(5)->get();

        // ========== DONNÉES POUR AMCHARTS ==========

        // Données d'inscriptions par mois pour l'année courante.
        // Le regroupement est fait en PHP : MONTH() / DAY() n'existent pas sur
        // tous les moteurs (SQLite notamment).
        $inscriptionsParMois = $this->countByPeriod(
            User::whereYear('created_at', now()->year)->pluck('created_at'),
            'n'
        );

        // Données de commandes par mois pour l'année courante
        $commandesParMois = $this->countByPeriod(
            Order::whereYear('created_at', now()->year)->pluck('created_at'),
            'n'
        );

        // Préparer les données pour amCharts (format JavaScript)
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = [
                'date' => Carbon::create(now()->year, $i, 1)->timestamp * 1000,
                'inscriptions' => $inscriptionsParMois[$i] ?? 0,
                'commandes' => $commandesParMois[$i] ?? 0,
                'revenue' => $monthlyEarnings[$i - 1]
            ];
        }


        return view('admin.dashboard', compact(
            'totalProducts',
            'totalUsers',
            'totalCategories',
            'products',
            'totalRevenue',
            'totalDeals',
            'recentOrders',
            'totalReviews',
            'monthlyEarnings',
            'chartData'
        ));
    }

    /**
     * API pour récupérer les données journalières d'un mois spécifique
     */
    public function getDailyData($month)
    {
        // Validation du mois
        $month = (int) $month;
        if ($month < 1 || $month > 12) {
            return response()->json(['error' => 'Mois invalide'], 400);
        }

        $year = now()->year;

        // Données d'inscriptions par jour
        $inscriptionsParJour = $this->countByPeriod(
            User::whereYear('created_at', $year)->whereMonth('created_at', $month)->pluck('created_at'),
            'j'
        );

        // Données de commandes par jour
        $commandesParJour = $this->countByPeriod(
            Order::whereYear('created_at', $year)->whereMonth('created_at', $month)->pluck('created_at'),
            'j'
        );

        // Données de revenus par jour
        $revenueParJour = Order::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->get(['created_at', 'total_price'])
            ->groupBy(fn ($order) => (int) $order->created_at->format('j'))
            ->map(fn ($orders) => $orders->sum('total_price'));

        // Calculer le nombre de jours dans le mois
        $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;

        // Construire les données journalières
        $dailyData = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dailyData[] = [
                'date' => Carbon::create($year, $month, $d)->timestamp * 1000,
                'inscriptions' => $inscriptionsParJour[$d] ?? 0,
                'commandes' => $commandesParJour[$d] ?? 0,
                'revenue' => $revenueParJour[$d] ?? 0
            ];
        }

        return response()->json($dailyData);
    }

    /**
     * API pour récupérer les statistiques en temps réel
     */
    public function getRealTimeStats()
    {
        $today = now()->startOfDay();

        $stats = [
            'today_users' => User::whereDate('created_at', $today)->count(),
            'today_orders' => Order::whereDate('created_at', $today)->count(),
            'today_revenue' => Order::whereDate('created_at', $today)->sum('total_price'),
            'online_users' => $this->onlineUsers(),
        ];

        return response()->json($stats);
    }

    /**
     * Utilisateurs actifs sur les 5 dernières minutes.
     *
     * La table `users` ne porte pas de colonne `last_activity` : l'information
     * se trouve dans la table de sessions (driver `database`).
     */
    private function onlineUsers(): int
    {
        if (config('session.driver') !== 'database' || ! Schema::hasTable(config('session.table', 'sessions'))) {
            return 0;
        }

        return DB::table(config('session.table', 'sessions'))
            ->whereNotNull('user_id')
            ->where('last_activity', '>=', now()->subMinutes(5)->getTimestamp())
            ->distinct()
            ->count('user_id');
    }

    /**
     * Compte des enregistrements par mois ('n') ou par jour ('j'), calculé en
     * PHP pour rester compatible avec tous les moteurs de base de données.
     *
     * @param  \Illuminate\Support\Collection<int, \Illuminate\Support\Carbon>  $dates
     * @return \Illuminate\Support\Collection<int, int>
     */
    private function countByPeriod($dates, string $format)
    {
        return $dates
            ->filter()
            ->groupBy(fn ($date) => (int) Carbon::parse($date)->format($format))
            ->map(fn ($group) => $group->count());
    }
}
