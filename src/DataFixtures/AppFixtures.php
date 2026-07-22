<?php

namespace App\DataFixtures;

use App\Entity\Auteur;
use App\Entity\Categorie;
use App\Entity\Emprunt;
use App\Entity\Livre;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // 1. Auteurs
        $hugo = new Auteur();
        $hugo->setNom('Hugo')->setPrenom('Victor')->setNationalite('Française');
        $manager->persist($hugo);

        $orwell = new Auteur();
        $orwell->setNom('Orwell')->setPrenom('George')->setNationalite('Britannique');
        $manager->persist($orwell);

        // 2. Catégories
        $catRoman = new Categorie();
        $catRoman->setNom('Roman Classique')->setCode('ROM-CLASS');
        $manager->persist($catRoman);

        $catSF = new Categorie();
        $catSF->setNom('Science-Fiction')->setCode('SF');
        $manager->persist($catSF);

        // 3. Livres
        $livre1 = new Livre();
        $livre1->setTitre('Les Misérables')
            ->setIsbn('978-2070409181')
            ->setStockTotal(5)
            ->setStockDisponible(4)
            ->setAuteur($hugo)
            ->setCategorie($catRoman);
        $manager->persist($livre1);

        $livre2 = new Livre();
        $livre2->setTitre('1984')
            ->setIsbn('978-2070368228')
            ->setStockTotal(3)
            ->setStockDisponible(2)
            ->setAuteur($orwell)
            ->setCategorie($catSF);
        $manager->persist($livre2);

        // 4. Emprunts
        $emprunt = new Emprunt();
        $emprunt->setNomEmprunteur('Jean Martin')
            ->setEmailEmprunteur('jean.martin@email.fr')
            ->setLivre($livre1);
        $manager->persist($emprunt);

        $manager->flush();
    }
}