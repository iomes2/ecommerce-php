<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{

    public function run(): void
    {
        $electronics = Category::where('slug', 'eletronicos')->first();
        $clothes = Category::where('slug', 'roupas')->first();
        $home = Category::where('slug', 'casa-e-jardim')->first();
        $books = Category::where('slug', 'livros')->first();

        $products = [
            [
                'name' => 'Smartphone Samsung Galaxy',
                'slug' => 'smartphone-samsung-galaxy',
                'description' => 'Smartphone Android com 128GB de armazenamento',
                'short_description' => 'Smartphone moderno e eficiente',
                'price' => 899.99,
                'stock_quantity' => 50,
                'category_id' => $electronics->id,
                'sku' => 'SM-GALAXY-001',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Notebook Dell Inspiron',
                'slug' => 'notebook-dell-inspiron',
                'description' => 'Notebook para uso profissional com 8GB RAM',
                'short_description' => 'Notebook performático',
                'price' => 1499.99,
                'stock_quantity' => 25,
                'category_id' => $electronics->id,
                'sku' => 'NB-DELL-001',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Camiseta Basic',
                'slug' => 'camiseta-basic',
                'description' => 'Camiseta 100% algodão em várias cores',
                'short_description' => 'Camiseta confortável',
                'price' => 29.99,
                'stock_quantity' => 100,
                'category_id' => $clothes->id,
                'sku' => 'CAM-BASIC-001',
                'is_active' => true,
            ],
            [
                'name' => 'Mesa de Jantar',
                'slug' => 'mesa-de-jantar',
                'description' => 'Mesa de jantar em madeira para 6 pessoas',
                'short_description' => 'Mesa elegante e resistente',
                'price' => 599.99,
                'stock_quantity' => 15,
                'category_id' => $home->id,
                'sku' => 'MES-JAN-001',
                'is_active' => true,
            ],
            [
                'name' => 'Clean Code',
                'slug' => 'clean-code',
                'description' => 'Livro sobre boas práticas de programação',
                'short_description' => 'Guia essencial para desenvolvedores',
                'price' => 79.99,
                'stock_quantity' => 30,
                'category_id' => $books->id,
                'sku' => 'LIV-CLEAN-001',
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
