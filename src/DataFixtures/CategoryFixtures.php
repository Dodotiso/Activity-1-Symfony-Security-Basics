<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = [
            'Electronics & Gadgets',
            'Home & Furniture',
            'Clothing & Apparel',
            'Sports & Outdoors',
            'Health & Beauty',
            'Books & Stationery',
            'Pet Supplies',
            'Toys & Games',
            'Automotive',
            'Groceries'
        ];

        foreach ($categories as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);
        }

        $manager->flush();
    }
}
