@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
    <div class="overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-[0_20px_60px_rgba(15,23,42,0.08)] lg:grid lg:grid-cols-[1.05fr_0.95fr]">
        <div class="hidden bg-gradient-to-br from-slate-900 via-slate-800 to-[var(--brand-dark)] p-8 lg:flex lg:flex-col lg:justify-between">
            <div>
                <div class="inline-flex items-center gap-3 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-slate-100/90">
                    <i class="fas fa-store"></i> {{ config('app.name') }}
                </div>
                <h1 class="mt-8 text-4xl font-black leading-tight text-white">Créez votre compte et commencez dès maintenant.</h1>
                <p class="mt-4 max-w-md text-base text-slate-200">Achetez des produits fiables, suivez vos commandes et profitez d’une expérience premium pensée pour les clients exigeants.</p>
            </div>

            <div class="space-y-3 text-sm text-slate-200">
                <div class="flex items-center gap-3"><i class="fas fa-circle-check text-emerald-400"></i> Sécurisé et facile</div>
                <div class="flex items-center gap-3"><i class="fas fa-circle-check text-emerald-400"></i> Suivi de commande transparent</div>
                <div class="flex items-center gap-3"><i class="fas fa-circle-check text-emerald-400"></i> Promotions et offres exclusives</div>
            </div>
        </div>

        <div class="p-6 sm:p-8 lg:p-10">
            <div class="mb-6">
                <a href="{{ url()->previous() ?: route('home') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-100">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <div class="mb-8">
                <p class="section-kicker">Inscription</p>
                <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-900">Créer un compte</h2>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nom complet</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-2xl border-slate-200 px-4 py-3.5">
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-2xl border-slate-200 px-4 py-3.5">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Mot de passe</label>
                    <input id="password" type="password" name="password" required class="w-full rounded-2xl border-slate-200 px-4 py-3.5">
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Confirmer le mot de passe</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full rounded-2xl border-slate-200 px-4 py-3.5">
                </div>

                <button type="submit" class="btn-brand w-full px-4 py-3.5 text-base">
                    <i class="fas fa-user-plus"></i> S’inscrire
                </button>

                <p class="text-center text-sm text-slate-600">
                    Déjà un compte ?
                    <a href="{{ route('login') }}" class="font-semibold text-[var(--brand)] hover:text-[var(--brand-dark)]">Se connecter</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection