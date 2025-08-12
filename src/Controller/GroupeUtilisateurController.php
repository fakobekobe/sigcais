<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\GroupeUtilisateurRepository; 
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Controller\TraitementController;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/groupe-utilisateur')]
final class GroupeUtilisateurController extends AbstractController
{
    private const PREFIX_NAME = 'app_groupeutilisateur';
    private const VIEW = 'groupe_utilisateur/index.html.twig';
    private const PAGE = '_groupeutilisateur';
    private ServiceEntityRepository $objetRepository;
    private TraitementController $controller;

    public function __construct(
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        private FormFactoryInterface $formFactoryInterface
    ){
        $this->objetRepository = new GroupeUtilisateurRepository(registry: $this->registry);
        $this->controller = new TraitementController(formFactory: $formFactoryInterface);
    }

    #[Route(path: '', name: self::PREFIX_NAME , methods:["GET", "POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function index(Request $request): Response
    {   
        /**
         * Cette fonction index du controller permet l'affichage du template et l'ajout d'un nouvelle objet
         */
        $contenu = $this->controller->index_groupe_utilisateur(
            request: $request, 
            objetRepo: $this->objetRepository, 
            em: $this->em,  
        );

        if($contenu['reponse'] instanceof Response)
        {
            return $contenu['reponse'];
        }else{
            return $this->render(
                view: self::VIEW,
            );
        }        
    }

    #[Route(path: '/formulaire', name: self::PREFIX_NAME . "_formulaire", methods:["POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function formulaire(Request $request): Response
    {   
        /**
         * Cette fonction formulaire du controller permet l'affichage des formulaires
         */
        return $this->controller->formulaire(
            request: $request, 
            objetRepo: $this->objetRepository, 
            em: $this->em,  
        );       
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
    public function check(int $id, Request $request) : Response
    {
        /**
         * Cette méthode check du controller permet la gestion du chargement des données pour la modification du formulaire
         */
        return $this->controller->formulaire(
            request: $request, 
            objetRepo: $this->objetRepository, 
            em: $this->em, 
            objet: $id, 
        ); 
    }

    #[Route(path:'/modifier/{id}', name: self::PREFIX_NAME . "_modifier", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    #[IsGranted(attribute: "modifier" . self::PAGE)]
    public function modifier(Request $request, int $id) : Response
    {
        /**
         * Cette méthode modifier du controller permet la modification du formulaire
         */
        return $this->controller->modifier_groupe_utilisateur(
            objetRepo: $this->objetRepository, 
            em: $this->em,  
            request: $request, 
            id: $id,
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

    #[Route(path:'/afficher', name: self::PREFIX_NAME . "_afficher", methods:["POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function afficher(Request $request): Response
    {
        $id = (int) $request->request->get(key: 'id'); // Id de l'utilisateur
        /**
         * Cette fonction afficher du controller permet l'affichage des détails de l'objet
         */
        return $this->controller->afficher(objetRepo: $this->objetRepository, id: $id);
    }
}
