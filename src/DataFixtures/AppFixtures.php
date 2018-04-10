<?php
namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager)
    {
        $categories = ['Electronics', 'Books', 'Clothing', 'Home'];
        $catEntities = [];
        foreach ($categories as $name) {
            $cat = new Category();
            $cat->setName($name);
            $cat->setSlug(strtolower($name));
            $manager->persist($cat);
            $catEntities[] = $cat;
        }

        $products = [
            ['Wireless Headphones', 'High quality bluetooth headphones', 59.99, 25, 0],
            ['PHP Programming Book', 'Learn PHP from scratch', 29.99, 50, 1],
            ['Cotton T-Shirt', 'Comfortable cotton t-shirt', 19.99, 100, 2],
            ['Desk Lamp', 'LED desk lamp with adjustable brightness', 34.99, 30, 3],
            ['Mechanical Keyboard', 'Cherry MX switches', 89.99, 15, 0],
            ['JavaScript Guide', 'Modern JavaScript explained', 24.99, 40, 1],
        ];

        foreach ($products as [$name, $desc, $price, $stock, $catIdx]) {
            $p = new Product();
            $p->setName($name)->setDescription($desc)->setPrice($price)->setStock($stock)->setCategory($catEntities[$catIdx]);
            $manager->persist($p);
        }

        $manager->flush();
    }
}
