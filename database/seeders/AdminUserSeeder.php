<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // 1. Création du vendeur principal (Tech Store)
        $vendor = Vendor::updateOrCreate(
            ['email' => 'vendor@test.com'],
            [
                'name' => 'Tech Store Abidjan',
                'phone' => '+2250707070707',
                'address' => 'Zone 4, Rue des Jardins',
                'city' => 'Abidjan',
                'postal_code' => '01 BP 1234',
                'country' => 'Côte d\'Ivoire',
                'description' => 'Tech Store est votre boutique spécialisée en informatique, téléphones et accessoires high-tech à Abidjan. Nous proposons les meilleures marques au meilleur prix.',
                'status' => 'active',
                'payment_status' => 'paid',
                'is_active' => true,
                'is_verified' => true,
                'approved_at' => now(),
                'subscription_starts_at' => now(),
                'subscription_ends_at' => now()->addMonth(),
                'commission_rate' => 10.00,
                'settings' => [
                    'delivery_zones' => ['Abidjan', 'Yamoussoukro', 'Bouaké', 'San Pedro', 'Daloa'],
                    'delivery_fees' => 2000,
                    'min_order' => 5000,
                    'opening_hours' => [
                        'monday' => '08:00-19:00',
                        'tuesday' => '08:00-19:00',
                        'wednesday' => '08:00-19:00',
                        'thursday' => '08:00-19:00',
                        'friday' => '08:00-19:00',
                        'saturday' => '09:00-17:00',
                        'sunday' => 'Fermé'
                    ]
                ]
            ]
        );

        // 2. Création du Super-Admin
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@marketplace.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'status' => 'active',
                'last_login_at' => now()
            ]
        );
        $superAdmin->syncRoles(['super-admin']);

        // 3. Création du vendeur principal
        $vendorUser = User::updateOrCreate(
            ['email' => 'vendor@marketplace.com'],
            [
                'name' => 'Tech Store Manager',
                'password' => Hash::make('password'),
                'vendor_id' => $vendor->id,
                'current_vendor_id' => $vendor->id,
                'status' => 'active',
                'last_login_at' => now()
            ]
        );
        $vendorUser->syncRoles(['vendor']);

        // 4. Création d'un client
        $customer = User::updateOrCreate(
            ['email' => 'client@marketplace.com'],
            [
                'name' => 'Kouadio Jean',
                'password' => Hash::make('password'),
                'status' => 'active',
                'last_login_at' => now()
            ]
        );
        $customer->syncRoles(['customer']);

        // 5. Création d'un visiteur
        $visitor = User::updateOrCreate(
            ['email' => 'visitor@marketplace.com'],
            [
                'name' => 'Visiteur Marketplace',
                'password' => Hash::make('password'),
                'status' => 'active',
                'last_login_at' => now()
            ]
        );
        $visitor->syncRoles(['visitor']);

        // 6. Deuxième vendeur (en attente) - Boutique téléphonie
        $pendingVendor = Vendor::updateOrCreate(
            ['email' => 'phoneshop@test.com'],
            [
                'name' => 'Phone Shop Bouaké',
                'phone' => '+2250505050505',
                'address' => 'Quartier Commerce, Rue 12',
                'city' => 'Bouaké',
                'postal_code' => '01 BP 5678',
                'country' => 'Côte d\'Ivoire',
                'description' => 'Phone Shop Bouaké - Vente et réparation de téléphones mobiles. Spécialiste en téléphonie depuis 10 ans.',
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'is_active' => false,
                'is_verified' => false,
                'approved_at' => null,
                'commission_rate' => 12.00,
                'settings' => [
                    'delivery_zones' => ['Bouaké', 'Yamoussoukro'],
                    'delivery_fees' => 1500,
                    'min_order' => 3000
                ]
            ]
        );

        $pendingUser = User::updateOrCreate(
            ['email' => 'phoneshop@test.com'],
            [
                'name' => 'Moussa Diallo',
                'password' => Hash::make('password'),
                'vendor_id' => $pendingVendor->id,
                'current_vendor_id' => $pendingVendor->id,
                'status' => 'active',
                'last_login_at' => now()
            ]
        );
        $pendingUser->syncRoles(['vendor']);

        // 7. Troisième vendeur (inactif) - Informatique
        $inactiveVendor = Vendor::updateOrCreate(
            ['email' => 'infoservice@test.com'],
            [
                'name' => 'Info Service San Pedro',
                'phone' => '+2250606060606',
                'address' => 'Rue de la Gare',
                'city' => 'San Pedro',
                'postal_code' => '01 BP 9012',
                'country' => 'Côte d\'Ivoire',
                'description' => 'Info Service - Maintenance informatique, vente de PC et accessoires. Réparation et installation.',
                'status' => 'suspended',
                'payment_status' => 'overdue',
                'is_active' => false,
                'is_verified' => true,
                'approved_at' => now()->subDays(30),
                'suspended_at' => now()->subDays(5),
                'suspension_reason' => 'Abonnement mensuel non payé',
                'commission_rate' => 10.00
            ]
        );

        $inactiveUser = User::updateOrCreate(
            ['email' => 'infoservice@test.com'],
            [
                'name' => 'Koffi Ange',
                'password' => Hash::make('password'),
                'vendor_id' => $inactiveVendor->id,
                'current_vendor_id' => $inactiveVendor->id,
                'status' => 'inactive',
                'last_login_at' => now()->subDays(15)
            ]
        );
        $inactiveUser->syncRoles(['vendor']);

        // 8. Clients supplémentaires (ivoiriens)
        $customers = [
            [
                'name' => 'Kouadio Jean',
                'email' => 'jean.kouadio@email.com',
            ],
            [
                'name' => 'Fatou Koné',
                'email' => 'fatou.kone@email.com',
            ],
            [
                'name' => 'Yao N\'Guessan',
                'email' => 'yao.nguessan@email.com',
            ],
            [
                'name' => 'Amadou Ouattara',
                'email' => 'amadou.ouattara@email.com',
            ],
            [
                'name' => 'Christine Gbagbo',
                'email' => 'christine.gbagbo@email.com',
            ]
        ];

        foreach ($customers as $customerData) {
            $user = User::updateOrCreate(
                ['email' => $customerData['email']],
                [
                    'name' => $customerData['name'],
                    'password' => Hash::make('password'),
                    'status' => 'active',
                    'last_login_at' => now()
                ]
            );
            $user->syncRoles(['customer']);
        }

        // 8. Affichage des informations
        $this->command->info('Seeders exécutés avec succès !');
        $this->command->newLine();
        $this->command->info('Comptes de test (Côte d\'Ivoire) :');
        $this->command->table(
            ['Rôle', 'Email', 'Mot de passe', 'Ville'],
            [
                ['Super-Admin', 'admin@marketplace.com', 'password', 'Abidjan'],
                ['Vendeur (actif)', 'vendor@marketplace.com', 'password', 'Abidjan'],
                ['Vendeur (en attente)', 'phoneshop@test.com', 'password', 'Bouaké'],
                ['Vendeur (inactif)', 'infoservice@test.com', 'password', 'San Pedro'],
                ['Client', 'client@marketplace.com', 'password', 'Abidjan'],
                ['Visiteur', 'visitor@marketplace.com', 'password', 'Abidjan'],
            ]
        );
        $this->command->newLine();
        $this->command->info('Statistiques :');
        $this->command->line('   - ' . User::count() . ' utilisateurs créés');
        $this->command->line('   - ' . Vendor::count() . ' vendeurs créés');
        $this->command->line('   - ' . User::role('super-admin')->count() . ' super-admin');
        $this->command->line('   - ' . User::role('vendor')->count() . ' vendeurs');
        $this->command->line('   - ' . User::role('customer')->count() . ' clients');
        $this->command->line('   - ' . User::role('visitor')->count() . ' visiteurs');
    }
}
