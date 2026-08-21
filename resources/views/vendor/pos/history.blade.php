@extends('layouts.app')

@section('title', 'Historique POS - ' . config('app.name'))

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    <i class="fas fa-history text-blue-600 mr-2"></i>
                    Historique POS
                </h1>
                <p class="text-sm text-gray-500">Historique des transactions et sessions</p>
            </div>
            <a href="{{ route('vendor.pos.index') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-cash-register mr-1"></i> Retour au POS
            </a>
        </div>

        {{-- Transactions --}}
        <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-900">Transactions</h3>
            </div>
            @if($transactions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Transaction</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Session</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Paiement</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($transactions as $transaction)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $transaction->transaction_number }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $transaction->session->session_number ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $transaction->customer->full_name ?? 'Client anonyme' }}</td>
                                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ number_format($transaction->total, 0) }} CFA</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $transactions->links() }}
                </div>
            @else
                <div class="p-6 text-center">
                    <p class="text-gray-500">Aucune transaction</p>
                </div>
            @endif
        </div>

        {{-- Sessions --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-900">Sessions de caisse</h3>
            </div>
            @if($sessions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Session</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ouverte le</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fermée le</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ventes</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($sessions as $session)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $session->session_number }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $session->opened_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $session->closed_at ? $session->closed_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $session->total_transactions }}</td>
                                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ number_format($session->total_sales, 0) }} CFA</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs
                                            @if($session->status == 'open') bg-green-100 text-green-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ ucfirst($session->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $sessions->links() }}
                </div>
            @else
                <div class="p-6 text-center">
                    <p class="text-gray-500">Aucune session</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection