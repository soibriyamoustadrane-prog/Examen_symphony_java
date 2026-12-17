<?php

namespace App\Controller;

use App\Services\StockService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StockController extends AbstractController
{
    public function __construct(private readonly StockService $stockService)
    {
    }

    #[Route('/stock', name: 'app_stock')]
    public function index(): Response
    {
        return $this->render('stock/index.html.twig', [
            'dataStocks' => $this->stockService->listerStockEtClient(),
        ]);
    }
}