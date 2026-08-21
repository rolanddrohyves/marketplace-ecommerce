@extends('layouts.app')

@section('title', 'Mon profil - ' . config('app.name'))

@section('content')
<div class="py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-sm font-medium text-blue-600">Compte utilisateur</p>
            <h1 class="text-3xl font-bold text-gray-900">Mon profil</h1>
            <p class="mt-1 text-gray-500">Gérez vos informations personnelles et votre mot de passe.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-lg border-l-4 border-green-500 bg-green-50 px-4 py-3 text-green-800">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <aside class="h-fit rounded-lg bg-white p-6 shadow">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xl font-bold text-white">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <h2 class="truncate font-semibold text-gray-900">{{ $user->name }}</h2>
                        <p class="truncate text-sm text-gray-500">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="mt-6 border-t border-gray-100 pt-4 text-sm text-gray-600">
                    <p><span class="font-medium">Statut :</span> {{ ucfirst($user->status ?? 'actif') }}</p>
                    @if($user->isVendor())
                        <p class="mt-2"><span class="font-medium">Rôle :</span> Vendeur</p>
                    @elseif($user->isSuperAdmin())
                        <p class="mt-2"><span class="font-medium">Rôle :</span> Administrateur</p>
                    @else
                        <p class="mt-2"><span class="font-medium">Rôle :</span> Client</p>
                    @endif
                </div>
            </aside>

            <div class="space-y-6 lg:col-span-2">
                <section class="rounded-lg bg-white p-6 shadow">
                    <h2 class="text-lg font-semibold text-gray-900">Informations personnelles</h2>
                    <p class="mt-1 text-sm text-gray-500">Mettez à jour votre nom et votre adresse e-mail.</p>
                    <form action="{{ route('profile.update') }}" method="POST" class="mt-6 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nom complet</label>
                            <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="mt-1 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Adresse e-mail</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-1 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                                <i class="fas fa-save mr-2"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </section>

                <section class="rounded-lg bg-white p-6 shadow">
                    <h2 class="text-lg font-semibold text-gray-900">Modifier le mot de passe</h2>
                    <p class="mt-1 text-sm text-gray-500">Utilisez au moins 8 caractères.</p>
                    <form action="{{ route('profile.password') }}" method="POST" class="mt-6 space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700">Mot de passe actuel</label>
                            <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="mt-1 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('current_password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Nouveau mot de passe</label>
                            <input id="password" type="password" name="password" required autocomplete="new-password" class="mt-1 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmer le mot de passe</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="mt-1 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="inline-flex items-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                                <i class="fas fa-lock mr-2"></i> Modifier le mot de passe
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
