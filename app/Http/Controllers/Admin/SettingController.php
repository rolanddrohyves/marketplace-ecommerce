<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        Setting::ensureDefaults();

        $settings = Setting::orderBy('group')->orderBy('order')->get()->groupBy('group');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        Setting::ensureDefaults();

        foreach ($request->except(['_token', '_method']) as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            $normalizedValue = $setting && $setting->type === 'boolean'
                ? ($value === 'true' || $value === true || $value === 1 ? 'true' : 'false')
                : (is_array($value) ? json_encode($value) : (string) $value);

            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $normalizedValue,
                    'group' => $setting?->group ?? 'general',
                    'type' => $setting?->type ?? 'string',
                    'label' => $setting?->label ?? $key,
                    'description' => $setting?->description ?? null,
                    'is_public' => $setting?->is_public ?? true,
                ]
            );
        }

        Setting::syncConfig();

        return redirect()->route('admin.settings')
            ->with('success', 'Paramètres mis à jour avec succès.');
    }
}
