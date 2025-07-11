<?php

namespace App\Repository;

use App\Entity\Inscrire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\InscrireTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;
use App\Repository\AnneescolaireRepository;

/**
 * @extends ServiceEntityRepository<Inscrire>
 */
class InscrireRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    private AnneescolaireRepository $anneeRepo;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: Inscrire::class);
        $this->anneeRepo = new AnneescolaireRepository(registry: $registry);
    }

    public function new() : Inscrire
    {
        $objet = new Inscrire;
        $anneescolaire = $this->anneeRepo->findOneBy(criteria: ['id' => 18]);// A modifier avec l'année scolaire en cours
        $objet->setAnneescolaire(anneescolaire: $anneescolaire);
        $objet->setDateInscription(dateInscription: new \DateTime);
        return $objet;
    }

    public function initTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?ServiceEntityRepository $repo = null) : void
    {
        $objetT = new InscrireTraitement(form: $formInterface, entityManager: $entityManager, objetRepository: $repo);
        $this->setTraitement(traitement: $objetT);
    }

}
