<?php

namespace App\Repository;

use App\Entity\MontantReduction;
use App\Entity\Reduction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NoResultException;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\ReductionTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;

/**
 * @extends ServiceEntityRepository<Reduction>
 */
class ReductionRepository extends ServiceEntityRepository
{
    use TraitementTrait;

    public ManagerRegistry $registry;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: Reduction::class);
        $this->registry = $registry;
    }

    public function new() : Reduction
    {
        return new Reduction;
    }

    public function initTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?ServiceEntityRepository $repo = null) : void
    {
        $objetT = new ReductionTraitement(form: $formInterface, entityManager: $entityManager, objetRepository: $repo);
        $this->setTraitement(traitement: $objetT);
    }

    
    public function versement() : VersementRepository
    {
        return new VersementRepository(registry: $this->registry);
    }

    public function getMontantReduction(int $id) : ?MontantReduction
    {
        $this->setObjetRepo(repo: new MontantReductionRepository(registry: $this->registry));
        return $this->getObjetRepo()->findOneBy(criteria: ['id' => $id]);
    }

    public function findByIdInscrireVerification(int $id_reduction) : array
    {
        $resultat = [];
        try
        {
            $resultat = $this->createQueryBuilder(alias: 'r')
            ->select('r.id, e.matricule, m.id as montantReduction')
            ->leftJoin(join: 'r.montantReduction', alias: 'm')
            ->leftJoin(join: 'r.inscrire', alias: 'i')
            ->leftJoin(join: 'i.eleve', alias: 'e')
            ->where('r.id = :id_reduction')
            ->setParameter( key: 'id_reduction',  value: $id_reduction)
            ->getQuery()
            ->getSingleResult()
            ;
        }catch(NoResultException $e){
            // on capture l'erreur
        }
        return $resultat;        
    }

    public function getSommeReductionByIdInscrire(int $id_inscrire) : int
    {
        $resultat = $this->createQueryBuilder(alias: 'r')
            ->select('SUM(m.montant) as somme')
            ->leftJoin(join: 'r.montantReduction', alias: 'm')
            ->leftJoin(join: 'r.inscrire', alias: 'i')
            ->where('i.id = :id_inscrire')
            ->setParameter( key: 'id_inscrire',  value: $id_inscrire)
            ->getQuery()
            ->getOneOrNullResult()
            ;
        return $resultat['somme'] ?: 0;        
    }

}
