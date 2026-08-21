@extends('layouts.app')

@section('title', 'Mon panier - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8 flex items-end justify-between gap-4">
        <div>
            <p class="section-kicker">Panier</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Mon panier</h1>
        </div>
        <a href="{{ route('home') }}" class="hidden text-sm font-semibold text-[var(--brand)] hover:text-[var(--brand-dark)] sm:inline-flex">
            <i class="fas fa-arrow-left mr-2"></i> Continuer les achats
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ session('error') }}</div>
    @endif

    @if(count($cart) === 0)
        <div class="surface p-10 text-center">
            <i class="fas fa-shopping-cart text-5xl text-slate-300"></i>
            <h2 class="mt-4 text-2xl font-bold text-slate-900">Votre panier est vide</h2>
            <p class="mt-2 text-slate-500">Ajoutez quelques produits pour commencer votre commande.</p>
            <a href="{{ route('home') }}" class="btn-brand mt-6 px-6 py-3">Continuer mes achats</a>
        </div>
    @else
        @php
            $subtotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
            $tax = $subtotal * 0.18;
            $total = $subtotal + $tax;
        @endphp

        <div class="grid gap-6 lg:grid-cols-[1.35fr_0.65fr]">
            <div class="space-y-4">
                @foreach($cart as $productId => $item)
                    @php $product = $products->get($productId); @endphp
                    @if($product)
                        <div class="surface flex flex-col gap-4 p-4 sm:flex-row sm:items-center">
                            <div class="h-28 w-full overflow-hidden rounded-2xl bg-slate-100 sm:w-28">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full items-center justify-center text-3xl text-slate-300"><i class="fas fa-box"></i></div>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <h2 class="text-lg font-bold text-slate-900">{{ $product->name }}</h2>
                                <p class="mt-1 text-sm text-slate-500">{{ $product->vendor->name ?? 'Vendeur' }}</p>
                                <p class="mt-3 text-lg font-black text-[var(--brand)]">{{ number_format($item['price'], 0) }} CFA</p>
                            </div>

                            <div class="flex flex-col items-start gap-3 sm:items-end">
                                <p class="text-lg font-bold text-slate-900">{{ number_format($item['price'] * $item['quantity'], 0) }} CFA</p>
                                <form method="POST" action="{{ route('cart.update') }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <label for="quantity-{{ $product->id }}" class="sr-only">Quantité</label>
                                    <input id="quantity-{{ $product->id }}" type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $product->stock }}" class="w-20 rounded-xl border-slate-200 px-2 py-2 text-sm">
                                    <button type="submit" class="text-sm font-semibold text-[var(--brand)] hover:text-[var(--brand-dark)]">Mettre à jour</button>
                                </form>
                                <form method="POST" action="{{ route('cart.remove') }}">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">Retirer</button>
                                </form>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <aside class="surface h-fit p-5 sm:p-6">
                <h2 class="text-xl font-black text-slate-900">Résumé</h2>
                <div class="mt-5 space-y-3 text-sm text-slate-600">
                    <div class="flex items-center justify-between"><span>Sous-total</span><strong class="text-slate-900">{{ number_format($subtotal, 0) }} CFA</strong></div>
                    <div class="flex items-center justify-between"><span>TVA (18%)</span><strong class="text-slate-900">{{ number_format($tax, 0) }} CFA</strong></div>
                    <div class="flex items-center justify-between border-t border-slate-200 pt-3 text-base"><span>Total</span><strong class="text-[var(--brand)]">{{ number_format($total, 0) }} CFA</strong></div>
                </div>

                <form method="POST" action="{{ route('cart.checkout') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="mb-1 block text-sm font-semibold text-slate-700">Nom complet</label>
                        <input id="name" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required class="w-full rounded-2xl border-slate-200 px-4 py-3">
                    </div>
                    <div>
                        <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">E-mail</label>
                        <input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="w-full rounded-2xl border-slate-200 px-4 py-3">
                    </div>
                    <div>
                        <label for="phone" class="mb-1 block text-sm font-semibold text-slate-700">Téléphone</label>
                        <input id="phone" name="phone" value="{{ old('phone') }}" required class="w-full rounded-2xl border-slate-200 px-4 py-3">
                    </div>
                    <div>
                        <label for="shipping_address" class="mb-1 block text-sm font-semibold text-slate-700">Adresse de livraison</label>
                        <textarea id="shipping_address" name="shipping_address" required rows="2" class="w-full rounded-2xl border-slate-200 px-4 py-3">{{ old('shipping_address') }}</textarea>
                    </div>
                    <div>
                        <label for="city" class="mb-1 block text-sm font-semibold text-slate-700">Ville</label>
                        <input id="city" name="city" value="{{ old('city', 'Abidjan') }}" required class="w-full rounded-2xl border-slate-200 px-4 py-3">
                    </div>
                    <div>
                        <label for="payment_method" class="mb-1 block text-sm font-semibold text-slate-700">Mode de paiement</label>
                        <select id="payment_method" name="payment_method" class="w-full rounded-2xl border-slate-200 px-4 py-3">
                            <option value="cash">Paiement à la livraison</option>
                            <option value="orange_money">Orange Money</option>
                            <option value="mtn_money">MTN Money</option>
                            <option value="wave">Wave</option>
                            <option value="card">Carte bancaire</option>
                        </select>
                    </div>

                    @if($errors->any())
                        <div class="rounded-2xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>
                    @endif

                    <button type="submit" class="btn-brand w-full px-4 py-3.5 text-base">Valider la commande</button>
                </form>
            </aside>
        </div>
    @endif
</div>
@endsection
