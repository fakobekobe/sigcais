<?php

namespace App\Traitement\Model;

use Symfony\Component\Form\FormInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use App\Traitement\Abstract\TraitementAbstract;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Traitement\Utilitaire\Utilitaire;

final class PageTraitement extends TraitementAbstract
{
    public function __construct(
        protected ?FormInterface $form = null,
        protected ?EntityManagerInterface $entityManager = null,
        protected ?ServiceEntityRepository $objetRepository = null
    ) {
        parent::__construct(form: $form, entityManager: $entityManager, objetRepository: $objetRepository);
        $this->propriete = "nom"; // Cette propriété sert à appeller getAnnee() dans le méthode lien_a() héritée
    } 
    
    // Redéfinition des méthodes de TraitementAbstract -------------------------
    protected function getObjet(mixed $entity): array
    {
        $propriete = "get" . ucfirst(string: $this->propriete);
        $objet['id'] = $entity->getId();
        $objet[$this->propriete] = $entity->$propriete();
        return $objet;
    }

    public function traitementAjouterSucces(mixed $objet): JsonResponse
    {

        $pages = Utilitaire::getListePages();
        $cpt = 0;
        $i = 0;
        $message = "";
        $code = self::SUCCES;

        if($pages)
        {
            foreach($pages as $nom)
            {
                if(! $this->objetRepository->findOneBy(criteria: ['nom' => $nom]))
                {
                    $objet = $this->objetRepository->new();
                    $objet->setNom(nom: $nom);
                    $this->entityManager->persist(object: $objet);
                    $this->entityManager->flush();
                    $cpt++;
                }else{
                    $i++;
                }
            }

            if(! $cpt)
            {
                $code = static::ECHEC;
                $message = "$i pages non enregistrées car elles existent déjà.";
            }
        }        

        return new JsonResponse(data: [
            'code' => $code,
            'message' => $message
        ]);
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
            $valeur = nl2br(string: ucfirst(string: htmlspecialchars(string: $data->$propriete())));

            $i++;
            $v = ($i != $nb) ? '!x!':'';
            $tab .=  $i . $separateur . 
            $valeur . $separateur . $v;
        }

        return $tab;
    }
}