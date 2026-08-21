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
        return $setting;
    }

    public static function getGroup($group)
    {
        return self::where('group', $group)->get()->mapWithKeys(function ($item) {
            return [$item->key => $item->typed_value];
        });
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
