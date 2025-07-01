<?php

namespace App\Repository;

use App\Entity\Operation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\OperationTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;
use App\Repository\CategorieOperationRepository;

/**
 * @extends ServiceEntityRepository<Operation>
 */
class OperationRepository extends ServiceEntityRepository
{
    use TraitementTrait;

    private CategorieOperationRepository $categorieRepo;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: Operation::class);
        $this->categorieRepo = new CategorieOperationRepository(registry: $registry);
    }    

    public function new() : Operation
    {
        $objet = new Operation;
        $objet->setDateEnre(dateEnre: new \DateTime);
        return $objet;
    }

    public function getTypes_IDCategorie(int $id_categorie) : array
    {
        return [];
    }

    public function initTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?ServiceEntityRepository $repo = null) : void
    {
        $objetT = new OperationTraitement(form: $formInterface, entityManager: $entityManager, objetRepository: $repo);
        $this->setTraitement(traitement: $objetT);
    }

}
