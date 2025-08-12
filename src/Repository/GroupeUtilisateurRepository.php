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

    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: GroupeUtilisateur::class);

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
        $this->setObjetRepo(repo: new UserRepository(registry: $this->registry));
        return $this->getObjetRepo()->findOneBy(criteria: ['id' => $id_utilisateur]);
    }

    public function groupe(int $id_groupe) : ?Groupe
    {
        $this->setObjetRepo(repo: new GroupeRepository(registry: $this->registry));
        return $this->getObjetRepo()->findOneBy(criteria: ['id' => $id_groupe]);
    }

    public function utilisateurs() : array
    {
        $this->setObjetRepo(repo: new UserRepository(registry: $this->registry));
        return $this->getObjetRepo()->findBy(criteria: [], orderBy: ['id' => 'DESC']);
    }

    public function groupes() : array
    {
        $this->setObjetRepo(repo: new GroupeRepository(registry: $this->registry));
        return $this->getObjetRepo()->findBy(criteria: [], orderBy: ['id' => 'DESC']);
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

    /**
     * getUtilisateursByGroupe est une fonction qui retoune un tableau d'utilisateurs selon l'id_groupe
     * @param int $id_groupe Le groupe à rechercher
     * @return array La liste des utilisateurs ou un tableau vide.
     */
    public function getUtilisateursByGroupe(int $id_groupe) : array
    {
        $liste = $this->createQueryBuilder(alias: 'a')
            ->select('a')
            ->where('a.groupe = :id_groupe')
            ->setParameter(key: 'id_groupe', value: $id_groupe)
            ->getQuery()
            ->getResult()
            ;
        
        if($liste)
        {
            $utilisateurs = [];
            foreach($liste as $objet)
            {
               $utilisateurs[] = $objet->getUser(); 
            }

            $liste = $utilisateurs;
        }

        return $liste;
    }

    /**
     * getGroupesByUtilisateur est une fonction qui retoune la liste des groupes selon l'id_utilisateur
     * @param int $id_groupe L'utilisateur à rechercher
     * @return array La liste des groupes ou un tableau vide.
     */
    public function getGroupesByUtilisateur(int $id_utilisateur) : array
    {
        $liste = $this->createQueryBuilder(alias: 'a')
            ->select('a')
            ->where('a.user = :id_user')
            ->setParameter(key: 'id_user', value: $id_utilisateur)
            ->getQuery()
            ->getResult()
            ;
        
        if($liste)
        {
            $groupes = [];
            foreach($liste as $objet)
            {
               $groupes[] = $objet->getGroupe()->getNom(); 
            }

            $liste = $groupes;
        }

        return $liste;
    }

    /**
     * @see DroitGroupePageRepository::getDroitsPagesByGroupe
     */
    public function getDroitsPagesByGroupe(int $id_groupe, ?int $id_droit = null) : array
    {
        $this->setObjetRepo(repo: new DroitGroupePageRepository(registry: $this->registry));
        return $this->getObjetRepo()->getDroitsPagesByGroupe(id_groupe: $id_groupe, id_droit: $id_droit);
    }
}
