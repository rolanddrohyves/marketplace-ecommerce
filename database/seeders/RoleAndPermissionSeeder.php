<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Réinitialiser le cache des permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ============================================
        // CRÉATION DES PERMISSIONS
        // ============================================
        $permissions = [
            // Permissions Super-Admin (gestion globale)
            'manage vendors',
            'manage all products',
            'manage all orders',
            'manage all customers',
            'view global dashboard',
            'manage platform settings',
            'manage categories',
            'manage users',
            'view all vendors',
            'view all orders',

            // Permissions Vendeur
            'manage own products',
            'manage own orders',
            'manage own customers',
            'view own dashboard',
            'manage pos',
            'manage own deliveries',
            'view own reports',

            // Permissions POS (Point de Vente)
            'open pos session',
            'close pos session',
            'process pos sale',
            'refund pos sale',
            'view pos reports',
            'manage pos inventory',

            // Permissions Clients
            'view products',
            'place orders',
            'view own orders',
            'manage own profile',
            'add to cart',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ============================================
        // CRÉATION DES RÔLES
        // ============================================

        // 1. Rôle Super-Admin
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $superAdminRole->syncPermissions(Permission::all());

        // 2. Rôle Vendeur
        $vendorRole = Role::firstOrCreate(['name' => 'vendor']);
        $vendorRole->syncPermissions([
            'manage own products',
            'manage own orders',
            'manage own customers',
            'view own dashboard',
            'manage pos',
            'manage own deliveries',
            'view own reports',
            'open pos session',
            'close pos session',
            'process pos sale',
            'refund pos sale',
            'view pos reports',
            'manage pos inventory',
            'view products',
        ]);

        // 3. Rôle Client
        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $customerRole->syncPermissions([
            'view products',
            'place orders',
            'view own orders',
            'manage own profile',
            'add to cart',
        ]);

        // 4. Rôle Visiteur
        $visitorRole = Role::firstOrCreate(['name' => 'visitor']);
        $visitorRole->syncPermissions([
            'view products',
        ]);

        // ============================================
        // AFFICHAGE DES INFORMATIONS
        // ============================================
        $this->command->info('Rôles et permissions créés avec succès !');
        $this->command->newLine();
        $this->command->info('Rôles créés :');
        $this->command->table(
            ['Rôle', 'Permissions'],
            [
                ['Super-Admin', count(Permission::all()) . ' permissions'],
                ['Vendeur', $vendorRole->permissions->count() . ' permissions'],
                ['Client', $customerRole->permissions->count() . ' permissions'],
                ['Visiteur', $visitorRole->permissions->count() . ' permissions'],
            ]
        );
    }
}
