<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureVendorAccount
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        // Vérifier si l'utilisateur a un vendor_id
        if (!$user->vendor_id) {
            abort(403, 'Vous devez être associé à un compte vendeur.');
        }

        // Vérifier si le vendeur a été retiré ou supprimé
        if ($user->vendor->deleted_at || $user->vendor->status === 'withdrawn') {
            abort(403, 'Cette boutique a été retirée de la plateforme.');
        }

        // Vérifier si la boutique est suspendue ou en attente
        if ($user->vendor->status === 'suspended') {
            abort(403, 'Votre boutique est suspendue. Veuillez régulariser votre abonnement.');
        }

        if ($user->vendor->status === 'pending') {
            abort(403, 'Votre boutique est en attente de paiement ou de validation.');
        }

        // Vérifier si le vendeur est actif
        if (!$user->vendor->is_active) {
            abort(403, 'Votre compte vendeur est désactivé. Veuillez contacter l\'administrateur.');
        }

        // Vérifier si le vendeur est vérifié
        if (!$user->vendor->is_verified) {
            abort(403, 'Votre compte vendeur est en attente de vérification.');
        }

        return $next($request);
    }
}
