<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        $data = [];

        for($i=0;$i<5;$i++) {
            $data[] = [
                "login" => $faker->unique()->userName(),
                "roles" => ["ROLE_ADMIN"],
                "password" => "epfc",
                "firstname" => $faker->firstName(),
                "lastname" => $faker->lastName(),
            ];
        }

        for($i=0;$i<15;$i++) {
            $data[] = [
                "login" => $faker->unique()->userName(),
                "roles" => ["ROLE_USER"],
                "password" => "epfc",
                "firstname" => $faker->firstName(),
                "lastname" => $faker->lastName(),
            ];
        }

        foreach($data as $row) {
            $user = new User();
            $user->setLogin($row["login"]);
            $user->setRoles($row["roles"]);
            $user->setPassword($this->passwordHasher->hashPassword($user,$row["password"]));
            $user->setFirstname($row["firstname"]);
            $user->setLastname($row["lastname"]);

            $manager->persist($user);
        }

        $manager->flush();
    }
}
