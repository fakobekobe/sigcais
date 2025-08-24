<?php

namespace App\Traitement\Model;

use App\Traitement\Utilitaire\Utilitaire;
use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Abstract\TraitementAbstract;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ConfigurationTraitement extends TraitementAbstract
{
    public function __construct(
        protected ?FormInterface $form = null,
        protected ?EntityManagerInterface $entityManager = null,
        protected ?ServiceEntityRepository $objetRepository = null
    ) {
        parent::__construct(form: $form, entityManager: $entityManager, objetRepository: $objetRepository);
    }

    // Redéfinition des méthodes de TraitementAbstract -------------------------
    protected function getObjet(mixed $entity): array
    {
        $propriete = "get" . ucfirst(string: $this->propriete);
        $objet['id'] = $entity->getId();
        $objet[$this->propriete] = $entity->$propriete();
        return $objet;
    }

    /**
     * traitementActionAjouter est une méthode héritée de TraitementInterface
     * Elle traite l'action d'ajout d'un objet
     * @param mixed $mixe est un booléen qui indique si le formulaire est valide
     * @param mixed $objet est l'objet à gérer en cas de champ select
     * @return JsonResponse
     */
    public function traitementActionAjouter(mixed $mixe = null, mixed $objet = null): JsonResponse
    {
        return $this->traitementAjouterSucces(objet: $objet);
    }

    public function traitementAjouterSucces(mixed $objet): JsonResponse
    {
        // On récupère un nouvelle objet ou la configuration existente
        $data = $this->objetRepository->new();  
        $data->setDenomination($objet['denomination']);      
        $data->setContact($objet['contact']);
        $data->setSms($objet['sms']);

        // On sauvegarde le fichier 
        $nomDuFichier = Utilitaire::verifier_images(image: $objet['image'], path: Utilitaire::getPathImage(), extensions: Utilitaire::EXTENSIONS_IMAGES, taille: Utilitaire::TAILLE_IMAGE);
        
        if(empty($data->getId()))
        {
            // On ajoute la configuration
            $data->setLogo($nomDuFichier);
            $this->entityManager->persist(object: $data);
            $this->entityManager->flush();

        }else{
            // On modifie la configuration
            // On supprime l'ancienne image si elle existe
            if($nomDuFichier and $data->getLogo())
            {
                $path = Utilitaire::getPathImage() . DIRECTORY_SEPARATOR . $data->getLogo();
                Utilitaire::supprime_image(path: $path);
                $data->setLogo($nomDuFichier);
            }
            $this->entityManager->flush();
        }

        return new JsonResponse(data: [
            'code' => self::SUCCES,
        ]);
    }

}