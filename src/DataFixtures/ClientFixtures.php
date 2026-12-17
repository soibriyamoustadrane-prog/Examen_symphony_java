<?php

namespace App\DataFixtures;

use App\Entity\Client;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ClientFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $clients = [
            ['Awa Ndiaye',  '771112233'],
            ['Modou Fall',  '762223344'],
            ['Fatou Sarr',  '783334455'],
            ['Cheikh Ba',   '704445566'],
            ['Khady Gueye', '775556677'],
        ];

        foreach ($clients as $i => [$nom, $telephone]) {
            $client = (new Client())
                ->setNom($nom)
                ->setTelephone($telephone);

            $manager->persist($client);
            $this->addReference('client-' . $i, $client);
        }

        $manager->flush();
    }
}