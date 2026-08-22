<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'vendor_id',
        'current_vendor_id',
        'status',
        'last_login_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relations
     */

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function currentVendor()
    {
        return $this->belongsTo(Vendor::class, 'current_vendor_id');
    }

    public function inboxEntries()
    {
        return $this->hasMany(InboxEntry::class)->latest();
    }

    public function unreadInboxEntries()
    {
        return $this->hasMany(InboxEntry::class)->where('is_read', false)->latest();
    }

    /**
     * Vérifications de rôles
     */

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }

    public function isVendor(): bool
    {
        return $this->hasRole('vendor');
    }

    public function isCustomer(): bool
    {
        return $this->hasRole('customer');
    }

    public function isVisitor(): bool
    {
        return $this->hasRole('visitor');
    }

    /**
     * Vérifications de statut vendeur
     */

    public function hasVendorAccount(): bool
    {
        return $this->vendor_id !== null;
    }

    public function hasActiveVendorAccount(): bool
    {
        return $this->hasVendorAccount() && $this->vendor->is_active;
    }

    public function hasVerifiedVendorAccount(): bool
    {
        return $this->hasVendorAccount() && $this->vendor->is_verified;
    }

    /**
     * Scopes
     */

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeVendors($query)
    {
        return $query->whereHas('roles', function ($q) {
            $q->where('name', 'vendor');
        });
    }

    public function scopeCustomers($query)
    {
        return $query->whereHas('roles', function ($q) {
            $q->where('name', 'customer');
        });
    }
}
