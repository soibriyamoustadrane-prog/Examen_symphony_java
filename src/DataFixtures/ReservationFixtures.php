<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Materiel;
use App\Entity\Reservation;
use App\Enum\StatutReservation;
use App\Services\ReferenceService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ReservationFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private readonly ReferenceService $referenceService)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // [index client, matériel, quantité, du, au, statut]
        $reservations = [
            [0, MaterielFixtures::CHAISE, 150, '2027-01-09', '2027-01-10', StatutReservation::EN_ATTENTE],
            [1, MaterielFixtures::BACHE,    2, '2027-01-15', '2027-01-18', StatutReservation::EN_ATTENTE],
            [2, MaterielFixtures::SONO,     1, '2027-02-01', '2027-02-01', StatutReservation::CONFIRMEE],
            [3, MaterielFixtures::CHAISE,  80, '2027-01-10', '2027-01-14', StatutReservation::CONFIRMEE],
            [4, MaterielFixtures::CHAISE,  40, '2027-03-01', '2027-03-04', StatutReservation::RENDUE],
        ];

        foreach ($reservations as $i => [$indexClient, $refMateriel, $quantite, $debut, $fin, $statut]) {
            $reservation = (new Reservation())
                ->setReference($this->referenceService->generate($i + 1))
                ->setClient($this->getReference('client-' . $indexClient, Client::class))
                ->setMateriel($this->getReference($refMateriel, Materiel::class))
                ->setQuantite($quantite)
                ->setDateDebut(new \DateTimeImmutable($debut))
                ->setDateFin(new \DateTimeImmutable($fin))
                ->setStatut($statut);

            $manager->persist($reservation);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            MaterielFixtures::class,
            ClientFixtures::class,
        ];
    }
}