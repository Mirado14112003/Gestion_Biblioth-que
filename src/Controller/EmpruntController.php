<?php

namespace App\Controller;

use App\Entity\Emprunt;
use App\Form\EmpruntRetourType;
use App\Form\EmpruntType;
use App\Repository\EmpruntRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/emprunt')]
class EmpruntController extends AbstractController
{
    #[Route('/', name: 'app_emprunt_index', methods: ['GET'])]
    public function index(Request $request, EmpruntRepository $empruntRepository): Response
    {
        $currentStatut = $request->query->get('statut', 'tous');

        $tousLesEmprunts = $empruntRepository->findAll();

        $enCours = array_filter($tousLesEmprunts, fn(Emprunt $e) => $e->getStatut() === Emprunt::STATUT_EN_COURS);
        $enRetard = array_filter($enCours, fn(Emprunt $e) => $e->estEnRetard());
        $enCoursSansRetard = array_filter($enCours, fn(Emprunt $e) => !$e->estEnRetard());
        $retournes = array_filter($tousLesEmprunts, fn(Emprunt $e) => $e->getStatut() === Emprunt::STATUT_RETOURNE);

        $stats = [
            'totalEmprunts' => count($tousLesEmprunts),
            'enCours' => count($enCours),
            'enRetard' => count($enRetard),
        ];

        $emprunts = match ($currentStatut) {
            'en_cours' => $enCoursSansRetard,
            'en_retard' => $enRetard,
            'retourne' => $retournes,
            default => $tousLesEmprunts,
        };

        return $this->render('emprunt/index.html.twig', [
            'emprunts' => array_values($emprunts),
            'stats' => $stats,
            'currentStatut' => $currentStatut,
        ]);
    }

    #[Route('/nouveau', name: 'app_emprunt_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $emprunt = new Emprunt();
        $form = $this->createForm(EmpruntType::class, $emprunt);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $livre = $emprunt->getLivre();
            if (!$livre || !$livre->estDisponible()) {
                $this->addFlash('danger', 'Ce livre n\'est plus disponible en stock.');
                return $this->redirectToRoute('app_emprunt_new');
            }

            $livre->decrementerStock();
            $entityManager->persist($emprunt);
            $entityManager->flush();

            $this->addFlash('success', 'L\'emprunt a bien été enregistré.');
            return $this->redirectToRoute('app_emprunt_index');
        }

        return $this->render('emprunt/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_emprunt_show', methods: ['GET'])]
    public function show(Emprunt $emprunt): Response
    {
        return $this->render('emprunt/show.html.twig', [
            'emprunt' => $emprunt,
        ]);
    }

    #[Route('/{id}/retourner', name: 'app_emprunt_retour', methods: ['GET', 'POST'])]
    public function retourner(Request $request, Emprunt $emprunt, EntityManagerInterface $entityManager): Response
    {
        if ($emprunt->getStatut() === Emprunt::STATUT_RETOURNE) {
            $this->addFlash('danger', 'Ce livre a déjà été retourné.');
            return $this->redirectToRoute('app_emprunt_index');
        }

        $form = $this->createForm(EmpruntRetourType::class, $emprunt);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $emprunt->marquerCommeRetourne($emprunt->getDateRetourEffective());
            $entityManager->flush();

            $this->addFlash('success', 'Le livre a été marqué comme retourné.');
            return $this->redirectToRoute('app_emprunt_index');
        }

        return $this->render('emprunt/retour.html.twig', [
            'emprunt' => $emprunt,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_emprunt_delete', methods: ['POST'])]
    public function delete(Request $request, Emprunt $emprunt, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $emprunt->getId(), $request->request->get('_token'))) {
            $entityManager->remove($emprunt);
            $entityManager->flush();
            $this->addFlash('success', 'L\'enregistrement d\'emprunt a été supprimé.');
        }

        return $this->redirectToRoute('app_emprunt_index');
    }
}