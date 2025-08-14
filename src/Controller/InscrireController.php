<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Form\InscrireTypeForm; // A modifier *******
use App\Form\VersementTypeForm; // A modifier *******
use App\Form\ReductionTypeForm; // A modifier *******
use App\Repository\InscrireRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Controller\TraitementController;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\RequestStack;

#[Route(path: '/versement')]
final class InscrireController extends AbstractController
{
    private const PREFIX_NAME = 'app_inscrire'; // A modifier *******
    private const VIEW = 'inscrire/index.html.twig'; // A modifier *******
    private const PAGE = '_versement';

    private ServiceEntityRepository $objetRepository;
    private TraitementController $controller;

    public function __construct(
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        private FormFactoryInterface $formFactoryInterface,
        RequestStack $requestStack  
    ){
        $this->objetRepository = new InscrireRepository(registry: $registry, requestStack: $requestStack ); // A modifier *******
        $this->controller = new TraitementController(formFactory: $formFactoryInterface);
    }

    #[Route(path: '', name: self::PREFIX_NAME , methods:["GET", "POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function index(Request $request): Response
    {    
        /**
         * Cette fonction index du controller permet l'affichage du template et l'ajout d'un nouvelle objet
         */
        $contenu = $this->controller->index_inscription(
            request: $request, 
            objetRepo: $this->objetRepository, 
            em: $this->em,  
            formTypeInscription: InscrireTypeForm::class, 
            nomFormulaireInscription: 'form_type_inscrire',
            formTypeVersement: VersementTypeForm::class, 
            nomFormulaireVersement: 'form_type_versement',
            formTypeReduction: ReductionTypeForm::class, 
            nomFormulaireReduction: 'form_type_reduction',
        );

        if($contenu['reponse'] instanceof Response)
        {
            return $contenu['reponse'];
        }else{
            return $this->render(
                view: self::VIEW,
                parameters: [
                    'form_inscription' => $contenu['form_inscription']->createView(),
                    'form_versement' => $contenu['form_versement']->createView(),
                    'form_reduction' => $contenu['form_reduction']->createView(),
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
            formType: InscrireTypeForm::class, // A modifier *******
            nomFormulaire: 'form_type_inscrire'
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
}
