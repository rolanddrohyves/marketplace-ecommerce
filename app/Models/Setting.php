<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'label',
        'description',
        'options',
        'order',
        'is_public'
    ];

    protected static array $defaults = [
        'general.site_name' => [
            'value' => 'Marketplace Côte d\'Ivoire',
            'group' => 'general',
            'type' => 'string',
            'label' => 'Nom du site',
            'description' => 'Nom du site affiché dans l\'en-tête et les emails',
            'is_public' => true,
        ],
        'general.site_description' => [
            'value' => 'Marketplace high-tech en Côte d\'Ivoire - Téléphones, Ordinateurs et Accessoires',
            'group' => 'general',
            'type' => 'string',
            'label' => 'Description du site',
            'description' => 'Description du site pour le référencement',
            'is_public' => true,
        ],
        'general.currency' => [
            'value' => 'FCFA',
            'group' => 'general',
            'type' => 'string',
            'label' => 'Devise',
            'description' => 'Devise utilisée sur la plateforme',
            'is_public' => true,
        ],
        'general.currency_symbol' => [
            'value' => 'CFA',
            'group' => 'general',
            'type' => 'string',
            'label' => 'Symbole de la devise',
            'description' => 'Symbole affiché à côté des prix',
            'is_public' => true,
        ],
        'maintenance.mode' => [
            'value' => 'false',
            'group' => 'maintenance',
            'type' => 'boolean',
            'label' => 'Mode maintenance',
            'description' => 'Activer le mode maintenance du site',
            'is_public' => false,
        ],
        'maintenance.message' => [
            'value' => 'Le site est actuellement en maintenance. Revenez bientôt !',
            'group' => 'maintenance',
            'type' => 'string',
            'label' => 'Message de maintenance',
            'description' => 'Message affiché en mode maintenance',
            'is_public' => false,
        ],
    ];

    protected $casts = [
        'options' => 'array',
        'is_public' => 'boolean',
        'order' => 'integer'
    ];

    /**
     * Accesseurs
     */

    public function getTypedValueAttribute()
    {
        switch ($this->type) {
            case 'integer':
                return (int) $this->value;
            case 'boolean':
                return filter_var($this->value, FILTER_VALIDATE_BOOLEAN);
            case 'json':
                return json_decode($this->value, true);
            case 'array':
                return explode(',', $this->value);
            default:
                return $this->value;
        }
    }

    /**
     * Scopes
     */

    public function scopeGroup($query, $group)
    {
        return $query->where('group', $group);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Méthodes statiques
     */

    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        if (!$setting) {
            return $default;
        }
        return $setting->typed_value;
    }

    public static function set($key, $value, $group = 'general')
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $group
            ]
        );

        self::syncConfig();

        return $setting;
    }

    public static function getGroup($group)
    {
        return self::where('group', $group)->get()->mapWithKeys(function ($item) {
            return [$item->key => $item->typed_value];
        });
    }

    public static function ensureDefaults(): void
    {
        foreach (self::$defaults as $key => $config) {
            self::firstOrCreate(
                ['key' => $key],
                [
                    'value' => $config['value'],
                    'group' => $config['group'],
                    'type' => $config['type'],
                    'label' => $config['label'],
                    'description' => $config['description'],
                    'is_public' => $config['is_public'],
                ]
            );
        }

        self::syncConfig();
    }

    public static function syncConfig(): void
    {
        if (!class_exists('\Illuminate\\Support\\Facades\\Schema') || !\Illuminate\Support\Facades\Schema::hasTable('settings')) {
            return;
        }

        $settings = self::query()->get();

        foreach ($settings as $setting) {
            config([$setting->key => $setting->typed_value]);
        }

        config([
            'app.name' => self::get('general.site_name', config('app.name')),
            'app.description' => self::get('general.site_description', config('app.description')),
        ]);
    }

    /**
     * Méthodes utilitaires
     */

    public function boolean()
    {
        return filter_var($this->value, FILTER_VALIDATE_BOOLEAN);
    }

    public function integer()
    {
        return (int) $this->value;
    }

    public function json()
    {
        return json_decode($this->value, true);
    }

    public function array()
    {
        return explode(',', $this->value);
    }

    public function file()
    {
        return asset('storage/' . $this->value);
    }
}
