<?php

namespace App\Repository;

use App\Entity\Anneescolaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\AnneescolaireTraitement;
use App\Traitement\Interface\TraitementInterface;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;

/**
 * @extends ServiceEntityRepository<Anneescolaire>
 */
class AnneescolaireRepository extends ServiceEntityRepository
{
    private TraitementInterface $traitement;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: Anneescolaire::class);
    }

    public function new() : Anneescolaire
    {
        return new Anneescolaire;
    }

    public function initAnneescolaireTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?AnneescolaireRepository $repo = null) : void
    {
        $anneesT = new AnneescolaireTraitement(form: $formInterface, entityManager: $entityManager, anneescolaireRepository: $repo);
        $this->setTraitement(traitement: $anneesT);
    }

    public function setTraitement(TraitementInterface $traitement) : void
    {
        $this->traitement = $traitement;
    }

    public function getTraitement() : TraitementInterface
    {
        return $this->traitement;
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
