<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

final class OperationTraitement extends TraitementAbstract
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
            $categorie = htmlentities(string: ucfirst(string: $data->getType()->getCategorie()->getCategorie()));
            $type = htmlentities(string: ucfirst(string: $data->getType()->getType()));
            $montant = number_format(
                    num: $data->getMontant(), 
                    decimals:0, 
                    decimal_separator:'', 
                    thousands_separator:' '
                );
            $contenu = nl2br(string: htmlentities(string: $data->getContenu()));
            $dateEnre = date_format(object: $data->getDateEnre(), format: "d/m/Y H:i");
            $nom = $categorie . " : " . $type . " : " . $montant . " F CFA";

            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $categorie . $separateur . 
            $type . $separateur . 
            $montant . $separateur . 
            $contenu . $separateur . 
            $dateEnre . $separateur . 
            $this->lien_a(id: $data->getId(), nom: $nom) . $v;
        }

        return $tab;
    }

    protected function getObjet(mixed $entity): array
    {
        $objet['id'] = $entity->getId();
        $objet['type'] = $entity->getType()->getId();
        $objet['montant'] = $entity->getMontant();
        $objet['contenu'] = $entity->getContenu();
        $objet['dateEnre'] = $entity->getDateEnre();
        return $objet;
    }


    // Définition de méthode ------------------

    /**
     * traitementActionSelect est une méthode qui
     * traite l'action de la sélection d'un objet
     * @param mixed $mixe est l'id de l'objet à selectionner
     * @return JsonResponse
     */
    public function traitementActionSelect(mixed $mixe = null) : JsonResponse
    {
        $objet = $this->objetRepository->findOneBy(criteria: ['id' => $mixe]);
        if($objet !== null)
        {
            return $this->traitementSelectSucces(objet: $objet);
        }else{
            return $this->traitementSelectEchec();
        } 
    }

    protected function traitementSelectSucces(mixed $objet) : JsonResponse
    {
        $this->entityManager->remove(object: $objet);
        $this->entityManager->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
            'message' => "Votre données a bien été supprimée."
        ]);
    }

    protected function traitementSelectEchec() : JsonResponse
    {
        return new JsonResponse(data: [
            'code' => self::ECHEC,
            'erreur' => "Aucune donnée trouvée."
        ]);
    }

}