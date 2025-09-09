<?php

namespace App\Repository;

use App\Entity\Anneescolaire;
use App\Entity\Classe;
use App\Entity\Eleve;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;
use App\Traitement\Model\EleveTraitement;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Query\Parameter;

/**
 * @extends ServiceEntityRepository<Eleve>
 */
class EleveRepository extends ServiceEntityRepository
{
    use TraitementTrait;

    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: Eleve::class);
    }

    public function new() : Eleve
    {
        return new Eleve;
    }

    public function initTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?ServiceEntityRepository $repo = null) : void
    {
        $objetT = new EleveTraitement(form: $formInterface, entityManager: $entityManager, objetRepository: $repo);
        $this->setTraitement(traitement: $objetT);
    }

    public function eleveExiste(string $matricule) : bool
    {
        return $this->findOneBy(criteria: ['matricule' => $matricule]) ? true : false;
    }

    public function getListeInscrits_Annee_Classe(Anneescolaire $anneescolaire, Classe $classe) : array
    {
        $this->setObjetRepo(repo: new InscrireRepository(registry: $this->registry));
        return $this->getObjetRepo()->getListeInscrits_Annee_Classe(anneescolaire: $anneescolaire, classe: $classe);
    }
}
