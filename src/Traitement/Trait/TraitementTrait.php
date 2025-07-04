<?php

namespace App\Traitement\Trait;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Traitement\Utilitaire\Utilitaire;
trait TraitementTrait
{
    // Traitement de l'action Select ------------------

    /**
     * traitementActionSelect est une méthode qui
     * traite l'action de la sélection d'un objet
     * @param $label est le labelle de l'option à afficher par défaut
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
            'html' => Utilitaire::getOptionsSelect(objet: $objet, label: $label)
        ]);
    }

    protected function traitementSelectEchec(string $label) : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'erreur' => "<option value=\"\">--- ". $label ." ---</option>"
        ]);
    }

}