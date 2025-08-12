<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;
use App\Traitement\Model\UserTraitement;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Trait\TraitementTrait;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    use TraitementTrait;

    public function __construct(private ManagerRegistry $registry)
    {
        parent::__construct(registry: $registry, entityClass: User::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(message: sprintf(format: 'Instances of "%s" are not supported.', values: $user::class));
        }

        $user->setPassword(password: $newHashedPassword);
        $this->getEntityManager()->persist(object: $user);
        $this->getEntityManager()->flush();
    }

    public function new() : User
    {
        return new User;
    }

    public function utilisateur(int $id_utilisateur) : ?User
    {
        return $this->findOneBy(criteria: ['id' => $id_utilisateur]);
    }

    public function utilisateurs() : array
    {
        return $this->findBy(criteria: [], orderBy:['id' => 'DESC']);
    }

    public function initTraitement(
        ?FormInterface $formInterface = null, 
        ?EntityManagerInterface $entityManager = null, 
        ?ServiceEntityRepository $repo = null,
        ?UserPasswordHasherInterface $userPasswordHasher = null,
        ) : void
    {
        $objetT = new UserTraitement(
            form: $formInterface, 
            entityManager: $entityManager, 
            objetRepository: $repo, 
            userPasswordHasher: $userPasswordHasher);
        $this->setTraitement(traitement: $objetT);
    }

    public function getGroupesByUtilisateur(int $id_utilisateur) : array
    {
        $this->setObjetRepo(repo: new GroupeUtilisateurRepository(registry: $this->registry));
        return $this->getObjetRepo()->getGroupesByUtilisateur(id_utilisateur: $id_utilisateur);
    }

}
