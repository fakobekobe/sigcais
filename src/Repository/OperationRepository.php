<?php

namespace App\Repository;

use App\Entity\Operation;
use App\Entity\TypeOperation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\OperationTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;

/**
 * @extends ServiceEntityRepository<Operation>
 */
class OperationRepository extends ServiceEntityRepository
{
    use TraitementTrait;

    private TypeOperationRepository $categorieRepo;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: Operation::class);
        $this->typeRepo = new TypeOperationRepository(registry: $registry);
    }    

    public function new() : Operation
    {
        $objet = new Operation;
        $objet->setDateEnre(dateEnre: new \DateTime);
        return $objet;
    }

    public function initTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?ServiceEntityRepository $repo = null) : void
    {
        $objetT = new OperationTraitement(form: $formInterface, entityManager: $entityManager, objetRepository: $repo);
        $this->setTraitement(traitement: $objetT);
    }

    public function findOneByIDType(int $id) : ?TypeOperation
    {
        return $this->typeRepo->findOneBy(criteria: ['id' => $id]);
    }

    public function listeCategories(int $id_categorie) : array
    {
        return $this->typeRepo->findByTypesIDCategorie(id_categorie: $id_categorie);
    }

}
