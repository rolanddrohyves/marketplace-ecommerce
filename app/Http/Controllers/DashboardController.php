<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isVendor()) {
            return redirect()->route('vendor.dashboard');
        }

        if ($user->isVisitor()) {
            return redirect()->route('home');
        }

        $orders = Order::where('user_id', $user->id)
            ->with(['vendor', 'items'])
            ->latest('ordered_at')
            ->take(5)
            ->get();

        $orderCount = Order::where('user_id', $user->id)->count();
        $totalSpent = Order::where('user_id', $user->id)
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->sum('total');

        return view('customer.dashboard', compact('orders', 'orderCount', 'totalSpent'));
    }
}
