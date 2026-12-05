<?php

namespace Database\Seeders;

use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('arkato.equipment') as $item) {
            Equipment::updateOrCreate(
                ['source' => $item['source']],
                [
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'brand' => $item['brand'],
                    'type' => $item['type'],
                    'power' => $item['power'],
                    'payload' => $item['payload'],
                    'units' => $item['units'],
                    'image' => $item['image'],
                ],
            );
        }
    }
}
