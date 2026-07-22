<?php

namespace App\Controller;

use App\Entity\Livre;
use App\Form\LivreType;
use App\Repository\AuteurRepository;
use App\Repository\CategorieRepository;
use App\Repository\LivreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/livre')]
class LivreController extends AbstractController
{
    #[Route('/', name: 'app_livre_index', methods: ['GET'])]
    public function index(
        Request $request,
        LivreRepository $livreRepository,
        CategorieRepository $categorieRepository,
        AuteurRepository $auteurRepository
    ): Response {
        $search = $request->query->get('q', '');
        $selectedCategorie = $request->query->get('categorie', '');
        $selectedAuteur = $request->query->get('auteur', '');
        $sort = $request->query->get('sort', 'titre');
        $order = $request->query->get('order', 'ASC');

        $sortableFields = ['titre' => 'l.titre', 'stock' => 'l.stockDisponible'];
        $sortField = $sortableFields[$sort] ?? 'l.titre';
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';

        $qb = $livreRepository->createQueryBuilder('l');

        if ($search !== '') {
            $qb->andWhere('l.titre LIKE :search OR l.isbn LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        if ($selectedCategorie !== '') {
            $qb->andWhere('l.categorie = :categorie')
               ->setParameter('categorie', $selectedCategorie);
        }

        if ($selectedAuteur !== '') {
            $qb->andWhere('l.auteur = :auteur')
               ->setParameter('auteur', $selectedAuteur);
        }

        $qb->orderBy($sortField, $order);

        return $this->render('livre/index.html.twig', [
            'livres' => $qb->getQuery()->getResult(),
            'search' => $search,
            'categories' => $categorieRepository->findAll(),
            'auteurs' => $auteurRepository->findAll(),
            'selectedCategorie' => $selectedCategorie,
            'selectedAuteur' => $selectedAuteur,
            'currentSort' => $sort,
            'currentOrder' => $order,
        ]);
    }

    #[Route('/nouveau', name: 'app_livre_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $livre = new Livre();
        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $livre->setStockDisponible($livre->getStockTotal());
            $entityManager->persist($livre);
            $entityManager->flush();

            $this->addFlash('success', 'Le livre a été ajouté à la bibliothèque.');
            return $this->redirectToRoute('app_livre_index');
        }

        return $this->render('livre/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_livre_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Livre $livre, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le livre a été modifié avec succès.');
            return $this->redirectToRoute('app_livre_index');
        }

        return $this->render('livre/edit.html.twig', [
            'livre' => $livre,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_livre_delete', methods: ['POST'])]
    public function delete(Request $request, Livre $livre, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $livre->getId(), $request->request->get('_token'))) {
            $entityManager->remove($livre);
            $entityManager->flush();
            $this->addFlash('success', 'Le livre a été supprimé.');
        }

        return $this->redirectToRoute('app_livre_index');
    }

    #[Route('/{id}', name: 'app_livre_show', methods: ['GET'])]
    public function show(Livre $livre): Response
    {
        return $this->render('livre/show.html.twig', [
            'livre' => $livre,
        ]);
    }
}