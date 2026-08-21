@extends('layouts.app')

@section('title', 'FAQ - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8 text-center">
        <p class="section-kicker">FAQ</p>
        <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Questions fréquentes</h1>
        <p class="mx-auto mt-3 max-w-2xl text-slate-500">Tout ce qu’il faut savoir avant ou après votre achat.</p>
    </div>

    <div class="space-y-5">
        <div class="surface p-6">
            <h2 class="text-lg font-bold text-slate-900">1. Quels sont les délais de livraison ?</h2>
            <p class="mt-2 text-slate-600">La plupart des commandes sont livrées sous 2 à 5 jours ouvrés selon votre localisation et la disponibilité du vendeur.</p>
        </div>

        <div class="surface p-6">
            <h2 class="text-lg font-bold text-slate-900">2. Comment payer ?</h2>
            <p class="mt-2 text-slate-600">Le site accepte plusieurs moyens de paiement, notamment cash, Orange Money, MTN Money, Wave et carte selon le vendeur.</p>
        </div>

        <div class="surface p-6">
            <h2 class="text-lg font-bold text-slate-900">3. Puis-je retourner un produit ?</h2>
            <p class="mt-2 text-slate-600">Oui, sous certaines conditions. Les retours sont gérés selon la politique du vendeur et l’état du produit à la réception.</p>
        </div>

        <div class="surface p-6">
            <h2 class="text-lg font-bold text-slate-900">4. Comment suivre ma commande ?</h2>
            <p class="mt-2 text-slate-600">Vous pouvez suivre l’état de votre commande depuis votre espace client, dans la section “Mes commandes”.</p>
        </div>

        <div class="surface p-6">
            <h2 class="text-lg font-bold text-slate-900">5. Comment devenir vendeur ?</h2>
            <p class="mt-2 text-slate-600">Créez un compte, vérifiez votre profil et demandez l’accès vendeur depuis votre tableau de bord ou contactez notre équipe.</p>
        </div>
    </div>
</div>
@endsection
