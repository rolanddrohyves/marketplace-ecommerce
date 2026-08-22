@extends('layouts.app')

@section('title', 'Paramètres - ' . config('app.name'))

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header class="page-header">
        <div>
            <span class="section-kicker">Configuration</span>
            <h1 class="page-title">Paramètres</h1>
            <p class="page-subtitle">Personnalisez les règles et la configuration de la plateforme.</p>
        </div>
        <div class="page-actions">
            <button type="submit" form="settings-form" class="btn-brand">
                <i class="fas fa-save"></i>
                Enregistrer
            </button>
        </div>
    </header>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="form-card">
        <form id="settings-form" action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf
            @if(isset($settings) && $settings->count() > 0)
                @foreach($settings as $group => $groupSettings)
                    <div class="rounded-3xl border border-slate-200 bg-slate-50/70 p-5">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <h3 class="text-lg font-black text-slate-900">{{ ucfirst($group) }}</h3>
                            <span class="chip-soft">{{ $groupSettings->count() }} réglages</span>
                        </div>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            @foreach($groupSettings as $setting)
                                <div class="rounded-2xl border border-slate-200 bg-white/70 p-4 shadow-sm">
                                    <label for="setting_{{ $setting->key }}" class="mb-2 block text-sm font-semibold text-slate-700">
                                        {{ $setting->label ?? $setting->key }}
                                    </label>
                                    @if($setting->type == 'boolean')
                                        <select name="{{ $setting->key }}" id="setting_{{ $setting->key }}" class="w-full">
                                            <option value="true" {{ $setting->value == 'true' ? 'selected' : '' }}>Oui</option>
                                            <option value="false" {{ $setting->value == 'false' ? 'selected' : '' }}>Non</option>
                                        </select>
                                    @elseif($setting->type == 'textarea')
                                        <textarea name="{{ $setting->key }}" id="setting_{{ $setting->key }}" rows="3" class="w-full">{{ $setting->value }}</textarea>
                                    @else
                                        <input type="{{ $setting->type == 'integer' ? 'number' : 'text' }}" name="{{ $setting->key }}" id="setting_{{ $setting->key }}" value="{{ $setting->value }}" class="w-full">
                                    @endif
                                    @if($setting->description)
                                        <p class="mt-2 text-xs text-slate-500">{{ $setting->description }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <i class="fas fa-cogs text-4xl mb-4 text-slate-300"></i>
                    <p class="text-lg font-semibold text-slate-700">Aucun paramètre configuré</p>
                </div>
            @endif
        </form>
    </div>
</div>
@endsection
