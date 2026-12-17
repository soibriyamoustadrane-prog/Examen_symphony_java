<?php

namespace App\Services;

use App\DTO\MaterielListDto;
use App\Repository\StockRepository;

class StockService
{
    public function __construct(private readonly StockRepository $stockRepository)
    {
    }

    /**
     * @return MaterielListDto[]
     */
    public function listerStockEtClient(): array
    {
        $dtos = [];

        foreach ($this->stockRepository->findStockAndClient() as $stock) {
            $dtos[] = new MaterielListDto(
                $stock->getReference(),
                $stock->getClient()->getNom(),
                $stock->getClient()->getTelephone(),
                $stock->getMateriel()->getLibelle(),
                $stock->getQuantite(),
                $stock->getDateDebut(),
                $stock->getDateFin(),
                $stock->getStatut()->value,
            );
        }

        return $dtos;
    }
}