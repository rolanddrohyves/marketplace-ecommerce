<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;
        [$dateFrom, $dateTo] = $this->period($request);
        $salesQuery = Order::withoutGlobalScopes()->where('vendor_id', $vendorId)->whereBetween('ordered_at', [$dateFrom, $dateTo]);
        $expenseQuery = Expense::where('vendor_id', $vendorId)->whereBetween('expense_date', [$dateFrom->toDateString(), $dateTo->toDateString()]);
        $sales = (clone $salesQuery)->whereNotIn('status', ['cancelled', 'refunded'])->sum('total');
        $cost = DB::table('order_items')->join('orders', 'orders.id', '=', 'order_items.order_id')->join('products', 'products.id', '=', 'order_items.product_id')->where('orders.vendor_id', $vendorId)->whereBetween('orders.ordered_at', [$dateFrom, $dateTo])->whereNotIn('orders.status', ['cancelled', 'refunded'])->sum(DB::raw('order_items.quantity * COALESCE(products.cost_price, 0)'));
        $expenses = (clone $expenseQuery)->where('status', 'paid')->sum('amount');
        $ordersCount = (clone $salesQuery)->whereNotIn('status', ['cancelled', 'refunded'])->count();
        $recentExpenses = (clone $expenseQuery)->with('category')->latest('expense_date')->latest()->take(8)->get();
        $salesByDay = (clone $salesQuery)->whereNotIn('status', ['cancelled', 'refunded'])->selectRaw('DATE(ordered_at) as day, SUM(total) as total')->groupBy('day')->orderBy('day')->get();

        return view('vendor.finance.index', compact('dateFrom', 'dateTo', 'sales', 'cost', 'expenses', 'ordersCount', 'recentExpenses', 'salesByDay'));
    }

    public function expenses(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;
        $categories = $this->categories($vendorId);
        $expenses = Expense::where('vendor_id', $vendorId)->with('category')->when($request->filled('category_id'), fn ($query) => $query->where('expense_category_id', $request->integer('category_id')))->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))->latest('expense_date')->paginate(20)->withQueryString();
        return view('vendor.finance.expenses', compact('expenses', 'categories'));
    }

    public function storeExpense(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;
        $validated = $request->validate(['title' => ['required', 'string', 'max:255'], 'amount' => ['required', 'numeric', 'min:0.01'], 'expense_date' => ['required', 'date'], 'expense_category_id' => ['nullable', 'exists:expense_categories,id'], 'payment_method' => ['nullable', 'string', 'max:50'], 'description' => ['nullable', 'string', 'max:2000'], 'status' => ['required', 'in:paid,pending,cancelled']]);
        if (!empty($validated['expense_category_id']) && !ExpenseCategory::where('id', $validated['expense_category_id'])->where(function ($query) use ($vendorId) { $query->whereNull('vendor_id')->orWhere('vendor_id', $vendorId); })->exists()) {
            abort(403, 'Catégorie de dépense non autorisée.');
        }
        Expense::create([...$validated, 'vendor_id' => $vendorId, 'created_by' => Auth::id()]);
        return back()->with('success', 'Dépense enregistrée.');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:100']]);
        ExpenseCategory::firstOrCreate(['vendor_id' => Auth::user()->vendor_id, 'name' => $validated['name']], ['color' => 'gray']);
        return back()->with('success', 'Catégorie ajoutée.');
    }

    public function sales(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;
        [$dateFrom, $dateTo] = $this->period($request);
        $sales = Order::withoutGlobalScopes()->where('vendor_id', $vendorId)->whereBetween('ordered_at', [$dateFrom, $dateTo])->with(['customer', 'items'])->latest('ordered_at')->paginate(25)->withQueryString();
        return view('vendor.finance.sales', compact('sales', 'dateFrom', 'dateTo'));
    }

    public function exportSales(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;
        [$dateFrom, $dateTo] = $this->period($request);
        $format = strtolower($request->query('format', 'csv'));

        $sales = Order::withoutGlobalScopes()
            ->where('vendor_id', $vendorId)
            ->whereBetween('ordered_at', [$dateFrom, $dateTo])
            ->latest('ordered_at')
            ->get()
            ->map(function ($sale) {
                return [
                    'order_number' => $sale->order_number,
                    'date' => $sale->ordered_at?->format('d/m/Y H:i') ?? $sale->created_at?->format('d/m/Y H:i'),
                    'status' => $sale->status,
                    'payment_method' => $sale->payment_method ?? 'N/A',
                    'subtotal' => $sale->subtotal ?? 0,
                    'tax' => $sale->tax ?? 0,
                    'total' => $sale->total ?? 0,
                ];
            });

        return $this->exportData($sales, [
            'order_number' => 'Commande',
            'date' => 'Date',
            'status' => 'Statut',
            'payment_method' => 'Paiement',
            'subtotal' => 'Sous-total',
            'tax' => 'TVA',
            'total' => 'Total',
        ], 'ventes-' . $dateFrom->format('Y-m-d') . '-au-' . $dateTo->format('Y-m-d'), $format);
    }

    private function categories(int $vendorId)
    {
        $defaults = ['Achat de stock', 'Livraison', 'Marketing', 'Salaires', 'Loyer', 'Fournitures', 'Autres'];
        foreach ($defaults as $name) ExpenseCategory::firstOrCreate(['vendor_id' => null, 'name' => $name], ['color' => 'gray']);
        return ExpenseCategory::whereNull('vendor_id')->orWhere('vendor_id', $vendorId)->orderBy('name')->get();
    }

    private function period(Request $request): array
    {
        $from = $request->date('date_from')?->startOfDay() ?? now()->startOfMonth();
        $to = $request->date('date_to')?->endOfDay() ?? now()->endOfMonth();
        return [$from, $to];
    }
}
