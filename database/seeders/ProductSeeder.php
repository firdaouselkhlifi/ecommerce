<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Sac Royale Cuir Noir',
                'description' => 'Sac à main structuré en cuir pleine fleur avec fermoir doré.',
                'price' => 450.00,
                'stock' => 15,
                'category_id' => 1,
            ],
            [
                'name' => 'Bandoulière Élégance Beige',
                'description' => 'Sac à bandoulière léger avec chaîne métallique ajustable.',
                'price' => 320.00,
                'stock' => 25,
                'category_id' => 2,
            ],
            [
                'name' => 'Pochette Soirée Dorée',
                'description' => 'Pochette satinée avec détails brillants idéale pour les soirées.',
                'price' => 280.00,
                'stock' => 10,
                'category_id' => 3,
            ],
            [
                'name' => 'Cabas Business Camel',
                'description' => 'Grand sac cabas pouvant contenir un ordinateur portable 15 pouces.',
                'price' => 520.00,
                'stock' => 12,
                'category_id' => 4,
            ],
            [
                'name' => 'Sac à dos Urbain Bordeaux',
                'description' => 'Sac à dos compact en similicuir premium résistant à l\'eau.',
                'price' => 390.00,
                'stock' => 18,
                'category_id' => 5,
            ],
            [
                'name' => 'Mini Sac Classique Blanc',
                'description' => 'Mini sac tendance avec poignée supérieure et bandoulière amovible.',
                'price' => 340.00,
                'stock' => 20,
                'category_id' => 1,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}