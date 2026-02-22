<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class CommercialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Categorías
        $catHuevos = Category::firstOrCreate(
            ['slug' => 'huevos-frescos'],
            ['name' => 'Huevos Frescos', 'description' => 'Producción de huevos de la más alta calidad.']
        );

        $catCompost = Category::firstOrCreate(
            ['slug' => 'germinga-compost'],
            ['name' => 'Germinga Compost', 'description' => 'Abono orgánico premium.']
        );

        // Productos
        $products = [
            [
                'category_id' => $catHuevos->id,
                'name' => 'Bandeja de Huevos x30',
                'description' => '30 huevos frescos de primera calidad, seleccionados y empacados.',
                'price' => 15000,
                'image_url' => 'Imagenes/Fotos Editadas/AAx30 EST/2789.jpg',
                'attributes' => ['cantidad' => 30, 'tipo' => 'AA']
            ],
            [
                'category_id' => $catHuevos->id,
                'name' => 'Bandeja de Huevos x15',
                'description' => '15 unidades de huevos frescos, el tamaño justo para el consumo diario.',
                'price' => 8000,
                'image_url' => 'Imagenes/Fotos Editadas/Ax15 AMR/2840.jpg',
                'attributes' => ['cantidad' => 15, 'tipo' => 'A']
            ],
            [
                'category_id' => $catCompost->id,
                'name' => 'Germinga Compost',
                'description' => 'Transformamos los residuos orgánicos en vida. Un producto sostenible.',
                'price' => 25000,
                'image_url' => 'Imagenes/logo-germinga.png',
                'attributes' => ['peso' => '25kg']
            ],
            [
                'category_id' => $catHuevos->id,
                'name' => 'Huevos Elite x12',
                'description' => 'Seleccionados meticulosamente para quienes no aceptan menos que la perfección.',
                'price' => 12000,
                'image_url' => 'Imagenes/Fotos Editadas/Elite x 12 EST/2824.jpg',
                'attributes' => ['cantidad' => 12, 'tipo' => 'Elite']
            ],
            [
                'category_id' => $catHuevos->id,
                'name' => 'Bandeja de Huevos AAx30',
                'description' => 'Bandeja de 30 unidades con el balance perfecto entre tamaño y nutrición.',
                'price' => 16000,
                'image_url' => 'Imagenes/Fotos Editadas/Ax30 AMR/2867.jpg',
                'attributes' => ['cantidad' => 30, 'tipo' => 'AA']
            ],
            [
                'category_id' => $catHuevos->id,
                'name' => 'Estuche de Huevos x12',
                'description' => 'El formato ideal para el consumo semanal. Protegidos y listos para nutrir.',
                'price' => 7000,
                'image_url' => 'Imagenes/Fotos Editadas/Ax12 - AAx12/2736.jpg',
                'attributes' => ['cantidad' => 12, 'tipo' => 'A']
            ],
            [
                'category_id' => $catHuevos->id,
                'name' => 'Estuche de Huevos x6',
                'description' => 'Perfecto para quienes viven solos o necesitan un suministro pequeño.',
                'price' => 4000,
                'image_url' => 'Imagenes/Fotos Editadas/Ax6/2763.jpg',
                'attributes' => ['cantidad' => 6, 'tipo' => 'A']
            ],
            [
                'category_id' => $catHuevos->id,
                'name' => 'Huevo a Granel',
                'description' => 'Suministro constante y de alta calidad para reposterías y restaurantes.',
                'price' => 450,
                'image_url' => 'Imagenes/Fotos Editadas/Huevo a granel/2895.jpg',
                'attributes' => ['unidad' => 'Por mayor']
            ],
        ];

        foreach ($products as $p) {
            $slug = Str::slug($p['name']);
            Product::updateOrCreate(
                ['slug' => $slug],
                array_merge($p, [
                    'slug' => $slug,
                    'stock' => 100,
                    'is_active' => true
                ])
            );
        }
    }
}
