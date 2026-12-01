<?php

namespace App\DataFixtures;

use App\DataFixtures\Faker\WineProvider;
use App\Entity\Wine;
use Cocur\Slugify\Slugify;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class WineFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('en_EN');
        $faker->addProvider(new WineProvider($faker));

        $extraData = [
            "bio" => true,
            "alcohol level" => 0.13,
            "rate" => 97,
        ];

        for($i=0;$i<20;$i++) {
            $slugify = new Slugify();
            $wineName = $faker->wineName();
            $country = $faker->wineCountry();   //dump($country);

            $wine = new Wine();
            $wine->setName($wineName);
            $wine->setYear($faker->wineVintage());
            $wine->setGrapes($faker->wineVariety());

            $wine->setCountry($country);
            $wine->setRegion($faker->wineRegion($country));
            $wine->setColor($faker->wineType());

            $wine->setDescription($faker->realText());
            $wine->setPicture($slugify->slugify($wineName).".jpg");
            
            $wine->setPrice(($faker->numberBetween(5,15).( rand(1,2)%2==0 ? "99":"00"))/100);

            $wine->setCapacity(75.00);

            $keys = array_rand($extraData,rand(1,sizeof($extraData)));      //dump($keys);
            $keys = !is_array($keys) ? [$keys] : $keys;
            $extras = array_intersect_key($extraData, array_flip($keys));   //dump($extras);
            $extras = json_encode($extras);                                 //dump($extras);

            if(rand(1,2)%2==0) {
                $wine->setExtra($extras);
            }

            $manager->persist($wine);
        }

        $manager->flush();
    }
}
