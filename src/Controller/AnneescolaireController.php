<?php

namespace App\Controller;

use App\Form\SelectionTypeForm;
use App\Traitement\Utilitaire\Utilitaire;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AnneescolaireRepository; // A modifier
use Doctrine\ORM\EntityManagerInterface;
use App\Form\AnneescolaireTypeForm; // A modifier
use App\Traitement\Controller\TraitementController;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/anneescolaire')]
final class AnneescolaireController extends AbstractController
{
    private const PREFIX_NAME = 'app_anneescolaire';
    private const VIEW = 'anneescolaire/index.html.twig';
    private const PAGE = '_anneescolaire';

    private ServiceEntityRepository $objetRepository;
    private TraitementController $controller;

    public function __construct(
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        private FormFactoryInterface $formFactoryInterface,
    ){
        $this->objetRepository = new AnneescolaireRepository(registry: $this->registry);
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
            formType: AnneescolaireTypeForm::class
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
            formType: AnneescolaireTypeForm::class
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

    #[Route(path:'/selection', name: self::PREFIX_NAME . "_selection", methods:["GET", "POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function selection(Request $request): Response
    {
        $objet = $this->objetRepository->dernier();
        $form = $this->createForm(type: SelectionTypeForm::class, data: $objet);
        $form->handleRequest(request: $request);
        if($form->isSubmitted())
        {
            $id_anneeScolaire = $form->get(name: 'annee')->getData()->getId();
            // On sauvegarde l'id_anneescolaire dans la session
            $request->getSession()->set(name: Utilitaire::ID_ANNEESCOLAIRE, value: $id_anneeScolaire);
            return $this->redirectToRoute(route: 'app_tableaudebord');
        }
        return $this->render(view: 'anneescolaire/selection.html.twig', parameters: ['form' => $form->createView()]);
    }
}
