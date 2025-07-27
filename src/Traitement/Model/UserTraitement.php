<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class UserTraitement extends TraitementAbstract
{
    public function __construct(
        protected ?FormInterface $form = null,
        protected ?EntityManagerInterface $entityManager = null,
        protected ?ServiceEntityRepository $objetRepository = null,
        ?UserPasswordHasherInterface $userPasswordHasher = null
    ) {
        parent::__construct(form: $form, entityManager: $entityManager, objetRepository: $objetRepository);
    }

    // Redéfinition des méthodes de TraitementAbstract -------------------------
    protected function getObjet(mixed $entity): array
    {
        $propriete = "get" . ucfirst(string: $this->propriete);
        $objet['id'] = $entity->getId();
        $objet[$this->propriete] = $entity->$propriete();
        return $objet;
    }

    public function traitementAjouterSucces(mixed $objet): JsonResponse
    {
        $objet = $this->form->getData();
        $this->entityManager->persist(object: $objet);
        $this->entityManager->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }
}