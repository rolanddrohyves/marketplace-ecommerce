@extends('layouts.app')

@section('title', 'Contact - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8 text-center">
        <p class="section-kicker">Contact</p>
        <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Nous sommes à votre écoute</h1>
        <p class="mx-auto mt-3 max-w-2xl text-slate-500">Pour toute question sur les commandes, les livraisons, les retours ou le partenariat, notre équipe vous répond rapidement.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
        <div class="space-y-5">
            <div class="surface p-6">
                <h2 class="text-lg font-bold text-slate-900">Coordonnées</h2>
                <ul class="mt-4 space-y-4 text-sm text-slate-600">
                    <li class="flex items-start gap-3"><i class="fas fa-envelope mt-1 text-[var(--brand)]"></i><span><strong class="text-slate-900">Email :</strong><br> rolanddroh@gmail.com</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-phone mt-1 text-[var(--brand)]"></i><span><strong class="text-slate-900">Téléphone :</strong><br> +225 05 84 10 97 57</span></li>
                    <li class="flex items-start gap-3"><i class="fas fa-location-dot mt-1 text-[var(--brand)]"></i><span><strong class="text-slate-900">Adresse :</strong><br> Abidjan, Côte d’Ivoire</span></li>
                </ul>
            </div>

            <div class="surface p-6">
                <h2 class="text-lg font-bold text-slate-900">Horaires</h2>
                <ul class="mt-4 space-y-2 text-sm text-slate-600">
                    <li class="flex items-center justify-between"><span>Lundi - Vendredi</span><strong class="text-slate-900">08h00 - 18h00</strong></li>
                    <li class="flex items-center justify-between"><span>Samedi</span><strong class="text-slate-900">09h00 - 15h00</strong></li>
                    <li class="flex items-center justify-between"><span>Dimanche</span><strong class="text-slate-900">Fermé</strong></li>
                </ul>
            </div>
        </div>

        <div class="form-card">
            <h2 class="text-xl font-bold text-slate-900">Envoyer un message</h2>
            <form class="mt-6 space-y-4">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Nom</label>
                    <input type="text" value="" placeholder="Votre nom complet" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" value="" placeholder="votre@email.com" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Sujet</label>
                    <input type="text" value="" placeholder="Objet de votre message" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Message</label>
                    <textarea rows="5" placeholder="Décrivez votre demande..."></textarea>
                </div>
                <button type="button" class="btn-brand w-full py-3">
                    <i class="fas fa-paper-plane"></i> Envoyer le message
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
