<?php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $products = [
            [
                'name' => 'Laptop Pro',
                'description' => 'High-performance laptop for professionals',
                'price' => '1299.99',
                'stock' => 15
            ],
            [
                'name' => 'Wireless Mouse',
                'description' => 'Ergonomic wireless mouse with long battery life',
                'price' => '29.99',
                'stock' => 50
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'RGB mechanical keyboard with blue switches',
                'price' => '89.99',
                'stock' => 25
            ],
            [
                'name' => 'USB-C Hub',
                'description' => '7-in-1 USB-C hub with HDMI and ethernet',
                'price' => '49.99',
                'stock' => 30
            ],
            [
                'name' => 'Smartphone',
                'description' => 'Latest flagship smartphone with 5G',
                'price' => '899.99',
                'stock' => 8
            ],
            [
                'name' => 'Tablet',
                'description' => '10-inch tablet perfect for work and entertainment',
                'price' => '399.99',
                'stock' => 20
            ],
            [
                'name' => 'Headphones',
                'description' => 'Noise-cancelling over-ear headphones',
                'price' => '199.99',
                'stock' => 12
            ],
            [
                'name' => 'Monitor',
                'description' => '27-inch 4K monitor with USB-C connectivity',
                'price' => '349.99',
                'stock' => 18
            ]
        ];

        foreach ($products as $productData) {
            $product = new Product();
            $product->setName($productData['name']);
            $product->setDescription($productData['description']);
            $product->setPrice($productData['price']);
            $product->setStock($productData['stock']);

            $manager->persist($product);
        }

        $manager->flush();
    }
}
