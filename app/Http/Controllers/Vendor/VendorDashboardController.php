<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class VendorDashboardController extends Controller
{
    public function index()
    {
        $vendorId = Auth::user()->vendor_id;
        $vendor = Auth::user()->vendor;

        // ============================================
        // STATISTIQUES GÉNÉRALES
        // ============================================

        // Nombre total de produits
        $totalProducts = Product::where('vendor_id', $vendorId)->count();

        // Nombre de produits en stock
        $productsInStock = Product::where('vendor_id', $vendorId)
            ->where('stock', '>', 0)
            ->count();

        // Nombre de produits en rupture
        $productsOutOfStock = Product::where('vendor_id', $vendorId)
            ->where('stock', '<=', 0)
            ->count();

        // Nombre total de commandes
        $totalOrders = Order::where('vendor_id', $vendorId)->count();

        // Commandes par statut
        $pendingOrders = Order::where('vendor_id', $vendorId)
            ->where('status', 'pending')
            ->count();

        $processingOrders = Order::where('vendor_id', $vendorId)
            ->where('status', 'processing')
            ->count();

        $completedOrders = Order::where('vendor_id', $vendorId)
            ->where('status', 'delivered')
            ->count();

        // Nombre total de clients
        $totalCustomers = Customer::where('vendor_id', $vendorId)->count();

        // ============================================
        // STATISTIQUES FINANCIÈRES
        // ============================================

        // Chiffre d'affaires total
        $totalRevenue = Order::where('vendor_id', $vendorId)
            ->where('status', 'delivered')
            ->sum('total');

        // Chiffre d'affaires du mois
        $monthlyRevenue = Order::where('vendor_id', $vendorId)
            ->where('status', 'delivered')
            ->whereMonth('ordered_at', Carbon::now()->month)
            ->whereYear('ordered_at', Carbon::now()->year)
            ->sum('total');

        // Chiffre d'affaires du jour
        $dailyRevenue = Order::where('vendor_id', $vendorId)
            ->where('status', 'delivered')
            ->whereDate('ordered_at', Carbon::today())
            ->sum('total');

        // Panier moyen
        $averageCart = $totalOrders > 0
            ? $totalRevenue / $totalOrders
            : 0;

        // ============================================
        // COMMANDES RÉCENTES
        // ============================================

        $recentOrders = Order::where('vendor_id', $vendorId)
            ->with(['customer', 'items'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // ============================================
        // PRODUITS LES PLUS VENDUS
        // ============================================

        $bestSellers = Product::where('vendor_id', $vendorId)
            ->orderBy('sales_count', 'desc')
            ->take(5)
            ->get();

        // ============================================
        // STATISTIQUES PAR JOUR (pour le graphique)
        // ============================================

        $chartData = $this->getChartData($vendorId);

        // ============================================
        // ACTIVITÉ RÉCENTE
        // ============================================

        $recentActivity = $this->getRecentActivity($vendorId);

        // ============================================
        // RENVOI DE LA VUE
        // ============================================

        return view('vendor.dashboard', compact(
            'vendor',
            'totalProducts',
            'productsInStock',
            'productsOutOfStock',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'totalCustomers',
            'totalRevenue',
            'monthlyRevenue',
            'dailyRevenue',
            'averageCart',
            'recentOrders',
            'bestSellers',
            'chartData',
            'recentActivity'
        ));
    }

    /**
     * Récupérer les données pour le graphique
     */
    private function getChartData($vendorId)
    {
        $data = [];

        // Derniers 7 jours
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dayRevenue = Order::where('vendor_id', $vendorId)
                ->where('status', 'delivered')
                ->whereDate('ordered_at', $date)
                ->sum('total');

            $data['labels'][] = $date->format('D');
            $data['values'][] = $dayRevenue;
        }

        return $data;
    }

    /**
     * Récupérer l'activité récente
     */
    private function getRecentActivity($vendorId)
    {
        $activities = [];

        // Nouvelles commandes
        $newOrders = Order::where('vendor_id', $vendorId)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        foreach ($newOrders as $order) {
            $activities[] = [
                'type' => 'order',
                'message' => "Nouvelle commande #{$order->order_number}",
                'time' => $order->created_at->diffForHumans(),
                'icon' => 'fas fa-shopping-cart',
                'color' => 'blue'
            ];
        }

        // Nouveaux clients
        $newCustomers = Customer::where('vendor_id', $vendorId)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        foreach ($newCustomers as $customer) {
            $activities[] = [
                'type' => 'customer',
                'message' => "Nouveau client : {$customer->first_name} {$customer->last_name}",
                'time' => $customer->created_at->diffForHumans(),
                'icon' => 'fas fa-user-plus',
                'color' => 'green'
            ];
        }

        // Produits en stock faible
        $lowStock = Product::where('vendor_id', $vendorId)
            ->where('stock', '>', 0)
            ->where('stock', '<=', 'min_stock')
            ->take(3)
            ->get();

        foreach ($lowStock as $product) {
            $activities[] = [
                'type' => 'stock',
                'message' => "Stock faible : {$product->name} ({$product->stock} restants)",
                'time' => $product->updated_at->diffForHumans(),
                'icon' => 'fas fa-exclamation-triangle',
                'color' => 'yellow'
            ];
        }

        // Trier par date (les plus récents en premier)
        usort($activities, function ($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        return array_slice($activities, 0, 8);
    }
}
