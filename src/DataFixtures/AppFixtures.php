<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Example fixture template.
        // Update this file to create and persist your entities, e.g. App\Entity\User

        // $user = new \App\Entity\User();
        // $user->setEmail('admin@example.com');
        // $user->setPassword('...');
        // $manager->persist($user);

        // $manager->flush();
    }
}
