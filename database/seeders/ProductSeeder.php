<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Soft Drinks' => [
                [
                    'name' => 'Coca-Cola',
                    'description' => 'Coca-Cola original taste soft drink.',
                    'price' => 1000,
                    'size_volume' => '500ml',
                    'image' => 'images/products/coca-cola.webp',
                ],
                [
                    'name' => 'Fanta Orange',
                    'description' => 'Orange-flavoured carbonated soft drink.',
                    'price' => 1000,
                    'size_volume' => '500ml',
                    'image' => 'images/products/fanta-orange.webp',
                ],
                [
                    'name' => 'Fanta Passion',
                    'description' => 'Passion-fruit flavoured carbonated soft drink.',
                    'price' => 1000,
                    'size_volume' => '500ml',
                    'image' => null,
                ],
                [
                    'name' => 'Sprite',
                    'description' => 'Lemon-lime flavoured carbonated soft drink.',
                    'price' => 1000,
                    'size_volume' => '500ml',
                    'image' => 'images/products/sprite.webp',
                ],
                [
                    'name' => 'Stoney Tangawizi',
                    'description' => 'Ginger-flavoured carbonated soft drink.',
                    'price' => 1000,
                    'size_volume' => '500ml',
                    'image' => null,
                ],
                [
                    'name' => 'Pepsi',
                    'description' => 'Pepsi carbonated soft drink.',
                    'price' => 1000,
                    'size_volume' => '500ml',
                    'image' => 'images/products/pepsi.webp',
                ],
                [
                    'name' => 'Mirinda Orange',
                    'description' => 'Orange-flavoured carbonated soft drink.',
                    'price' => 1000,
                    'size_volume' => '500ml',
                    'image' => 'images/products/mirinda-orange.webp',
                ],
                [
                    'name' => 'Mirinda Fruity',
                    'description' => 'Fruit-flavoured carbonated soft drink.',
                    'price' => 1000,
                    'size_volume' => '500ml',
                    'image' => 'images/products/mirinda-fruity.webp',
                ],
            ],

            'Liquors' => [
                [
                    'name' => 'Smirnoff Vodka',
                    'description' => 'Smirnoff vodka.',
                    'price' => 25000,
                    'size_volume' => '750ml',
                    'image' => 'images/products/smirnoff-vodka.webp',
                ],
                [
                    'name' => "Gordon's Gin",
                    'description' => "Gordon's London Dry Gin.",
                    'price' => 30000,
                    'size_volume' => '750ml',
                    'image' => null,
                ],
                [
                    'name' => 'Johnnie Walker Red Label',
                    'description' => 'Johnnie Walker Red Label blended Scotch whisky.',
                    'price' => 45000,
                    'size_volume' => '750ml',
                    'image' => 'images/products/johnnie-walker-red.webp',
                ],
                [
                    'name' => 'Johnnie Walker Black Label',
                    'description' => 'Johnnie Walker Black Label blended Scotch whisky.',
                    'price' => 85000,
                    'size_volume' => '750ml',
                    'image' => 'images/products/johnnie-walker-black.webp',
                ],
                [
                    'name' => 'Hennessy',
                    'description' => 'Hennessy cognac.',
                    'price' => 120000,
                    'size_volume' => '700ml',
                    'image' => 'images/products/hennessy.webp',
                ],
                [
                    'name' => 'Captain Morgan',
                    'description' => 'Captain Morgan Original Spiced Rum.',
                    'price' => 35000,
                    'size_volume' => '750ml',
                    'image' => 'images/products/captain-morgan.webp',
                ],
            ],

            'Wine' => [
                [
                    'name' => 'Four Cousins Red',
                    'description' => 'Four Cousins red wine.',
                    'price' => 18000,
                    'size_volume' => '750ml',
                    'image' => 'images/products/four-cousins-red.webp',
                ],
                [
                    'name' => 'Four Cousins White',
                    'description' => 'Four Cousins white wine.',
                    'price' => 18000,
                    'size_volume' => '750ml',
                    'image' => 'images/products/four-cousins-white.webp',
                ],
                [
                    'name' => 'Four Cousins Rosé',
                    'description' => 'Four Cousins rosé wine.',
                    'price' => 18000,
                    'size_volume' => '750ml',
                    'image' => 'images/products/four-cousins-rose.webp',
                ],
                [
                    'name' => 'Drostdy-Hof Red',
                    'description' => 'Drostdy-Hof red wine.',
                    'price' => 20000,
                    'size_volume' => '750ml',
                    'image' => 'images/products/drostdy-hof-red.webp',
                ],
                [
                    'name' => 'Drostdy-Hof White',
                    'description' => 'Drostdy-Hof white wine.',
                    'price' => 20000,
                    'size_volume' => '750ml',
                    'image' => 'images/products/drostdy-hof-white.webp',
                ],
            ],
        ];

        foreach ($categories as $categoryName => $products) {
            $category = Category::where('name', $categoryName)->firstOrFail();

            foreach ($products as $product) {
                $image = $product['image'];
                unset($product['image']);

                $record = [
                    'category_id' => $category->id,
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'size_volume' => $product['size_volume'],
                    'is_available' => true,
                    'is_active' => true,
                ];

                if ($image !== null) {
                    $record['image'] = $image;
                }

                Product::updateOrCreate(
                    ['name' => $product['name']],
                    $record
                );
            }
        }
    }
}
