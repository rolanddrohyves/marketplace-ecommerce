<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OrderController extends Controller
{
    /**
     * Display a listing of the orders.
     */
    public function index(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;

        $query = Order::where('vendor_id', $vendorId)
            ->with(['customer', 'user', 'items']);

        // Filtre par statut
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filtre par date
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('ordered_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('ordered_at', '<=', $request->date_to);
        }

        // Recherche par numéro de commande
        if ($request->has('search') && $request->search != '') {
            $query->where('order_number', 'LIKE', '%' . $request->search . '%');
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistiques rapides
        $stats = [
            'total' => Order::where('vendor_id', $vendorId)->count(),
            'pending' => Order::where('vendor_id', $vendorId)->where('status', 'pending')->count(),
            'processing' => Order::where('vendor_id', $vendorId)->where('status', 'processing')->count(),
            'preparing' => Order::where('vendor_id', $vendorId)->where('status', 'preparing')->count(),
            'ready' => Order::where('vendor_id', $vendorId)->where('status', 'ready')->count(),
            'shipped' => Order::where('vendor_id', $vendorId)->where('status', 'shipped')->count(),
            'delivered' => Order::where('vendor_id', $vendorId)->where('status', 'delivered')->count(),
            'cancelled' => Order::where('vendor_id', $vendorId)->where('status', 'cancelled')->count(),
        ];

        return view('vendor.orders.index', compact('orders', 'stats'));
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $this->authorizeVendor($order);

        $order->load(['vendor', 'customer', 'user', 'items.product']);

        return view('vendor.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified order.
     */
    public function edit(Order $order)
    {
        $this->authorizeVendor($order);

        $statuses = [
            'pending' => 'En attente',
            'processing' => 'En traitement',
            'preparing' => 'En préparation',
            'ready' => 'Prête',
            'shipped' => 'Expédiée',
            'delivered' => 'Livrée',
            'cancelled' => 'Annulée',
        ];

        return view('vendor.orders.edit', compact('order', 'statuses'));
    }

    /**
     * Update the specified order in storage.
     */
    public function update(Request $request, Order $order)
    {
        $this->authorizeVendor($order);

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,preparing,ready,shipped,delivered,cancelled',
            'tracking_number' => 'nullable|string|max:100',
            'delivery_notes' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Gérer les dates selon le statut
        if ($validated['status'] == 'shipped' && $order->status != 'shipped') {
            $order->shipped_at = now();
        }

        if ($validated['status'] == 'delivered' && $order->status != 'delivered') {
            $order->delivered_at = now();
        }

        if ($validated['status'] == 'cancelled' && $order->status != 'cancelled') {
            $order->cancelled_at = now();
        }

        $order->update($validated);

        return redirect()
            ->route('vendor.orders.show', $order)
            ->with('success', 'Commande mise à jour avec succès.');
    }

    /**
     * Update only the status of the order.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $this->authorizeVendor($order);

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,preparing,ready,shipped,delivered,cancelled',
        ]);

        // Gérer les dates selon le statut
        if ($validated['status'] == 'shipped' && $order->status != 'shipped') {
            $order->shipped_at = now();
        }

        if ($validated['status'] == 'delivered' && $order->status != 'delivered') {
            $order->delivered_at = now();
        }

        if ($validated['status'] == 'cancelled' && $order->status != 'cancelled') {
            $order->cancelled_at = now();
        }

        $order->update(['status' => $validated['status']]);

        return redirect()
            ->back()
            ->with('success', 'Statut de la commande mis à jour.');
    }

    /**
     * Generate invoice for the order.
     */
    public function invoice(Order $order)
    {
        $this->authorizeVendor($order);

        $order->load(['vendor', 'customer', 'items.product']);

        return view('vendor.orders.invoice', compact('order'));
    }

    public function export(Request $request)
    {
        $format = $request->query('format', 'csv');
        $vendorId = Auth::user()->vendor_id;

        $orders = Order::where('vendor_id', $vendorId)
            ->with(['customer'])
            ->get()
            ->map(function ($order) {
                return [
                    'order_number' => $order->order_number,
                    'customer' => $order->customer?->full_name ?? $order->customer_name ?? 'Client inconnu',
                    'total' => $order->total,
                    'status' => $order->status,
                    'payment' => $order->payment_method ?? 'N/A',
                    'date' => $order->ordered_at?->format('d/m/Y H:i') ?? $order->created_at?->format('d/m/Y H:i'),
                ];
            });

        return $this->exportData($orders, [
            'order_number' => 'Commande',
            'customer' => 'Client',
            'total' => 'Total',
            'status' => 'Statut',
            'payment' => 'Paiement',
            'date' => 'Date',
        ], 'commandes-vendeur', $format);
    }

    /**
     * Print the order.
     */
    public function print(Order $order)
    {
        $this->authorizeVendor($order);

        $order->load(['customer', 'items.product']);

        return view('vendor.orders.print', compact('order'));
    }

    /**
     * Authorize that the order belongs to the current vendor.
     */
    private function authorizeVendor(Order $order)
    {
        if ($order->vendor_id !== Auth::user()->vendor_id) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à cette commande.');
        }
    }
}
