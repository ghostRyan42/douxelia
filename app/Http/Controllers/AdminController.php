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

        // Données d'inscriptions par mois pour l'année courante
        $inscriptionsParMois = User::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        // Données de commandes par mois pour l'année courante
        $commandesParMois = Order::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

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
        $inscriptionsParJour = User::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->selectRaw('DAY(created_at) as day, COUNT(*) as count')
            ->groupBy('day')
            ->pluck('count', 'day');

        // Données de commandes par jour
        $commandesParJour = Order::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->selectRaw('DAY(created_at) as day, COUNT(*) as count')
            ->groupBy('day')
            ->pluck('count', 'day');

        // Données de revenus par jour
        $revenueParJour = Order::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->selectRaw('DAY(created_at) as day, SUM(total_price) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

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
            'online_users' => User::where('last_activity', '>=', now()->subMinutes(5))->count(),
        ];

        return response()->json($stats);
    }
}
