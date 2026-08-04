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
use App\Services\CommerceMetrics;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    /**
     * Fenêtres proposées par le sélecteur de période.
     */
    private const PERIODS = [7 => '7 jours', 30 => '30 jours', 90 => '90 jours', 365 => '12 mois'];

    public function dashboard(Request $request)
    {
        $days = (int) $request->query('days', 30);
        $days = array_key_exists($days, self::PERIODS) ? $days : 30;

        $metrics = CommerceMetrics::lastDays($days);

        return view('admin.dashboard', [
            'days' => $days,
            'periods' => self::PERIODS,
            'summary' => $metrics->summary(),
            'dailyRevenue' => $metrics->dailyRevenue(),
            'topProducts' => $metrics->topProducts(),
            'revenueByCategory' => $metrics->revenueByCategory(),
            'orderFunnel' => $metrics->orderFunnel(),
            'lowStock' => $metrics->lowStock(),
            'stagnantProducts' => $metrics->stagnantProducts(),
            'poorlyRated' => $metrics->poorlyRatedProducts(),
            'recentOrders' => Order::with('user')->latest()->take(8)->get(),
        ]);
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
