<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // ============================================
            // STATISTIQUES
            // ============================================
            [
                'key' => 'statistics.total_vendors',
                'value' => '500',
                'group' => 'statistics',
                'type' => 'integer',
                'label' => 'Total Vendeurs',
                'description' => 'Nombre total de vendeurs sur la plateforme',
                'is_public' => true
            ],
            [
                'key' => 'statistics.total_products',
                'value' => '10000',
                'group' => 'statistics',
                'type' => 'integer',
                'label' => 'Total Produits',
                'description' => 'Nombre total de produits disponibles',
                'is_public' => true
            ],
            [
                'key' => 'statistics.total_customers',
                'value' => '1000',
                'group' => 'statistics',
                'type' => 'integer',
                'label' => 'Total Clients',
                'description' => 'Nombre total de clients inscrits',
                'is_public' => true
            ],
            [
                'key' => 'statistics.average_rating',
                'value' => '4.8',
                'group' => 'statistics',
                'type' => 'string',
                'label' => 'Note Moyenne',
                'description' => 'Note moyenne des vendeurs sur la plateforme',
                'is_public' => true
            ],

            // ============================================
            // GÉNÉRAL
            // ============================================
            [
                'key' => 'general.site_name',
                'value' => 'Marketplace Côte d\'Ivoire',
                'group' => 'general',
                'type' => 'string',
                'label' => 'Nom du site',
                'description' => 'Nom du site affiché dans l\'en-tête et les emails',
                'is_public' => true
            ],
            [
                'key' => 'general.site_description',
                'value' => 'Marketplace high-tech en Côte d\'Ivoire - Téléphones, Ordinateurs et Accessoires',
                'group' => 'general',
                'type' => 'string',
                'label' => 'Description du site',
                'description' => 'Description du site pour le référencement',
                'is_public' => true
            ],
            [
                'key' => 'general.currency',
                'value' => 'FCFA',
                'group' => 'general',
                'type' => 'string',
                'label' => 'Devise',
                'description' => 'Devise utilisée sur la plateforme',
                'is_public' => true
            ],
            [
                'key' => 'general.currency_symbol',
                'value' => 'CFA',
                'group' => 'general',
                'type' => 'string',
                'label' => 'Symbole de la devise',
                'description' => 'Symbole affiché à côté des prix',
                'is_public' => true
            ],

            // ============================================
            // LIVRAISON
            // ============================================
            [
                'key' => 'delivery.fees',
                'value' => '2000',
                'group' => 'delivery',
                'type' => 'integer',
                'label' => 'Frais de livraison (CFA)',
                'description' => 'Frais de livraison par défaut en CFA',
                'is_public' => true
            ],
            [
                'key' => 'delivery.free_after',
                'value' => '50000',
                'group' => 'delivery',
                'type' => 'integer',
                'label' => 'Livraison gratuite à partir de (CFA)',
                'description' => 'Montant minimum pour bénéficier de la livraison gratuite',
                'is_public' => true
            ],
            [
                'key' => 'delivery.max_days',
                'value' => '3',
                'group' => 'delivery',
                'type' => 'integer',
                'label' => 'Délai de livraison max (jours)',
                'description' => 'Nombre maximum de jours pour la livraison',
                'is_public' => true
            ],
            [
                'key' => 'delivery.zones',
                'value' => 'Abidjan,Yamoussoukro,Bouaké,San Pedro,Daloa,Korhogo',
                'group' => 'delivery',
                'type' => 'array',
                'label' => 'Zones de livraison',
                'description' => 'Liste des villes où la livraison est disponible',
                'is_public' => true
            ],

            // ============================================
            // COMMISSION
            // ============================================
            [
                'key' => 'commission.default_rate',
                'value' => '10.00',
                'group' => 'commission',
                'type' => 'string',
                'label' => 'Taux de commission par défaut (%)',
                'description' => 'Commission prélevée sur chaque vente',
                'is_public' => false
            ],
            [
                'key' => 'commission.min_amount',
                'value' => '1000',
                'group' => 'commission',
                'type' => 'integer',
                'label' => 'Commission minimum (CFA)',
                'description' => 'Commission minimum par transaction',
                'is_public' => false
            ],

            // ============================================
            // PAIEMENT
            // ============================================
            [
                'key' => 'payment.methods',
                'value' => 'espèces,orange_money,mtn_money,wave',
                'group' => 'payment',
                'type' => 'array',
                'label' => 'Méthodes de paiement',
                'description' => 'Liste des méthodes de paiement acceptées',
                'is_public' => true
            ],
            [
                'key' => 'payment.allow_cash',
                'value' => 'true',
                'group' => 'payment',
                'type' => 'boolean',
                'label' => 'Paiement en espèces autorisé',
                'description' => 'Autoriser le paiement en espèces à la livraison',
                'is_public' => true
            ],

            // ============================================
            // MAINTENANCE
            // ============================================
            [
                'key' => 'maintenance.mode',
                'value' => 'false',
                'group' => 'maintenance',
                'type' => 'boolean',
                'label' => 'Mode maintenance',
                'description' => 'Activer le mode maintenance du site',
                'is_public' => false
            ],
            [
                'key' => 'maintenance.message',
                'value' => 'Le site est actuellement en maintenance. Revenez bientôt !',
                'group' => 'maintenance',
                'type' => 'string',
                'label' => 'Message de maintenance',
                'description' => 'Message affiché en mode maintenance',
                'is_public' => false
            ],

            // ============================================
            // PÉRIODE D'ESSENCE
            // ============================================
            [
                'key' => 'trial.days',
                'value' => '14',
                'group' => 'trial',
                'type' => 'integer',
                'label' => 'Période d\'essai (jours)',
                'description' => 'Nombre de jours d\'essai gratuit pour les vendeurs',
                'is_public' => false
            ],

            // ============================================
            // CONTACT
            // ============================================
            [
                'key' => 'contact.email',
                'value' => 'support@marketplace.ci',
                'group' => 'contact',
                'type' => 'string',
                'label' => 'Email de contact',
                'description' => 'Email pour le support client',
                'is_public' => true
            ],
            [
                'key' => 'contact.phone',
                'value' => '+2250707070707',
                'group' => 'contact',
                'type' => 'string',
                'label' => 'Téléphone de contact',
                'description' => 'Numéro de téléphone pour le support client',
                'is_public' => true
            ],
            [
                'key' => 'contact.address',
                'value' => 'Zone 4, Rue des Jardins, Abidjan, Côte d\'Ivoire',
                'group' => 'contact',
                'type' => 'string',
                'label' => 'Adresse physique',
                'description' => 'Adresse du siège',
                'is_public' => true
            ],

            // ============================================
            // SOCIAL MEDIA
            // ============================================
            [
                'key' => 'social.facebook',
                'value' => 'https://facebook.com/marketplaceci',
                'group' => 'social',
                'type' => 'string',
                'label' => 'Facebook',
                'description' => 'Lien de la page Facebook',
                'is_public' => true
            ],
            [
                'key' => 'social.twitter',
                'value' => 'https://twitter.com/marketplaceci',
                'group' => 'social',
                'type' => 'string',
                'label' => 'Twitter',
                'description' => 'Lien du compte Twitter',
                'is_public' => true
            ],
            [
                'key' => 'social.instagram',
                'value' => 'https://instagram.com/marketplaceci',
                'group' => 'social',
                'type' => 'string',
                'label' => 'Instagram',
                'description' => 'Lien du compte Instagram',
                'is_public' => true
            ],
            [
                'key' => 'social.youtube',
                'value' => 'https://youtube.com/marketplaceci',
                'group' => 'social',
                'type' => 'string',
                'label' => 'YouTube',
                'description' => 'Lien de la chaîne YouTube',
                'is_public' => true
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        // ============================================
        // AFFICHAGE DES INFORMATIONS
        // ============================================
        $this->command->info('✅ ' . count($settings) . ' paramètres créés avec succès !');
        $this->command->newLine();
        $this->command->info('📊 Groupes de paramètres :');
        $this->command->table(
            ['Groupe', 'Nombre de paramètres'],
            [
                ['Statistiques', Setting::where('group', 'statistics')->count()],
                ['Général', Setting::where('group', 'general')->count()],
                ['Livraison', Setting::where('group', 'delivery')->count()],
                ['Commission', Setting::where('group', 'commission')->count()],
                ['Paiement', Setting::where('group', 'payment')->count()],
                ['Maintenance', Setting::where('group', 'maintenance')->count()],
                ['Contact', Setting::where('group', 'contact')->count()],
                ['Social Media', Setting::where('group', 'social')->count()],
            ]
        );
    }
}
