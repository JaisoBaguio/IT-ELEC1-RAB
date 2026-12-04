<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Chicken',
            'Pork',
            'Fish',
            'Vegetables',
            'Noodles',
            'Rice',
            'Side Dish'
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate([
                'name' => $name
            ]);
        }

        $items = [
            [
                'Chicken',
                'Chicken Adobo',
                'Chicken cooked in soy sauce, vinegar and garlic.',
                65, 25
            ],
            [
                'Chicken',
                'Chicken Tinola',
                'Chicken soup with ginger and vegetables.',
                60, 20
            ],
            [
                'Pork',
                'Pork Menudo',
                'Pork stew with potatoes and carrots.',
                70, 20
            ],
            [
                'Pork',
                'Pork Sinigang',
                'Pork in sour tamarind soup.',
                75, 15
            ],
            [
                'Pork',
                'Pork Humba',
                'Visayan-style sweet and savory braised pork.',
                75, 20
            ],
            [
                'Fish',
                'Fried Tilapia',
                'Crispy fried tilapia.',
                65, 15
            ],
            [
                'Vegetables',
                'Pinakbet',
                'Mixed vegetables cooked with shrimp paste.',
                40, 20
            ],
            [
                'Vegetables',
                'Ginisang Monggo',
                'Sauteed mung beans with vegetables.',
                35, 25
            ],
            [
                'Vegetables',
                'Tortang Talong',
                'Grilled eggplant omelette.',
                40, 15
            ],
            [
                'Noodles',
                'Pancit Canton',
                'Stir-fried noodles with vegetables.',
                45, 20
            ],
            [
                'Rice',
                'Steamed Rice',
                'Freshly cooked white rice.',
                15, 50
            ],
            [
                'Side Dish',
                'Lumpiang Shanghai',
                'Crispy Filipino spring rolls.',
                25, 30
            ]
        ];

        foreach ($items as $item) {
            $category = Category::where(
                'name', $item[0]
            )->firstOrFail();

            MenuItem::firstOrCreate(
                ['name' => $item[1]],
                [
                    'category_id' => $category->id,
                    'description' => $item[2],
                    'price' => $item[3],
                    'servings_left' => $item[4],
                    'is_available' => true
                ]
            );
        }
    }
}