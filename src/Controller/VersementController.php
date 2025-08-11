<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\VersementRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Traitement\Controller\TraitementController;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Twig\Environment as TwigE;
use Symfony\Component\Security\Http\Attribute\IsGranted;


#[Route(path: '/versements')]
final class VersementController extends AbstractController
{
    private const PREFIX_NAME = 'app_versement'; // A modifier *******
    private const VIEW = 'versement/index.html.twig'; // A modifier *******
    private const PAGE = '_versement';

    private ServiceEntityRepository $objetRepository;
    private TraitementController $controller;

    public function __construct(
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        private TwigE $twig
    ){
        $this->objetRepository = new VersementRepository(registry: $registry); // A modifier *******
        $this->controller = new TraitementController();
    }

    #[Route(path: '/ajouter', name: self::PREFIX_NAME . "_ajouter", methods:["POST"])]
    #[IsGranted(attribute: "ajouter" . self::PAGE)]
    public function ajouter(Request $request): Response
    {   
        /**
         * Cette fonction ajouter du controller permet l'ajout d'un nouvelle objet
         */
        return $this->controller->ajouter(
            request: $request, 
            objetRepo: $this->objetRepository, 
            em: $this->em, 
            nomForm: 'versement_type_form' 
        );      
    }

    #[Route(path:'/liste', name: self::PREFIX_NAME . "_liste", methods:["POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function liste(Request $request): Response
    {
        // On récupère l'ID inscrire et on récupère l'inscrire
        $id_inscrire = (int) ($request->request->all())['versement_type_form']['id'];
        $objet = $this->objetRepository->findInscrireById(id_inscrire: $id_inscrire);
        $critaire = ['inscrire' => $objet, 'supprimer' => false];
        
        /**
         * Cette fonction liste du controller permet la gestion du retour de la liste des objets
         */
        return $this->controller->liste(objetRepo: $this->objetRepository, critaire: $critaire);
    }

    #[Route(path: '/check/{matricule}', name: self::PREFIX_NAME . '_check', methods: ["POST"] ,requirements: ['matricule' => '\w+'])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function check(string $matricule) : Response
    {       
        /**
         * Cette méthode liste du controller permet la gestion du chargement des données pour l'affichage des infos de l'inscrit
         */
        return $this->controller->check(objetRepo: $this->objetRepository, id: $matricule);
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

    #[Route(path:'/imprimer', name: self::PREFIX_NAME . "_imprimer", methods: ["POST"])]
    #[IsGranted(attribute: "imprimer" . self::PAGE)]
    public function imprimer(Request $request): Response
    {
        // On récupère l'ID versement
        $id_versement = (int) $request->request->get(key: 'id');

        /**
         * Cette méthode du controller permet la suppression d'un objet
         */
        return $this->controller->imprimer(
            objetRepo: $this->objetRepository,
            id: $id_versement,
            twig: $this->twig
        );
    }
}
