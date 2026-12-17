<?php

namespace App\DTO;

final class MaterielListDto
{
    public function __construct(
        public readonly string $reference,
        public readonly string $client,
        public readonly string $telephone,
        public readonly string $materiel,
        public readonly int $quantite,
        public readonly \DateTimeImmutable $dateDebut,
        public readonly \DateTimeImmutable $dateFin,
        public readonly string $statut,
    ) {
    }
}