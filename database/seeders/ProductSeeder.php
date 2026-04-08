<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->where('email', 'gael@commerceelite.bj')->firstOrFail();

        $products = [
            ['name' => 'Riz parfumé 5kg', 'sku' => 'CE-ALI-001', 'description' => 'Sac de riz parfumé importé', 'purchase_price' => 7200, 'selling_price' => 8500, 'stock_quantity' => 18, 'alert_threshold' => 5, 'unit' => 'sac', 'category' => 'alimentaire', 'is_active' => true],
            ['name' => 'Sucre en poudre 1kg', 'sku' => 'CE-ALI-002', 'description' => 'Sucre blanc raffiné', 'purchase_price' => 700, 'selling_price' => 900, 'stock_quantity' => 40, 'alert_threshold' => 5, 'unit' => 'paquet', 'category' => 'alimentaire', 'is_active' => true],
            ['name' => 'Huile végétale 1L', 'sku' => 'CE-ALI-003', 'description' => 'Huile végétale pour cuisson', 'purchase_price' => 1450, 'selling_price' => 1800, 'stock_quantity' => 22, 'alert_threshold' => 5, 'unit' => 'bouteille', 'category' => 'alimentaire', 'is_active' => true],
            ['name' => 'Tomate concentrée 400g', 'sku' => 'CE-ALI-004', 'description' => 'Boîte de tomate concentrée', 'purchase_price' => 450, 'selling_price' => 600, 'stock_quantity' => 55, 'alert_threshold' => 5, 'unit' => 'boite', 'category' => 'alimentaire', 'is_active' => true],
            ['name' => 'Lait en poudre 400g', 'sku' => 'CE-ALI-005', 'description' => 'Lait entier en poudre', 'purchase_price' => 2100, 'selling_price' => 2600, 'stock_quantity' => 7, 'alert_threshold' => 5, 'unit' => 'boite', 'category' => 'alimentaire', 'is_active' => true],
            ['name' => 'Spaghetti 500g', 'sku' => 'CE-ALI-006', 'description' => 'Pâtes spaghetti', 'purchase_price' => 400, 'selling_price' => 550, 'stock_quantity' => 64, 'alert_threshold' => 5, 'unit' => 'paquet', 'category' => 'alimentaire', 'is_active' => true],
            ['name' => 'Biscuits snack', 'sku' => 'CE-ALI-007', 'description' => 'Biscuits sucrés individuels', 'purchase_price' => 150, 'selling_price' => 250, 'stock_quantity' => 3, 'alert_threshold' => 5, 'unit' => 'paquet', 'category' => 'alimentaire', 'is_active' => true],
            ['name' => 'Eau minérale 1.5L', 'sku' => 'CE-BOI-001', 'description' => 'Bouteille d’eau minérale', 'purchase_price' => 250, 'selling_price' => 350, 'stock_quantity' => 90, 'alert_threshold' => 10, 'unit' => 'bouteille', 'category' => 'boissons', 'is_active' => true],
            ['name' => 'Coca-Cola 50cl', 'sku' => 'CE-BOI-002', 'description' => 'Boisson gazeuse', 'purchase_price' => 350, 'selling_price' => 500, 'stock_quantity' => 48, 'alert_threshold' => 8, 'unit' => 'bouteille', 'category' => 'boissons', 'is_active' => true],
            ['name' => 'Jus d’ananas 1L', 'sku' => 'CE-BOI-003', 'description' => 'Jus de fruit local', 'purchase_price' => 900, 'selling_price' => 1200, 'stock_quantity' => 14, 'alert_threshold' => 5, 'unit' => 'brique', 'category' => 'boissons', 'is_active' => true],
            ['name' => 'Boisson énergétique 33cl', 'sku' => 'CE-BOI-004', 'description' => 'Canette énergisante', 'purchase_price' => 500, 'selling_price' => 700, 'stock_quantity' => 4, 'alert_threshold' => 5, 'unit' => 'canette', 'category' => 'boissons', 'is_active' => true],
            ['name' => 'Eau gazeuse 50cl', 'sku' => 'CE-BOI-005', 'description' => 'Boisson pétillante', 'purchase_price' => 300, 'selling_price' => 450, 'stock_quantity' => 26, 'alert_threshold' => 5, 'unit' => 'bouteille', 'category' => 'boissons', 'is_active' => true],
            ['name' => 'Détergent liquide 1L', 'sku' => 'CE-MEN-001', 'description' => 'Nettoyant multi-usage', 'purchase_price' => 1200, 'selling_price' => 1600, 'stock_quantity' => 17, 'alert_threshold' => 5, 'unit' => 'bouteille', 'category' => 'menager', 'is_active' => true],
            ['name' => 'Savon de lessive', 'sku' => 'CE-MEN-002', 'description' => 'Savon pour linge', 'purchase_price' => 300, 'selling_price' => 450, 'stock_quantity' => 2, 'alert_threshold' => 5, 'unit' => 'piece', 'category' => 'menager', 'is_active' => true],
            ['name' => 'Eau de javel 1L', 'sku' => 'CE-MEN-003', 'description' => 'Désinfectant ménager', 'purchase_price' => 700, 'selling_price' => 950, 'stock_quantity' => 12, 'alert_threshold' => 5, 'unit' => 'bouteille', 'category' => 'menager', 'is_active' => true],
            ['name' => 'Papier toilette x4', 'sku' => 'CE-MEN-004', 'description' => 'Lot de 4 rouleaux', 'purchase_price' => 850, 'selling_price' => 1200, 'stock_quantity' => 30, 'alert_threshold' => 5, 'unit' => 'lot', 'category' => 'menager', 'is_active' => true],
            ['name' => 'Éponge vaisselle', 'sku' => 'CE-MEN-005', 'description' => 'Éponge double face', 'purchase_price' => 120, 'selling_price' => 200, 'stock_quantity' => 75, 'alert_threshold' => 10, 'unit' => 'piece', 'category' => 'menager', 'is_active' => true],
            ['name' => 'Mouchoirs en papier', 'sku' => 'CE-MEN-006', 'description' => 'Boîte de mouchoirs', 'purchase_price' => 500, 'selling_price' => 700, 'stock_quantity' => 6, 'alert_threshold' => 5, 'unit' => 'boite', 'category' => 'menager', 'is_active' => true],
            ['name' => 'Thé citron', 'sku' => 'CE-BOI-006', 'description' => 'Infusion citronnée', 'purchase_price' => 650, 'selling_price' => 900, 'stock_quantity' => 19, 'alert_threshold' => 5, 'unit' => 'boite', 'category' => 'boissons', 'is_active' => true],
            ['name' => 'Maïs en grain 1kg', 'sku' => 'CE-ALI-008', 'description' => 'Maïs sec pour cuisine', 'purchase_price' => 550, 'selling_price' => 750, 'stock_quantity' => 1, 'alert_threshold' => 5, 'unit' => 'paquet', 'category' => 'alimentaire', 'is_active' => true],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['sku' => $product['sku']],
                ['user_id' => $user->id, ...$product]
            );
        }
    }
}
