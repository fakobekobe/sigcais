<?php

namespace App\Repository;

use App\Entity\Inscrire;
use App\Entity\Versement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\NoResultException;
use App\Traitement\Model\VersementTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Query\Parameter;

/**
 * @extends ServiceEntityRepository<Versement>
 */
class VersementRepository extends ServiceEntityRepository
{
    use TraitementTrait;

    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: Versement::class);
        $this->objetRepo = new InscrireRepository(registry: $registry);
    }

    public function initTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?ServiceEntityRepository $repo = null) : void
    {
        $objetT = new VersementTraitement(form: $formInterface, entityManager: $entityManager, objetRepository: $repo);
        $this->setTraitement(traitement: $objetT);
    }

    public function findByMatricule(string $matricule, int $id_anneescolaire) : ?array
    {
        $data = null;
        try{
            $data = $this->inscrireRepo->findByMatricule(matricule: $matricule, id_anneescolaire: $id_anneescolaire);
        }catch(NoResultException $e){
            // exception capturer
        }
        return $data;
    }

    public function findFraisScolaire(int $id_classe, int $id_anneescolaire) : ?int
    {
        $retour = null;
        $this->setObjetRepo(repo: new FraisScolaireRepository(registry: $this->registry));
        $fraisscolaire = $this->getObjetRepo()->findOneBy(criteria: ['classe' => $id_classe, 'anneescolaire' => $id_anneescolaire]);
        if($fraisscolaire)
        {
            $retour = $fraisscolaire->getMontant();
        }
        return $retour;
    }

    public function findInscrireById(int $id_inscrire) : ?Inscrire
    {
        $this->setObjetRepo(repo: new InscrireRepository(registry: $this->registry));
        return $this->getObjetRepo()->findOneBy(criteria: ['id' => $id_inscrire]);
    }

    public function findSommeVersementByInscrcire(int $id_inscrire) : mixed
    {
        return $this->createQueryBuilder(alias: 'v')
            ->select(selcet: 'SUM(v.montant)')
            ->Where('v.inscrire = :id_inscrire')
            ->setParameter(key: 'id_inscrire', value: $id_inscrire)
            ->getQuery()
            ->getOneOrNullResult()
        ;

    }

    public function findFraisScolaireByInscrcire(int $id_inscrire) : mixed
    {
        return $this->createQueryBuilder(alias: 'v')
            ->select(selcet: 'SUM(v.montant)')
            ->Where('v.inscrire = :id_inscrire')
            ->setParameter(key: 'id_inscrire', value: $id_inscrire)
            ->getQuery()
            ->getOneOrNullResult()
        ;

    }

//    /**
//     * @return Versement[] Returns an array of Versement objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('v')
//            ->andWhere('v.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('v.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Versement
//    {
//        return $this->createQueryBuilder('v')
//            ->andWhere('v.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
