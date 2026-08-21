@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
    <div class="overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-[0_20px_60px_rgba(15,23,42,0.08)] lg:grid lg:grid-cols-[1.05fr_0.95fr]">
        <div class="hidden bg-gradient-to-br from-[var(--brand-dark)] via-[var(--brand)] to-emerald-700 p-8 lg:flex lg:flex-col lg:justify-between">
            <div>
                <div class="inline-flex items-center gap-3 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-emerald-50/90">
                    <i class="fas fa-store"></i> {{ config('app.name') }}
                </div>
                <h1 class="mt-8 text-4xl font-black leading-tight text-white">Bienvenue dans votre espace d’achats.</h1>
                <p class="mt-4 max-w-md text-base text-emerald-50/80">Trouvez les meilleurs produits high-tech, achetez rapidement et gérez vos commandes en toute sécurité.</p>
            </div>

            <div class="space-y-3 text-sm text-emerald-50/80">
                <div class="flex items-center gap-3"><i class="fas fa-circle-check"></i> Paiement sécurisé</div>
                <div class="flex items-center gap-3"><i class="fas fa-circle-check"></i> Livraison rapide</div>
                <div class="flex items-center gap-3"><i class="fas fa-circle-check"></i> Support client réactif</div>
            </div>
        </div>

        <div class="p-6 sm:p-8 lg:p-10">
            <div class="mb-6">
                <a href="{{ url()->previous() ?: route('home') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-100">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <div class="mb-8">
                <p class="section-kicker">Connexion</p>
                <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-900">Accédez à votre compte</h2>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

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

                <div class="flex items-center justify-between gap-3">
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-[var(--brand)]">
                        Se souvenir de moi
                    </label>
                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-[var(--brand)] hover:text-[var(--brand-dark)]">
                        Mot de passe oublié ?
                    </a>
                </div>

                <button type="submit" class="btn-brand w-full px-4 py-3.5 text-base">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>

                <p class="text-center text-sm text-slate-600">
                    Pas encore de compte ?
                    <a href="{{ route('register') }}" class="font-semibold text-[var(--brand)] hover:text-[var(--brand-dark)]">S’inscrire</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection