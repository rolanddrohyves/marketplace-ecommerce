<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class VendorScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        // Si l'utilisateur est un vendeur, filtrer par son vendor_id
        if (Auth::check() && Auth::user()->isVendor()) {
            $vendorId = Auth::user()->vendor_id;

            if ($vendorId) {
                $builder->where($model->getTable() . '.vendor_id', $vendorId);
            }
        }
    }
}
