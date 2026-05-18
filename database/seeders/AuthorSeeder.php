<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;
use Illuminate\Support\Str;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            ['name' => 'Abraham Rubio',    'email' => 'abraham@yociudadano.mx'],
            ['name' => 'Jonathan Álvarez', 'email' => 'jonathan@yociudadano.mx'],
            ['name' => 'Redacción',        'email' => 'redaccion@yociudadano.mx'],
            ['name' => 'La Verdad',        'email' => null],
        ];

        foreach ($authors as $author) {
            Author::create([
                'name'      => $author['name'],
                'slug'      => Str::slug($author['name']),
                'email'     => $author['email'],
                'is_active' => true,
            ]);
        }
    }
}
