<?php

namespace App\Traitement\Controller;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\ORM\EntityManagerInterface;

final class Controller
{

    public function __construct(private FormFactoryInterface $formFactory)
    {
    }

    public function index(
        Request $request, 
        ServiceEntityRepository $objetRepo,
        EntityManagerInterface $em,
        string $formType, 
        string $nomFormulaire = "form_type" ): array
    {
        $retour = [];
        $objet = $objetRepo->new();
        $form = $this->formFactory->create(type: $formType, data: $objet, options: [
            'attr' => ['id' => $nomFormulaire]
        ]);

        $form->handleRequest(request: $request);
        $retour['form'] = $form;

        if($form->isSubmitted()) 
        {            
            // On instancie un objet qui hérite de TraitementInterface pour gérer le traitement
            $objetRepo->initTraitement(formInterface: $form, entityManager: $em);

            // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
            // Ensuite on appelle la méthode appropriée pour traiter l'action
            $retour['reponse'] = ($objetRepo->getTraitement())->traitementActionAjouter(mixe: $form->isValid());
            return $retour ;    
        }else{
            $retour['reponse'] = null;
            return $retour;
        }
    }
}