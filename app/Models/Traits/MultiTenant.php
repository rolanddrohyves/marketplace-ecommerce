<?php

namespace App\Models\Traits;

use Illuminate\Support\Facades\Auth;

trait MultiTenant
{
    /**
     * Boot the multi-tenant trait.
     */
    public static function bootMultiTenant()
    {
        static::creating(function ($model) {
            if (Auth::check() && Auth::user()->isVendor()) {
                $model->vendor_id = Auth::user()->vendor_id;
            }
        });
    }

    /**
     * Scope a query to only include records for the current vendor.
     */
    public function scopeForVendor($query, $vendorId = null)
    {
        $vendorId = $vendorId ?? Auth::user()?->vendor_id;

        if ($vendorId) {
            return $query->where('vendor_id', $vendorId);
        }

        return $query;
    }
}
