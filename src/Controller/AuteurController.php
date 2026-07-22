<?php

namespace App\Controller;

use App\Entity\Auteur;
use App\Form\AuteurType;
use App\Repository\AuteurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/auteur')]
class AuteurController extends AbstractController
{
    #[Route('/', name: 'app_auteur_index', methods: ['GET'])]
    public function index(Request $request, AuteurRepository $auteurRepository): Response
    {
        $search = $request->query->get('q', '');

        $qb = $auteurRepository->createQueryBuilder('a');

        if ($search !== '') {
            $qb->andWhere('a.nom LIKE :search OR a.prenom LIKE :search OR a.nationalite LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        $qb->orderBy('a.nom', 'ASC');

        return $this->render('auteur/index.html.twig', [
            'auteurs' => $qb->getQuery()->getResult(),
            'search' => $search,
        ]);
    }

    #[Route('/nouveau', name: 'app_auteur_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $auteur = new Auteur();
        $form = $this->createForm(AuteurType::class, $auteur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($auteur);
            $entityManager->flush();

            $this->addFlash('success', 'L\'auteur a été ajouté avec succès.');
            return $this->redirectToRoute('app_auteur_index');
        }

        return $this->render('auteur/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_auteur_show', methods: ['GET'])]
    public function show(Auteur $auteur): Response
    {
        return $this->render('auteur/show.html.twig', [
            'auteur' => $auteur,
        ]);
    }

    #[Route('/{id}/modifier', name: 'app_auteur_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Auteur $auteur, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AuteurType::class, $auteur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'L\'auteur a été modifié avec succès.');
            return $this->redirectToRoute('app_auteur_index');
        }

        return $this->render('auteur/edit.html.twig', [
            'form' => $form,
            'auteur' => $auteur,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_auteur_delete', methods: ['POST'])]
    public function delete(Request $request, Auteur $auteur, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $auteur->getId(), $request->request->get('_token'))) {
            $entityManager->remove($auteur);
            $entityManager->flush();
            $this->addFlash('success', 'L\'auteur a été supprimé.');
        }

        return $this->redirectToRoute('app_auteur_index');
    }
}