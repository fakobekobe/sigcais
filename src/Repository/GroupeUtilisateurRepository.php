<?php

namespace App\Repository;

use App\Entity\GroupeUtilisateur;
use App\Entity\User;
use App\Entity\Groupe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Traitement\Model\GroupeUtilisateurTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;

/**
 * @extends ServiceEntityRepository<GroupeUtilisateur>
 */
class GroupeUtilisateurRepository extends ServiceEntityRepository
{
    use TraitementTrait;
    private GroupeRepository $groupeRepo;
    private UserRepository $userRepo;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: GroupeUtilisateur::class);
        $this->groupeRepo = new GroupeRepository(registry: $registry);
        $this->userRepo = new UserRepository(registry: $registry);
    }

    public function new() : GroupeUtilisateur
    {
        return new GroupeUtilisateur;
    }

    public function existe(Groupe $groupe, User $user) : bool
    {
        return $this->findOneBy(criteria: ['groupe' => $groupe, 'user' => $user]) ? true : false;
    }

    public function utilisateur(int $id_utilisateur) : ?User
    {
        return $this->userRepo->findOneBy(criteria: ['id' => $id_utilisateur]);
    }

    public function groupe(int $id_groupe) : ?Groupe
    {
        return $this->groupeRepo->findOneBy(criteria: ['id' => $id_groupe]);
    }

    public function utilisateurs() : array
    {
        return $this->userRepo->findBy(criteria: [], orderBy: ['id' => 'DESC']);
    }

    public function groupes() : array
    {
        return $this->groupeRepo->findBy(criteria: [], orderBy: ['id' => 'DESC']);
    }

    public function initTraitement(?FormInterface $formInterface = null, ?EntityManagerInterface $entityManager = null, ?ServiceEntityRepository $repo = null) : void
    {
        $objetT = new GroupeUtilisateurTraitement(form: $formInterface, entityManager: $entityManager, objetRepository: $repo);
        $this->setTraitement(traitement: $objetT);
    }

    /**
     * getGroupeUtilisateur permet de retourner un tableau contenu le nombre d'utilisateur groupé par groupe
     * @return array
     */
    public function getGroupeUtilisateur() : array
    {
        return $this->createQueryBuilder(alias: 'a')
            ->select('g.id, g.nom as groupe, COUNT(a.user) as utilisateurs')
            ->leftJoin(join: 'a.groupe', alias: 'g')
            ->groupBy('g.nom')
            ->getQuery()
            ->getResult()
            ;
    }

//    /**
//     * @return GroupeUtilisateur[] Returns an array of GroupeUtilisateur objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('g')
//            ->andWhere('g.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('g.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?GroupeUtilisateur
//    {
//        return $this->createQueryBuilder('g')
//            ->andWhere('g.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
