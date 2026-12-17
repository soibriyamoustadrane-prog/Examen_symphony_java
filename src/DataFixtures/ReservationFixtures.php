<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Materiel;
use App\Entity\Reservation;
use App\Enum\StatutReservation;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ReservationFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // [référence, index client, matériel, quantité, du, au, statut]
        $reservations = [
            ['SB-001', 0, MaterielFixtures::CHAISE, 150, '2027-01-09', '2027-01-10', StatutReservation::EN_ATTENTE],
            ['SB-002', 1, MaterielFixtures::BACHE,    2, '2027-01-15', '2027-01-18', StatutReservation::EN_ATTENTE],
            ['SB-003', 2, MaterielFixtures::SONO,     1, '2027-02-01', '2027-02-01', StatutReservation::CONFIRMEE],
            ['SB-004', 3, MaterielFixtures::CHAISE,  80, '2027-01-10', '2027-01-14', StatutReservation::CONFIRMEE],
            ['SB-005', 4, MaterielFixtures::CHAISE,  40, '2027-03-01', '2027-03-04', StatutReservation::RENDUE],
        ];

        foreach ($reservations as [$ref, $indexClient, $refMateriel, $quantite, $debut, $fin, $statut]) {
            $reservation = (new Reservation())
                ->setReference($ref)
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