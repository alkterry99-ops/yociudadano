<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Sociedad',        'color' => '#3B82F6'],
            ['name' => 'Gobierno',        'color' => '#E85D04'],
            ['name' => 'Cultura',         'color' => '#8B5CF6'],
            ['name' => 'Medioambiente',   'color' => '#10B981'],
            ['name' => 'Comunidades',     'color' => '#F59E0B'],
            ['name' => 'Soluciones',      'color' => '#06B6D4'],
            ['name' => 'Investigaciones', 'color' => '#EF4444'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name'      => $cat['name'],
                'slug'      => Str::slug($cat['name']),
                'color'     => $cat['color'],
                'is_active' => true,
            ]);
        }
    }
}
