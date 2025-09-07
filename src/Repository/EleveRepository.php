<?php

namespace App\Repository;

use App\Entity\Eleve;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Eleve>
 */
class EleveRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: Eleve::class);
    }

    public function new() : Eleve
    {
        return new Eleve;
    }

    public function eleveExiste(string $matricule) : bool
    {
        return $this->findOneBy(criteria: ['matricule' => $matricule]) ? true : false;
    }
}
