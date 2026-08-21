<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class InboxEntrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            'super-admin' => [
                [
                    'title' => 'Demande de vendeur',
                    'message' => 'Un nouveau vendeur vient de demander l’approbation de son compte.',
                    'type' => 'warning',
                    'icon' => 'fas fa-user-check',
                ],
                [
                    'title' => 'Rapport mensuel',
                    'message' => 'Le résumé de performance de la plateforme est prêt à être consulté.',
                    'type' => 'info',
                    'icon' => 'fas fa-chart-line',
                ],
                [
                    'title' => 'Mise à jour du système',
                    'message' => 'La dernière version des paramètres commerciaux a été enregistrée.',
                    'type' => 'success',
                    'icon' => 'fas fa-cog',
                ],
            ],
            'vendor' => [
                [
                    'title' => 'Nouvelle commande',
                    'message' => 'Une commande a été validée pour votre boutique.',
                    'type' => 'success',
                    'icon' => 'fas fa-shopping-basket',
                ],
                [
                    'title' => 'Stock faible',
                    'message' => 'Certains produits de votre catalogue atteignent un niveau bas.',
                    'type' => 'warning',
                    'icon' => 'fas fa-boxes-stacked',
                ],
                [
                    'title' => 'Paiement reçu',
                    'message' => 'Le paiement d’une commande vient d’être confirmé.',
                    'type' => 'info',
                    'icon' => 'fas fa-wallet',
                ],
            ],
            'customer' => [
                [
                    'title' => 'Commande confirmée',
                    'message' => 'Votre commande a bien été prise en charge et est en préparation.',
                    'type' => 'success',
                    'icon' => 'fas fa-truck-fast',
                ],
                [
                    'title' => 'Promotion active',
                    'message' => 'Des réductions exclusives sont maintenant disponibles sur votre catégorie favorite.',
                    'type' => 'info',
                    'icon' => 'fas fa-percent',
                ],
                [
                    'title' => 'Nouvel article',
                    'message' => 'Un produit de votre liste de favoris vient d’être remis en stock.',
                    'type' => 'warning',
                    'icon' => 'fas fa-heart',
                ],
            ],
        ];

        User::query()->with('roles')->get()->each(function (User $user) use ($templates) {
            $role = $user->roles->first()?->name ?? 'customer';

            $entries = $templates[$role] ?? $templates['customer'];

            foreach ($entries as $index => $entry) {
                $user->inboxEntries()->firstOrCreate(
                    [
                        'title' => $entry['title'],
                        'message' => $entry['message'],
                    ],
                    [
                        'type' => $entry['type'],
                        'icon' => $entry['icon'],
                        'is_read' => $index > 0,
                        'meta' => ['source' => 'system'],
                    ]
                );
            }
        });
    }
}
