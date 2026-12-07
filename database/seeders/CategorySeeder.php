<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Sacs à main', 'description' => 'Sacs à main élégants en cuir véritable et finitions de luxe.'],
            ['name' => 'Sacs à bandoulière', 'description' => 'Sacs pratiques et chics pour un usage quotidien.'],
            ['name' => 'Pochettes de soirée', 'description' => 'Pochettes raffinées pour événements et cérémonies.'],
            ['name' => 'Sacs cabas (Tote Bags)', 'description' => 'Grands sacs spacieux pour le travail et les déplacements.'],
            ['name' => 'Sacs à dos chic', 'description' => 'Sacs à dos modernes alliant confort et élégance.'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}