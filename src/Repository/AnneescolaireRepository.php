<?php

namespace App\Repository;

use App\Entity\Anneescolaire;
use App\Traitement\Utilitaire\Utilitaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\AnneescolaireTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;
use Symfony\Component\HttpFoundation\RequestStack;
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

    public function dernier() : ?Anneescolaire
    {
        $objet = $this->findBy(criteria: [], orderBy: ['id' => 'DESC']);

        return $objet ? $objet[0] : null;
    }

    public function getAnneescolaire(int $id_anneescolaire) : ?Anneescolaire
    {
        return $this->findOneBy(criteria: ['id' => $id_anneescolaire]);
    }

    public function getAnneeScolaireEnCours(RequestStack $request) : ?Anneescolaire
    {
        $id_anneescolaire = $request->getCurrentRequest()->getSession()->get(name: Utilitaire::ID_ANNEESCOLAIRE);
        return $this->findOneBy(criteria: ['id' => $id_anneescolaire]);
    }

    public function initTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?ServiceEntityRepository $repo = null) : void
    {
        $objetT = new AnneescolaireTraitement(form: $formInterface, entityManager: $entityManager, objetRepository: $repo);
        $this->setTraitement(traitement: $objetT);
    }

}
