<?php

namespace App\Controller;

use App\Repository\AuteurRepository;
use App\Repository\EmpruntRepository;
use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard')]
    public function index(
        LivreRepository $livreRepo,
        EmpruntRepository $empruntRepo,
        AuteurRepository $auteurRepo
    ): Response {
        $livres = $livreRepo->findAll();
        $emprunts = $empruntRepo->findAll();

        $totalStock = array_reduce($livres, fn($sum, $l) => $sum + $l->getStockTotal(), 0);
        $totalDispo = array_reduce($livres, fn($sum, $l) => $sum + $l->getStockDisponible(), 0);
        $enCours = count(array_filter($emprunts, fn($e) => $e->getStatut() === 'en_cours'));
        $retards = array_filter($emprunts, fn($e) => $e->estEnRetard());

        return $this->render('home/index.html.twig', [
            'totalLivres' => count($livres),
            'totalExemplaires' => $totalStock,
            'disponibles' => $totalDispo,
            'empruntsEnCours' => $enCours,
            'empruntsEnRetard' => count($retards),
            'empruntsRetardDetail' => array_values($retards),
            'totalAuteurs' => count($auteurRepo->findAll()),
            'derniersLivres' => array_slice(array_reverse($livres), 0, 5),
            'derniersEmprunts' => array_slice(array_reverse($emprunts), 0, 5),
        ]);
    }
}