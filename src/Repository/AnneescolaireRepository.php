<?php

namespace App\Repository;

use App\Entity\Anneescolaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\AnneescolaireTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
/**
 * @extends ServiceEntityRepository<Anneescolaire>
 */
class AnneescolaireRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: Anneescolaire::class);
    }

    public function new() : Anneescolaire
    {
        return new Anneescolaire;
    }

    public function anneescolaireTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?AnneescolaireRepository $repo = null) : AnneescolaireTraitement
    {
        return new AnneescolaireTraitement(form: $formInterface, entityManager: $entityManager, anneescolaireRepository: $repo);
    }

//    /**
//     * @return Anneescolaire[] Returns an array of Anneescolaire objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Anneescolaire
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
