@extends('layouts.app')

@section('title', 'Point de Vente - ' . config('app.name'))

@section('content')
<div class="pos-page-shell">
    <div class="pos-layout">
        <header class="pos-header-bar">
            <div class="pos-header-title-wrap">
                <span class="pos-header-icon"><i class="fas fa-cash-register"></i></span>
                <div>
                    <h1>Point de Vente</h1>
                    <p>Caisse enregistreuse</p>
                </div>
            </div>

            <div class="pos-header-actions">
                @if($session)
                    <span class="pos-badge status-open">
                        <i class="fas fa-circle"></i>
                        Session #{{ $session->session_number }}
                    </span>
                    <span class="pos-badge status-time">
                        <i class="fas fa-clock"></i>
                        {{ $session->duration }}
                    </span>
                    <button type="button" onclick="document.getElementById('closeSessionModal').classList.remove('hidden')" class="pos-action-btn pos-action-btn-danger">
                        <i class="fas fa-lock"></i> Fermer session
                    </button>
                @else
                    <button type="button" onclick="document.getElementById('openSessionModal').classList.remove('hidden')" class="pos-action-btn pos-action-btn-success">
                        <i class="fas fa-unlock"></i> Ouvrir session
                    </button>
                @endif
                <a href="{{ route('vendor.pos.history') }}" class="pos-action-btn pos-action-btn-muted">
                    <i class="fas fa-history"></i> Historique
                </a>
            </div>
        </header>

        @if(!$session)
            <div class="pos-warning-banner">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Aucune session ouverte. Veuillez ouvrir une session pour commencer à vendre.</p>
            </div>
        @endif

        <div class="pos-content-grid">
            <section class="pos-products-panel">
                <div class="pos-search-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchProducts" placeholder="Rechercher un produit (nom, SKU, code-barres)...">
                </div>

                <div id="productGrid" class="pos-product-grid">
                    @foreach($products as $product)
                        <div onclick="addToCart({{ $product->id }})"
                            class="product-item pos-product-card"
                            data-name="{{ strtolower($product->name) }}"
                            data-sku="{{ $product->sku ?? '' }}"
                            data-barcode="{{ $product->barcode ?? '' }}">
                           <div class="pos-product-thumb">
                               @if($product->image)
                                   <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                               @else
                                   <i class="fas fa-box"></i>
                               @endif
                           </div>
                           <div class="pos-product-meta">
                               <p class="pos-product-name">{{ $product->name }}</p>
                               <p class="pos-product-price">{{ number_format($product->price, 0) }} CFA</p>
                               <p class="pos-product-stock">Stock: {{ $product->stock }}</p>
                           </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <aside class="pos-cart-panel">
                <div class="pos-cart-header">
                    <div class="pos-cart-title-wrap">
                        <span class="pos-cart-icon"><i class="fas fa-shopping-cart"></i></span>
                        <h2>Panier</h2>
                    </div>
                    <button type="button" onclick="clearCart()" class="pos-cart-clear">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>

                <div id="cartItems" class="pos-cart-items">
                    <p class="pos-empty-cart">Aucun article dans le panier</p>
                </div>

                <div class="pos-cart-totals">
                    <div class="pos-total-row">
                        <span>Sous-total</span>
                        <strong id="subtotal">0 CFA</strong>
                    </div>
                    <div class="pos-total-row">
                        <span>TVA (18%)</span>
                        <strong id="tax">0 CFA</strong>
                    </div>
                    <div class="pos-total-row grand">
                        <span>Total</span>
                        <strong id="total">0 CFA</strong>
                    </div>
                </div>

                <div class="pos-payment-box">
                    <form id="checkoutForm" onsubmit="processCheckout(event)">
                        <div class="pos-form-grid">
                           <div>
                               <label for="payment_method">Méthode</label>
                               <select id="payment_method" name="payment_method">
                                   <option value="cash">Espèces</option>
                                   <option value="orange_money">Orange Money</option>
                                   <option value="mtn_money">MTN Money</option>
                                   <option value="wave">Wave</option>
                                   <option value="card">Carte</option>
                               </select>
                           </div>
                           <div>
                               <label for="amount_paid">Montant payé</label>
                               <input type="number" id="amount_paid" name="amount_paid" placeholder="0" step="100" min="0">
                           </div>
                        </div>

                        <div class="pos-form-block">
                           <label for="customer_id">Client</label>
                           <select id="customer_id" name="customer_id">
                               <option value="">Client anonyme</option>
                               @foreach($customers as $customer)
                                   <option value="{{ $customer->id }}">{{ $customer->full_name ?? $customer->name }}{{ $customer->phone ? ' - ' . $customer->phone : '' }}</option>
                               @endforeach
                           </select>
                        </div>

                        <button type="submit" class="pos-checkout-btn" id="checkoutBtn">
                           <i class="fas fa-check"></i> Valider la vente
                        </button>
                    </form>

                    <div id="changeDisplay" class="pos-change-box hidden">
                        <p>Monnaie: <span id="changeAmount">0 CFA</span></p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

