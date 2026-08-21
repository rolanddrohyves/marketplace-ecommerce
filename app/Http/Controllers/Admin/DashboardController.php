<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ============================================
        // STATISTIQUES GÉNÉRALES
        // ============================================

        // Utilisateurs
        $totalUsers = User::count();
        $totalVendors = User::role('vendor')->count();
        $totalCustomers = User::role('customer')->count();
        $totalAdmins = User::role('super-admin')->count();

        // Vendeurs
        $pendingVendors = Vendor::where('is_verified', false)->count();
        $activeVendors = Vendor::where('is_active', true)->where('is_verified', true)->count();
        $inactiveVendors = Vendor::where('is_active', false)->count();
        $totalVendorsAccounts = Vendor::count();

        // Produits
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $inactiveProducts = Product::where('is_active', false)->count();
        $productsInStock = Product::where('stock', '>', 0)->count();
        $productsOutOfStock = Product::where('stock', '<=', 0)->count();

        // Catégories
        $totalCategories = Category::count();
        $activeCategories = Category::where('is_active', true)->count();

        // Commandes
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $completedOrders = Order::where('status', 'delivered')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        // ============================================
        // STATISTIQUES FINANCIÈRES
        // ============================================

        // Chiffre d'affaires total
        $totalRevenue = Order::where('status', 'delivered')->sum('total');

        // Chiffre d'affaires du mois
        $monthlyRevenue = Order::where('status', 'delivered')
            ->whereMonth('ordered_at', Carbon::now()->month)
            ->whereYear('ordered_at', Carbon::now()->year)
            ->sum('total');

        // Chiffre d'affaires du jour
        $dailyRevenue = Order::where('status', 'delivered')
            ->whereDate('ordered_at', Carbon::today())
            ->sum('total');

        // Panier moyen
        $averageCart = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // ============================================
        // COMMANDES RÉCENTES
        // ============================================

        $recentOrders = Order::with(['vendor', 'customer'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // ============================================
        // VENDEURS RÉCENTS
        // ============================================

        $recentVendors = Vendor::with(['users'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // ============================================
        // PRODUITS LES PLUS VENDUS
        // ============================================

        $bestSellers = Product::with(['vendor', 'category'])
            ->orderBy('sales_count', 'desc')
            ->take(5)
            ->get();

        // ============================================
        // STATISTIQUES PAR JOUR (graphique)
        // ============================================

        $chartData = $this->getChartData();

        // ============================================
        // STATISTIQUES PAR VENDEUR (graphique)
        // ============================================

        $vendorChartData = $this->getVendorChartData();

        // ============================================
        // ACTIVITÉ RÉCENTE
        // ============================================

        $recentActivity = $this->getRecentActivity();

        // ============================================
        // RENVOI DE LA VUE
        // ============================================

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalVendors',
            'totalCustomers',
            'totalAdmins',
            'pendingVendors',
            'activeVendors',
            'inactiveVendors',
            'totalVendorsAccounts',
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'productsInStock',
            'productsOutOfStock',
            'totalCategories',
            'activeCategories',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'cancelledOrders',
            'totalRevenue',
            'monthlyRevenue',
            'dailyRevenue',
            'averageCart',
            'recentOrders',
            'recentVendors',
            'bestSellers',
            'chartData',
            'vendorChartData',
            'recentActivity'
        ));
    }

    /**
     * Récupérer les données pour le graphique des ventes
     */
    private function getChartData()
    {
        $data = [
            'labels' => [],
            'values' => []
        ];

        // Derniers 7 jours
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dayRevenue = Order::where('status', 'delivered')
                ->whereDate('ordered_at', $date)
                ->sum('total');

            $data['labels'][] = $date->format('D');
            $data['values'][] = $dayRevenue ?: 0;
        }

        return $data;
    }

    /**
     * Récupérer les données pour le graphique des vendeurs
     */
    private function getVendorChartData()
    {
        $data = [
            'labels' => [],
            'values' => []
        ];

        // Top 5 vendeurs par chiffre d'affaires
        $topVendors = Vendor::withCount(['orders' => function ($query) {
            $query->where('status', 'delivered');
        }])
            ->withSum(['orders' => function ($query) {
                $query->where('status', 'delivered');
            }], 'total')
            ->orderBy('orders_sum_total', 'desc')
            ->take(5)
            ->get();

        foreach ($topVendors as $vendor) {
            $data['labels'][] = $vendor->name;
            $data['values'][] = $vendor->orders_sum_total ?: 0;
        }

        return $data;
    }

    /**
     * Récupérer l'activité récente
     */
    private function getRecentActivity()
    {
        $activities = [];

        // Nouvelles commandes
        $newOrders = Order::orderBy('created_at', 'desc')->take(5)->get();
        foreach ($newOrders as $order) {
            $activities[] = [
                'type' => 'order',
                'message' => "Nouvelle commande #{$order->order_number} - " . ($order->vendor->name ?? 'Vendeur'),
                'time' => $order->created_at->diffForHumans(),
                'icon' => 'fas fa-shopping-cart',
                'color' => 'blue'
            ];
        }

        // Nouveaux vendeurs
        $newVendors = Vendor::orderBy('created_at', 'desc')->take(3)->get();
        foreach ($newVendors as $vendor) {
            $activities[] = [
                'type' => 'vendor',
                'message' => "Nouveau vendeur : {$vendor->name}",
                'time' => $vendor->created_at->diffForHumans(),
                'icon' => 'fas fa-store',
                'color' => 'green'
            ];
        }

        // Nouveaux produits
        $newProducts = Product::orderBy('created_at', 'desc')->take(3)->get();
        foreach ($newProducts as $product) {
            $activities[] = [
                'type' => 'product',
                'message' => "Nouveau produit : {$product->name} - " . ($product->vendor->name ?? 'Vendeur'),
                'time' => $product->created_at->diffForHumans(),
                'icon' => 'fas fa-box',
                'color' => 'purple'
            ];
        }

        // Nouveaux utilisateurs
        $newUsers = User::orderBy('created_at', 'desc')->take(3)->get();
        foreach ($newUsers as $user) {
            $activities[] = [
                'type' => 'user',
                'message' => "Nouvel utilisateur : {$user->name}",
                'time' => $user->created_at->diffForHumans(),
                'icon' => 'fas fa-user',
                'color' => 'indigo'
            ];
        }

        // Trier par date
        usort($activities, function ($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        return array_slice($activities, 0, 10);
    }
}
