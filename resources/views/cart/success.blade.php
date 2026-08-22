@extends('layouts.app')

@section('title', 'Commande validée - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="surface overflow-hidden p-8 text-center sm:p-10">
        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-emerald-100 text-3xl text-emerald-600">
            <i class="fas fa-check-circle"></i>
        </div>

        <p class="mt-6 text-xs font-bold uppercase tracking-[0.14em] text-[var(--brand)]">Commande confirmée</p>
        <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Merci pour votre commande !</h1>
        <p class="mx-auto mt-4 max-w-2xl text-base text-slate-600">
            {{ $message }}
        </p>

        @if(!empty($orderNumbers))
            <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                <span class="font-bold">Référence :</span>
                @foreach($orderNumbers as $orderNumber)
                    <span class="ml-2">{{ $orderNumber }}</span>
                @endforeach
            </div>
        @endif

        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ route('home') }}" class="btn-brand px-6 py-3">Retour à l'accueil</a>
            <a href="{{ route('search') }}" class="btn-secondary px-6 py-3">Continuer mes achats</a>
        </div>
    </div>
</div>
@endsection
