<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

final class TypeOperationTraitement extends TraitementAbstract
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
            $categorie = htmlentities(string: ucfirst(string: $data->getCategorie()->getCategorie()));
            $type = htmlentities(string: ucfirst(string: $data->getType()));
            $nom = $categorie . " : " . $type;

            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $categorie . $separateur . 
            $type . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    protected function getObjet(mixed $entity): array
    {
        $objet['id'] = $entity->getId();
        $objet['type'] = $entity->getType();
        $objet['categorie'] = $entity->getCategorie()->getId();
        return $objet;
    }

    // Définition de méthode ------------------

    /**
     * traitementActionSelect est une méthode qui
     * traite l'action de la sélection d'un objet
     * @param mixed $mixe est l'id de l'objet à selectionner
     * @return JsonResponse
     */
    public function traitementActionSelect(string $label, mixed $mixe = null) : JsonResponse
    {
        $objet = $this->objetRepository->findByTypesIDCategorie(id_categorie: $mixe);
        if(!empty($objet))
        {
            return $this->traitementSelectSucces(objet: $objet, label: $label);
        }else{
            return $this->traitementSelectEchec(label: $label);
        } 
    }

    protected function traitementSelectSucces(mixed $objet, string $label) : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::SUCCES,
            'html' => $this->getOptionsSelect(objet: $objet,label: $label)
        ]);
    }

    protected function traitementSelectEchec(string $label) : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'erreur' => "<option value=\"\">--- ". $label ." ---</option>"
        ]);
    }

    protected function getOptionsSelect(mixed $objet, string $label, ?int $index = null) : string
    {
        $options = "<option value=\"\">--- ". $label ." ---</option>";
        $selected = "";
        foreach($objet as $o)
        {
            $selected = "";
            if($index) if($index == $o['id']) $selected = "selected";
            $value = ucfirst(string: $o['libelle']);
            $options .= "<option value=\"{$o['id']}\" $selected>$value</option>";
            
        } 

        return $options;
    }

}