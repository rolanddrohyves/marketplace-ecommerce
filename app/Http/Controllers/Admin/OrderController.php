<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['vendor', 'customer'])->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['vendor', 'customer', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,preparing,ready,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Statut de la commande mis à jour.');
    }

    public function export(Request $request)
    {
        $format = $request->query('format', 'csv');

        $orders = Order::with(['vendor', 'customer'])->get()->map(function ($order) {
            return [
                'order_number' => $order->order_number,
                'customer' => $order->customer?->full_name ?? $order->customer_name ?? 'Client inconnu',
                'vendor' => $order->vendor?->name ?? 'N/A',
                'total' => $order->total,
                'status' => $order->status,
                'payment_status' => $order->payment_status ?? 'N/A',
                'created_at' => $order->created_at?->format('d/m/Y H:i'),
            ];
        });

        return $this->exportData($orders, [
            'order_number' => 'Commande',
            'customer' => 'Client',
            'vendor' => 'Vendeur',
            'total' => 'Total',
            'status' => 'Statut',
            'payment_status' => 'Paiement',
            'created_at' => 'Date',
        ], 'commandes', $format);
    }
}
