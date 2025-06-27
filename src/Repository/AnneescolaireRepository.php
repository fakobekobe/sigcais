<?php

namespace App\Repository;

use App\Entity\Anneescolaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\AnneescolaireTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;

/**
 * @extends ServiceEntityRepository<Anneescolaire>
 */
class AnneescolaireRepository extends ServiceEntityRepository
{
    use TraitementTrait;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: Anneescolaire::class);
    }

    public function new() : Anneescolaire
    {
        return new Anneescolaire;
    }

    public function initTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?AnneescolaireRepository $repo = null) : void
    {
        $anneesT = new AnneescolaireTraitement(form: $formInterface, entityManager: $entityManager, anneescolaireRepository: $repo);
        $this->setTraitement(traitement: $anneesT);
    }

}
