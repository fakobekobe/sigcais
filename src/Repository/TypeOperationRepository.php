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
}
