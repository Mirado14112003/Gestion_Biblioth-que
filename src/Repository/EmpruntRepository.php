<?php

namespace App\Repository;

use App\Entity\Emprunt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Emprunt>
 */
class EmpruntRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Emprunt::class);
    }

    public function findEmpruntsEnCours(): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.statut = :statut')
            ->setParameter('statut', Emprunt::STATUT_EN_COURS)
            ->orderBy('e.dateEmprunt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findEmpruntsEnRetard(): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.statut != :retourne')
            ->andWhere('e.dateRetourPrevue < :now')
            ->setParameter('retourne', Emprunt::STATUT_RETOURNE)
            ->setParameter('now', new \DateTime())
            ->orderBy('e.dateRetourPrevue', 'ASC')
            ->getQuery()
            ->getResult();
    }
}