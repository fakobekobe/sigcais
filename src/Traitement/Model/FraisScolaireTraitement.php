<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;


final class FraisScolaireTraitement extends TraitementAbstract
{
    public function __construct(
        protected ?FormInterface $form = null,
        protected ?EntityManagerInterface $entityManager = null,
        protected ?ServiceEntityRepository $objetRepository = null
    ) {
        parent::__construct(form: $form, entityManager: $entityManager, objetRepository: $objetRepository);
    }

    // Redéfinition des méthodes de TraitementAbstract -------------------------
    protected function chaine_data(array $tableau, ?string $propriete = null): string
    {        
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $tableau);

        foreach($tableau as $data)
        {
            $valeur = number_format(
                    num: $data->getMontant(), 
                    decimals:0, 
                    decimal_separator:'', 
                    thousands_separator:' '
                );
            
            $annee = htmlentities(string: $data->getAnneeScolaire()->getAnnee());
            $classe = htmlentities(string: $data->getClasse()->getClasse());
            $nom = $annee . " : " . $classe . " : " . $valeur;

            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $annee . $separateur . 
            $classe . $separateur . 
            $valeur . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    protected function getObjet(mixed $entity): array
    {
        $objet['id'] = $entity->getId();
        $objet['montant'] = $entity->getMontant();
        $objet['anneescolaire'] = $entity->getAnneeScolaire()->getId();
        $objet['classe'] = $entity->getClasse()->getId();
        return $objet;
    }

}