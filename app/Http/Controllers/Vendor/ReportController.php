<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $vendorId = Auth::user()->vendor_id;
        $currentMonth = Carbon::now()->startOfMonth();
        $nextMonth = Carbon::now()->addMonth()->startOfMonth();
        $previousMonth = Carbon::now()->subMonth()->startOfMonth();

        $currentOrders = Order::where('vendor_id', $vendorId)
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->whereBetween('ordered_at', [$currentMonth, $nextMonth]);
        $previousOrders = Order::where('vendor_id', $vendorId)
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->whereBetween('ordered_at', [$previousMonth, $currentMonth]);

        $currentRevenue = (clone $currentOrders)->sum('total');
        $previousRevenue = (clone $previousOrders)->sum('total');
        $currentOrderCount = (clone $currentOrders)->count();
        $previousOrderCount = (clone $previousOrders)->count();
        $currentCustomerCount = Customer::where('vendor_id', $vendorId)
            ->whereBetween('created_at', [$currentMonth, $nextMonth])
            ->count();
        $previousCustomerCount = Customer::where('vendor_id', $vendorId)
            ->whereBetween('created_at', [$previousMonth, $currentMonth])
            ->count();

        return view('vendor.reports.index', compact(
            'currentRevenue',
            'previousRevenue',
            'currentOrderCount',
            'previousOrderCount',
            'currentCustomerCount',
            'previousCustomerCount'
        ));
    }

    public function sales(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;
        $dateFrom = $request->date('date_from') ?? now()->startOfMonth();
        $dateTo = $request->date('date_to') ?? now()->endOfMonth();

        $sales = Order::where('vendor_id', $vendorId)
            ->whereBetween('ordered_at', [$dateFrom->startOfDay(), $dateTo->endOfDay()])
            ->with(['customer', 'items'])
            ->latest('ordered_at')
            ->paginate(25)
            ->appends($request->query());

        return view('vendor.reports.sales', compact('sales', 'dateFrom', 'dateTo'));
    }

    public function exportSales(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;
        $dateFrom = $request->date('date_from') ?? now()->startOfMonth();
        $dateTo = $request->date('date_to') ?? now()->endOfMonth();
        $format = strtolower($request->query('format', 'csv'));

        $sales = Order::where('vendor_id', $vendorId)
            ->whereBetween('ordered_at', [$dateFrom->startOfDay(), $dateTo->endOfDay()])
            ->with(['customer'])
            ->latest('ordered_at')
            ->get()
            ->map(fn ($sale) => [
                'order_number' => $sale->order_number,
                'customer' => $sale->customer?->full_name ?? $sale->customer_name ?? 'Client inconnu',
                'date' => $sale->ordered_at?->format('d/m/Y H:i') ?? $sale->created_at?->format('d/m/Y H:i'),
                'status' => $sale->status,
                'payment_method' => $sale->payment_method ?? 'N/A',
                'total' => $sale->total,
            ]);

        return $this->exportData($sales, [
            'order_number' => 'Commande',
            'customer' => 'Client',
            'date' => 'Date',
            'status' => 'Statut',
            'payment_method' => 'Paiement',
            'total' => 'Total',
        ], 'rapport-ventes-' . $dateFrom->format('Y-m-d') . '-au-' . $dateTo->format('Y-m-d'), $format);
    }

    public function products(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;
        $dateFrom = $request->date('date_from') ?? now()->startOfMonth();
        $dateTo = $request->date('date_to') ?? now()->endOfMonth();

        $products = Product::where('vendor_id', $vendorId)
            ->with('category')
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%' . $request->search . '%'))
            ->whereBetween('created_at', [$dateFrom->startOfDay(), $dateTo->endOfDay()])
            ->latest('created_at')
            ->paginate(20)
            ->appends($request->query());

        return view('vendor.reports.products', compact('products', 'dateFrom', 'dateTo'));
    }

    public function exportProducts(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;
        $dateFrom = $request->date('date_from') ?? now()->startOfMonth();
        $dateTo = $request->date('date_to') ?? now()->endOfMonth();
        $format = strtolower($request->query('format', 'csv'));

        $products = Product::where('vendor_id', $vendorId)
            ->with('category')
            ->whereBetween('created_at', [$dateFrom->startOfDay(), $dateTo->endOfDay()])
            ->latest('created_at')
            ->get()
            ->map(fn ($product) => [
                'name' => $product->name,
                'sku' => $product->sku ?? 'N/A',
                'category' => $product->category?->name ?? 'N/A',
                'price' => $product->price,
                'stock' => $product->stock,
                'status' => $product->is_active ? 'Actif' : 'Inactif',
            ]);

        return $this->exportData($products, [
            'name' => 'Produit',
            'sku' => 'SKU',
            'category' => 'Catégorie',
            'price' => 'Prix',
            'stock' => 'Stock',
            'status' => 'Statut',
        ], 'rapport-produits-' . $dateFrom->format('Y-m-d') . '-au-' . $dateTo->format('Y-m-d'), $format);
    }
}
