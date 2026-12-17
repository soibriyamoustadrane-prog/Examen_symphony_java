<?php

namespace App\Controller;

use App\Repository\ReservationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReservationController extends AbstractController
{
    public function __construct(private readonly ReservationRepository $repo)
    {
    }

    #[Route('/reservation', name: 'app_reservation')]
    public function index(): Response
    {
        $reservations = $this->repo->findAll();

        return $this->render('reservation/index.html.twig', [
            'controller_name' => 'ReservationController',
            'dataReservations' => $reservations,
        ]);
    }
}