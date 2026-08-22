<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        // Catégories principales High-Tech
        $categories = [
            [
                'name' => 'Téléphones et Smartphones',
                'description' => 'Smartphones Android et iOS, téléphones portables',
                'icon' => 'fas fa-mobile-alt',
                'color' => 'bg-blue-100',
                'is_active' => true,
                'is_featured' => true
            ],
            [
                'name' => 'Ordinateurs et Tablettes',
                'description' => 'PC portables, tours, tablettes tactiles',
                'icon' => 'fas fa-laptop',
                'color' => 'bg-indigo-100',
                'is_active' => true,
                'is_featured' => true
            ],
            [
                'name' => 'Accessoires Informatiques',
                'description' => 'Souris, claviers, câbles, adaptateurs',
                'icon' => 'fas fa-mouse-pointer',
                'color' => 'bg-gray-100',
                'is_active' => true,
                'is_featured' => false
            ],
            [
                'name' => 'Périphériques Audio',
                'description' => 'Casques, écouteurs, enceintes Bluetooth',
                'icon' => 'fas fa-headphones',
                'color' => 'bg-purple-100',
                'is_active' => true,
                'is_featured' => true
            ],
            [
                'name' => 'Stockage et Mémoire',
                'description' => 'Disques durs, SSD, clés USB, cartes mémoire',
                'icon' => 'fas fa-hdd',
                'color' => 'bg-cyan-100',
                'is_active' => true,
                'is_featured' => false
            ],
            [
                'name' => 'Réseau et Connectivité',
                'description' => 'Routeurs, modems, câbles réseau, répéteurs WiFi',
                'icon' => 'fas fa-wifi',
                'color' => 'bg-green-100',
                'is_active' => true,
                'is_featured' => false
            ],
            [
                'name' => 'Accessoires Téléphonie',
                'description' => 'Coques, protecteurs d\'écran, chargeurs',
                'icon' => 'fas fa-bolt',
                'color' => 'bg-pink-100',
                'is_active' => true,
                'is_featured' => false
            ],
            [
                'name' => 'Gaming et Divertissement',
                'description' => 'Consoles, jeux, accessoires gaming',
                'icon' => 'fas fa-gamepad',
                'color' => 'bg-red-100',
                'is_active' => true,
                'is_featured' => true
            ]
        ];

        // Création des catégories principales
        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Sous-catégories pour Téléphones
        $parent = Category::where('name', 'Téléphones et Smartphones')->first();
        if ($parent) {
            $subCategories = [
                [
                    'name' => 'Smartphones Android',
                    'description' => 'Samsung, Xiaomi, Tecno, Infinix, Oppo',
                    'parent_id' => $parent->id,
                    'is_active' => true
                ],
                [
                    'name' => 'iPhone et Apple',
                    'description' => 'iPhone, Accessoires Apple',
                    'parent_id' => $parent->id,
                    'is_active' => true
                ],
                [
                    'name' => 'Téléphones Basiques',
                    'description' => 'Téléphones non smartphones, téléphones à clapet',
                    'parent_id' => $parent->id,
                    'is_active' => true
                ]
            ];
            foreach ($subCategories as $sub) {
                Category::create($sub);
            }
        }

        // Sous-catégories pour Ordinateurs
        $parent = Category::where('name', 'Ordinateurs et Tablettes')->first();
        if ($parent) {
            $subCategories = [
                [
                    'name' => 'PC Portables',
                    'description' => 'Ordinateurs portables toutes marques',
                    'parent_id' => $parent->id,
                    'is_active' => true
                ],
                [
                    'name' => 'PC Tours',
                    'description' => 'Ordinateurs fixes, postes de travail',
                    'parent_id' => $parent->id,
                    'is_active' => true
                ],
                [
                    'name' => 'Tablettes',
                    'description' => 'iPad, Samsung Galaxy Tab, Huawei',
                    'parent_id' => $parent->id,
                    'is_active' => true
                ]
            ];
            foreach ($subCategories as $sub) {
                Category::create($sub);
            }
        }
    }
}
