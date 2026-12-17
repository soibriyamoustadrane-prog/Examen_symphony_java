<?php

namespace App\DataFixtures;

use App\Entity\Materiel;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class MaterielFixtures extends Fixture
{
    public const CHAISE = 'materiel-chaise';
    public const BACHE  = 'materiel-bache';
    public const SONO   = 'materiel-sono';

    public function load(ObjectManager $manager): void
    {
        $materiels = [
            self::CHAISE => 'Chaise',
            self::BACHE  => 'Bâche',
            self::SONO   => 'Sono',
        ];

        foreach ($materiels as $reference => $libelle) {
            $materiel = (new Materiel())->setLibelle($libelle);
            $manager->persist($materiel);
            $this->addReference($reference, $materiel);
        }

        $manager->flush();
    }
}