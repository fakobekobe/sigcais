<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\ReductionRepository; // A modifier
use Doctrine\ORM\EntityManagerInterface;
use App\Form\ReductionTypeForm; // A modifier
use App\Traitement\Controller\TraitementController;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/reduction')]
final class ReductionController extends AbstractController
{
    private const PREFIX_NAME = 'app_reduction';
    private ServiceEntityRepository $objetRepository;
    private TraitementController $controller;
    private const PAGE = '_reduction';

    public function __construct(
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        private FormFactoryInterface $formFactoryInterface
    ){
        $this->objetRepository = new ReductionRepository(registry: $this->registry);
        $this->controller = new TraitementController(formFactory: $formFactoryInterface);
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
            nomForm: 'reduction_type_form' 
        );      
    }

    #[Route(path:'/liste', name: self::PREFIX_NAME . "_liste", methods:["POST"])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function liste(Request $request): Response
    {
        // On récupère l'ID inscrire et on récupère l'inscrire
        $id_inscrire = (int) ($request->request->all())['reduction_type_form']['id'];
        $objet = $this->objetRepository->versement()->findInscrireById(id_inscrire: $id_inscrire);
        $critaire = ['inscrire' => $objet];
        
        /**
         * Cette fonction liste du controller permet la gestion du retour de la liste des objets
         */
        return $this->controller->liste(objetRepo: $this->objetRepository, critaire: $critaire);
    }

    #[Route(path: '/check/{matricule}', name: self::PREFIX_NAME . '_check', methods: ["POST"] ,requirements: ['matricule' => '\w+'])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function check(string $matricule) : Response
    {
        //return new JsonResponse(['code'=> 'SUCCES', 'objet'=>$matricule]);
        /**
         * Cette méthode liste du controller permet la gestion du chargement des données de la modification du formulaire
         */
        return $this->controller->check(objetRepo: $this->objetRepository, id: $matricule);
    }

    #[Route(path: '/verification/{id}', name: self::PREFIX_NAME . '_verification', methods: ["POST"] ,requirements: ['id' => '[0-9]+'])]
    #[IsGranted(attribute: "afficher" . self::PAGE)]
    public function verification(int $id) : Response
    {
        /**
         * Cette méthode liste du controller permet la gestion du chargement des données de la modification du formulaire
         */
        return $this->controller->check(objetRepo: $this->objetRepository, id: [$id]);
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
            formType: ReductionTypeForm::class,
            nomFormulaire: "form_type_reduction"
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
