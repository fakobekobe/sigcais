<?php

namespace App\Trait;

use App\Traitement\Interface\TraitementInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

Trait TraitementTrait
{
    private TraitementInterface $traitement;
    private ServiceEntityRepository $objetRepo;

    public function setTraitement(TraitementInterface $traitement) : void
    {
        $this->traitement = $traitement;
    }

    public function getTraitement() : TraitementInterface
    {
        return $this->traitement;
    }

     public function setObjetRepo(ServiceEntityRepository $repo) : void
    {   
        $this->objetRepo = $repo;
    }

    public function getObjetRepo() : ServiceEntityRepository
    {   
        return $this->objetRepo;
    }
}