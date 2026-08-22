<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;
use App\Models\POS\PosSession;
use App\Models\POS\PosTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    protected function ensureJsonRequest(Request $request)
    {
        if (!$request->expectsJson() && !$request->ajax()) {
            return redirect()->route('vendor.dashboard');
        }

        return null;
    }

    /**
     * Display POS interface.
     */
    public function index()
    {
        $vendorId = Auth::user()->vendor_id;

        // Vérifier s'il y a une session ouverte
        $activeSession = PosSession::where('vendor_id', $vendorId)
            ->where('status', 'open')
            ->first();

        // Récupérer les produits en stock
        $products = Product::where('vendor_id', $vendorId)
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->take(50)
            ->get();

        // Récupérer les clients récents
        $customers = Customer::where('vendor_id', $vendorId)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Session en cours
        $session = $activeSession;
        $cashSales = $session
            ? PosTransaction::where('pos_session_id', $session->id)
                ->where('payment_method', 'cash')
                ->where('payment_status', 'paid')
                ->sum('total')
            : 0;
        $expectedClosingBalance = $session
            ? (float) $session->opening_balance + (float) $cashSales
            : 0;

        return view('vendor.pos.index', compact(
            'products',
            'customers',
            'session',
            'cashSales',
            'expectedClosingBalance'
        ));
    }

    /**
     * Search products for POS.
     */
    public function search(Request $request)
    {
        $redirect = $this->ensureJsonRequest($request);
        if ($redirect) {
            return $redirect;
        }

        $vendorId = Auth::user()->vendor_id;
        $query = trim((string) $request->get('q', ''));

        if ($query === '') {
            return response()->json([]);
        }

        $products = Product::where('vendor_id', $vendorId)
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('sku', 'LIKE', "%{$query}%")
                    ->orWhere('barcode', 'LIKE', "%{$query}%");
            })
            ->take(20)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'image' => $product->image_url,
                    'sku' => $product->sku,
                ];
            });

        return response()->json($products);
    }

    /**
     * Open a new POS session.
     */
    public function openSession(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;

        // Vérifier s'il y a déjà une session ouverte
        $activeSession = PosSession::where('vendor_id', $vendorId)
            ->where('status', 'open')
            ->first();

        if ($activeSession) {
            return redirect()->back()->with('warning', 'Une session est déjà ouverte.');
        }

        $validated = $request->validate([
            'opening_balance' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $session = PosSession::create([
            'vendor_id' => $vendorId,
            'user_id' => Auth::id(),
            'session_number' => 'POS-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
            'opening_balance' => $validated['opening_balance'] ?? 0,
            'opened_at' => now(),
            'status' => 'open',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('vendor.pos.index')
            ->with('success', 'Session ouverte avec succès. Numéro: ' . $session->session_number);
    }

    /**
     * Close the current POS session.
     */
    public function closeSession(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;

        $session = PosSession::where('vendor_id', $vendorId)
            ->where('status', 'open')
            ->first();

        if (!$session) {
            return redirect()->back()->with('error', 'Aucune session ouverte à fermer.');
        }

        $validated = $request->validate([
            'closing_balance' => 'required|numeric|min:0',
        ]);

        $session->update([
            'closing_balance' => $validated['closing_balance'],
            'closed_at' => now(),
            'status' => 'closed',
        ]);

        return redirect()
            ->route('vendor.pos.index')
            ->with('success', 'Session fermée avec succès. Fonds final déclaré: ' . number_format($session->closing_balance, 0, ',', ' ') . ' CFA.');
    }

    /**
     * Process a POS sale.
     */
    public function checkout(Request $request)
    {
        $redirect = $this->ensureJsonRequest($request);
        if ($redirect) {
            return $redirect;
        }

        $vendorId = Auth::user()->vendor_id;

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required|in:cash,orange_money,mtn_money,wave,card',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        // Vérifier la session ouverte
        $session = PosSession::where('vendor_id', $vendorId)
            ->where('status', 'open')
            ->first();

        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune session ouverte. Veuillez ouvrir une session de caisse.'
            ], 400);
        }

        if (!empty($validated['customer_id']) && !Customer::where('id', $validated['customer_id'])
            ->where('vendor_id', $vendorId)
            ->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Le client sélectionné n’appartient pas à votre boutique.',
            ], 422);
        }

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $items = [];

            foreach ($validated['items'] as $item) {
                $product = Product::where('id', $item['product_id'])
                    ->where('vendor_id', $vendorId)
                    ->where('is_active', true)
                    ->first();

                if (!$product) {
                    throw new \Exception('Produit introuvable dans votre catalogue.');
                }

                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour {$product->name}");
                }

                $itemTotal = $product->price * $item['quantity'];
                $subtotal += $itemTotal;

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                    'total' => $itemTotal,
                ];

                // Réduire le stock
                $product->decrement('stock', $item['quantity']);
                $product->increment('sales_count', $item['quantity']);
            }

            // Calculer les totaux
            $tax = $subtotal * 0.18; // TVA 18%
            $total = $subtotal + $tax;
            $discount = 0;
            $change = max(0, $validated['amount_paid'] - $total);

            // Créer la transaction
            $transaction = PosTransaction::create([
                'pos_session_id' => $session->id,
                'vendor_id' => $vendorId,
                'customer_id' => $validated['customer_id'] ?? null,
                'transaction_number' => 'TXN-' . date('Ymd') . '-' . strtoupper(Str::random(8)),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'total' => $total,
                'amount_paid' => $validated['amount_paid'],
                'change' => $change,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'paid',
                'items' => $items,
                'notes' => $request->notes ?? null,
            ]);

            // Mettre à jour la session
            $session->increment('total_sales', $total);
            $session->increment('total_transactions');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Vente effectuée avec succès !',
                'transaction' => $transaction,
                'change' => $change,
                'receipt' => $this->generateReceipt($transaction),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get cart items (for session).
     */
    public function getCart(Request $request)
    {
        $redirect = $this->ensureJsonRequest($request);
        if ($redirect) {
            return $redirect;
        }

        $cart = session()->get('pos_cart', []);
        return response()->json([
            'cart' => $cart,
            'total' => $this->calculateCartTotal($cart),
        ]);
    }

    /**
     * Add product to cart (session).
     */
    public function addToCart(Request $request)
    {
        $redirect = $this->ensureJsonRequest($request);
        if ($redirect) {
            return $redirect;
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::where('id', $validated['product_id'])
            ->where('vendor_id', Auth::user()->vendor_id)
            ->where('is_active', true)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produit introuvable dans votre catalogue.',
            ], 404);
        }

        if ($product->stock < $validated['quantity']) {
            return response()->json([
                'success' => false,
                'message' => 'Stock insuffisant'
            ], 400);
        }

        $cart = session()->get('pos_cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $validated['quantity'];
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $validated['quantity'],
                'total' => $product->price * $validated['quantity'],
                'image' => $product->image_url,
                'sku' => $product->sku,
            ];
        }

        session()->put('pos_cart', $cart);

        return response()->json([
            'success' => true,
            'cart' => $cart,
            'total' => $this->calculateCartTotal($cart),
        ]);
    }

    /**
     * Remove product from cart.
     */
    public function removeFromCart(Request $request)
    {
        $redirect = $this->ensureJsonRequest($request);
        if ($redirect) {
            return $redirect;
        }

        $validated = $request->validate([
            'product_id' => 'required',
        ]);

        $cart = session()->get('pos_cart', []);

        if (isset($cart[$validated['product_id']])) {
            unset($cart[$validated['product_id']]);
            session()->put('pos_cart', $cart);
        }

        return response()->json([
            'success' => true,
            'cart' => $cart,
            'total' => $this->calculateCartTotal($cart),
        ]);
    }

    /**
     * Clear cart.
     */
    public function clearCart(Request $request)
    {
        $redirect = $this->ensureJsonRequest($request);
        if ($redirect) {
            return $redirect;
        }

        session()->forget('pos_cart');

        return response()->json([
            'success' => true,
            'message' => 'Panier vidé',
        ]);
    }

    /**
     * Calculate cart total.
     */
    private function calculateCartTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    /**
     * Generate receipt HTML.
     */
    private function generateReceipt($transaction)
    {
        $html = '<div style="font-family: monospace; padding: 20px; max-width: 300px;">';
        $html .= '<center><h2>' . config('app.name') . '</h2>';
        $html .= '<p>Reçu de vente</p>';
        $html .= '<hr></center>';
        $html .= '<p><strong>N°:</strong> ' . $transaction->transaction_number . '</p>';
        $html .= '<p><strong>Date:</strong> ' . $transaction->created_at->format('d/m/Y H:i') . '</p>';
        $html .= '<hr>';

        foreach ($transaction->items as $item) {
            $html .= '<p>' . $item['product_name'] . ' x ' . $item['quantity'] . ' = ' . number_format($item['total'], 0) . ' CFA</p>';
        }

        $html .= '<hr>';
        $html .= '<p><strong>Sous-total:</strong> ' . number_format($transaction->subtotal, 0) . ' CFA</p>';
        $html .= '<p><strong>TVA (18%):</strong> ' . number_format($transaction->tax, 0) . ' CFA</p>';
        $html .= '<p><strong>Total:</strong> ' . number_format($transaction->total, 0) . ' CFA</p>';
        $html .= '<p><strong>Payé:</strong> ' . number_format($transaction->amount_paid, 0) . ' CFA</p>';
        $html .= '<p><strong>Monnaie:</strong> ' . number_format($transaction->change, 0) . ' CFA</p>';
        $html .= '<hr>';
        $html .= '<center><p>Merci de votre visite !</p>';
        $html .= '<p style="font-size: 10px;">' . config('app.name') . ' - Tous droits réservés</p></center>';
        $html .= '</div>';

        return $html;
    }

    /**
     * POS History.
     */
    public function history(Request $request)
    {
        $vendorId = Auth::user()->vendor_id;

        $transactions = PosTransaction::where('vendor_id', $vendorId)
            ->with(['session', 'customer'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $sessions = PosSession::where('vendor_id', $vendorId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('vendor.pos.history', compact('transactions', 'sessions'));
    }
}
