<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Entity\TypeOperation;
use App\Traitement\Utilitaire\Utilitaire;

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
        $objet['categorie'] = $entity->getType()->getCategorie()->getId();
        $objet['montant'] = $entity->getMontant();
        $objet['contenu'] = $entity->getContenu();
        $objet['dateEnre'] = $entity->getDateHTML();
        $liste = $this->objetRepository->listeCategories(id_categorie: $objet['categorie']);
        $objet['type'] = $liste ? $objet['type'] = Utilitaire::getOptionsSelect(objet:$liste, label: 'Type', index: $entity->getType()->getId()) : "<option value=\"\">--- Type ---</option>";
        return $objet;
    }

    public function traitementAjouterSucces(mixed $objet): JsonResponse
    {
        $data = $this->form->getData();
        $data->setType(type: $objet);
        $this->entityManager->persist(object: $data);
        $this->entityManager->flush();
        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

}