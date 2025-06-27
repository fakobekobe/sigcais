<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AnneescolaireRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\AnneescolaireTypeForm;
use App\Traitement\Controller\Controller;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\FormFactoryInterface;

#[Route(path: '/anneescolaire')]
final class AnneescolaireController extends AbstractController
{
    private const PREFIX_NAME = 'app_anneescolaire';
    private ServiceEntityRepository $objetRepository;
    private Controller $controller;

    public function __construct(
        private EntityManagerInterface $em,
        private ManagerRegistry $registry,
        private FormFactoryInterface $formFactoryInterface
    ){
        $this->objetRepository = new AnneescolaireRepository(registry: $this->registry);
        $this->controller = new Controller(formFactory: $formFactoryInterface);
    }

    #[Route(path: '', name: self::PREFIX_NAME , methods:["GET", "POST"])]
    public function index(Request $request): Response
    {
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
                view: 'anneescolaire/index.html.twig',
                parameters: [
                    'form' => $contenu['form']->createView()
                ]
            );
        }        
    }

    #[Route(path:'/liste', name: self::PREFIX_NAME . "_liste", methods:["GET"])]
    public function liste(): Response
    {
        // On instancie un objet AnneescolaireTraitement pour gérer le traitement
        $this->objetRepository->initTraitement();
        $liste = $this->objetRepository->findBy(criteria: [], orderBy:['id' => "DESC"]);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($this->objetRepository->getTraitement())->traitementActionLister(mixe: $liste); 
    }

    #[Route(path: '/check/{id}', name: self::PREFIX_NAME . '_check', methods: ["POST"] ,requirements: ['id' => '[0-9]+'])]
    public function check(int $id) : Response
    {
        // On instancie un objet AnneescolaireTraitement pour gérer le traitement
        $this->objetRepository->initTraitement(repo: $this->objetRepository);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($this->objetRepository->getTraitement())->traitementActionCheck(mixe: $id); 
    }

    #[Route(path:'/modifier/{id}', name: self::PREFIX_NAME . "_modifier", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    public function modifier(Request $request, int $id) : Response
    {
        $anneescolaire = $this->objetRepository->findOneBy(criteria: ['id' => $id]);
        $form = $this->createForm(type: AnneescolaireTypeForm::class, data: $anneescolaire, options: [
            'attr' => ['id' => 'form_annee']
        ]);

        $form->handleRequest(request: $request);

        // On instancie un objet AnneescolaireTraitement pour gérer le traitement
        $this->objetRepository->initTraitement(formInterface: $form, entityManager: $this->em);

        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($this->objetRepository->getTraitement())->traitementActionModifier(mixe: $anneescolaire);        
    }

    #[Route(path:'/supprimer/{id}', name: self::PREFIX_NAME . "_supprimer", methods: ["POST"], requirements: ['id' => '[0-9]+'])]
    public function supprimer(int $id): Response
    {
        // On instancie un objet AnneescolaireTraitement pour gérer le traitement
        $this->objetRepository->initTraitement(entityManager: $this->em, repo: $this->objetRepository);
        
        // On appelle la méthode getTraitement qui nous retourne un objet de type traitementInterface
        // Ensuite on appelle la méthode appropriée pour traiter l'action
        return ($this->objetRepository->getTraitement())->traitementActionSupprimer(mixe: $id);;
    }

}
