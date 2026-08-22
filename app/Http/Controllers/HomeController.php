<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        // ============================================
        // STATISTIQUES RÉELLES DE LA BASE
        // ============================================
        $averageRating = Product::whereNotNull('rating')->where('rating', '>', 0)->avg('rating');

        $statistics = [
            'total_vendors' => Vendor::count(),
            'total_products' => Product::count(),
            'total_customers' => User::customers()->count(),
            'average_rating' => $averageRating ? number_format((float) $averageRating, 1) : '0.0',
        ];

        // ============================================
        // CATÉGORIES
        // ============================================
        $categories = Category::active()
            ->orderBy('order', 'asc')
            ->get();

        // ============================================
        // PRODUITS EN VEDETTE
        // ============================================
        $featuredProducts = Product::active()
            ->inStock()
            ->featured()
            ->with(['vendor', 'category'])
            ->orderBy('sales_count', 'desc')
            ->take(8)
            ->get();

        // ============================================
        // PRODUITS POPULAIRES
        // ============================================
        $popularProducts = Product::active()
            ->inStock()
            ->with(['vendor', 'category'])
            ->orderBy('sales_count', 'desc')
            ->take(4)
            ->get();

        // ============================================
        // NOUVEAUTÉS
        // ============================================
        $newProducts = Product::active()
            ->inStock()
            ->with(['vendor', 'category'])
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        // ============================================
        // VENDEURS EN ÉVIDENCE
        // ============================================
        $featuredVendors = Vendor::active()
            ->verified()
            ->withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(6)
            ->get();

        // ============================================
        // RENVOI DE LA VUE AVEC TOUTES LES DONNÉES
        // ============================================
        return view('home', compact(
            'statistics',
            'categories',
            'featuredProducts',
            'popularProducts',
            'newProducts',
            'featuredVendors'
        ));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function faq()
    {
        return view('pages.faq');
    }

    protected function ensureJsonRequest(Request $request)
    {
        if (!$request->expectsJson() && !$request->ajax()) {
            return redirect()->route('home');
        }

        return null;
    }

    public function toggleWishlist(Request $request)
    {
        $redirect = $this->ensureJsonRequest($request);
        if ($redirect) {
            return $redirect;
        }

        if (!auth()->check() || !auth()->user()->isCustomer()) {
            return response()->json(['success' => false, 'message' => 'Accès réservé aux clients.'], 403);
        }

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $wishlist = session()->get('wishlist', []);

        if (in_array($validated['product_id'], $wishlist, true)) {
            $wishlist = array_values(array_diff($wishlist, [$validated['product_id']]));
            $status = 'removed';
        } else {
            $wishlist[] = (int) $validated['product_id'];
            $status = 'added';
        }

        session()->put('wishlist', $wishlist);

        return response()->json([
            'success' => true,
            'status' => $status,
            'count' => count($wishlist),
        ]);
    }

    public function markNotificationsAsRead(Request $request)
    {
        $redirect = $this->ensureJsonRequest($request);
        if ($redirect) {
            return $redirect;
        }

        $user = $request->user();

        if (!$user || !$user->isCustomer()) {
            return response()->json(['success' => false, 'message' => 'Accès réservé aux clients.'], 403);
        }

        if (!Schema::hasTable('inbox_entries')) {
            return response()->json(['success' => true, 'count' => 0]);
        }

        $ids = $request->input('ids', []);
        $query = $user->inboxEntries();

        if (!empty($ids)) {
            $query->whereIn('id', $ids);
        }

        $query->where('is_read', false)->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'count' => $user->inboxEntries()->where('is_read', false)->count(),
        ]);
    }

    /**
     * Add an available product to the current shopping cart.
     */
    public function addToCart(Request $request)
    {
        $redirect = $this->ensureJsonRequest($request);
        if ($redirect) {
            return $redirect;
        }

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::active()
            ->inStock()
            ->findOrFail($validated['product_id']);

        $quantity = $validated['quantity'] ?? 1;
        $cart = session()->get('cart', []);
        $currentQuantity = $cart[$product->id]['quantity'] ?? 0;

        if ($currentQuantity + $quantity > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'La quantité demandée dépasse le stock disponible.',
            ], 422);
        }

        $cart[$product->id] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'quantity' => $currentQuantity + $quantity,
            'image' => $product->image_url,
        ];

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => $product->name . ' a été ajouté au panier.',
            'count' => collect($cart)->sum('quantity'),
        ]);
    }

    public function updateCart(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);
        $product = Product::active()->findOrFail($validated['product_id']);
        if ($validated['quantity'] > $product->stock) {
            return back()->with('error', 'La quantité demandée dépasse le stock disponible.');
        }
        $cart = session()->get('cart', []);
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $validated['quantity'];
            session()->put('cart', $cart);
        }
        return back();
    }

    public function removeFromCart(Request $request)
    {
        $validated = $request->validate(['product_id' => ['required', 'integer']]);
        $cart = session()->get('cart', []);
        unset($cart[$validated['product_id']]);
        session()->put('cart', $cart);
        return back()->with('success', 'Produit retiré du panier.');
    }

    public function cart()
    {
        $cart = session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->with('vendor')->get()->keyBy('id');

        return view('cart.index', compact('cart', 'products'));
    }

    public function checkoutSuccess()
    {
        $orderNumbers = session()->pull('last_checkout.order_numbers', []);
        $message = session()->pull('last_checkout.message', 'Votre commande a bien été enregistrée.');

        return view('cart.success', [
            'orderNumbers' => $orderNumbers,
            'message' => $message,
        ]);
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', 'in:cash,orange_money,mtn_money,wave,card'],
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->with('vendor')
            ->get()
            ->keyBy('id');

        $orders = [];
        DB::transaction(function () use ($cart, $products, $validated, &$orders) {
            $itemsByVendor = [];

            foreach ($cart as $productId => $item) {
                $product = $products->get($productId);
                $quantity = (int) ($item['quantity'] ?? 0);

                if (!$product || $quantity < 1 || $product->stock < $quantity) {
                    throw new \RuntimeException('Un produit du panier n’est plus disponible en quantité suffisante.');
                }

                $itemsByVendor[$product->vendor_id][] = [$product, $quantity];
            }

            foreach ($itemsByVendor as $vendorItems) {
                $subtotal = collect($vendorItems)->sum(fn ($entry) => $entry[0]->price * $entry[1]);
                $tax = $subtotal * 0.18;
                $total = $subtotal + $tax;
                $nameParts = preg_split('/\s+/', trim($validated['name']), 2);
                $vendorId = $vendorItems[0][0]->vendor_id;
                $userId = auth()->id();
                $customer = Customer::where('vendor_id', $vendorId)
                    ->where(function ($query) use ($validated, $userId) {
                        if ($userId) {
                            $query->where('user_id', $userId);
                        }

                        if (!empty($validated['email'])) {
                            $query->orWhere('email', $validated['email']);
                        }

                        $query->orWhere('phone', $validated['phone']);
                    })
                    ->first();

                $customer ??= new Customer([
                    'vendor_id' => $vendorId,
                    'user_id' => $userId,
                    'first_name' => $nameParts[0] ?? $validated['name'],
                    'last_name' => $nameParts[1] ?? '',
                ]);

                $customer->fill([
                    'user_id' => $userId ?: $customer->user_id,
                    'first_name' => $nameParts[0] ?? $validated['name'],
                    'last_name' => $nameParts[1] ?? '',
                    'email' => $validated['email'] ?: $customer->email,
                    'phone' => $validated['phone'],
                    'address' => $validated['shipping_address'],
                    'city' => $validated['city'],
                ]);
                $customer->save();

                $order = Order::create([
                    'vendor_id' => $vendorItems[0][0]->vendor_id,
                    'user_id' => auth()->id(),
                    'customer_id' => $customer?->id,
                    'order_number' => 'CMD-' . date('Ymd') . '-' . strtoupper(Str::random(8)),
                    'status' => 'pending',
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'discount' => 0,
                    'shipping_fee' => 0,
                    'total' => $total,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => 'pending',
                    'shipping_address' => $validated['shipping_address'] . ', ' . $validated['city'],
                    'billing_address' => $validated['email'] ?: $validated['phone'],
                    'shipping_method' => 'standard',
                    'notes' => 'Client: ' . $validated['name'] . ' - Téléphone: ' . $validated['phone'],
                ]);

                foreach ($vendorItems as [$product, $quantity]) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_sku' => $product->sku,
                        'unit_price' => $product->price,
                        'quantity' => $quantity,
                        'total_price' => $product->price * $quantity,
                    ]);
                    $product->decrement('stock', $quantity);
                }

                if ($customer) {
                    $customer->incrementOrders();
                    $customer->addSpent($total);
                }

                $orders[] = $order;
            }
        });

        session()->forget('cart');

        $orderNumbers = array_map(fn ($order) => $order->order_number, $orders);
        session()->put('last_checkout.order_numbers', $orderNumbers);
        session()->put('last_checkout.message', count($orders) . ' commande(s) validée(s) avec succès.');

        return redirect()->route('checkout.success');
    }

    /**
     * Search products.
     */
    public function search(Request $request)
    {
        $query = trim((string) $request->get('q', ''));

        $products = Product::active()
            ->inStock()
            ->with(['vendor', 'category'])
            ->when($query !== '', function ($products) use ($query) {
                $products->where(function ($search) use ($query) {
                    $search->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%")
                        ->orWhere('sku', 'LIKE', "%{$query}%");
                });
            })
            ->paginate(20)
            ->withQueryString();

        return view('products.search', compact('products', 'query'));
    }

    /**
     * Display products by category.
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $categoryIds = $this->categoryTreeIds($category);

        $products = Product::active()
            ->inStock()
            ->with(['vendor', 'category'])
            ->whereIn('category_id', $categoryIds)
            ->paginate(20);

        $subcategories = $category->children()->where('is_active', true)->orderBy('name')->get();

        return view('products.category', compact('category', 'products', 'subcategories'));
    }

    private function categoryTreeIds(Category $category): array
    {
        $ids = [$category->id];

        foreach ($category->children()->where('is_active', true)->get() as $child) {
            $ids = array_merge($ids, $this->categoryTreeIds($child));
        }

        return $ids;
    }

    /**
     * Display a single product.
     */
    public function product($slug)
    {
        $product = Product::active()
            ->with(['vendor', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Incrémenter le compteur de vues
        $product->incrementViews();

        // Produits similaires
        $similarProducts = Product::active()
            ->inStock()
            ->with(['vendor', 'category'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'similarProducts'));
    }

    /**
     * Display vendors page.
     */
    public function vendors()
    {
        $vendors = Vendor::active()
            ->verified()
            ->withCount('products')
            ->orderBy('products_count', 'desc')
            ->paginate(20);

        return view('vendors.index', compact('vendors'));
    }

    /**
     * Display a single vendor.
     */
    public function vendor($slug)
    {
        $vendor = Vendor::where('slug', $slug)
            ->active()
            ->verified()
            ->firstOrFail();

        $products = Product::active()
            ->inStock()
            ->with(['category'])
            ->where('vendor_id', $vendor->id)
            ->paginate(20);

        return view('vendors.show', compact('vendor', 'products'));
    }
}
