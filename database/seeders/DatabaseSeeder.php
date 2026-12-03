<?php

namespace Database\Seeders;

use App\Models\Canteen;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $canteens = [
            [
                'name' => 'Kantin Pojok',
                'location' => 'West Corner, Near Lab Building',
                'open_hours' => '07:00 - 16:30',
                'badge_label' => 'Spicy & Savory Specialty',
                'description' => 'Known for bold, spicy seasoning and generous rice portions for hungry students.',
                'flavor_note' => 'Extra savory & spicy house recipe',
            ],
            [
                'name' => 'Kantin Bu Lilik',
                'location' => 'Central Food Court, Stall 02',
                'open_hours' => '06:30 - 15:30',
                'badge_label' => 'Homestyle Taste',
                'description' => 'Authentic comforting home-cooked flavors with rich traditional spices.',
                'flavor_note' => 'Authentic homestyle spice blend',
            ],
            [
                'name' => 'Kantin Family',
                'location' => 'East Campus Plaza, Stall 04',
                'open_hours' => '07:30 - 17:00',
                'badge_label' => 'Fastest Service',
                'description' => 'Quick serving, balanced sweet-savory taste, ideal for short class breaks.',
                'flavor_note' => 'Balanced sweet & savory signature sauce',
            ],
            [
                'name' => 'Kantin Pakde',
                'location' => 'Main Student Center, Stall 01',
                'open_hours' => '07:00 - 17:00',
                'badge_label' => 'Pioneer of Chicken Katsu',
                'description' => 'The campus pioneer of crispy Chicken Katsu and Chicken Fillet with special chili sambal.',
                'flavor_note' => 'Signature crispy crunch & house sambal',
            ],
        ];

        $menuTemplates = [
            // Main Meals (Makanan)
            ['name' => 'Fried Rice (Nasi Goreng)', 'category' => 'Main Meals', 'price' => 12000],
            ['name' => 'Mawut Fried Rice & Noodles', 'category' => 'Main Meals', 'price' => 12000],
            ['name' => 'Soto Tauco Rice Soup', 'category' => 'Main Meals', 'price' => 10000],
            ['name' => 'Betawi Beef Soto with Rice', 'category' => 'Main Meals', 'price' => 10000],
            ['name' => 'Nasi Lengko (Tofu & Tempeh Rice)', 'category' => 'Main Meals', 'price' => 8000],
            ['name' => 'Omelet Rice (Nasi Omlet)', 'category' => 'Main Meals', 'price' => 9000],
            ['name' => 'Grilled Egg Rice (Nasi Telor Bakar)', 'category' => 'Main Meals', 'price' => 9000],
            ['name' => 'Smashed Gizzard & Liver Rice', 'category' => 'Main Meals', 'price' => 13000],
            ['name' => 'Fried / Boiled Kwetiau Noodles', 'category' => 'Main Meals', 'price' => 12000],
            ['name' => 'Tek-Tek Fried / Boiled Noodles', 'category' => 'Main Meals', 'price' => 12000],
            ['name' => 'Chicken Katsu with Rice', 'category' => 'Main Meals', 'price' => 13000],
            ['name' => 'Chicken Fillet with Rice', 'category' => 'Main Meals', 'price' => 13000],
            ['name' => 'Smashed Crispy Chicken (Ayam Geprek)', 'category' => 'Main Meals', 'price' => 13000],
            ['name' => 'Grilled Chicken with Rice (Ayam Bakar)', 'category' => 'Main Meals', 'price' => 13000],
            ['name' => 'Ayam Penyet with Sambal & Rice', 'category' => 'Main Meals', 'price' => 13000],
            ['name' => 'Ketoprak (Peanut Sauce Rice Cake)', 'category' => 'Main Meals', 'price' => 8000],
            ['name' => 'Spicy Seblak Bowl', 'category' => 'Main Meals', 'price' => 10000],
            ['name' => 'Gado-Gado (Indonesian Salad)', 'category' => 'Main Meals', 'price' => 8000],
            ['name' => 'Chicken Noodles (Mie Ayam)', 'category' => 'Main Meals', 'price' => 8000],
            ['name' => 'Meatball Soup (Bakso)', 'category' => 'Main Meals', 'price' => 8000],
            ['name' => 'Indomie Fried / Boiled Special', 'category' => 'Main Meals', 'price' => 10000],

            // Snacks (Cemilan)
            ['name' => 'Tempeh Mendoan', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Vegetable Fritters (Bakwan)', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Crispy Fried Tofu', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Crispy Tapioca (Cireng)', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Fried Dumplings (Pangsit)', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Batagor (Fried Fish Dumpling)', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Steamed Siomay', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Grilled Sausage (Sosis Bakar)', 'category' => 'Snacks', 'price' => 5000],
            ['name' => 'Chicken & Egg Martabak', 'category' => 'Snacks', 'price' => 8000],

            // Drinks (Minuman)
            ['name' => 'Iced / Hot Orange Juice', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Iced / Hot Sweet Tea', 'category' => 'Drinks', 'price' => 3000],
            ['name' => 'Iced / Hot Milk', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Iced / Hot Black Coffee', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Iced / Hot Dancow Milk', 'category' => 'Drinks', 'price' => 7000],
            ['name' => 'Iced Good Day Freeze', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Iced Beng-Beng Chocolate', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Iced Nutrisari Fruit Drink', 'category' => 'Drinks', 'price' => 5000],
            ['name' => 'Mineral Water Bottle', 'category' => 'Drinks', 'price' => 4000],
        ];

        foreach ($canteens as $canteenData) {
            $flavorNote = $canteenData['flavor_note'];
            unset($canteenData['flavor_note']);

            $canteen = Canteen::create([
                ...$canteenData,
                'slug' => Str::slug($canteenData['name']),
                'is_open' => true,
            ]);

            foreach ($menuTemplates as $item) {
                Menu::create([
                    'canteen_id' => $canteen->id,
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'description' => $canteen->name . ' style — ' . $flavorNote . '.',
                    'price' => $item['price'],
                    'is_available' => true,
                ]);
            }
        }
    }
}