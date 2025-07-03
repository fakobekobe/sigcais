<?php

namespace App\Repository;

use App\Entity\TypeOperation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\TypeOperationTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;

/**
 * @extends ServiceEntityRepository<TypeOperation>
 */
class TypeOperationRepository extends ServiceEntityRepository
{
    use TraitementTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: TypeOperation::class);
    }

    public function new() : TypeOperation
    {
        return new TypeOperation;
    }

    public function initTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?ServiceEntityRepository $repo = null) : void
    {
        $objetT = new TypeOperationTraitement(form: $formInterface, entityManager: $entityManager, objetRepository: $repo);
        $this->setTraitement(traitement: $objetT);
    }

    /**
    * findByTypesIDCategorie permet de récupérer la liste des TypeOperation selon l'ID de la Categorie
    * @var $id_categorie est l'ID de la catégorie à rechercher
    * @return TypeOperation[] Un tableau de TypeOperation
    */

    public function findByTypesIDCategorie(int $id_categorie) : array
    {
        return $this->createQueryBuilder(alias: 't')
            ->select(['t.id', 't.type as libelle'])
            ->leftJoin('t.categorie', 'c')
            ->andWhere('c.id = :val')
            ->setParameter( 'val',  $id_categorie)
            ->orderBy(sort: 't.type', order: 'ASC')
            ->getQuery()
            ->getResult()
        ;

    }
}
