<?php

namespace App\Traitement;

use App\Entity\Anneescolaire;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\AnneescolaireRepository;

final class AnneescolaireTraitement
{
    private const SUCCES = "SUCCES";
    private const ECHEC = "ECHEC";
    public function __construct(
        private ?FormInterface $form = null,
        private ?EntityManagerInterface $entityManager = null,
        private ?AnneescolaireRepository $anneescolaireRepository = null
    ) {}

    public function traitementSucces(): JsonResponse
    {
        $this->entityManager->persist(object: $this->form->getData());
        $this->entityManager->flush();
        return new JsonResponse(data: ['code' => static::SUCCES]);
    }

    public function traitementEchec(): JsonResponse
    {
        $erreurs = Utilitaire::getErreur(form: $this->form);
        return new JsonResponse(data: [
            'code' => static::ECHEC,
            'erreurs' => $erreurs,
        ]);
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
    <a href="#" class="text-white mr-3 btn btn-success btn-sm editBtn" title="Modifier" data-id="$id" data-toggle="modal" data-target="#modifierBackdrop"><i class="typcn typcn-edit"></i> Modifier</a>
    <a href="#" class="text-white btn btn-danger btn-sm  deleteBtn" title="Supprimer" data-id="$id" data-nom="$nom"><i class="typcn typcn-trash"></i> Supprimer</a>
HTML;
    }

    public function traitementSuppression(int $id) : JsonResponse
    {
        $anneescolaire = $this->anneescolaireRepository->findOneBy(criteria: ['id' => $id]);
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



}