<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'vendor'])->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        $vendors = Vendor::all();
        return view('admin.users.create', compact('roles', 'vendors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|exists:roles,name',
            'vendor_id' => 'nullable|exists:vendors,id',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        // Créer l'utilisateur
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => $validated['status'] ?? 'active',
            'vendor_id' => $validated['vendor_id'] ?? null,
        ]);

        // Attribuer le rôle
        $user->assignRole($validated['role']);

        // Si le rôle est "vendor" et qu'aucun vendor_id n'est spécifié, créer automatiquement un vendeur
        if ($validated['role'] === 'vendor' && empty($validated['vendor_id'])) {
            $vendor = Vendor::create([
                'user_id' => $user->id,
                'name' => $validated['name'] . "'s Store",
                'slug' => Str::slug($validated['name'] . '-store') . '-' . uniqid(),
                'email' => $validated['email'],
                'phone' => 'À définir',
                'address' => 'À définir',
                'city' => 'Abidjan',
                'postal_code' => '01 BP 1234',
                'country' => "Côte d'Ivoire",
                'description' => 'Boutique de ' . $validated['name'],
                'is_active' => 1,
                'is_verified' => 0,
                'commission_rate' => 10.00,
                'approved_at' => now(),
            ]);

            // Mettre à jour l'utilisateur avec le vendor_id
            $user->vendor_id = $vendor->id;
            $user->save();

            // Ajouter une permission spécifique au vendeur si nécessaire
            // $user->givePermissionTo('manage-products');
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(User $user)
    {
        $user->load(['roles', 'vendor']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $vendors = Vendor::all();
        return view('admin.users.edit', compact('user', 'roles', 'vendors'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|exists:roles,name',
            'status' => 'required|in:active,inactive,suspended',
            'vendor_id' => 'nullable|exists:vendors,id',
        ]);

        // Mettre à jour l'utilisateur
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status' => $validated['status'],
            'vendor_id' => $validated['vendor_id'] ?? null,
        ]);

        // Si le rôle change vers "vendor" et qu'aucun vendor_id n'est défini
        if ($validated['role'] === 'vendor' && empty($validated['vendor_id'])) {
            // Vérifier si l'utilisateur a déjà un vendeur
            if (!$user->vendor) {
                // Créer un nouveau vendeur
                $vendor = Vendor::create([
                    'user_id' => $user->id,
                    'name' => $validated['name'] . "'s Store",
                    'slug' => Str::slug($validated['name'] . '-store') . '-' . uniqid(),
                    'email' => $validated['email'],
                    'phone' => 'À définir',
                    'address' => 'À définir',
                    'city' => 'Abidjan',
                    'postal_code' => '01 BP 1234',
                    'country' => "Côte d'Ivoire",
                    'description' => 'Boutique de ' . $validated['name'],
                    'is_active' => 1,
                    'is_verified' => 0,
                    'commission_rate' => 10.00,
                    'approved_at' => now(),
                ]);

                $user->vendor_id = $vendor->id;
                $user->save();
            }
        }

        // Mettre à jour les rôles
        $user->syncRoles($validated['role']);

        // Si le rôle n'est plus "vendor", détacher le vendor_id
        if ($validated['role'] !== 'vendor' && $user->vendor_id) {
            $user->vendor_id = null;
            $user->save();
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        // Si l'utilisateur est un vendeur, supprimer également son vendeur
        if ($user->hasRole('vendor') && $user->vendor) {
            $user->vendor->delete();
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    public function export(Request $request)
    {
        $format = $request->query('format', 'csv');

        $users = User::with(['roles', 'vendor'])->get()->map(function ($user) {
            return [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->roles->pluck('name')->implode(', '),
                'status' => $user->status,
                'vendor' => $user->vendor?->name ?? 'Aucun',
            ];
        });

        return $this->exportData($users, [
            'name' => 'Nom',
            'email' => 'Email',
            'role' => 'Rôle',
            'status' => 'Statut',
            'vendor' => 'Vendeur',
        ], 'utilisateurs', $format);
    }

    /**
     * Méthode utilitaire pour créer un vendeur pour un utilisateur existant
     * Peut être appelée depuis une route ou un artisan command
     */
    public function createVendorForUser(User $user)
    {
        if ($user->hasRole('vendor') && !$user->vendor) {
            $vendor = Vendor::create([
                'user_id' => $user->id,
                'name' => $user->name . "'s Store",
                'slug' => Str::slug($user->name . '-store') . '-' . uniqid(),
                'email' => $user->email,
                'phone' => 'À définir',
                'address' => 'À définir',
                'city' => 'Abidjan',
                'postal_code' => '01 BP 1234',
                'country' => "Côte d'Ivoire",
                'description' => 'Boutique de ' . $user->name,
                'is_active' => 1,
                'is_verified' => 0,
                'commission_rate' => 10.00,
                'approved_at' => now(),
            ]);

            $user->vendor_id = $vendor->id;
            $user->save();

            return $vendor;
        }

        return null;
    }
}
