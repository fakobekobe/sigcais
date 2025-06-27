<?php

namespace App\Traitement\Model;

use App\Entity\Anneescolaire;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\AnneescolaireRepository;
use App\Traitement\Utilitaire\Utilitaire;
use App\Traitement\Interface\TraitementInterface;

final class AnneescolaireTraitement implements TraitementInterface
{
    public function __construct(
        private ?FormInterface $form = null,
        private ?EntityManagerInterface $entityManager = null,
        private ?AnneescolaireRepository $anneescolaireRepository = null
    ) {}

    /**
     * traitementActionAjouter est une méthode héritée de TraitementInterface
     * Elle traite l'action d'ajout d'un objet
     * @param mixed $mixe est un booléen qui indique si le formulaire est valide
     * @return JsonResponse
     */
    public function traitementActionAjouter(mixed $mixe = null) : JsonResponse
    {
        if($mixe)
        {
            return $this->traitementAjouterSucces();
        }else{
            return $this->traitementAjouterEchec();
        }
    }

    public function traitementAjouterSucces(): JsonResponse
    {
        $this->entityManager->persist(object: $this->form->getData());
        $this->entityManager->flush();
        return new JsonResponse(data: ['code' => static::SUCCES]);
    }

    public function traitementAjouterEchec(): JsonResponse
    {
        $erreurs = Utilitaire::getErreur(form: $this->form);
        return new JsonResponse(data: [
            'code' => static::ECHEC,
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
        $anneescolaire = $this->anneescolaireRepository->findOneBy(criteria: ['id' => $mixe]);
        if($anneescolaire !== null)
        {
            return $this->traitementCheckSucces(anneescolaire: $anneescolaire);
        }else{
            return $this->traitementCheckEchec();
        } 
    }

    private function traitementCheckSucces(Anneescolaire $anneescolaire) : JsonResponse
    {
        $objet['id'] = $anneescolaire->getId();
        $objet['annee'] = $anneescolaire->getAnnee();

        return new JsonResponse(data: [
            'code' => static::SUCCES,
            'objet' => $objet
        ]);
    }

    private function traitementCheckEchec() : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => static::ECHEC,
            'message' => "Impossible de référencer cette données."
        ]);
    }

    /**
     * traitementActionModifier est une méthode héritée de TraitementInterface
     * Elle traite l'action de modification d'un objet
     * @param mixed $mixe est un objet annéescolaire ou null
     * @return JsonResponse
     */
    public function traitementActionModifier(mixed $mixe = null) : JsonResponse
    {
        if($this->form->isSubmitted()) 
        {            
            if($mixe)
            {
                $erreurs = Utilitaire::getErreur(form: $this->form);
                if(!count(value: $erreurs))
                {
                    return $this->traitementModifierSucces(objet: $mixe);
                }else{
                    return $this->traitementModifierEchec();
                }

            }  else{
                return $this->traitementModifierEchec();
            }    
        }else{
            return $this->traitementModifierEchec();
        }
    }

    public function traitementModifierSucces(Anneescolaire $objet): JsonResponse
    {
        $this->entityManager->flush();
        return new JsonResponse(data: ['code' => static::SUCCES]);
    }

    public function traitementModifierEchec(): JsonResponse
    {
        $erreurs = Utilitaire::getErreur(form: $this->form);
        return new JsonResponse(data: [
            'code' => static::ECHEC,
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
        $anneescolaire = $this->anneescolaireRepository->findOneBy(criteria: ['id' => $mixe]);
        if($anneescolaire !== null)
        {
            return $this->traitementSuppressionSucces(anneescolaire: $anneescolaire);
        }else{
            return $this->traitementSuppressionEchec();
        } 
    }

    private function traitementSuppressionSucces(Anneescolaire $anneescolaire) : JsonResponse
    {
        $this->entityManager->remove(object: $anneescolaire);
        $this->entityManager->flush();
        return new JsonResponse(data: [
            'code' => static::SUCCES,
            'message' => "Votre données a bien été supprimée."
        ]);
    }

    private function traitementSuppressionEchec() : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => static::ECHEC,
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
            return $this->traitementListeSucces(liste: $mixe);
        }else{
            return $this->traitementListeEchec();
        }
    }

    public function traitementListeSucces(array $liste) : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => static::SUCCES,
            'html' => $this->chaine_data(tableau: $liste)
        ]);
    }

    public function traitementListeEchec() : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => static::ECHEC,
            'html' => false
        ]);
    }

    private function chaine_data(array $tableau): string
    {
        $tab = "";
        $i = 0;
        $separateur = ';x;';
        $nb = count(value: $tableau);
        foreach($tableau as $data)
        {
            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            htmlentities(string: $data->getAnnee()) . $separateur . 
            $this->lien_a(id: $data->getId(), nom: htmlentities(string: $data->getAnnee())) . $v;
        }

        return $tab;
    }

    private function lien_a(int $id, string $nom): string
    {
        return <<<HTML
    <a href="#" class="text-white mr-3 btn btn-success btn-sm editBtn" title="Modifier" data-id="$id" data-toggle="modal" data-target="#ajouterBackdrop"><i class="typcn typcn-edit"></i> Modifier</a>
    <a href="#" class="text-white btn btn-danger btn-sm  deleteBtn" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i> Supprimer</a>
HTML;
    }

    

    

    

}