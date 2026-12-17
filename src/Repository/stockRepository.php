<?php

namespace App\Repository;

use App\Entity\Stock;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class StockRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Stock::class);
    }

    /**
     * @return Stock[]
     */
    public function findStockAndClient(): array
    {
        return $this->createQueryBuilder('s')
            ->innerJoin('s.client', 'c')->addSelect('c')
            ->innerJoin('s.materiel', 'm')->addSelect('m')
            ->orderBy('s.reference', 'ASC')
            ->getQuery()
            ->getResult();
    }
}