{{-- Modal Ouvrir session --}}
<div id="openSessionModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 sm:top-20 mx-4 sm:mx-auto p-5 border w-auto sm:w-96 shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">Ouvrir une session</h3>
            <button onclick="document.getElementById('openSessionModal').classList.add('hidden')" 
                    class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('vendor.pos.session.open') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="opening_balance" class="block text-sm font-medium text-gray-700 mb-1">
                    Fonds de caisse initial (CFA)
                </label>
                <input type="number" name="opening_balance" id="opening_balance" 
                       class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="0" step="100" min="0" value="0">
            </div>
            <div class="mb-4">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" id="notes" rows="2" 
                          class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Notes sur la session..."></textarea>
            </div>
            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-unlock mr-1"></i> Ouvrir la session
            </button>
        </form>
    </div>
</div>

{{-- Modal Fermer session --}}
<div id="closeSessionModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 sm:top-20 mx-4 sm:mx-auto p-5 border w-auto sm:w-96 shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">Fermer la session</h3>
            <button onclick="document.getElementById('closeSessionModal').classList.add('hidden')" 
                    class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('vendor.pos.session.close') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="closing_balance" class="block text-sm font-medium text-gray-700 mb-1">
                    Fonds de caisse final (CFA)
                </label>
                <div class="mb-3 rounded-lg bg-blue-50 border border-blue-100 p-3 text-sm text-blue-900">
                    <p><span class="font-medium">Fonds initial :</span> {{ number_format($session?->opening_balance ?? 0, 0, ',', ' ') }} CFA</p>
                    <p><span class="font-medium">Ventes en espèces :</span> {{ number_format($cashSales ?? 0, 0, ',', ' ') }} CFA</p>
                    <p class="mt-1 border-t border-blue-200 pt-1 font-bold">Montant théorique en caisse : {{ number_format($expectedClosingBalance ?? 0, 0, ',', ' ') }} CFA</p>
                </div>
                <input type="number" name="closing_balance" id="closing_balance" 
                       class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="{{ number_format($expectedClosingBalance ?? 0, 0, '.', '') }}" step="100" min="0" required>
            </div>
            <p class="text-sm text-gray-600 mb-4">
                <i class="fas fa-info-circle mr-1"></i>
                Comptez l’argent présent dans le tiroir, puis saisissez le montant réellement trouvé. Les paiements numériques ne sont pas inclus dans la caisse.
            </p>
            <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition">
                <i class="fas fa-lock mr-1"></i> Fermer la session
            </button>
        </form>
    </div>
</div>

