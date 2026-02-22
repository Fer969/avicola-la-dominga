<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Recipe;
use Illuminate\Support\Str;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recipes = [
            [
                'title' => 'Shakshuka de La Dominga',
                'content' => 'Huevos pochados en una base de tomate natural, pimientos y especias aromáticas.',
                'image_url' => 'Imagenes/platillo 1.png',
                'nutritional_info' => '250 kcal | Alta Proteína'
            ],
            [
                'title' => 'Ensalada Power Egg',
                'content' => 'Mix de verdes, aguacate y huevo cocido, cargado de grasas saludables y energía.',
                'image_url' => 'Imagenes/platillo 2.png',
                'nutritional_info' => '320 kcal | Bajo en Carbohidratos'
            ],
            [
                'title' => 'Omelette Vitalidad',
                'content' => 'Tortilla esponjosa rellena de espinacas y champiñones perfecta para cerrar el día.',
                'image_url' => 'Imagenes/platillo 3.png',
                'nutritional_info' => '180 kcal | Energía Natural'
            ]
        ];

        foreach ($recipes as $r) {
            $slug = Str::slug($r['title']);
            Recipe::updateOrCreate(
                ['slug' => $slug],
                array_merge($r, [
                    'slug' => $slug,
                    'is_published' => true
                ])
            );
        }
    }
}
