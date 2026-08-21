<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureVendorAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $model = null, $param = 'id'): Response
    {
        $user = Auth::user();

        // Vérifier que l'utilisateur est un vendeur
        if (!$user || !$user->isVendor()) {
            abort(403, 'Accès non autorisé. Vous devez être un vendeur.');
        }

        // Si un modèle est spécifié, vérifier l'accès
        if ($model) {
            $record = $request->route($param);

            if ($record) {
                // Vérifier que le record a une colonne vendor_id
                if (!property_exists($record, 'vendor_id') && !method_exists($record, 'getAttribute')) {
                    abort(403, 'Impossible de vérifier l\'accès à cette ressource.');
                }

                $recordVendorId = $record->vendor_id ?? $record->getAttribute('vendor_id');

                if ($recordVendorId != $user->vendor_id) {
                    abort(403, 'Vous n\'avez pas accès à cette ressource.');
                }
            }
        }

        return $next($request);
    }
}
