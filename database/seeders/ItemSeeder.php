<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 1.250, 'stock' => 20],
            ['name' => 'Pen', 'price' => 0.300, 'stock' => 50],
            ['name' => 'Pencil', 'price' => 0.150, 'stock' => 30],
            ['name' => 'Eraser', 'price' => 0.200, 'stock' => 15],
            ['name' => 'Folder', 'price' => 0.750, 'stock' => 10],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