{{-- Modal Ticket --}}
<div id="receiptModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 sm:top-20 mx-4 sm:mx-auto p-5 border w-auto sm:w-[400px] shadow-lg rounded-lg bg-white">
        <div id="receiptContent"></div>
        <div class="mt-4 flex justify-center space-x-3">
            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-print mr-1"></i> Imprimer
            </button>
            <button onclick="document.getElementById('receiptModal').classList.add('hidden')" 
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                Fermer
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let cart = [];
    let total = 0;

    // Restaurer le panier de la session au chargement de la page.
    fetch('{{ route('vendor.pos.cart') }}')
        .then(response => response.json())
        .then(data => updateCart(data.cart || {}))
        .catch(() => updateCart({}));

    // Recherche de produits
    document.getElementById('searchProducts').addEventListener('input', function() {
        const query = this.value.toLowerCase();
        const items = document.querySelectorAll('.product-item');
        items.forEach(item => {
            const name = item.dataset.name || '';
            const sku = item.dataset.sku || '';
            const barcode = item.dataset.barcode || '';
            const match = name.includes(query) || sku.includes(query) || barcode.includes(query);
            item.style.display = match ? '' : 'none';
        });
    });

    // Ajouter au panier
    function addToCart(productId) {
        if (!{{ $session ? 'true' : 'false' }}) {
            alert('Veuillez ouvrir une session de caisse.');
            return;
        }

        fetch('{{ route('vendor.pos.add') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: 1
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCart(data.cart);
            } else {
                alert(data.message);
            }
        })
        .catch(() => alert('Impossible d’ajouter ce produit au panier.'));
    }

    // Retirer du panier
    function removeFromCart(productId) {
        fetch('{{ route('vendor.pos.remove') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: productId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCart(data.cart);
            }
        })
        .catch(() => alert('Impossible de retirer ce produit du panier.'));
    }

    // Vider le panier
    function clearCart() {
        if (!confirm('Vider le panier ?')) return;
        
        fetch('{{ route('vendor.pos.clear') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                cart = [];
                updateCart([]);
            }
        })
        .catch(() => alert('Impossible de vider le panier.'));
    }

    // Mettre à jour le panier
    function updateCart(cartData) {
        const cartContainer = document.getElementById('cartItems');
        const subtotalEl = document.getElementById('subtotal');
        const taxEl = document.getElementById('tax');
        const totalEl = document.getElementById('total');
        
        let subtotal = 0;
        let html = '';
        
        if (Object.keys(cartData).length === 0) {
            html = '<p class="text-gray-500 text-center py-8">Aucun article dans le panier</p>';
        } else {
            for (let id in cartData) {
                const item = cartData[id];
                subtotal += item.price * item.quantity;
                html += `
                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">${item.name}</p>
                            <p class="text-xs text-gray-500">${item.sku || ''} x ${item.quantity}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-gray-900">${(item.price * item.quantity).toLocaleString()} CFA</p>
                            <button onclick="removeFromCart(${id})" class="text-xs text-red-600 hover:text-red-800">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                `;
            }
        }
        
        cartContainer.innerHTML = html;
        
        const tax = subtotal * 0.18;
        total = subtotal + tax;
        
        subtotalEl.textContent = subtotal.toLocaleString() + ' CFA';
        taxEl.textContent = tax.toLocaleString() + ' CFA';
        totalEl.textContent = total.toLocaleString() + ' CFA';
        
        document.getElementById('checkoutBtn').disabled = Object.keys(cartData).length === 0;
    }

    // Valider la vente
    function processCheckout(event) {
        event.preventDefault();
        
        const form = document.getElementById('checkoutForm');
        const formData = new FormData(form);
        
        // Récupérer les articles du panier
        fetch('{{ route('vendor.pos.cart') }}')
            .then(response => response.json())
            .then(data => {
                const items = [];
                for (const id in (data.cart || {})) {
                    items.push({
                        product_id: id,
                        quantity: data.cart[id].quantity
                    });
                }
                
                if (items.length === 0) {
                    alert('Le panier est vide.');
                    return;
                }
                
                const checkoutData = {
                    items: items,
                    customer_id: document.getElementById('customer_id').value || null,
                    payment_method: document.getElementById('payment_method').value,
                    amount_paid: parseFloat(document.getElementById('amount_paid').value) || 0,
                };
                
                if (checkoutData.amount_paid < total) {
                    alert('Le montant payé est insuffisant.');
                    return;
                }
                
                fetch('{{ route('vendor.pos.checkout') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(checkoutData)
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        document.getElementById('changeAmount').textContent = result.change.toLocaleString() + ' CFA';
                        document.getElementById('changeDisplay').classList.remove('hidden');
                        document.getElementById('receiptContent').innerHTML = result.receipt;
                        document.getElementById('receiptModal').classList.remove('hidden');
                        updateCart({});
                        document.getElementById('amount_paid').value = '';
                        setTimeout(() => {
                            document.getElementById('changeDisplay').classList.add('hidden');
                        }, 5000);
                    } else {
                        alert(result.message);
                    }
                });
            });
    }
</script>
@endpush
@endsection