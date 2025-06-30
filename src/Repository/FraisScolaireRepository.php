<?php

namespace App\Repository;

use App\Entity\FraisScolaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\FraisScolaireTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;
use App\Repository\AnneescolaireRepository;


/**
 * @extends ServiceEntityRepository<FraisScolaire>
 */
class FraisScolaireRepository extends ServiceEntityRepository
{
    use TraitementTrait;

    private AnneescolaireRepository $anneeRepo;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: FraisScolaire::class);
        $this->anneeRepo = new AnneescolaireRepository(registry: $registry);
    }

    public function new() : FraisScolaire
    {
        $frais = new FraisScolaire;
        $anneescolaire = $this->anneeRepo->findOneBy(criteria: ['id' => 18]);// A modifier avec l'année scolaire en cours
        $frais->setAnneescolaire(anneescolaire: $anneescolaire);
        return $frais;
    }

    public function initTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?ServiceEntityRepository $repo = null) : void
    {
        $objetT = new FraisScolaireTraitement(form: $formInterface, entityManager: $entityManager, objetRepository: $repo);
        $this->setTraitement(traitement: $objetT);
    }
}
