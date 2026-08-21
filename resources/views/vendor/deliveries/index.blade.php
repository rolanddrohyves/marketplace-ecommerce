@extends('layouts.app')

@section('title', 'Gestion des livraisons - ' . config('app.name'))

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    <i class="fas fa-truck text-blue-600 mr-2"></i>
                    Gestion des livraisons
                </h1>
                <p class="text-sm text-gray-500">Suivez toutes vos livraisons</p>
            </div>
        </div>

        {{-- Statistiques rapides --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <p class="text-2xl font-bold text-blue-600">0</p>
                <p class="text-xs text-gray-500">En attente</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <p class="text-2xl font-bold text-yellow-600">0</p>
                <p class="text-xs text-gray-500">En cours</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <p class="text-2xl font-bold text-green-600">0</p>
                <p class="text-xs text-gray-500">Livrées</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <p class="text-2xl font-bold text-red-600">0</p>
                <p class="text-xs text-gray-500">Problèmes</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-6 text-center py-12">
                <i class="fas fa-truck text-gray-300 text-5xl mb-4"></i>
                <p class="text-gray-500">Aucune livraison en cours</p>
                <p class="text-sm text-gray-400 mt-1">Les livraisons apparaîtront ici une fois que vous aurez des commandes à livrer.</p>
            </div>
        </div>
    </div>
</div>
@endsection