<?php

namespace App\Controller;

use App\Repository\ReservationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReservationController extends AbstractController
{
    public function __construct(private readonly ReservationRepository $repo)
    {
    }

    #[Route('/reservation', name: 'app_reservation')]
    public function index(Request $request): Response
    {
        $page = max(1, $request->query->getInt('page', 1));
        $limit = 3;

        $reservations = $this->repo->findPaginated($page, $limit);
        $totalPages = (int) ceil(count($reservations) / $limit);

        return $this->render('reservation/index.html.twig', [
            'controller_name' => 'ReservationController',
            'dataReservations' => $reservations,
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }
}