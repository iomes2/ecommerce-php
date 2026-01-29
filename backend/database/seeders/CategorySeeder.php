<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{

    public function run(): void
    {
        $categories = [
            [
                'name' => 'Eletrônicos',
                'slug' => 'eletronicos',
                'description' => 'Produtos eletrônicos e gadgets',
                'is_active' => true,
            ],
            [
                'name' => 'Roupas',
                'slug' => 'roupas',
                'description' => 'Vestimentas e acessórios',
                'is_active' => true,
            ],
            [
                'name' => 'Casa e Jardim',
                'slug' => 'casa-e-jardim',
                'description' => 'Itens para casa e jardim',
                'is_active' => true,
            ],
            [
                'name' => 'Livros',
                'slug' => 'livros',
                'description' => 'Livros e literatura',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
