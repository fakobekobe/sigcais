<?php

namespace App\Traitement\Abstract;

use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use App\Traitement\Utilitaire\Utilitaire;
use App\Traitement\Interface\TraitementInterface;

abstract class TraitementAbstract implements TraitementInterface
{
    protected string $propriete = '';

    public function __construct(
        protected ?FormInterface $form = null,
        protected ?EntityManagerInterface $entityManager = null,
        protected ?ServiceEntityRepository $objetRepository = null
    ) {}

    /**
     * traitementActionAjouter est une méthode héritée de TraitementInterface
     * Elle traite l'action d'ajout d'un objet
     * @param mixed $mixe est un booléen qui indique si le formulaire est valide
     * @param mixed $objet est l'objet à gérer en cas de champ select
     * @return JsonResponse
     */
    public function traitementActionAjouter(mixed $mixe = null, mixed $objet = null) : JsonResponse
    {
        if($mixe)
        {
            return $this->traitementAjouterSucces(objet: $objet);
        }else{            
            return $this->traitementAjouterEchec(erreurs : Utilitaire::getErreur(form: $this->form));
        }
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

    public function traitementAjouterEchec(mixed $erreurs): JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'erreurs' => $erreurs,
        ]);
    }

    /**
     * traitementActionCheck est une méthode héritée de TraitementInterface
     * Elle traite l'action du chargement des données du formulaire de modification
     * @param mixed $mixe est un id
     * @return JsonResponse
     */
    public function traitementActionCheck(mixed $mixe = null) : JsonResponse
    {
        $entity = $this->objetRepository->findOneBy(criteria: ['id' => $mixe]);

        if($entity !== null)
        {
            return $this->traitementCheckSucces(entity: $entity, propriete: $this->propriete);
        }else{
            return $this->traitementCheckEchec();
        } 
    }

    protected function traitementCheckSucces(mixed $entity, ?string $propriete = null) : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => static::SUCCES,
            'objet' => $this->getObjet(entity: $entity) // Méthode abstraite définie dans les classes dérivées
        ]);
    }

    protected function traitementCheckEchec(string $message = "Impossible de référencer cette données.") : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'message' => $message
        ]);
    }

    /**
     * traitementActionModifier est une méthode héritée de TraitementInterface
     * Elle traite l'action de modification d'un objet
     * @param mixed $mixe est un objet annéescolaire ou null
     * @return JsonResponse
     */
    public function traitementActionModifier(mixed $mixe = null, bool $select = false) : JsonResponse
    {        
        if($this->form->isSubmitted()) 
        {                      
            if($mixe)
            {
                if($select)
                {
                    return $this->traitementModifierSucces();
                }else{                    
                    $erreurs = Utilitaire::getErreur(form: $this->form);
                                    
                    if(!count(value: $erreurs))
                    {
                         return $this->traitementModifierSucces();
                    }else{
                        return $this->traitementModifierEchec(erreurs: $erreurs);
                    }
                }                

            }  else{
                return $this->traitementModifierEchec(erreurs: Utilitaire::getErreur(form: $this->form));
            }    
        }else{
            return $this->traitementModifierEchec(erreurs: Utilitaire::getErreur(form: $this->form));
        }
    }

    public function traitementModifierSucces(mixed $objet = null): JsonResponse
    {
        $this->entityManager->flush();
        return new JsonResponse(data: ['code' => self::SUCCES]);
    }

    public function traitementModifierEchec(array $erreurs): JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'erreurs' => $erreurs,
        ]);
    }

    /**
     * traitementActionSupprimer est une méthode héritée de TraitementInterface
     * Elle traite l'action de la suppression d'un objet
     * @param mixed $mixe est l'id de l'objet à supprimer
     * @return JsonResponse
     */
    public function traitementActionSupprimer(mixed $mixe = null) : JsonResponse
    {
        $objet = $this->objetRepository->findOneBy(criteria: ['id' => $mixe]);
        if($objet !== null)
        {
            return $this->traitementSuppressionSucces(objet: $objet);
        }else{
            return $this->traitementSuppressionEchec();
        } 
    }

    protected function traitementSuppressionSucces(mixed $objet) : JsonResponse
    {
        $this->entityManager->remove(object: $objet);
        $this->entityManager->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
            'message' => "Votre données a bien été supprimée."
        ]);
    }

    protected function traitementSuppressionEchec() : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'message' => "Impossible de supprimer cette données."
        ]);
    }

    /**
     * traitementActionLister est une méthode héritée de TraitementInterface
     * Elle traite l'action du chargement des objets dans le tableau
     * @param mixed $mixe est une Liste des objets
     * @return JsonResponse
     */
    public function traitementActionLister(mixed $mixe = null) : JsonResponse
    {
        if(count(value: $mixe) > 0)
        {
            return $this->traitementListeSucces(liste: $mixe, propriete: $this->propriete);
        }else{
            return $this->traitementListeEchec();            
        }
    }

    public function traitementListeSucces(array $liste, ?string $propriete = null) : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::SUCCES,
            'html' => $this->chaine_data(tableau: $liste, propriete: $propriete)
        ]);
    }

    public function traitementListeEchec() : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'html' => false
        ]);
    }

    /**
     * traitementActionImprimer est une méthode héritée de TraitementInterface
     * Elle traite l'action de l'impression des données
     * @param mixed $mixe est l'id de l'objet à imprimer
     * @return JsonResponse
     */
    public function traitementActionImprimer(mixed $mixe = null) : JsonResponse
    {
        return new JsonResponse(data: []);
    }
    
    protected function chaine_data(array $tableau, ?string $propriete = null): string
    {
        $propriete = "get" . ucfirst(string: $propriete);
        
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $tableau);

        foreach($tableau as $data)
        {
            $valeur = $data->$propriete();
            if(is_int(value: $valeur))
            {
                $valeur = number_format(
                    num: $valeur, 
                    decimals:0, 
                    decimal_separator:'', 
                    thousands_separator:' '
                );

            }else{
                $valeur = nl2br(string: ucfirst(string: htmlspecialchars(string: $valeur)));
            }

            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $valeur . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $valeur) . $v;
        }

        return $tab;
    }

    protected function lien_a(int $id, string $nom): string
    {
        return <<<HTML
    <div class="d-sm-inline-flex">
        <a href="#" class="text-white mr-1 text-success editBtn h1" title="Modifier" data-id="$id" data-toggle="modal" data-target="#ajouterBackdrop"><i class="typcn typcn-edit"></i></a>
        <a href="#" class="text-white text-danger deleteBtn h1" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i></a>
    </div>
HTML;
    }

    /**
     * getObjet définie les propriétés de l'objet dans l'Action Check qui sont pris en compte dans le js
     * @param mixed $entity Est l'objet à manipuler
     * @return array Le tableau des propriétés de l'objet
     */
    abstract protected function getObjet(mixed $entity) : array;

    /**
     * traitementActionFormulaire est une méthode héritée de TraitementInterface
     * Elle traite l'action de l'affichage des formulaire
     * @param mixed $mixe
     * @return JsonResponse
     */
    public function traitementActionFormulaire(mixed $mixe = null) : JsonResponse
    {
        return new JsonResponse(data: []);
    }

    /**
     * traitementActionAfficher permet l'affichage des détails de l'enregistrement
     * @param mixed $mixe est l'ID de l'enregistrement
     * @return JsonResponse
     */
    public function traitementActionAfficher(mixed $mixe = null) : JsonResponse
    {
        return new JsonResponse(data: []);
    }

}