<?php

namespace App\Traitement\Model;

use App\Entity\Anneescolaire;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\AnneescolaireRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use App\Traitement\Utilitaire\Utilitaire;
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
}