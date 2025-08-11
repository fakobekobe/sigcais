<?php

namespace App\Controller;

use App\Form\TypeOperationTypeForm; // A modifier *******
use App\Repository\TypeOperationRepository; // A modifier *******
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Controller\TraitementController;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/type-operation')]
final class TypeOperationController extends AbstractController
{
    private const PREFIX_NAME = 'app_type_operation'; // A modifier *******
    private const VIEW = 'type_operation/index.html.twig'; // A modifier *******
    private const PAGE = '_typeoperation';

    private ServiceEntityRepository $objetRepository;
    private TraitementController $controller;

    public function __construct(
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        private FormFactoryInterface $formFactoryInterface
    ){
        $this->objetRepository = new TypeOperationRepository(registry: $this->registry); // A modifier *******
        $this->controller = new TraitementController(formFactory: $formFactoryInterface);
    }

    #[Route(path: '', name: self::PREFIX_NAME , methods:["GET", "POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function index(Request $request): Response
    {   
        /**
         * Cette fonction index du controller permet l'affichage du template et l'ajout d'un nouvelle objet
         */
        $contenu = $this->controller->index(
            request: $request, 
            objetRepo: $this->objetRepository, 
            em: $this->em,  
            formType: TypeOperationTypeForm::class // A modifier *******
        );

        if($contenu['reponse'] instanceof Response)
        {
            return $contenu['reponse'];
        }else{
            return $this->render(
                view: self::VIEW,
                parameters: [
                    'form' => $contenu['form']->createView()
                ]
            );
        }        
    }

    #[Route(path:'/liste', name: self::PREFIX_NAME . "_liste", methods:["GET"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function liste(): Response
    {
        /**
         * Cette fonction liste du controller permet la gestion du retour de la liste des objets
         */
        return $this->controller->liste(objetRepo: $this->objetRepository);
    }

    #[Route(path: '/check/{id}', name: self::PREFIX_NAME . '_check', methods: ["POST"] ,requirements: ['id' => '[0-9]+'])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function check(int $id) : Response
    {
        /**
         * Cette méthode liste du controller permet la gestion du chargement des données de la modification du formulaire
         */
        return $this->controller->check(objetRepo: $this->objetRepository, id: $id);
    }

    #[Route(path:'/modifier/{id}', name: self::PREFIX_NAME . "_modifier", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    #[IsGranted(attribute: "modifier" . self::PAGE)]
    public function modifier(Request $request, int $id) : Response
    {
        /**
         * Cette méthode modifier du controller permet la modification du formulaire
         */
        return $this->controller->modifier(
            objetRepo: $this->objetRepository, 
            em: $this->em,  
            request: $request, 
            id: $id,
            formType: TypeOperationTypeForm::class // A modifier *******
        );       
    }

    #[Route(path:'/supprimer/{id}', name: self::PREFIX_NAME . "_supprimer", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    #[IsGranted(attribute: "supprimer" . self::PAGE)]
    public function supprimer(int $id): Response
    {
        /**
         * Cette méthode du controller permet la suppression d'un objet
         */
        return $this->controller->supprimer(
            objetRepo: $this->objetRepository, 
            em: $this->em,  
            id: $id,
        );
    }

    #[Route(path: "/select", name: self::PREFIX_NAME . "_select", methods: ["POST"])]
    public function select(Request $request): Response
    {
        /**
         * Cette méthode du controller permet la sélection des options d'un select
         */
        return $this->controller->select(
            request: $request,
            objetRepo: $this->objetRepository
        );
    }
}
