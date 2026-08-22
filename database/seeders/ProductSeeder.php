<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $vendor = Vendor::where('email', 'vendor@test.com')->first();

        if (!$vendor) {
            $this->command->error('Vendor not found! Please run AdminUserSeeder first.');
            return;
        }

        $products = [
            // ============================================
            // SMARTPHONES ANDROID
            // ============================================
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'description' => 'Smartphone Samsung Galaxy S24 Ultra 256GB, écran 6.8 pouces, appareil photo 200MP, batterie 5000mAh. Couleur noir.',
                'price' => 1250000,
                'compare_price' => 1450000,
                'stock' => 15,
                'min_stock' => 3,
                'sku' => 'SAMS24ULT-001',
                'category' => 'Smartphones Android',
                'is_featured' => true
            ],
            [
                'name' => 'Xiaomi Redmi Note 13 Pro',
                'description' => 'Smartphone Xiaomi Redmi Note 13 Pro 256GB, écran 6.67 pouces AMOLED, appareil 200MP, batterie 5000mAh. Livré avec chargeur 67W.',
                'price' => 350000,
                'compare_price' => 420000,
                'stock' => 25,
                'min_stock' => 5,
                'sku' => 'XIAOMI13PRO-001',
                'category' => 'Smartphones Android',
                'is_featured' => true
            ],
            [
                'name' => 'Tecno Camon 20 Pro',
                'description' => 'Smartphone Tecno Camon 20 Pro 256GB, écran 6.67 pouces, appareil photo 64MP, batterie 5000mAh. Couleur blanc.',
                'price' => 250000,
                'compare_price' => null,
                'stock' => 30,
                'min_stock' => 5,
                'sku' => 'TECNO20PRO-001',
                'category' => 'Smartphones Android',
                'is_featured' => false
            ],
            [
                'name' => 'Infinix Zero 30',
                'description' => 'Smartphone Infinix Zero 30 256GB, écran 6.78 pouces AMOLED 120Hz, appareil 108MP, batterie 5000mAh. Garantie 1 an.',
                'price' => 280000,
                'compare_price' => 320000,
                'stock' => 20,
                'min_stock' => 4,
                'sku' => 'INFINIX30-001',
                'category' => 'Smartphones Android',
                'is_featured' => false
            ],
            [
                'name' => 'Oppo Reno 11',
                'description' => 'Smartphone Oppo Reno 11 256GB, écran 6.7 pouces AMOLED, appareil 64MP, batterie 4800mAh. Charge rapide 67W.',
                'price' => 320000,
                'compare_price' => null,
                'stock' => 18,
                'min_stock' => 3,
                'sku' => 'OPPO11-001',
                'category' => 'Smartphones Android',
                'is_featured' => false
            ],

            // ============================================
            // iPHONE ET APPLE
            // ============================================
            [
                'name' => 'iPhone 15 Pro Max',
                'description' => 'iPhone 15 Pro Max 256GB, écran 6.7 pouces Super Retina XDR, puce A17 Pro, appareil 48MP, titane. Couleur titane naturel.',
                'price' => 1800000,
                'compare_price' => 2000000,
                'stock' => 10,
                'min_stock' => 2,
                'sku' => 'IP15PM-001',
                'category' => 'iPhone et Apple',
                'is_featured' => true
            ],
            [
                'name' => 'iPhone 15 Plus',
                'description' => 'iPhone 15 Plus 128GB, écran 6.7 pouces Super Retina XDR, puce A16, appareil 48MP. Couleur noir.',
                'price' => 950000,
                'compare_price' => 1100000,
                'stock' => 12,
                'min_stock' => 3,
                'sku' => 'IP15P-001',
                'category' => 'iPhone et Apple',
                'is_featured' => false
            ],

            // ============================================
            // PC PORTABLES
            // ============================================
            [
                'name' => 'HP Pavilion 15',
                'description' => 'PC Portable HP Pavilion 15, Intel Core i7, 16GB RAM, SSD 512GB, écran 15.6 pouces Full HD. Windows 11. Couleur argent.',
                'price' => 650000,
                'compare_price' => 750000,
                'stock' => 12,
                'min_stock' => 3,
                'sku' => 'HP15-001',
                'category' => 'PC Portables',
                'is_featured' => true
            ],
            [
                'name' => 'Dell Inspiron 16',
                'description' => 'PC Portable Dell Inspiron 16, AMD Ryzen 7, 16GB RAM, SSD 1To, écran 16 pouces Full HD+. Windows 11 Pro.',
                'price' => 780000,
                'compare_price' => null,
                'stock' => 8,
                'min_stock' => 2,
                'sku' => 'DELL16-001',
                'category' => 'PC Portables',
                'is_featured' => false
            ],
            [
                'name' => 'MacBook Air M2',
                'description' => 'MacBook Air avec puce M2, 8GB RAM, SSD 256GB, écran 13.6 pouces Retina, batterie longue durée. Couleur gris.',
                'price' => 950000,
                'compare_price' => 1050000,
                'stock' => 8,
                'min_stock' => 2,
                'sku' => 'MBAIRM2-001',
                'category' => 'PC Portables',
                'is_featured' => true
            ],

            // ============================================
            // PC TOURS
            // ============================================
            [
                'name' => 'PC Tour Gaming Acer Nitro',
                'description' => 'Acer Nitro gaming, Intel Core i7, NVIDIA GeForce RTX 4060, 32GB RAM, SSD 1To. Parfait pour le gaming et le montage.',
                'price' => 1200000,
                'compare_price' => 1400000,
                'stock' => 6,
                'min_stock' => 1,
                'sku' => 'ACERNG-001',
                'category' => 'PC Tours',
                'is_featured' => true
            ],

            // ============================================
            // TABLETTES
            // ============================================
            [
                'name' => 'iPad 10ème Génération',
                'description' => 'iPad 10ème génération 64GB, écran 10.9 pouces Liquid Retina, puce A14, Wi-Fi. Couleur bleu.',
                'price' => 480000,
                'compare_price' => 550000,
                'stock' => 10,
                'min_stock' => 2,
                'sku' => 'IPAD10-001',
                'category' => 'Tablettes',
                'is_featured' => false
            ],
            [
                'name' => 'Samsung Galaxy Tab S9',
                'description' => 'Tablette Samsung Galaxy Tab S9 128GB, écran 11 pouces Dynamic AMOLED, S-Pen inclus, IP68.',
                'price' => 520000,
                'compare_price' => null,
                'stock' => 8,
                'min_stock' => 2,
                'sku' => 'SGTABS9-001',
                'category' => 'Tablettes',
                'is_featured' => false
            ],

            // ============================================
            // ACCESSOIRES INFORMATIQUES
            // ============================================
            [
                'name' => 'Souris Gamer Logitech G502',
                'description' => 'Souris gaming Logitech G502 HERO, capteur 25600 DPI, 11 boutons programmables, RGB.',
                'price' => 55000,
                'compare_price' => null,
                'stock' => 25,
                'min_stock' => 5,
                'sku' => 'LOG502-001',
                'category' => 'Accessoires Informatiques',
                'is_featured' => false
            ],
            [
                'name' => 'Clavier Mécanique Redragon',
                'description' => 'Clavier gaming Redragon K530, switches mécaniques, RGB, Bluetooth/USB-C, compact 60%.',
                'price' => 45000,
                'compare_price' => null,
                'stock' => 20,
                'min_stock' => 4,
                'sku' => 'RED530-001',
                'category' => 'Accessoires Informatiques',
                'is_featured' => false
            ],
            [
                'name' => 'Hub USB-C 7-en-1',
                'description' => 'Hub USB-C 7 ports: HDMI, USB 3.0 x3, SD/TF, RJ45. Compatible Mac et PC.',
                'price' => 25000,
                'compare_price' => null,
                'stock' => 30,
                'min_stock' => 5,
                'sku' => 'USBHUB-001',
                'category' => 'Accessoires Informatiques',
                'is_featured' => false
            ],

            // ============================================
            // PÉRIPHÉRIQUES AUDIO
            // ============================================
            [
                'name' => 'Casque Sony WH-1000XM5',
                'description' => 'Casque audio Sony WH-1000XM5, réduction de bruit active, autonomie 30h, Bluetooth 5.2. Noir.',
                'price' => 280000,
                'compare_price' => 320000,
                'stock' => 12,
                'min_stock' => 3,
                'sku' => 'SONYXM5-001',
                'category' => 'Périphériques Audio',
                'is_featured' => true
            ],
            [
                'name' => 'Écouteurs JBL Tune 130NC',
                'description' => 'Écouteurs JBL Tune 130NC, réduction de bruit active, étanches IPX4, autonomie 40h.',
                'price' => 75000,
                'compare_price' => null,
                'stock' => 20,
                'min_stock' => 4,
                'sku' => 'JBL130-001',
                'category' => 'Périphériques Audio',
                'is_featured' => false
            ],
            [
                'name' => 'Enceinte Bluetooth JBL Charge 5',
                'description' => 'Enceinte Bluetooth JBL Charge 5, étanche IP67, autonomie 20h, puissance 40W. Noir.',
                'price' => 120000,
                'compare_price' => 150000,
                'stock' => 15,
                'min_stock' => 3,
                'sku' => 'JBLCH5-001',
                'category' => 'Périphériques Audio',
                'is_featured' => false
            ],

            // ============================================
            // STOCKAGE ET MÉMOIRE
            // ============================================
            [
                'name' => 'SSD Samsung 990 Pro 1To',
                'description' => 'SSD Samsung 990 Pro NVMe M.2, 1To, PCIe 4.0, vitesse 7450/6900 MB/s.',
                'price' => 120000,
                'compare_price' => null,
                'stock' => 20,
                'min_stock' => 4,
                'sku' => 'SAM990-001',
                'category' => 'Stockage et Mémoire',
                'is_featured' => false
            ],
            [
                'name' => 'Disque Dur Externe 2To',
                'description' => 'Disque dur externe Seagate Expansion 2To, USB 3.0, portable. Noir.',
                'price' => 65000,
                'compare_price' => null,
                'stock' => 25,
                'min_stock' => 5,
                'sku' => 'SEA2T-001',
                'category' => 'Stockage et Mémoire',
                'is_featured' => false
            ],

            // ============================================
            // RÉSEAU ET CONNECTIVITÉ
            // ============================================
            [
                'name' => 'Routeur WiFi 6 TP-Link',
                'description' => 'Routeur WiFi 6 TP-Link Archer AX50, double bande 2.4GHz/5GHz, vitesse 3000Mbps.',
                'price' => 85000,
                'compare_price' => null,
                'stock' => 15,
                'min_stock' => 3,
                'sku' => 'TPLAX50-001',
                'category' => 'Réseau et Connectivité',
                'is_featured' => false
            ],
            [
                'name' => 'Câble Ethernet 10m',
                'description' => 'Câble réseau Ethernet Cat6, 10 mètres, blindé, RJ45, compatible Gigabit.',
                'price' => 8000,
                'compare_price' => null,
                'stock' => 50,
                'min_stock' => 10,
                'sku' => 'ETHCAT6-001',
                'category' => 'Réseau et Connectivité',
                'is_featured' => false
            ],

            // ============================================
            // ACCESSOIRES TÉLÉPHONIE
            // ============================================
            [
                'name' => 'Coque Samsung S24 Ultra',
                'description' => 'Coque de protection Samsung Galaxy S24 Ultra, anti-choc, transparente, avec bord renforcé.',
                'price' => 8000,
                'compare_price' => null,
                'stock' => 40,
                'min_stock' => 8,
                'sku' => 'COQSS24-001',
                'category' => 'Accessoires Téléphonie',
                'is_featured' => false
            ],
            [
                'name' => 'Chargeur Rapide 65W',
                'description' => 'Chargeur USB-C 65W avec câble intégré, compatible PD 3.0 et QC 4.0. Pour téléphones et PC portables.',
                'price' => 25000,
                'compare_price' => null,
                'stock' => 30,
                'min_stock' => 6,
                'sku' => 'CHG65W-001',
                'category' => 'Accessoires Téléphonie',
                'is_featured' => false
            ],
            [
                'name' => 'Protecteur d\'Écran iPhone 15',
                'description' => 'Protecteur d\'écran en verre trempé pour iPhone 15/15 Plus, anti-rayures, 9H dureté, livré avec kit installation.',
                'price' => 6000,
                'compare_price' => null,
                'stock' => 50,
                'min_stock' => 10,
                'sku' => 'PROTIP15-001',
                'category' => 'Accessoires Téléphonie',
                'is_featured' => false
            ],

            // ============================================
            // GAMING
            // ============================================
            [
                'name' => 'Manette PlayStation 5',
                'description' => 'Manette sans fil PlayStation 5 DualSense, retour haptique, gâchettes adaptatives, Bluetooth. Blanche.',
                'price' => 65000,
                'compare_price' => null,
                'stock' => 12,
                'min_stock' => 3,
                'sku' => 'PS5CTRL-001',
                'category' => 'Gaming et Divertissement',
                'is_featured' => false
            ],
            [
                'name' => 'Casque Gaming HyperX Cloud II',
                'description' => 'Casque gaming HyperX Cloud II, son surround 7.1, micro amovible, compatible PC/PS5/Xbox.',
                'price' => 95000,
                'compare_price' => 110000,
                'stock' => 10,
                'min_stock' => 2,
                'sku' => 'HXCLOUD2-001',
                'category' => 'Gaming et Divertissement',
                'is_featured' => false
            ]
        ];

        foreach ($products as $productData) {
            $category = Category::where('name', $productData['category'])->first();

            Product::create([
                'vendor_id' => $vendor->id,
                'category_id' => $category ? $category->id : null,
                'name' => $productData['name'],
                'description' => $productData['description'],
                'price' => $productData['price'],
                'compare_price' => $productData['compare_price'] ?? null,
                'stock' => $productData['stock'],
                'min_stock' => $productData['min_stock'],
                'sku' => $productData['sku'],
                'is_active' => true,
                'is_featured' => $productData['is_featured'] ?? false,
                'image' => null,
                'views' => rand(20, 800),
                'sales_count' => rand(2, 150),
                'rating' => rand(35, 50) / 10,
                'rating_count' => rand(1, 30)
            ]);
        }

        $imageDir = public_path('storage/products');
        if (!is_dir($imageDir)) {
            mkdir($imageDir, 0777, true);
        }

        $productImages = [
            'products/smartwatch-elite.svg',
            'products/smartwatch-elite-detail.svg',
        ];

        foreach ($productImages as $imagePath) {
            $filePath = public_path('storage/' . $imagePath);
            $directory = dirname($filePath);
            if (!is_dir($directory)) {
                mkdir($directory, 0777, true);
            }

            if (!file_exists($filePath)) {
                $svg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 900 900" role="img" aria-label="Smartwatch Elite Pro">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#f8fafc"/>
      <stop offset="100%" stop-color="#e2e8f0"/>
    </linearGradient>
    <linearGradient id="accent" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#f59e0b"/>
      <stop offset="100%" stop-color="#f97316"/>
    </linearGradient>
  </defs>
  <rect width="900" height="900" fill="url(#bg)"/>
  <rect x="110" y="120" width="680" height="640" rx="42" fill="#f1f5f9"/>
  <rect x="170" y="180" width="560" height="520" rx="30" fill="#f8fafc"/>
  <circle cx="450" cy="420" r="170" fill="#dbeafe"/>
  <rect x="350" y="255" width="200" height="330" rx="28" fill="#0f172a"/>
  <rect x="335" y="318" width="230" height="204" rx="20" fill="url(#accent)"/>
  <rect x="380" y="240" width="140" height="60" rx="18" fill="#0f172a"/>
  <rect x="290" y="640" width="320" height="35" rx="17" fill="#0f172a"/>
  <rect x="245" y="705" width="410" height="30" rx="15" fill="url(#accent)"/>
  <text x="370" y="390" font-family="Arial, sans-serif" font-size="42" font-weight="700" fill="#0f172a">SMART</text>
  <text x="365" y="440" font-family="Arial, sans-serif" font-size="42" font-weight="700" fill="#0f172a">WATCH</text>
</svg>
SVG;

                if (str_contains($imagePath, 'detail')) {
                    $svg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 900 900" role="img" aria-label="Smartwatch Elite Pro detail">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#f59e0b"/>
      <stop offset="100%" stop-color="#f97316"/>
    </linearGradient>
  </defs>
  <rect width="900" height="900" fill="url(#bg)"/>
  <rect x="135" y="130" width="630" height="630" rx="40" fill="#f8fafc"/>
  <rect x="210" y="170" width="480" height="530" rx="30" fill="#ffffff"/>
  <rect x="250" y="230" width="400" height="195" rx="22" fill="#e2e8f0"/>
  <rect x="250" y="470" width="400" height="140" rx="25" fill="#0f172a"/>
  <rect x="295" y="255" width="310" height="135" rx="22" fill="url(#bg)"/>
  <rect x="315" y="500" width="270" height="80" rx="16" fill="#f59e0b"/>
  <text x="333" y="285" font-family="Arial, sans-serif" font-size="34" font-weight="700" fill="#0f172a">ELITE</text>
  <text x="300" y="540" font-family="Arial, sans-serif" font-size="30" font-weight="700" fill="#ffffff">AI FITNESS</text>
</svg>
SVG;
                }

                file_put_contents($filePath, $svg);
            }
        }

        $category = Category::where('name', 'Accessoires Téléphonie')->first();

        Product::updateOrCreate(
            ['sku' => 'WATCH-ELITE-001'],
            [
                'vendor_id' => $vendor->id,
                'category_id' => $category ? $category->id : null,
                'name' => 'Smartwatch Elite Pro',
                'description' => 'Smartwatch Elite Pro avec écran AMOLED 1.9 pouces, suivi du sommeil, GPS intégré et autonomie de 7 jours. Design premium pour sport et quotidien.',
                'short_description' => 'Montre connectée premium avec suivi fitness et design élégant.',
                'price' => 240000,
                'compare_price' => 280000,
                'stock' => 18,
                'min_stock' => 4,
                'sku' => 'WATCH-ELITE-001',
                'is_active' => true,
                'is_featured' => true,
                'image' => 'products/smartwatch-elite.svg',
                'images' => [
                    'products/smartwatch-elite.svg',
                    'products/smartwatch-elite-detail.svg',
                ],
                'views' => rand(50, 900),
                'sales_count' => rand(15, 220),
                'rating' => 4.8,
                'rating_count' => rand(25, 120)
            ]
        );

        $this->command->info(count($products) . ' produits high-tech créés avec succès !');
        $this->command->info('Produit visuel ajouté : Smartwatch Elite Pro');
    }
}
