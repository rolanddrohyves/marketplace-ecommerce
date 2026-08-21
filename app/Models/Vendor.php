<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'country',
        'logo',
        'store_banner',
        'description',
        'is_active',
        'is_verified',
        'approved_at',
        'commission_rate',
        'settings',
        'bank_name',
        'bank_account_number',
        'bank_iban',
        'bank_bic',
        'created_by',
        'last_activity_at'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
        'approved_at' => 'datetime',
        'commission_rate' => 'decimal:2',
        'settings' => 'array',
        'last_activity_at' => 'datetime'
    ];

    /**
     * Relations
     */

    // Utilisateurs associés à ce vendeur
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Utilisateur qui a créé ce vendeur (super-admin)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Produits du vendeur
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Commandes du vendeur
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Clients du vendeur
    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    // Sessions POS
    public function posSessions()
    {
        return $this->hasMany(PosSession::class);
    }

    /**
     * Mutateurs
     */

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    /**
     * Accesseurs
     */

    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return asset('images/default-store.png');
    }

    public function getBannerUrlAttribute()
    {
        if ($this->store_banner) {
            return asset('storage/' . $this->store_banner);
        }
        return asset('images/default-banner.jpg');
    }

    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->address,
            $this->postal_code,
            $this->city,
            $this->country
        ]);
        return implode(', ', $parts);
    }

    public function getStatusLabelAttribute()
    {
        if (!$this->is_active) {
            return 'Inactif';
        }
        if (!$this->is_verified) {
            return 'En attente de vérification';
        }
        return 'Actif';
    }

    public function getStatusColorAttribute()
    {
        if (!$this->is_active) {
            return 'red';
        }
        if (!$this->is_verified) {
            return 'yellow';
        }
        return 'green';
    }

    /**
     * Scopes
     */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeApproved($query)
    {
        return $query->whereNotNull('approved_at');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%")
                ->orWhere('phone', 'LIKE', "%{$search}%");
        });
    }

    /**
     * Méthodes utilitaires
     */

    public function approve()
    {
        $this->update([
            'is_verified' => true,
            'is_active' => true,
            'approved_at' => now()
        ]);
    }

    public function suspend()
    {
        $this->update([
            'is_active' => false
        ]);
    }

    public function activate()
    {
        $this->update([
            'is_active' => true
        ]);
    }

    public function isApproved()
    {
        return $this->is_verified && $this->is_active && $this->approved_at;
    }

    public function getTotalSales()
    {
        return $this->orders()
            ->where('status', 'completed')
            ->sum('total');
    }

    public function getTotalOrders()
    {
        return $this->orders()
            ->where('status', 'completed')
            ->count();
    }

    public function getProductsCount()
    {
        return $this->products()
            ->where('is_active', true)
            ->count();
    }

    public function getAverageRating()
    {
        return $this->products()
            ->where('is_active', true)
            ->avg('rating') ?? 0;
    }
}
