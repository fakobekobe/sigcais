<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use App\Traitement\Abstract\TraitementAbstract;

final class AnneescolaireTraitement extends TraitementAbstract
{
    public function __construct(
        protected ?FormInterface $form = null,
        protected ?EntityManagerInterface $entityManager = null,
        protected ?ServiceEntityRepository $objetRepository = null
    ) {
        parent::__construct(form: $form, entityManager: $entityManager, objetRepository: $objetRepository);
        $this->propriete = "annee"; // Cette propriété sert à appeller getAnnee() dans le méthode lien_a() héritée
    } 
    
    // Redéfinition des méthodes de TraitementAbstract -------------------------
    protected function getObjet(mixed $entity): array
    {
        $propriete = "get" . ucfirst(string: $this->propriete);
        $objet['id'] = $entity->getId();
        $objet[$this->propriete] = $entity->$propriete();
        return $objet;
    }
}